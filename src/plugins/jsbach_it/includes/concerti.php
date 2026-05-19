<?php
/**
 * Concerti page data, import, and rendering helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const JSBACH_IT_CONCERTI_DB_VERSION     = '2026-05-19-1';
const JSBACH_IT_CONCERTI_IMPORT_VERSION = '2026-05-19-1';

add_action( 'init', 'jsbach_it_concerti_bootstrap', 20 );
add_action( 'admin_notices', 'jsbach_it_concerti_admin_notice' );

function jsbach_it_concerti_activate() {
    jsbach_it_concerti_install_schema();
    jsbach_it_concerti_ensure_page();
    jsbach_it_concerti_maybe_import();
}

function jsbach_it_concerti_bootstrap() {
    static $bootstrapped = false;

    if ( $bootstrapped ) {
        return;
    }

    $bootstrapped = true;

    if ( get_option( 'jsbach_it_concerti_db_version' ) !== JSBACH_IT_CONCERTI_DB_VERSION ) {
        jsbach_it_concerti_install_schema();
    }

    jsbach_it_concerti_ensure_page();
    jsbach_it_concerti_maybe_import();
}

function jsbach_it_concerti_table_name() {
    global $wpdb;

    return $wpdb->prefix . 'jsbach_concerti';
}

function jsbach_it_concerti_install_schema() {
    global $wpdb;

    $table           = jsbach_it_concerti_table_name();
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        wix_id varchar(64) NOT NULL,
        created_date datetime NULL,
        updated_date datetime NULL,
        owner varchar(191) NULL,
        titolo text NULL,
        festival varchar(255) NULL,
        citta varchar(255) NULL,
        luogo varchar(255) NULL,
        regione varchar(100) NULL,
        regione_raw varchar(100) NULL,
        concert_date datetime NULL,
        interpreti text NULL,
        interpreti_text longtext NULL,
        programma text NULL,
        programma_text longtext NULL,
        link text NULL,
        lista_bwv longtext NULL,
        lista_interpreti longtext NULL,
        luogo_mappa longtext NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY wix_id (wix_id),
        KEY concert_date (concert_date),
        KEY regione (regione),
        KEY titolo (titolo(191)),
        KEY festival (festival),
        KEY citta (citta)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );

    update_option( 'jsbach_it_concerti_db_version', JSBACH_IT_CONCERTI_DB_VERSION );
}

function jsbach_it_concerti_ensure_page() {
    $page = get_page_by_path( 'concerti' );

    if ( ! $page ) {
        $page_id = wp_insert_post(
            [
                'post_title'   => 'Concerti',
                'post_name'    => 'concerti',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ],
            true
        );

        if ( is_wp_error( $page_id ) ) {
            jsbach_it_concerti_record_error( 'Could not create the Concerti page: ' . $page_id->get_error_message() );
            return;
        }
    } else {
        $page_id = (int) $page->ID;
    }

    update_post_meta( $page_id, '_wp_page_template', 'page-concerti.php' );
    update_option( 'jsbach_it_concerti_page_id', $page_id );
}

function jsbach_it_concerti_maybe_import() {
    $csv_path = jsbach_it_concerti_csv_path();

    if ( ! $csv_path ) {
        if ( 0 === jsbach_it_concerti_count_rows() ) {
            jsbach_it_concerti_record_error( 'Concerti.csv not found. Expected it in the plugin data folder, at /var/www/Concerti.csv, in ~/Downloads/Concerti.csv, or one level above the repository root.' );
        }
        return;
    }

    $hash = md5_file( $csv_path );
    if ( ! $hash ) {
        jsbach_it_concerti_record_error( 'Could not hash Concerti.csv at ' . $csv_path . '.' );
        return;
    }

    if (
        get_option( 'jsbach_it_concerti_csv_hash' ) === $hash
        && get_option( 'jsbach_it_concerti_import_version' ) === JSBACH_IT_CONCERTI_IMPORT_VERSION
        && jsbach_it_concerti_count_rows() > 0
    ) {
        return;
    }

    $result = jsbach_it_concerti_import_csv( $csv_path );

    if ( is_wp_error( $result ) ) {
        jsbach_it_concerti_record_error( $result->get_error_message() );
        return;
    }

    update_option( 'jsbach_it_concerti_csv_hash', $hash );
    update_option( 'jsbach_it_concerti_import_version', JSBACH_IT_CONCERTI_IMPORT_VERSION );
    update_option( 'jsbach_it_concerti_imported_rows', (int) $result );
    delete_option( 'jsbach_it_concerti_last_error' );
}

function jsbach_it_concerti_csv_path() {
    $home_downloads_csv = '';
    $home              = getenv( 'HOME' );

    if ( is_string( $home ) && '' !== $home ) {
        $home_downloads_csv = realpath( trailingslashit( $home ) . 'Downloads/Concerti.csv' );
    }

    $host_parent_csv = realpath( JSBACH_IT_PLUGIN_DIR . '../../../../../Concerti.csv' );
    $candidates      = [
        JSBACH_IT_PLUGIN_DIR . 'data/Concerti.csv',
        dirname( untrailingslashit( ABSPATH ) ) . '/Concerti.csv',
    ];

    if ( $home_downloads_csv ) {
        $candidates[] = $home_downloads_csv;
    }

    if ( $host_parent_csv ) {
        $candidates[] = $host_parent_csv;
    }

    $candidates = apply_filters( 'jsbach_it_concerti_csv_paths', $candidates );

    foreach ( $candidates as $candidate ) {
        if ( is_string( $candidate ) && is_readable( $candidate ) ) {
            return $candidate;
        }
    }

    return '';
}

function jsbach_it_concerti_import_csv( $csv_path ) {
    global $wpdb;

    $handle = fopen( $csv_path, 'rb' );
    if ( false === $handle ) {
        return new WP_Error( 'jsbach_concerti_csv_open_failed', 'Could not open Concerti.csv at ' . $csv_path . '.' );
    }

    $headers = fgetcsv( $handle );
    if ( false === $headers ) {
        fclose( $handle );
        return new WP_Error( 'jsbach_concerti_csv_empty', 'Concerti.csv is empty.' );
    }

    $headers = array_map(
        function ( $header ) {
            $header = preg_replace( '/^\xEF\xBB\xBF/', '', (string) $header );

            return trim( $header, "\" \t\n\r\0\x0B" );
        },
        $headers
    );

    $table    = jsbach_it_concerti_table_name();
    $formats  = array_fill( 0, 19, '%s' );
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
            return new WP_Error( 'jsbach_concerti_csv_malformed_row', 'Malformed Concerti.csv row at line ' . $line . '.' );
        }

        $mapped = jsbach_it_concerti_map_csv_row( $row, $line );
        if ( is_wp_error( $mapped ) ) {
            $wpdb->query( 'ROLLBACK' );
            fclose( $handle );
            return $mapped;
        }

        $ok = $wpdb->replace( $table, $mapped, $formats );
        if ( false === $ok ) {
            $wpdb->query( 'ROLLBACK' );
            fclose( $handle );
            return new WP_Error( 'jsbach_concerti_db_replace_failed', 'Database import failed at Concerti.csv line ' . $line . ': ' . $wpdb->last_error );
        }

        $imported++;
    }

    $wpdb->query( 'COMMIT' );
    fclose( $handle );

    return $imported;
}

function jsbach_it_concerti_map_csv_row( array $row, $line ) {
    $wix_id = jsbach_it_concerti_csv_value( $row, 'ID' );

    if ( '' === $wix_id ) {
        return new WP_Error( 'jsbach_concerti_missing_id', 'Missing Wix ID in Concerti.csv line ' . $line . '.' );
    }

    $regione_raw = jsbach_it_concerti_csv_value( $row, 'Regione' );

    return [
        'wix_id'          => $wix_id,
        'created_date'    => jsbach_it_concerti_parse_date( jsbach_it_concerti_csv_value( $row, 'Created Date' ) ),
        'updated_date'    => jsbach_it_concerti_parse_date( jsbach_it_concerti_csv_value( $row, 'Updated Date' ) ),
        'owner'           => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Owner' ) ),
        'titolo'          => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Titolo' ) ),
        'festival'        => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Festival' ) ),
        'citta'           => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Città' ) ),
        'luogo'           => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Luogo' ) ),
        'regione'         => jsbach_it_concerti_normalize_region( $regione_raw ),
        'regione_raw'     => jsbach_it_concerti_nullable_text( $regione_raw ),
        'concert_date'    => jsbach_it_concerti_parse_date( jsbach_it_concerti_csv_value( $row, 'Data' ) ),
        'interpreti'      => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Interpreti' ) ),
        'interpreti_text' => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'InterpretiTesto' ) ),
        'programma'       => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Programma' ) ),
        'programma_text'  => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'ProgrammaTesto' ) ),
        'link'            => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'Link' ) ),
        'lista_bwv'       => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'ListaBwv' ) ),
        'lista_interpreti'=> jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'ListaInterpreti' ) ),
        'luogo_mappa'     => jsbach_it_concerti_nullable_text( jsbach_it_concerti_csv_value( $row, 'LuogoMappa' ) ),
    ];
}

function jsbach_it_concerti_csv_value( array $row, $key ) {
    return isset( $row[ $key ] ) ? trim( (string) $row[ $key ] ) : '';
}

function jsbach_it_concerti_nullable_text( $value ) {
    $value = trim( (string) $value );

    return '' === $value ? null : $value;
}

function jsbach_it_concerti_parse_date( $value ) {
    if ( '' === $value ) {
        return null;
    }

    $timestamp = strtotime( $value );
    if ( ! $timestamp ) {
        return null;
    }

    return gmdate( 'Y-m-d H:i:s', $timestamp );
}

function jsbach_it_concerti_region_labels() {
    return [
        'Abruzzo'               => 'Abruzzo',
        'Basilicata'            => 'Basilicata',
        'Calabria'              => 'Calabria',
        'Campania'              => 'Campania',
        'Emilia Romagna'        => 'Emilia Romagna',
        'Friuli-Venezia Giulia' => 'Friuli-Venezia Giulia',
        'Lazio'                 => 'Lazio',
        'Liguria'               => 'Liguria',
        'Lombardia'             => 'Lombardia',
        'Marche'                => 'Marche',
        'Molise'                => 'Molise',
        'Piemonte'              => 'Piemonte',
        'Puglia'                => 'Puglia',
        'Sardegna'              => 'Sardegna',
        'Sicilia'               => 'Sicilia',
        'Toscana'               => 'Toscana',
        'Trentino-Alto Adige'   => 'Trentino-Alto Adige',
        'Umbria'                => 'Umbria',
        "Val d'Aosta"           => "Val d'Aosta",
        'Veneto'                => 'Veneto',
    ];
}

function jsbach_it_concerti_normalize_region( $value ) {
    $value = trim( (string) $value );

    if ( '' === $value ) {
        return null;
    }

    $aliases = [
        'abruzzo'             => 'Abruzzo',
        'basilicata'          => 'Basilicata',
        'calabria'            => 'Calabria',
        'campania'            => 'Campania',
        'emiliaromagna'       => 'Emilia Romagna',
        'friuliveneziagiulia' => 'Friuli-Venezia Giulia',
        'lazio'               => 'Lazio',
        'liguria'             => 'Liguria',
        'lombardia'           => 'Lombardia',
        'marche'              => 'Marche',
        'molise'              => 'Molise',
        'piemonte'            => 'Piemonte',
        'puglia'              => 'Puglia',
        'sardegna'            => 'Sardegna',
        'sicilia'             => 'Sicilia',
        'toscana'             => 'Toscana',
        'trentinoaltoadige'   => 'Trentino-Alto Adige',
        'umbria'              => 'Umbria',
        'valdaosta'           => "Val d'Aosta",
        'valledaosta'         => "Val d'Aosta",
        'veneto'              => 'Veneto',
    ];

    $normalized = remove_accents( strtolower( $value ) );
    $normalized = preg_replace( '/[^a-z]+/', '', $normalized );

    foreach ( $aliases as $key => $label ) {
        if ( 0 === strpos( $normalized, $key ) ) {
            return $label;
        }
    }

    return $value;
}

function jsbach_it_concerti_count_rows() {
    global $wpdb;

    return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . jsbach_it_concerti_table_name() );
}

function jsbach_it_concerti_record_error( $message ) {
    $message = trim( (string) $message );

    if ( get_option( 'jsbach_it_concerti_last_error' ) !== $message ) {
        error_log( '[JSBach.it Concerti] ' . $message );
    }

    update_option( 'jsbach_it_concerti_last_error', $message );
}

function jsbach_it_concerti_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $message = get_option( 'jsbach_it_concerti_last_error' );
    if ( ! $message ) {
        return;
    }

    printf(
        '<div class="notice notice-error"><p>%s</p></div>',
        esc_html( $message )
    );
}

function jsbach_it_concerti_render_page() {
    jsbach_it_concerti_bootstrap();

    wp_enqueue_script(
        'jsbach-it-concerti',
        JSBACH_IT_PLUGIN_URL . 'assets/concerti.js',
        [],
        filemtime( JSBACH_IT_PLUGIN_DIR . 'assets/concerti.js' ),
        true
    );

    $options = jsbach_it_concerti_filter_options();
    $state   = jsbach_it_concerti_filter_state( $options );
    $query   = jsbach_it_concerti_query_items( $state );

    ?>
    <main class="wp-site-blocks page-concerti">
        <h1 class="concerti-title">Concerti</h1>

        <p class="concerti-intro">
            In questa pagina sono elencati alcuni dei principali appuntamenti musicali dedicati a Bach in Italia.
            Per chi volesse segnalarci dei concerti, vi preghiamo di contattarci all'indirizzo
            <a href="mailto:performance@jsbach.it">performance@jsbach.it</a>.
            L'elenco non ha pretese di completezza e ci scusiamo per eventuali involontarie omissioni.
        </p>

        <form class="concerti-form" method="get" action="<?php echo esc_url( get_permalink() ); ?>">
            <div class="concerti-filter">
                <label class="concerti-filter__label" for="concerti_regione">Seleziona regione:</label>
                <?php jsbach_it_concerti_render_region_select( 'concerti_regione', $options['regioni'], $state['regione'] ); ?>
            </div>

            <noscript>
                <div class="concerti-actions">
                    <button class="concerti-submit" type="submit">Filtra</button>
                </div>
            </noscript>
        </form>

        <h2 class="concerti-result-count"><?php echo esc_html( jsbach_it_concerti_result_count_label( $query['total'] ) ); ?></h2>

        <?php jsbach_it_concerti_render_results( $query['items'] ); ?>
    </main>
    <?php
}

function jsbach_it_concerti_filter_options() {
    return [
        'regioni' => [ '' => 'Tutte' ] + jsbach_it_concerti_region_labels(),
    ];
}

function jsbach_it_concerti_filter_state( array $options ) {
    $regione = jsbach_it_concerti_request_text( 'concerti_regione' );

    if ( ! isset( $options['regioni'][ $regione ] ) ) {
        $regione = '';
    }

    return [
        'regione' => $regione,
    ];
}

function jsbach_it_concerti_request_text( $key, $default = '' ) {
    if ( ! isset( $_GET[ $key ] ) ) {
        return $default;
    }

    return sanitize_text_field( wp_unslash( $_GET[ $key ] ) );
}

function jsbach_it_concerti_query_items( array $state ) {
    global $wpdb;

    $table   = jsbach_it_concerti_table_name();
    $where   = [ 'concert_date IS NOT NULL', 'concert_date >= %s' ];
    $params  = [ jsbach_it_concerti_upcoming_cutoff_utc() ];

    if ( '' !== $state['regione'] ) {
        $where[]  = 'regione = %s';
        $params[] = $state['regione'];
    }

    $sql   = 'SELECT * FROM ' . $table . ' WHERE ' . implode( ' AND ', $where ) . ' ORDER BY concert_date ASC, id ASC';
    $items = $wpdb->get_results( $wpdb->prepare( $sql, $params ) );

    return [
        'items'  => $items,
        'total'  => count( $items ),
    ];
}

function jsbach_it_concerti_upcoming_cutoff_utc() {
    $today_local = new DateTimeImmutable( 'now', jsbach_it_concerti_timezone() );
    $today_local = $today_local->setTime( 0, 0, 0 );

    return $today_local->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );
}

function jsbach_it_concerti_timezone() {
    $timezone_string = wp_timezone_string();

    if ( in_array( $timezone_string, [ '', 'UTC', 'Etc/UTC', '+00:00', '-00:00' ], true ) ) {
        return new DateTimeZone( 'Europe/Rome' );
    }

    return wp_timezone();
}

function jsbach_it_concerti_render_region_select( $name, array $options, $selected ) {
    ?>
    <select
        class="concerti-control"
        id="<?php echo esc_attr( $name ); ?>"
        name="<?php echo esc_attr( $name ); ?>"
        data-concerti-autosubmit="true"
    >
        <?php foreach ( $options as $value => $label ) : ?>
            <option value="<?php echo esc_attr( $value ); ?>" <?php selected( (string) $selected, (string) $value ); ?>>
                <?php echo esc_html( $label ); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

function jsbach_it_concerti_result_count_label( $count ) {
    return 1 === (int) $count ? '1 risultato trovato.' : (int) $count . ' risultati trovati.';
}

function jsbach_it_concerti_render_results( array $items ) {
    if ( empty( $items ) ) {
        echo '<p class="concerti-empty">Nessun risultato trovato.</p>';
        return;
    }

    echo '<div class="concerti-results">';

    foreach ( $items as $item ) {
        jsbach_it_concerti_render_item( $item );
    }

    echo '</div>';
}

function jsbach_it_concerti_render_item( $item ) {
    $date_label       = jsbach_it_concerti_format_date( isset( $item->concert_date ) ? $item->concert_date : '' );
    $location_label   = jsbach_it_concerti_location_string( $item );
    $festival_label   = isset( $item->festival ) ? trim( (string) $item->festival ) : '';
    $title_label      = isset( $item->titolo ) ? trim( (string) $item->titolo ) : '';
    $interpreti_label = isset( $item->interpreti_text ) ? trim( (string) $item->interpreti_text ) : '';
    $programma_label  = isset( $item->programma_text ) ? trim( (string) $item->programma_text ) : '';
    $link             = isset( $item->link ) ? trim( (string) $item->link ) : '';

    ?>
    <article class="concerti-item">
        <?php if ( $date_label ) : ?>
            <p class="concerti-item__date"><?php echo esc_html( $date_label ); ?></p>
        <?php endif; ?>

        <?php if ( $location_label ) : ?>
            <p class="concerti-item__location"><?php echo esc_html( $location_label ); ?></p>
        <?php endif; ?>

        <?php if ( $festival_label ) : ?>
            <p class="concerti-item__festival"><?php echo esc_html( $festival_label ); ?></p>
        <?php endif; ?>

        <?php if ( $title_label ) : ?>
            <h2 class="concerti-item__title"><?php echo esc_html( $title_label ); ?></h2>
        <?php endif; ?>

        <?php if ( $interpreti_label ) : ?>
            <p class="concerti-item__text concerti-item__interpreti"><?php echo esc_html( $interpreti_label ); ?></p>
        <?php endif; ?>

        <?php if ( $programma_label ) : ?>
            <p class="concerti-item__text concerti-item__programma"><?php echo esc_html( $programma_label ); ?></p>
        <?php endif; ?>

        <?php if ( $link ) : ?>
            <p class="concerti-item__link">
                <a href="<?php echo esc_url( $link ); ?>">Scopri di più</a>
            </p>
        <?php endif; ?>
    </article>
    <?php
}

function jsbach_it_concerti_format_date( $date ) {
    if ( '' === trim( (string) $date ) ) {
        return '';
    }

    $timestamp = strtotime( (string) $date . ' UTC' );
    if ( ! $timestamp ) {
        return '';
    }

    $months = [
        1  => 'gennaio',
        2  => 'febbraio',
        3  => 'marzo',
        4  => 'aprile',
        5  => 'maggio',
        6  => 'giugno',
        7  => 'luglio',
        8  => 'agosto',
        9  => 'settembre',
        10 => 'ottobre',
        11 => 'novembre',
        12 => 'dicembre',
    ];

    $timezone = jsbach_it_concerti_timezone();
    $month    = $months[ (int) wp_date( 'n', $timestamp, $timezone ) ];

    return wp_date( 'j', $timestamp, $timezone ) . ' ' . $month . ' ' . wp_date( 'Y', $timestamp, $timezone );
}

function jsbach_it_concerti_location_string( $item ) {
    $citta = isset( $item->citta ) ? trim( (string) $item->citta ) : '';
    $luogo = isset( $item->luogo ) ? trim( (string) $item->luogo ) : '';

    if ( '' === $citta ) {
        return $luogo;
    }

    if ( '' === $luogo ) {
        return $citta;
    }

    return $citta . ', ' . $luogo;
}
