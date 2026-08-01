<?php
/**
 * Homepage registration helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'jsbach_it_home_page_bootstrap', 20 );
add_action( 'admin_notices', 'jsbach_it_home_page_admin_notice' );

function jsbach_it_home_page_activate() {
    jsbach_it_home_page_bootstrap();
}

function jsbach_it_home_page_bootstrap() {
    static $bootstrapped = false;

    if ( $bootstrapped ) {
        return;
    }

    $bootstrapped = true;

    delete_option( 'jsbach_it_home_page_last_error' );

    $result = jsbach_it_home_page_ensure_page();

    if ( is_wp_error( $result ) ) {
        jsbach_it_home_page_record_error( $result->get_error_message() );
        return;
    }

    if ( 'page' !== get_option( 'show_on_front' ) ) {
        update_option( 'show_on_front', 'page' );
    }

    if ( (int) get_option( 'page_on_front' ) !== $result ) {
        update_option( 'page_on_front', $result );
    }
}

function jsbach_it_home_page_ensure_page() {
    $page = get_page_by_path( 'home' );

    if ( ! $page ) {
        $page_id = wp_insert_post(
            [
                'post_title'   => 'Home',
                'post_name'    => 'home',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ],
            true
        );

        if ( is_wp_error( $page_id ) ) {
            return new WP_Error(
                'jsbach_it_home_page_create_failed',
                sprintf(
                    'Could not create the "%1$s" page: %2$s',
                    'home',
                    $page_id->get_error_message()
                )
            );
        }
    } else {
        $page_id = (int) $page->ID;
    }

    update_post_meta( $page_id, '_wp_page_template', 'page-home.php' );

    return $page_id;
}

function jsbach_it_home_page_record_error( $message ) {
    update_option( 'jsbach_it_home_page_last_error', (string) $message );
    error_log( 'JSBach.it Home page: ' . $message );
}

function jsbach_it_home_page_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $message = get_option( 'jsbach_it_home_page_last_error' );

    if ( ! $message ) {
        return;
    }
    ?>
    <div class="notice notice-error">
        <p><?php echo esc_html( $message ); ?></p>
    </div>
    <?php
}
