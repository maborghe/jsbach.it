<?php
/**
 * Plugin Name: JSBach.it
 * Author: Matteo Borghesi
 */

define( 'JSBACH_IT_PLUGIN_FILE', __FILE__ );
define( 'JSBACH_IT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'JSBACH_IT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once JSBACH_IT_PLUGIN_DIR . 'includes/collection-pages.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/bibliografia.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/concerti.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/bach300-pages.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/organisocietari-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/associarsi-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/regolamenti-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/patrocini-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/collaborazioni-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/contatti-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/risorse-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/ies23-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/parole.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/home-page.php';
require_once JSBACH_IT_PLUGIN_DIR . 'includes/newsletter.php';

add_action( 'init', function () {
    register_block_type( __DIR__ . '/build/titled-paragraph' );
    register_block_type( __DIR__ . '/build/caffe-episode' );
    register_block_type( __DIR__ . '/build/side-heading' );
    register_block_type( __DIR__ . '/build/site-nav' );
});

register_activation_hook( __FILE__, 'jsbach_it_activate' );

function jsbach_it_activate() {
    jsbach_it_bibliografia_activate();
    jsbach_it_concerti_activate();
    jsbach_it_bach300_pages_activate();
    jsbach_it_organisocietari_page_activate();
    jsbach_it_associarsi_page_activate();
    jsbach_it_regolamenti_page_activate();
    jsbach_it_patrocini_page_activate();
    jsbach_it_collaborazioni_page_activate();
    jsbach_it_contatti_page_activate();
    jsbach_it_risorse_page_activate();
    jsbach_it_ies23_page_activate();
    jsbach_it_parole_activate();
    jsbach_it_home_page_activate();
    jsbach_it_newsletter_activate();
}


add_action( 'enqueue_block_editor_assets', function () {
    error_log( 'Editor assets enqueued' );
});
