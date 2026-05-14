<?php
/*
Template Name: JP24 Mostra Introduzione
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-jp24-mostra-introduzione.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-jp24-mostra-subpage page-bach300-jp24-mostra-introduzione">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-jp24-mostra-subpage-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="bach300-child-content">
        <article class="bach300-jp24-mostra-subpage__content">
            <a class="bach300-jp24-mostra-subpage__back" href="<?php echo esc_url( $data['back_link']['url'] ); ?>">
                <?php echo esc_html( $data['back_link']['label'] ); ?>
            </a>

            <h2 class="bach300-jp24-mostra-subpage__title"><?php echo esc_html( $data['title'] ); ?></h2>

            <div class="bach300-jp24-mostra-subpage__body">
                <?php foreach ( $data['paragraphs'] as $paragraph ) : ?>
                    <p class="bach300-jp24-mostra-subpage__paragraph"><?php echo wp_kses_post( $paragraph ); ?></p>
                <?php endforeach; ?>
            </div>

            <section class="bach300-jp24-mostra-introduzione__credits" aria-labelledby="bach300-jp24-mostra-introduzione-credits-title">
                <h3 id="bach300-jp24-mostra-introduzione-credits-title" class="bach300-jp24-mostra-introduzione__credits-title">
                    <?php echo esc_html( $data['credits_title'] ); ?>
                </h3>

                <div class="bach300-jp24-mostra-introduzione__credits-list">
                    <?php foreach ( $data['credits'] as $credit ) : ?>
                        <p class="bach300-jp24-mostra-introduzione__credit"><?php echo esc_html( $credit ); ?></p>
                    <?php endforeach; ?>
                </div>
            </section>

            <p class="bach300-jp24-mostra-subpage__closing-note"><?php echo wp_kses_post( $data['closing_note'] ); ?></p>
        </article>
    </div>

</main>

<?php get_footer(); ?>
