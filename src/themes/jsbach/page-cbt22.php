<?php
/*
Template Name: CBT22
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cbt22">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cbt22-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="bach300-child-content">
        <section class="chi-siamo-wrapper bach300-cbt22-intro">
            <div class="chi-siamo-text">
                <?php foreach ( $data['intro'] as $paragraph ) : ?>
                    <p><?php echo wp_kses_post( $paragraph ); ?></p>
                <?php endforeach; ?>

                <?php if ( ! empty( $data['links'] ) ) : ?>
                    <div class="bach300-child-links bach300-cbt22-links">
                        <?php foreach ( $data['links'] as $link ) : ?>
                            <a class="bach300-child-link bach300-cbt22-link bach300-cbt22-link--<?php echo esc_attr( sanitize_html_class( $link['variant'] ) ); ?>" href="<?php echo esc_url( $link['url'] ); ?>">
                                <span class="bach300-child-link__inner">
                                    <span class="bach300-child-link__label"><?php echo wp_kses_post( $link['label'] ); ?></span>
                                    <span class="bach300-child-link__icon" aria-hidden="true">
                                        <svg viewBox="0 0 60 60" role="presentation" focusable="false">
                                            <path d="M46.5 28.9L20.6 3c-.6-.6-1.6-.6-2.2 0l-4.8 4.8c-.6.6-.6 1.6 0 2.2l19.8 20-19.9 19.9c-.6.6-.6 1.6 0 2.2l4.8 4.8c.6.6 1.6.6 2.2 0l21-21 4.8-4.8c.8-.6.8-1.6.2-2.2z"></path>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </div>

</main>

<?php get_footer(); ?>
