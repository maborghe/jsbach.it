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
            'path'        => 'bach300/cbt22',
            'title'       => 'CBT22',
            'template'    => 'page-cbt22.php',
            'parent_path' => 'bach300',
        ],
        [
            'path'        => 'bach300/cbt22/maratona',
            'title'       => 'Maratona CBT22',
            'template'    => 'page-maratona.php',
            'parent_path' => 'bach300/cbt22',
        ],
        [
            'path'        => 'bach300/cbt22/cbt-giovani',
            'title'       => 'CBT Giovani',
            'template'    => 'page-cbt-giovani.php',
            'parent_path' => 'bach300/cbt22',
        ],
        [
            'path'        => 'bach300/cbt22/cbt-giovani/risultati',
            'title'       => 'CBT Giovani – Risultati',
            'template'    => 'page-cbt-giovani-risultati.php',
            'parent_path' => 'bach300/cbt22/cbt-giovani',
        ],
        [
            'path'        => 'bach300/cbt22/convegno',
            'title'       => 'Convegno CBT',
            'template'    => 'page-convegno.php',
            'parent_path' => 'bach300/cbt22',
        ],
        [
            'path'        => 'bach300/cbt22/convegno/call-for-papers',
            'title'       => 'Call for papers',
            'template'    => 'page-call-for-papers.php',
            'parent_path' => 'bach300/cbt22/convegno',
        ],
        [
            'path'        => 'bach300/cbt22/convegno/programma',
            'title'       => 'Programma',
            'template'    => 'page-programma.php',
            'parent_path' => 'bach300/cbt22/convegno',
        ],
        [
            'path'        => 'bach300/cu26-1',
            'title'       => 'CÜ26 – Parte I',
            'template'    => 'page-cu26-1.php',
            'parent_path' => 'bach300',
        ],
        [
            'path'        => 'bach300/cu26-2',
            'title'       => 'CÜ26 – Parte II',
            'template'    => 'page-cu26-2.php',
            'parent_path' => 'bach300',
        ],
        [
            'path'        => 'bach300/cu26-3',
            'title'       => 'CÜ26 – Parte III',
            'template'    => 'page-cu26-3.php',
            'parent_path' => 'bach300',
        ],
        [
            'path'        => 'bach300/cu26-4',
            'title'       => 'CÜ26 – Parte IV',
            'template'    => 'page-cu26-4.php',
            'parent_path' => 'bach300',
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
    return jsbach_it_collection_pages_ensure_page( $page_args );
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
