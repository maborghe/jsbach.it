<?php
// Creates the pages that jsbach_it's activation hooks do not create (run with `wp eval-file`).
// Page content lives in the templates/data files; only title, slug, parent and template go to the DB.
$pages = [
    // slug, title, parent slug, template
    [ 'chisiamo',            'Chi siamo',              null,      'page-chisiamo.php' ],
    [ 'attivita',            'Attività',               null,      '' ],
    [ 'organi-societari',    'Organi societari',       null,      '' ],
    [ 'caffe-con-bach',      'Un caffè con JSBach.it', null,      'page-caffe-con-bach.php' ],
    [ 'jsbach-it-consiglia', 'JSBach.it consiglia',    null,      '', 'data/consiglia-content.html' ],
    [ 'cu26',                'CÜ26',                   'bach300', 'page-cu26.php' ],
    [ 'cc25',                'C&amp;C25',              'bach300', 'page-cc25.php' ],
    [ 'am25',                'AM25',                   'bach300', 'page-am25.php' ],
    [ 'introduzione',        'Introduzione',           'bach300/jp24/mostra', 'page-introduzione.php' ],
];

foreach ( $pages as $p ) {
    [ $slug, $title, $parent_path, $template ] = $p;
    $parent_id = 0;
    if ( $parent_path ) {
        $parent = get_page_by_path( $parent_path );
        if ( ! $parent ) { WP_CLI::warning( "Parent $parent_path missing for $slug" ); continue; }
        $parent_id = $parent->ID;
    }
    $path = $parent_path ? "$parent_path/$slug" : $slug;
    if ( get_page_by_path( $path ) ) { continue; }
    $content = '';
    if ( ! empty( $p[4] ) ) {
        $content = file_get_contents( WP_PLUGIN_DIR . '/jsbach_it/' . $p[4] );
    }
    $id = wp_insert_post( [
        'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title,
        'post_name' => $slug, 'post_parent' => $parent_id, 'post_content' => $content,
    ] );
    if ( $template ) { update_post_meta( $id, '_wp_page_template', $template ); }
    WP_CLI::log( "Created page $path" );
}
