<?php
/*
Template Name: Libri Page
*/
get_header();
?>

<main class="wp-site-blocks">
  <div class="wp-block-group collection-list">
    <?php
    global $wpdb;
    $table = $wpdb->prefix . 'libri';
    $rows = $wpdb->get_results("SELECT * FROM $table");

    // Fetch pattern
    $pattern = WP_Block_Patterns_Registry::get_instance()->get_registered('jsbach/libri-item');
    $template = $pattern['content'];

    foreach ($rows as $row) {
      // Replace placeholders
      $filled = str_replace(
        ['{{titolo}}', '{{titoloVolume}}', '{{anno}}'],
        [esc_html($row->titolo), esc_html($row->titoloVolume), esc_html($row->anno)],
        $template
      );

      // Render as blocks
      echo do_blocks($filled);
    }
    ?>
  </div>
</main>

<?php get_footer(); ?>