<?php
/*
Template Name: JP24 Mostra Musicologa
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-jp24-mostra-musicologa.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-jp24-mostra-subpage page-bach300-jp24-mostra-musicologa">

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

            <section class="bach300-jp24-mostra-musicologa__section" aria-labelledby="bach300-jp24-mostra-musicologa-lead-title">
                <h3 id="bach300-jp24-mostra-musicologa-lead-title" class="bach300-jp24-mostra-musicologa__lead">
                    <?php echo esc_html( $data['lead_title'] ); ?>
                </h3>

                <div class="bach300-jp24-mostra-subpage__body">
                    <?php foreach ( $data['content'] as $block ) : ?>
                        <?php if ( 'figure' === $block['type'] ) : ?>
                            <?php
                            $figure_class = 'bach300-jp24-mostra-musicologa__figure';

                            if ( ! empty( $block['size'] ) ) {
                                $figure_class .= ' bach300-jp24-mostra-musicologa__figure--' . sanitize_html_class( $block['size'] );
                            }
                            ?>
                            <figure class="<?php echo esc_attr( $figure_class ); ?>">
                                <img
                                    src="<?php echo esc_url( $block['image']['src'] ); ?>"
                                    alt="<?php echo esc_attr( $block['image']['alt'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <figcaption class="bach300-jp24-mostra-musicologa__caption">
                                    <?php echo esc_html( $block['caption'] ); ?>
                                </figcaption>
                            </figure>
                        <?php else : ?>
                            <p class="bach300-jp24-mostra-subpage__paragraph"><?php echo wp_kses_post( $block['html'] ); ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        </article>
    </div>

</main>

<?php get_footer(); ?>
