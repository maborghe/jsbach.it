<?php
/*
Template Name: Home
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/home.php';
?>

<main class="wp-site-blocks page-home">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <section class="home-campaign" aria-label="Bach300">
        <img
            class="home-campaign__image"
            src="<?php echo esc_url( $data['campaign']['image']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['campaign']['image']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
        <a class="home-campaign__cta" href="<?php echo esc_url( $data['campaign']['cta']['url'] ); ?>">
            <?php echo esc_html( $data['campaign']['cta']['label'] ); ?>
        </a>
    </section>

    <section class="home-band home-band--maroon home-intro" aria-label="Chi siamo">
        <p class="home-intro__title"><?php echo esc_html( $data['intro']['title'] ); ?></p>
        <p class="home-intro__subtitle"><?php echo esc_html( $data['intro']['subtitle'] ); ?></p>
        <p class="home-intro__text"><?php echo esc_html( $data['intro']['text'] ); ?></p>
    </section>

    <?php foreach ( $data['sections'] as $section ) : ?>
        <section class="home-band home-band--<?php echo esc_attr( $section['theme'] ); ?>">
            <?php if ( ! empty( $section['eyebrow'] ) ) : ?>
                <p class="home-band__eyebrow"><?php echo esc_html( $section['eyebrow'] ); ?></p>
            <?php endif; ?>

            <?php foreach ( $section['blocks'] as $block ) : ?>
                <div class="home-band__block">
                    <h2 class="home-band__heading"><?php echo esc_html( $block['heading'] ); ?></h2>
                    <?php foreach ( $block['body'] as $paragraph ) : ?>
                        <p class="home-band__text"><?php echo wp_kses_post( $paragraph ); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <?php if ( ! empty( $section['links'] ) ) : ?>
                <div class="home-band__links">
                    <?php foreach ( $section['links'] as $link ) : ?>
                        <a class="home-band__link" href="<?php echo esc_url( $link['url'] ); ?>">
                            <?php echo esc_html( $link['label'] ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>

    <section class="home-band home-band--cream home-newsletter" aria-label="Newsletter">
        <p class="home-newsletter__heading"><?php echo esc_html( $data['newsletter']['heading'] ); ?></p>
        <p class="home-newsletter__text"><?php echo esc_html( $data['newsletter']['text'] ); ?></p>
        <a class="home-newsletter__cta" href="<?php echo esc_url( $data['newsletter']['cta']['url'] ); ?>">
            <?php echo esc_html( $data['newsletter']['cta']['label'] ); ?>
        </a>
    </section>

</main>

<?php get_footer(); ?>
