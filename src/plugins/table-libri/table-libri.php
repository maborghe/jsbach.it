<?php
/**
 * Plugin Name: Table Libri
 * Version: 1.0
 * Author: Matteo Borghesi
 */

register_activation_hook(__FILE__, 'create_table_libri');

function create_table_libri() {
  global $wpdb;
  $table_name = $wpdb->prefix . 'libri';
  $charset_collate = $wpdb->get_charset_collate();

  $sql = "CREATE TABLE $table_name (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    titolo VARCHAR(255),
    listaAutori VARCHAR(1024),
    listaCuratori VARCHAR(1024),
    titoloVolume VARCHAR(255),
    editore VARCHAR(255),
    pagine VARCHAR(255),
    anno INT,
    tipo VARCHAR(100),
    note VARCHAR(1024),
    numeroRivista VARCHAR(255),
    luogo VARCHAR(64),
    traduttori VARCHAR(255),
    collana VARCHAR(255),
    PRIMARY KEY (id)
  ) $charset_collate;";

  require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
  dbDelta($sql);




  // Check if page already exists
  $existing = get_page_by_path('bibliografia');

  if (!$existing) {
      $page_id = wp_insert_post([
          'post_title'   => 'Bibliografia',
          'post_name'    => 'bibliografia',
          'post_status'  => 'publish',
          'post_type'    => 'page',
          'post_content' => '
          <!-- wp:paragraph -->
                    <p class="wp-block-paragraph">Per segnalare pubblicazioni mancanti vi preghiamo di scrivere a ricerca@jsbach.it . Grazie!</p>
          <!-- /wp:paragraph -->

<!-- wp:shortcode -->
[libri_table]
<!-- /wp:shortcode -->
'
      ]);

      // Save page ID for later use
      update_option('bibliografia_page_id', $page_id);
  }

}

add_action('rest_api_init', function() {
  register_rest_route('libri/v1', '/items', [
    'methods' => 'GET',
    'callback' => 'libri_get_items'
  ]);
});

function libri_get_items() {
  global $wpdb;
  $table = $wpdb->prefix . 'libri';
  return $wpdb->get_results("SELECT * FROM $table");
}

add_shortcode('libri_table', 'myplugin_render_libri_table');

function myplugin_render_libri_table() {
    global $wpdb;

    $table = $wpdb->prefix . 'libri';

    $rows = $wpdb->get_results(
        "SELECT titolo, anno FROM $table ORDER BY anno DESC"
    );

      if (!$rows) {
        return '<p class="wp-block-paragraph has-medium-font-size">No books found.</p>';
    }

    ob_start();

    echo '<div class="libri-citations">';

    foreach ($rows as $row) {

        ?>
        <p class="wp-block-paragraph">
            <strong><em><?php echo esc_html($row->titolo); ?></em></strong><br>
            <span class="libri-year"><?php echo esc_html($row->anno); ?></span>
        </p>
        <?php

    }
    echo '</div>';

    return ob_get_clean();
}
