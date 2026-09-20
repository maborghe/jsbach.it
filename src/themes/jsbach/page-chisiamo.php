<?php
/*
Template Name: Chi siamo
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/chisiamo.php';
?>

<main class="wp-site-blocks page-chisiamo">

    <h1 class="wp-block-post-title"><?php echo esc_html( $data['title'] ); ?></h1>

    <p class="chisiamo-intro"><?php echo wp_kses_post( $data['intro'] ); ?></p>

    <?php foreach ( $data['sections'] as $section ) : ?>
        <section class="chi-siamo-wrapper">
            <h2 class="chi-siamo-title"><?php echo esc_html( $section['title'] ); ?></h2>
            <?php foreach ( $section['paragraphs'] as $paragraph ) : ?>
                <p class="chi-siamo-text"><?php echo wp_kses_post( $paragraph ); ?></p>
            <?php endforeach; ?>
        </section>
    <?php endforeach; ?>

</main>

<?php get_footer(); ?>
