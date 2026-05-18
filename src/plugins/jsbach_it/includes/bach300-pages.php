<?php
/**
 * Bach300 page registration helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'jsbach_it_bach300_pages_bootstrap', 20 );
add_action( 'admin_notices', 'jsbach_it_bach300_pages_admin_notice' );

function jsbach_it_bach300_pages_activate() {
    jsbach_it_bach300_pages_bootstrap();
}

function jsbach_it_bach300_pages_bootstrap() {
    static $bootstrapped = false;

    if ( $bootstrapped ) {
        return;
    }

    $bootstrapped = true;

    $pages = [
        [
            'path'     => 'bach300',
            'title'    => '300 anni di Bach',
            'template' => 'page-bach300.php',
        ],
        [
            'path'        => 'bach300/jp24',
            'title'       => 'JP24',
            'template'    => 'page-jp24.php',
            'parent_path' => 'bach300',
        ],
        [
            'path'        => 'bach300/jp24/mostra',
            'title'       => 'Mostra',
            'template'    => 'page-mostra.php',
            'parent_path' => 'bach300/jp24',
        ],
        [
            'path'        => 'bach300/jp24/mostra/librettista',
            'title'       => 'Librettista',
            'template'    => 'page-librettista.php',
            'parent_path' => 'bach300/jp24/mostra',
        ],
        [
            'path'        => 'bach300/jp24/mostra/liutaio',
            'title'       => 'Liutaio',
            'template'    => 'page-liutaio.php',
            'parent_path' => 'bach300/jp24/mostra',
        ],
        [
            'path'        => 'bach300/jp24/mostra/cantore',
            'title'       => 'Cantore',
            'template'    => 'page-cantore.php',
            'parent_path' => 'bach300/jp24/mostra',
        ],
        [
            'path'        => 'bach300/jp24/mostra/pastore',
            'title'       => 'Pastore',
            'template'    => 'page-pastore.php',
            'parent_path' => 'bach300/jp24/mostra',
        ],
        [
            'path'        => 'bach300/jp24/mostra/allievo',
            'title'       => 'Allievo',
            'template'    => 'page-allievo.php',
            'parent_path' => 'bach300/jp24/mostra',
        ],
        [
            'path'        => 'bach300/jp24/mostra/musicologa',
            'title'       => 'Musicologa',
            'template'    => 'page-musicologa.php',
            'parent_path' => 'bach300/jp24/mostra',
        ],
    ];

    delete_option( 'jsbach_it_bach300_pages_last_error' );

    foreach ( $pages as $page_args ) {
        $result = jsbach_it_bach300_pages_ensure_page( $page_args );

        if ( is_wp_error( $result ) ) {
            jsbach_it_bach300_pages_record_error( $result->get_error_message() );
            return;
        }
    }
}

function jsbach_it_bach300_pages_ensure_page( array $page_args ) {
    $path      = trim( (string) $page_args['path'], '/' );
    $slug      = basename( $path );
    $page      = get_page_by_path( $path );
    $parent_id = 0;

    if ( ! empty( $page_args['parent_path'] ) ) {
        $parent = get_page_by_path( trim( (string) $page_args['parent_path'], '/' ) );

        if ( ! $parent ) {
            return new WP_Error(
                'jsbach_it_bach300_parent_not_found',
                sprintf(
                    'Could not ensure the "%1$s" page because the parent page "%2$s" was not found.',
                    $path,
                    $page_args['parent_path']
                )
            );
        }

        $parent_id = (int) $parent->ID;
    }

    if ( ! $page ) {
        $page_id = wp_insert_post(
            [
                'post_title'   => $page_args['title'],
                'post_name'    => sanitize_title( $slug ),
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_parent'  => $parent_id,
                'post_content' => '',
            ],
            true
        );

        if ( is_wp_error( $page_id ) ) {
            return new WP_Error(
                'jsbach_it_bach300_page_create_failed',
                sprintf(
                    'Could not create the "%1$s" page: %2$s',
                    $path,
                    $page_id->get_error_message()
                )
            );
        }
    } else {
        $page_id = (int) $page->ID;
        $update  = [ 'ID' => $page_id ];

        if ( (int) $page->post_parent !== $parent_id ) {
            $update['post_parent'] = $parent_id;
        }

        if ( count( $update ) > 1 ) {
            $result = wp_update_post( $update, true );

            if ( is_wp_error( $result ) ) {
                return new WP_Error(
                    'jsbach_it_bach300_page_update_failed',
                    sprintf(
                        'Could not update the "%1$s" page: %2$s',
                        $path,
                        $result->get_error_message()
                    )
                );
            }
        }
    }

    update_post_meta( $page_id, '_wp_page_template', $page_args['template'] );

    return $page_id;
}

function jsbach_it_bach300_pages_record_error( $message ) {
    update_option( 'jsbach_it_bach300_pages_last_error', (string) $message );
    error_log( 'JSBach.it Bach300 pages: ' . $message );
}

function jsbach_it_bach300_pages_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $message = get_option( 'jsbach_it_bach300_pages_last_error' );

    if ( ! $message ) {
        return;
    }
    ?>
    <div class="notice notice-error">
        <p><?php echo esc_html( $message ); ?></p>
    </div>
    <?php
}
