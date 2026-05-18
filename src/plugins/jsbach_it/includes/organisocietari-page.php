<?php
/**
 * Organi societari page registration helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'jsbach_it_organisocietari_page_bootstrap', 20 );
add_action( 'admin_notices', 'jsbach_it_organisocietari_page_admin_notice' );

function jsbach_it_organisocietari_page_activate() {
    jsbach_it_organisocietari_page_bootstrap();
}

function jsbach_it_organisocietari_page_bootstrap() {
    static $bootstrapped = false;

    if ( $bootstrapped ) {
        return;
    }

    $bootstrapped = true;

    delete_option( 'jsbach_it_organisocietari_page_last_error' );

    $result = jsbach_it_organisocietari_page_ensure_page();

    if ( is_wp_error( $result ) ) {
        jsbach_it_organisocietari_page_record_error( $result->get_error_message() );
    }
}

function jsbach_it_organisocietari_page_ensure_page() {
    $page = get_page_by_path( 'organisocietari' );

    if ( ! $page ) {
        $page_id = wp_insert_post(
            [
                'post_title'   => 'Organi societari',
                'post_name'    => 'organisocietari',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ],
            true
        );

        if ( is_wp_error( $page_id ) ) {
            return new WP_Error(
                'jsbach_it_organisocietari_page_create_failed',
                sprintf(
                    'Could not create the "%1$s" page: %2$s',
                    'organisocietari',
                    $page_id->get_error_message()
                )
            );
        }
    } else {
        $page_id = (int) $page->ID;
    }

    update_post_meta( $page_id, '_wp_page_template', 'page-organisocietari.php' );

    return $page_id;
}

function jsbach_it_organisocietari_page_record_error( $message ) {
    update_option( 'jsbach_it_organisocietari_page_last_error', (string) $message );
    error_log( 'JSBach.it Organi societari page: ' . $message );
}

function jsbach_it_organisocietari_page_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $message = get_option( 'jsbach_it_organisocietari_page_last_error' );

    if ( ! $message ) {
        return;
    }
    ?>
    <div class="notice notice-error">
        <p><?php echo esc_html( $message ); ?></p>
    </div>
    <?php
}
