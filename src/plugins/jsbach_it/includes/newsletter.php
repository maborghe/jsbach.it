<?php
/**
 * Newsletter signup: SQL table, REST endpoint, and form rendering.
 *
 * Subscribers are stored in `{prefix}jsbach_newsletter` (read it directly from SQL).
 * No double opt-in, no unsubscribe link and no admin page yet (planned for later).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const JSBACH_IT_NEWSLETTER_DB_VERSION = '2026-11-22-1';

add_action( 'init', 'jsbach_it_newsletter_bootstrap', 20 );
add_action( 'rest_api_init', 'jsbach_it_newsletter_register_route' );

function jsbach_it_newsletter_activate() {
    jsbach_it_newsletter_install_schema();
}

function jsbach_it_newsletter_bootstrap() {
    if ( get_option( 'jsbach_it_newsletter_db_version' ) !== JSBACH_IT_NEWSLETTER_DB_VERSION ) {
        jsbach_it_newsletter_install_schema();
    }
}

function jsbach_it_newsletter_table_name() {
    global $wpdb;

    return $wpdb->prefix . 'jsbach_newsletter';
}

function jsbach_it_newsletter_install_schema() {
    global $wpdb;

    $table           = jsbach_it_newsletter_table_name();
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        email varchar(191) NOT NULL,
        subscribed_at datetime NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );

    update_option( 'jsbach_it_newsletter_db_version', JSBACH_IT_NEWSLETTER_DB_VERSION );
}

function jsbach_it_newsletter_register_route() {
    register_rest_route( 'jsbach/v1', '/newsletter', [
        'methods'             => 'POST',
        'callback'            => 'jsbach_it_newsletter_handle_signup',
        'permission_callback' => '__return_true',
    ] );
}

function jsbach_it_newsletter_handle_signup( WP_REST_Request $request ) {
    // Honeypot: real users never fill this. Pretend success so bots learn nothing.
    if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
        return new WP_REST_Response( [ 'ok' => true ], 200 );
    }

    // Rate limit: max 5 attempts per IP per hour.
    $ip_key = 'jsbach_nl_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
    $count  = (int) get_transient( $ip_key );
    if ( $count >= 5 ) {
        return new WP_REST_Response(
            [ 'ok' => false, 'message' => 'Troppi tentativi. Riprova più tardi.' ],
            429
        );
    }
    set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

    $email = sanitize_email( (string) $request->get_param( 'email' ) );
    if ( ! is_email( $email ) || strlen( $email ) > 191 ) {
        return new WP_REST_Response(
            [ 'ok' => false, 'message' => 'Inserisci un indirizzo email valido.' ],
            400
        );
    }

    global $wpdb;
    $table = jsbach_it_newsletter_table_name();

    // INSERT IGNORE: an already-subscribed address is silently accepted.
    $result = $wpdb->query(
        $wpdb->prepare(
            "INSERT IGNORE INTO {$table} (email, subscribed_at) VALUES (%s, %s)",
            strtolower( $email ),
            current_time( 'mysql', true )
        )
    );

    if ( false === $result ) {
        return new WP_REST_Response(
            [ 'ok' => false, 'message' => 'Si è verificato un errore. Riprova più tardi.' ],
            500
        );
    }

    return new WP_REST_Response( [ 'ok' => true ], 200 );
}

/**
 * Render the signup form (used by page templates).
 *
 * @param string $class_prefix BEM prefix for the CSS classes, e.g. "home-newsletter".
 */
function jsbach_it_newsletter_render_form( $class_prefix = 'newsletter' ) {
    wp_enqueue_script(
        'jsbach-it-newsletter',
        JSBACH_IT_PLUGIN_URL . 'assets/newsletter.js',
        [],
        filemtime( JSBACH_IT_PLUGIN_DIR . 'assets/newsletter.js' ),
        true
    );
    wp_localize_script( 'jsbach-it-newsletter', 'jsbachNewsletter', [
        'endpoint' => esc_url_raw( rest_url( 'jsbach/v1/newsletter' ) ),
    ] );

    $p = esc_attr( $class_prefix );
    ?>
    <form class="<?php echo $p; ?>__form" data-jsbach-newsletter novalidate>
        <label class="screen-reader-text" for="<?php echo $p; ?>-email">Indirizzo email</label>
        <input
            class="<?php echo $p; ?>__input"
            id="<?php echo $p; ?>-email"
            type="email"
            name="email"
            placeholder="Email"
            autocomplete="email"
            required
        >
        <input class="<?php echo $p; ?>__hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="<?php echo $p; ?>__cta" type="submit">Iscriviti</button>
        <p class="<?php echo $p; ?>__message" role="status" aria-live="polite"></p>
    </form>
    <?php
}
