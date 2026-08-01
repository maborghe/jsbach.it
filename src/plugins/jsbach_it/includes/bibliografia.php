<?php
/**
 * Bibliografia page data, import, and rendering helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const JSBACH_IT_BIBLIOGRAFIA_DB_VERSION      = '2026-05-14-1';
const JSBACH_IT_BIBLIOGRAFIA_IMPORT_VERSION  = '2026-05-14-2';
const JSBACH_IT_BIBLIOGRAFIA_ITEMS_PER_PAGE  = 12;

add_action( 'init', 'jsbach_it_bibliografia_bootstrap', 20 );
add_action( 'admin_notices', 'jsbach_it_bibliografia_admin_notice' );

function jsbach_it_bibliografia_activate() {
    jsbach_it_bibliografia_install_schema();
    jsbach_it_bibliografia_ensure_page();
    jsbach_it_bibliografia_maybe_import();
}

function jsbach_it_bibliografia_bootstrap() {
    static $bootstrapped = false;

    if ( $bootstrapped ) {
        return;
    }

    $bootstrapped = true;

    if ( get_option( 'jsbach_it_bibliografia_db_version' ) !== JSBACH_IT_BIBLIOGRAFIA_DB_VERSION ) {
        jsbach_it_bibliografia_install_schema();
    }

    jsbach_it_bibliografia_ensure_page();
    jsbach_it_bibliografia_maybe_import();
}

function jsbach_it_bibliografia_table_name() {
    global $wpdb;

    return $wpdb->prefix . 'jsbach_bibliografia';
}

function jsbach_it_bibliografia_install_schema() {
    global $wpdb;

    $table           = jsbach_it_bibliografia_table_name();
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        wix_id varchar(64) NOT NULL,
        created_date datetime NULL,
        updated_date datetime NULL,
        owner varchar(191) NULL,
        titolo text NULL,
        titolo_volume text NULL,
        editore varchar(255) NULL,
        pagine varchar(255) NULL,
        anno smallint unsigned NULL,
        tipo varchar(100) NULL,
        note text NULL,
        numero_rivista varchar(255) NULL,
        luogo varchar(255) NULL,
        traduttori varchar(255) NULL,
        collana varchar(255) NULL,
        lista_autori longtext NULL,
        lista_curatori longtext NULL,
        autori_search text NULL,
        curatori_search text NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY wix_id (wix_id),
        KEY anno (anno),
        KEY tipo (tipo),
        KEY editore (editore(191)),
        KEY titolo (titolo(191))
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );

    update_option( 'jsbach_it_bibliografia_db_version', JSBACH_IT_BIBLIOGRAFIA_DB_VERSION );
}

function jsbach_it_bibliografia_ensure_page() {
    $page = get_page_by_path( 'bibliografia' );

    if ( ! $page ) {
        $page_id = wp_insert_post(
            [
                'post_title'   => 'Bibliografia',
                'post_name'    => 'bibliografia',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ],
            true
        );

        if ( is_wp_error( $page_id ) ) {
            jsbach_it_bibliografia_record_error( 'Could not create the Bibliografia page: ' . $page_id->get_error_message() );
            return;
        }
    } else {
        $page_id = (int) $page->ID;

        if ( false !== strpos( (string) $page->post_content, '[libri_table]' ) ) {
            wp_update_post(
                [
                    'ID'           => $page_id,
                    'post_content' => '',
                ]
            );
        }
    }

    update_post_meta( $page_id, '_wp_page_template', 'page-bibliografia.php' );
    update_option( 'jsbach_it_bibliografia_page_id', $page_id );
}

function jsbach_it_bibliografia_maybe_import() {
    $csv_path = jsbach_it_bibliografia_csv_path();

    if ( ! $csv_path ) {
        if ( 0 === jsbach_it_bibliografia_count_rows() ) {
            jsbach_it_bibliografia_record_error( 'Libri.csv not found. Expected it in the plugin data folder, at /var/www/Libri.csv, or one level above the repository root.' );
        }
        return;
    }

    $hash = md5_file( $csv_path );
    if ( ! $hash ) {
        jsbach_it_bibliografia_record_error( 'Could not hash Libri.csv at ' . $csv_path . '.' );
        return;
    }

    if (
        get_option( 'jsbach_it_bibliografia_csv_hash' ) === $hash
        && get_option( 'jsbach_it_bibliografia_import_version' ) === JSBACH_IT_BIBLIOGRAFIA_IMPORT_VERSION
        && jsbach_it_bibliografia_count_rows() > 0
    ) {
        return;
    }

    $result = jsbach_it_bibliografia_import_csv( $csv_path );

    if ( is_wp_error( $result ) ) {
        jsbach_it_bibliografia_record_error( $result->get_error_message() );
        return;
    }

    update_option( 'jsbach_it_bibliografia_csv_hash', $hash );
    update_option( 'jsbach_it_bibliografia_import_version', JSBACH_IT_BIBLIOGRAFIA_IMPORT_VERSION );
    update_option( 'jsbach_it_bibliografia_imported_rows', (int) $result );
    delete_option( 'jsbach_it_bibliografia_last_error' );
}

function jsbach_it_bibliografia_csv_path() {
    $host_parent_csv = realpath( JSBACH_IT_PLUGIN_DIR . '../../../../../Libri.csv' );
    $candidates      = [
        JSBACH_IT_PLUGIN_DIR . 'data/Libri.csv',
        dirname( untrailingslashit( ABSPATH ) ) . '/Libri.csv',
    ];

    if ( $host_parent_csv ) {
        $candidates[] = $host_parent_csv;
    }

    $candidates = apply_filters( 'jsbach_it_bibliografia_csv_paths', $candidates );

    foreach ( $candidates as $candidate ) {
        if ( is_string( $candidate ) && is_readable( $candidate ) ) {
            return $candidate;
        }
    }

    return '';
}

function jsbach_it_bibliografia_import_csv( $csv_path ) {
    global $wpdb;

    $handle = fopen( $csv_path, 'rb' );
    if ( false === $handle ) {
        return new WP_Error( 'jsbach_bibliografia_csv_open_failed', 'Could not open Libri.csv at ' . $csv_path . '.' );
    }

    $headers = fgetcsv( $handle );
    if ( false === $headers ) {
        fclose( $handle );
        return new WP_Error( 'jsbach_bibliografia_csv_empty', 'Libri.csv is empty.' );
    }

    $headers = array_map(
        function ( $header ) {
            $header = preg_replace( '/^\xEF\xBB\xBF/', '', (string) $header );

            return trim( $header, "\" \t\n\r\0\x0B" );
        },
        $headers
    );

    $table    = jsbach_it_bibliografia_table_name();
    $formats  = [
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%d',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
    ];
    $line     = 1;
    $imported = 0;

    $wpdb->query( 'START TRANSACTION' );

    while ( false !== ( $values = fgetcsv( $handle ) ) ) {
        $line++;

        if ( 1 === count( $values ) && null === $values[0] ) {
            continue;
        }

        $values = array_pad( array_slice( $values, 0, count( $headers ) ), count( $headers ), '' );
        $row    = array_combine( $headers, $values );

        if ( false === $row ) {
            $wpdb->query( 'ROLLBACK' );
            fclose( $handle );
            return new WP_Error( 'jsbach_bibliografia_csv_malformed_row', 'Malformed Libri.csv row at line ' . $line . '.' );
        }

        $mapped = jsbach_it_bibliografia_map_csv_row( $row, $line );
        if ( is_wp_error( $mapped ) ) {
            $wpdb->query( 'ROLLBACK' );
            fclose( $handle );
            return $mapped;
        }

        $ok = $wpdb->replace( $table, $mapped, $formats );
        if ( false === $ok ) {
            $wpdb->query( 'ROLLBACK' );
            fclose( $handle );
            return new WP_Error( 'jsbach_bibliografia_db_replace_failed', 'Database import failed at Libri.csv line ' . $line . ': ' . $wpdb->last_error );
        }

        $imported++;
    }

    $wpdb->query( 'COMMIT' );
    fclose( $handle );

    return $imported;
}

function jsbach_it_bibliografia_map_csv_row( array $row, $line ) {
    $wix_id = jsbach_it_bibliografia_csv_value( $row, 'ID' );

    if ( '' === $wix_id ) {
        return new WP_Error( 'jsbach_bibliografia_missing_id', 'Missing Wix ID in Libri.csv line ' . $line . '.' );
    }

    $authors = jsbach_it_bibliografia_decode_people_json( jsbach_it_bibliografia_csv_value( $row, 'ListaAutori' ), 'ListaAutori', $line );
    if ( is_wp_error( $authors ) ) {
        return $authors;
    }

    $curators = jsbach_it_bibliografia_decode_people_json( jsbach_it_bibliografia_csv_value( $row, 'ListaCuratori' ), 'ListaCuratori', $line );
    if ( is_wp_error( $curators ) ) {
        return $curators;
    }

    $year = jsbach_it_bibliografia_parse_year( jsbach_it_bibliografia_csv_value( $row, 'Anno' ), $line );
    if ( is_wp_error( $year ) ) {
        return $year;
    }

    return [
        'wix_id'          => $wix_id,
        'created_date'    => jsbach_it_bibliografia_parse_date( jsbach_it_bibliografia_csv_value( $row, 'Created Date' ) ),
        'updated_date'    => jsbach_it_bibliografia_parse_date( jsbach_it_bibliografia_csv_value( $row, 'Updated Date' ) ),
        'owner'           => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Owner' ) ),
        'titolo'          => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Titolo' ) ),
        'titolo_volume'   => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'TitoloVolume' ) ),
        'editore'         => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Editore' ) ),
        'pagine'          => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Pagine' ) ),
        'anno'            => $year,
        'tipo'            => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Tipo' ) ),
        'note'            => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Note' ) ),
        'numero_rivista'  => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'NumeroRivista' ) ),
        'luogo'           => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Luogo' ) ),
        'traduttori'      => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Traduttori' ) ),
        'collana'         => jsbach_it_bibliografia_nullable_text( jsbach_it_bibliografia_csv_value( $row, 'Collana' ) ),
        'lista_autori'    => wp_json_encode( $authors, JSON_UNESCAPED_UNICODE ),
        'lista_curatori'  => wp_json_encode( $curators, JSON_UNESCAPED_UNICODE ),
        'autori_search'   => jsbach_it_bibliografia_people_search_string( $authors ),
        'curatori_search' => jsbach_it_bibliografia_people_search_string( $curators ),
    ];
}

function jsbach_it_bibliografia_csv_value( array $row, $key ) {
    return isset( $row[ $key ] ) ? trim( (string) $row[ $key ] ) : '';
}

function jsbach_it_bibliografia_nullable_text( $value ) {
    $value = trim( (string) $value );

    return '' === $value ? null : $value;
}

function jsbach_it_bibliografia_parse_date( $value ) {
    if ( '' === $value ) {
        return null;
    }

    $timestamp = strtotime( $value );
    if ( ! $timestamp ) {
        return null;
    }

    return gmdate( 'Y-m-d H:i:s', $timestamp );
}

function jsbach_it_bibliografia_parse_year( $value, $line ) {
    if ( '' === $value ) {
        return null;
    }

    if ( ! preg_match( '/^\d{1,4}$/', $value ) ) {
        return new WP_Error( 'jsbach_bibliografia_invalid_year', 'Invalid publication year "' . $value . '" in Libri.csv line ' . $line . '.' );
    }

    $year = (int) $value;

    return $year > 0 ? $year : null;
}

function jsbach_it_bibliografia_decode_people_json( $json, $field, $line ) {
    if ( '' === $json ) {
        return [];
    }

    $people = json_decode( $json, true );
    if ( ! is_array( $people ) ) {
        return new WP_Error( 'jsbach_bibliografia_invalid_people_json', 'Invalid ' . $field . ' JSON in Libri.csv line ' . $line . '.' );
    }

    $normalized = [];

    foreach ( $people as $person ) {
        if ( ! is_array( $person ) ) {
            return new WP_Error( 'jsbach_bibliografia_invalid_person', 'Invalid person entry in ' . $field . ' at Libri.csv line ' . $line . '.' );
        }

        $surname = isset( $person['cognome'] ) ? trim( (string) $person['cognome'] ) : '';
        $name    = isset( $person['nome'] ) ? trim( (string) $person['nome'] ) : '';

        if ( '' === $surname && '' === $name ) {
            continue;
        }

        $normalized[] = [
            'cognome' => $surname,
            'nome'    => $name,
        ];
    }

    return $normalized;
}

function jsbach_it_bibliografia_people_search_string( array $people ) {
    $keys = array_map( 'jsbach_it_bibliografia_person_key', $people );
    $keys = array_filter( array_unique( $keys ) );

    if ( empty( $keys ) ) {
        return '';
    }

    return '|' . implode( '|', $keys ) . '|';
}

function jsbach_it_bibliografia_person_key( array $person ) {
    $surname = isset( $person['cognome'] ) ? trim( (string) $person['cognome'] ) : '';
    $name    = isset( $person['nome'] ) ? trim( (string) $person['nome'] ) : '';

    return $surname . ';;;' . $name;
}

function jsbach_it_bibliografia_count_rows() {
    global $wpdb;

    return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . jsbach_it_bibliografia_table_name() );
}

function jsbach_it_bibliografia_record_error( $message ) {
    $message = trim( (string) $message );

    if ( get_option( 'jsbach_it_bibliografia_last_error' ) !== $message ) {
        error_log( '[JSBach.it Bibliografia] ' . $message );
    }

    update_option( 'jsbach_it_bibliografia_last_error', $message );
}

function jsbach_it_bibliografia_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $message = get_option( 'jsbach_it_bibliografia_last_error' );
    if ( ! $message ) {
        return;
    }

    printf(
        '<div class="notice notice-error"><p>%s</p></div>',
        esc_html( $message )
    );
}

function jsbach_it_bibliografia_render_page() {
    jsbach_it_bibliografia_bootstrap();

    wp_enqueue_script(
        'jsbach-it-bibliografia',
        JSBACH_IT_PLUGIN_URL . 'assets/bibliografia.js',
        [],
        filemtime( JSBACH_IT_PLUGIN_DIR . 'assets/bibliografia.js' ),
        true
    );

    $options = jsbach_it_bibliografia_filter_options();
    $state   = jsbach_it_bibliografia_filter_state( $options );
    $query   = jsbach_it_bibliografia_query_items( $state );

    ?>
    <main class="wp-site-blocks page-bibliografia">
        <h1 class="wp-block-post-title bibliografia-page-title"><?php echo esc_html( get_the_title() ); ?></h1>

        <p class="bibliografia-intro">
            Per segnalare pubblicazioni mancanti vi preghiamo di scrivere a
            <a href="mailto:ricerca@jsbach.it">ricerca@jsbach.it</a> . Grazie!
        </p>

        <form class="bibliografia-form" method="get" action="<?php echo esc_url( get_permalink() ); ?>">
            <input type="hidden" name="bibliografia_search" value="1">

            <div class="bibliografia-fields">
                <div class="bibliografia-field bibliografia-field--title">
                    <label class="bibliografia-label" for="bibliografia_titolo"><span role="heading" aria-level="3">Titolo</span></label>
                    <input
                        class="bibliografia-control"
                        type="search"
                        id="bibliografia_titolo"
                        name="bibliografia_titolo"
                        value="<?php echo esc_attr( $state['titolo'] ); ?>"
                        placeholder="Inserisci titolo (opzionale)"
                    >
                </div>

                <?php
                jsbach_it_bibliografia_render_select( 'bibliografia_autore', 'Autore', $options['autori'], $state['autore'] );
                jsbach_it_bibliografia_render_select( 'bibliografia_curatore', 'Curatore', $options['curatori'], $state['curatore'] );
                jsbach_it_bibliografia_render_select( 'bibliografia_editore', 'Editore', $options['editori'], $state['editore'] );
                ?>

                <fieldset class="bibliografia-field bibliografia-field--years">
                    <legend class="bibliografia-label"><span role="heading" aria-level="3">Anno di pubblicazione</span></legend>
                    <div class="bibliografia-years">
                        <label for="bibliografia_anno_da">dal:</label>
                        <?php jsbach_it_bibliografia_render_year_select( 'bibliografia_anno_da', $options['years'], $state['anno_da'] ); ?>
                        <label for="bibliografia_anno_a">al:</label>
                        <?php jsbach_it_bibliografia_render_year_select( 'bibliografia_anno_a', $options['years'], $state['anno_a'] ); ?>
                    </div>
                </fieldset>

                <?php jsbach_it_bibliografia_render_select( 'bibliografia_tipo', 'Tipo di risorsa', $options['tipi'], $state['tipo'] ); ?>
            </div>

            <div class="bibliografia-actions">
                <button class="bibliografia-submit" type="submit">Cerca</button>
            </div>

            <div class="bibliografia-summary-sort">
                <h2 class="bibliografia-result-count"><?php echo esc_html( jsbach_it_bibliografia_result_count_label( $query['total'] ) ); ?></h2>
                <div class="bibliografia-sort">
                    <label class="bibliografia-sort-label" for="bibliografia_sort"><span role="heading" aria-level="3">Ordina per:</span></label>
                    <?php jsbach_it_bibliografia_render_plain_select( 'bibliografia_sort', $options['sorts'], $state['sort'], true ); ?>
                    <?php jsbach_it_bibliografia_render_plain_select( 'bibliografia_direction', $options['directions'], $state['direction'], true ); ?>
                </div>
            </div>
        </form>

        <?php jsbach_it_bibliografia_render_results( $query, $state ); ?>
    </main>
    <?php
}

function jsbach_it_bibliografia_filter_options() {
    return [
        'autori'     => jsbach_it_bibliografia_people_options( 'lista_autori' ),
        'curatori'   => jsbach_it_bibliografia_people_options( 'lista_curatori' ),
        'editori'    => jsbach_it_bibliografia_distinct_options( 'editore' ),
        'tipi'       => jsbach_it_bibliografia_distinct_options( 'tipo' ),
        'years'      => jsbach_it_bibliografia_year_bounds(),
        'sorts'      => [
            'created_date' => 'Data inserimento',
            'titolo'       => 'Titolo',
            'anno'         => 'Anno',
            'editore'      => 'Editore',
            'tipo'         => 'Tipo',
        ],
        'directions' => [
            'ascending'  => 'Crescente',
            'descending' => 'Decrescente',
        ],
    ];
}

function jsbach_it_bibliografia_filter_state( array $options ) {
    $years = $options['years'];

    $state = [
        'submitted' => isset( $_GET['bibliografia_search'] ),
        'titolo'    => jsbach_it_bibliografia_request_text( 'bibliografia_titolo' ),
        'autore'    => jsbach_it_bibliografia_request_text( 'bibliografia_autore' ),
        'curatore'  => jsbach_it_bibliografia_request_text( 'bibliografia_curatore' ),
        'editore'   => jsbach_it_bibliografia_request_text( 'bibliografia_editore' ),
        'tipo'      => jsbach_it_bibliografia_request_text( 'bibliografia_tipo' ),
        'anno_da'   => jsbach_it_bibliografia_request_int( 'bibliografia_anno_da', $years['min'] ),
        'anno_a'    => jsbach_it_bibliografia_request_int( 'bibliografia_anno_a', $years['max'] ),
        'sort'      => jsbach_it_bibliografia_request_text( 'bibliografia_sort', 'created_date' ),
        'direction' => jsbach_it_bibliografia_request_text( 'bibliografia_direction', 'descending' ),
        'page'      => max( 1, jsbach_it_bibliografia_request_int( 'bibliografia_paged', 1 ) ),
    ];

    if ( ! isset( $options['sorts'][ $state['sort'] ] ) ) {
        $state['sort'] = 'created_date';
    }

    if ( ! isset( $options['directions'][ $state['direction'] ] ) ) {
        $state['direction'] = 'descending';
    }

    $state['anno_da'] = max( $years['min'], min( $state['anno_da'], $years['max'] ) );
    $state['anno_a']  = max( $years['min'], min( $state['anno_a'], $years['max'] ) );

    if ( $state['anno_da'] > $state['anno_a'] ) {
        $state['anno_a'] = $state['anno_da'];
    }

    return $state;
}

function jsbach_it_bibliografia_request_text( $key, $default = '' ) {
    if ( ! isset( $_GET[ $key ] ) ) {
        return $default;
    }

    return sanitize_text_field( wp_unslash( $_GET[ $key ] ) );
}

function jsbach_it_bibliografia_request_int( $key, $default ) {
    if ( ! isset( $_GET[ $key ] ) ) {
        return (int) $default;
    }

    return (int) $_GET[ $key ];
}

function jsbach_it_bibliografia_people_options( $column ) {
    global $wpdb;

    if ( ! in_array( $column, [ 'lista_autori', 'lista_curatori' ], true ) ) {
        return [];
    }

    $rows    = $wpdb->get_col( 'SELECT ' . $column . ' FROM ' . jsbach_it_bibliografia_table_name() . ' WHERE ' . $column . ' IS NOT NULL AND ' . $column . " <> ''" );
    $options = [];

    foreach ( $rows as $json ) {
        $people = json_decode( $json, true );
        if ( ! is_array( $people ) ) {
            continue;
        }

        foreach ( $people as $person ) {
            if ( ! is_array( $person ) ) {
                continue;
            }

            $key = jsbach_it_bibliografia_person_key( $person );
            if ( '' === str_replace( ';;;', '', $key ) ) {
                continue;
            }

            $options[ $key ] = jsbach_it_bibliografia_person_dropdown_label( $person );
        }
    }

    natcasesort( $options );

    return [ '' => 'Tutti' ] + $options;
}

function jsbach_it_bibliografia_distinct_options( $column ) {
    global $wpdb;

    if ( ! in_array( $column, [ 'editore', 'tipo' ], true ) ) {
        return [];
    }

    $rows    = $wpdb->get_col( 'SELECT DISTINCT ' . $column . ' FROM ' . jsbach_it_bibliografia_table_name() . ' WHERE ' . $column . ' IS NOT NULL AND ' . $column . " <> '' ORDER BY " . $column . ' ASC' );
    $options = [ '' => 'Tutti' ];

    foreach ( $rows as $row ) {
        $options[ $row ] = $row;
    }

    return $options;
}

function jsbach_it_bibliografia_year_bounds() {
    global $wpdb;

    $bounds = $wpdb->get_row( 'SELECT MIN(anno) AS min_year, MAX(anno) AS max_year FROM ' . jsbach_it_bibliografia_table_name() . ' WHERE anno IS NOT NULL AND anno > 0' );
    $min    = isset( $bounds->min_year ) ? (int) $bounds->min_year : 1900;
    $max    = isset( $bounds->max_year ) ? (int) $bounds->max_year : (int) gmdate( 'Y' );

    if ( $min <= 0 || $max < $min ) {
        $min = 1900;
        $max = (int) gmdate( 'Y' );
    }

    return [
        'min' => $min,
        'max' => $max,
    ];
}

function jsbach_it_bibliografia_query_items( array $state ) {
    global $wpdb;

    $table          = jsbach_it_bibliografia_table_name();
    $where          = jsbach_it_bibliografia_where_clause( $state );
    $count_sql      = 'SELECT COUNT(*) FROM ' . $table . ' ' . $where['sql'];
    $prepared_count = $where['params'] ? $wpdb->prepare( $count_sql, $where['params'] ) : $count_sql;
    $total          = (int) $wpdb->get_var( $prepared_count );
    $total_pages    = max( 1, (int) ceil( $total / JSBACH_IT_BIBLIOGRAFIA_ITEMS_PER_PAGE ) );
    $page           = min( $state['page'], $total_pages );
    $offset         = ( $page - 1 ) * JSBACH_IT_BIBLIOGRAFIA_ITEMS_PER_PAGE;

    $sorts = [
        'created_date' => 'created_date',
        'titolo'       => 'titolo',
        'anno'         => 'anno IS NULL, anno',
        'editore'      => 'editore',
        'tipo'         => 'tipo',
    ];

    $sort      = isset( $sorts[ $state['sort'] ] ) ? $sorts[ $state['sort'] ] : $sorts['created_date'];
    $direction = 'descending' === $state['direction'] ? 'DESC' : 'ASC';
    $params    = array_merge( $where['params'], [ JSBACH_IT_BIBLIOGRAFIA_ITEMS_PER_PAGE, $offset ] );
    $sql       = 'SELECT * FROM ' . $table . ' ' . $where['sql'] . ' ORDER BY ' . $sort . ' ' . $direction . ', id ASC LIMIT %d OFFSET %d';
    $items     = $wpdb->get_results( $wpdb->prepare( $sql, $params ) );

    return [
        'items'       => $items,
        'total'       => $total,
        'page'        => $page,
        'total_pages' => $total_pages,
    ];
}

function jsbach_it_bibliografia_where_clause( array $state ) {
    global $wpdb;

    $where  = [];
    $params = [];

    if ( $state['submitted'] ) {
        if ( '' !== $state['titolo'] ) {
            $where[]  = 'titolo LIKE %s';
            $params[] = '%' . $wpdb->esc_like( $state['titolo'] ) . '%';
        }

        if ( '' !== $state['autore'] ) {
            $where[]  = 'autori_search LIKE %s';
            $params[] = '%' . $wpdb->esc_like( '|' . $state['autore'] . '|' ) . '%';
        }

        if ( '' !== $state['curatore'] ) {
            $where[]  = 'curatori_search LIKE %s';
            $params[] = '%' . $wpdb->esc_like( '|' . $state['curatore'] . '|' ) . '%';
        }

        if ( '' !== $state['editore'] ) {
            $where[]  = 'editore = %s';
            $params[] = $state['editore'];
        }

        if ( '' !== $state['tipo'] ) {
            $where[]  = 'tipo = %s';
            $params[] = $state['tipo'];
        }

        $where[]  = 'anno >= %d';
        $params[] = $state['anno_da'];
        $where[]  = 'anno <= %d';
        $params[] = $state['anno_a'];
    }

    return [
        'sql'    => $where ? 'WHERE ' . implode( ' AND ', $where ) : '',
        'params' => $params,
    ];
}

function jsbach_it_bibliografia_render_select( $name, $label, array $options, $selected ) {
    ?>
    <div class="bibliografia-field">
        <label class="bibliografia-label" for="<?php echo esc_attr( $name ); ?>"><span role="heading" aria-level="3"><?php echo esc_html( $label ); ?></span></label>
        <?php jsbach_it_bibliografia_render_plain_select( $name, $options, $selected ); ?>
    </div>
    <?php
}

function jsbach_it_bibliografia_render_plain_select( $name, array $options, $selected, $autosubmit = false ) {
    ?>
    <select
        class="bibliografia-control"
        id="<?php echo esc_attr( $name ); ?>"
        name="<?php echo esc_attr( $name ); ?>"
        <?php echo $autosubmit ? 'data-bibliografia-autosubmit="true"' : ''; ?>
    >
        <?php foreach ( $options as $value => $label ) : ?>
            <option value="<?php echo esc_attr( $value ); ?>" <?php selected( (string) $selected, (string) $value ); ?>>
                <?php echo esc_html( $label ); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

function jsbach_it_bibliografia_render_year_select( $name, array $years, $selected ) {
    $options = [];

    for ( $year = $years['min']; $year <= $years['max']; $year++ ) {
        $options[ (string) $year ] = (string) $year;
    }

    jsbach_it_bibliografia_render_plain_select( $name, $options, (string) $selected );
}

function jsbach_it_bibliografia_result_count_label( $count ) {
    return 1 === (int) $count ? '1 risultato trovato.' : (int) $count . ' risultati trovati.';
}

function jsbach_it_bibliografia_render_results( array $query, array $state ) {
    if ( empty( $query['items'] ) ) {
        echo '<p class="bibliografia-empty">Nessun risultato trovato.</p>';
        return;
    }

    echo '<div class="bibliografia-results">';

    foreach ( $query['items'] as $item ) {
        jsbach_it_bibliografia_render_item( $item );
    }

    echo '</div>';

    jsbach_it_bibliografia_render_pagination( $query, $state );
}

function jsbach_it_bibliografia_render_item( $item ) {
    $authors    = jsbach_it_bibliografia_people_string( jsbach_it_bibliografia_decode_people_for_render( $item->lista_autori ) );
    $curators   = jsbach_it_bibliografia_people_string( jsbach_it_bibliografia_decode_people_for_render( $item->lista_curatori ) );
    $volume     = jsbach_it_bibliografia_volume_string( $item );
    $publisher  = jsbach_it_bibliografia_publisher_string( $item );
    $translators = isset( $item->traduttori ) ? trim( (string) $item->traduttori ) : '';

    ?>
    <article class="bibliografia-item">
        <?php if ( ! empty( $item->titolo ) ) : ?>
            <h2 class="bibliografia-item__title"><?php echo esc_html( $item->titolo ); ?></h2>
        <?php endif; ?>

        <?php if ( $authors ) : ?>
            <p class="bibliografia-item__line bibliografia-item__authors"><?php echo esc_html( $authors ); ?></p>
        <?php endif; ?>

        <?php if ( $volume ) : ?>
            <p class="bibliografia-item__line bibliografia-item__volume"><?php echo esc_html( $volume ); ?></p>
        <?php endif; ?>

        <?php if ( $curators ) : ?>
            <p class="bibliografia-item__line bibliografia-item__curators"><?php echo esc_html( 'a cura di ' . $curators ); ?></p>
        <?php endif; ?>

        <?php if ( $translators ) : ?>
            <p class="bibliografia-item__line bibliografia-item__translators"><?php echo esc_html( 'traduttori: ' . $translators ); ?></p>
        <?php endif; ?>

        <?php if ( $publisher ) : ?>
            <p class="bibliografia-item__line bibliografia-item__publisher"><?php echo esc_html( $publisher ); ?></p>
        <?php endif; ?>
    </article>
    <?php
}

function jsbach_it_bibliografia_decode_people_for_render( $json ) {
    $people = json_decode( (string) $json, true );

    return is_array( $people ) ? $people : [];
}

function jsbach_it_bibliografia_people_string( array $people ) {
    if ( empty( $people ) ) {
        return '';
    }

    usort(
        $people,
        function ( $first, $second ) {
            return strnatcasecmp( (string) $first['cognome'], (string) $second['cognome'] );
        }
    );

    $labels = array_map( 'jsbach_it_bibliografia_person_label', $people );
    $labels = array_filter( $labels );

    return implode( ', ', $labels );
}

function jsbach_it_bibliografia_person_label( array $person ) {
    $surname = isset( $person['cognome'] ) ? trim( (string) $person['cognome'] ) : '';
    $name    = isset( $person['nome'] ) ? trim( (string) $person['nome'] ) : '';

    return trim( $name . ' ' . $surname );
}

function jsbach_it_bibliografia_person_dropdown_label( array $person ) {
    $surname = isset( $person['cognome'] ) ? trim( (string) $person['cognome'] ) : '';
    $name    = isset( $person['nome'] ) ? trim( (string) $person['nome'] ) : '';

    return trim( $surname . ' ' . $name );
}

function jsbach_it_bibliografia_volume_string( $item ) {
    $volume = isset( $item->titolo_volume ) ? trim( (string) $item->titolo_volume ) : '';

    if ( '' === $volume ) {
        return '';
    }

    $label = 'in "' . $volume . '"';
    $pages = isset( $item->pagine ) ? trim( (string) $item->pagine ) : '';

    if ( '' !== $pages ) {
        $label .= ' (pp. ' . $pages . ')';
    }

    return $label;
}

function jsbach_it_bibliografia_publisher_string( $item ) {
    $publisher = isset( $item->editore ) ? trim( (string) $item->editore ) : '';
    $place     = isset( $item->luogo ) ? trim( (string) $item->luogo ) : '';
    $year      = isset( $item->anno ) ? trim( (string) $item->anno ) : '';
    $label     = '';

    if ( '' !== $publisher ) {
        $label = $publisher;
        if ( '' !== $place || '' !== $year ) {
            $label .= ', ';
        }
    }

    if ( '' !== $place ) {
        $label .= $place . ' ';
    }

    if ( '' !== $year ) {
        $label .= $year;
    }

    return trim( $label );
}

function jsbach_it_bibliografia_render_pagination( array $query, array $state ) {
    if ( $query['total_pages'] <= 1 ) {
        return;
    }

    $base_args = [
        'bibliografia_paged'     => '%#%',
        'bibliografia_sort'      => $state['sort'],
        'bibliografia_direction' => $state['direction'],
    ];

    if ( $state['submitted'] ) {
        $base_args = array_merge(
            $base_args,
            [
                'bibliografia_search'   => '1',
                'bibliografia_titolo'   => $state['titolo'],
                'bibliografia_autore'   => $state['autore'],
                'bibliografia_curatore' => $state['curatore'],
                'bibliografia_editore'  => $state['editore'],
                'bibliografia_tipo'     => $state['tipo'],
                'bibliografia_anno_da'  => $state['anno_da'],
                'bibliografia_anno_a'   => $state['anno_a'],
            ]
        );
    }

    $links = paginate_links(
        [
            'base'      => esc_url_raw( add_query_arg( $base_args, get_permalink() ) ),
            'format'    => '',
            'current'   => $query['page'],
            'total'     => $query['total_pages'],
            'prev_text' => 'Precedente',
            'next_text' => 'Successiva',
            'type'      => 'list',
        ]
    );

    if ( $links ) {
        echo '<nav class="bibliografia-pagination" aria-label="Paginazione bibliografia">' . wp_kses_post( $links ) . '</nav>';
    }
}
