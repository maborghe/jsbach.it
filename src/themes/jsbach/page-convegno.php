<?php
/*
Template Name: Convegno CBT
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22-convegno.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cbt22-cbt-giovani page-bach300-cbt22-convegno">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cbt22-banner">
        <?php jsbach_banner_picture( $data['banner'] ); ?>
    </figure>

    <div class="bach300-child-content">
        <?php get_template_part( 'template-parts/cbt-giovani-hero', null, [ 'hero' => $data['hero'] ] ); ?>

        <section class="chi-siamo-wrapper cbt-giovani-intro">
            <div class="chi-siamo-text">
                <p><?php echo wp_kses_post( $data['intro'] ); ?></p>

                <div class="bach300-child-links cbt-giovani-links">
                    <?php foreach ( $data['links'] as $link ) : ?>
                        <div class="convegno-link">
                        <a class="bach300-child-link" href="<?php echo esc_url( $link['url'] ); ?>">
                            <span class="bach300-child-link__inner">
                                <span class="bach300-child-link__label"><?php echo esc_html( $link['label'] ); ?></span>
                                <span class="bach300-child-link__icon" aria-hidden="true">
                                    <svg viewBox="0 0 60 60" role="presentation" focusable="false">
                                        <path d="M46.5 28.9L20.6 3c-.6-.6-1.6-.6-2.2 0l-4.8 4.8c-.6.6-.6 1.6 0 2.2l19.8 20-19.9 19.9c-.6.6-.6 1.6 0 2.2l4.8 4.8c.6.6 1.6.6 2.2 0l21-21 4.8-4.8c.8-.6.8-1.6.2-2.2z"></path>
                                    </svg>
                                </span>
                            </span>
                        </a>
                        <?php if ( ! empty( $link['note'] ) ) : ?>
                            <p class="convegno-link-note"><?php echo esc_html( $link['note'] ); ?></p>
                        <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php foreach ( $data['sections'] as $section ) : ?>
            <section class="chi-siamo-wrapper cbt-giovani-section">
                <h2 class="chi-siamo-title"><?php echo wp_kses( $section['title'], [ 'br' => [] ] ); ?></h2>
                <div class="chi-siamo-text"><?php echo wp_kses_post( $section['html'] ); ?></div>
            </section>
        <?php endforeach; ?>

        <?php foreach ( $data['partners'] as $group ) : ?>
            <section class="chi-siamo-wrapper cbt-giovani-partners">
                <h2 class="chi-siamo-title"><?php echo wp_kses( $group['title'], [ 'br' => [] ] ); ?></h2>
                <div class="chi-siamo-text cbt-giovani-logos">
                    <?php foreach ( $group['logos'] as $logo ) : ?>
                        <img
                            src="<?php echo esc_url( $logo['src'] ); ?>"
                            alt="<?php echo esc_attr( $logo['alt'] ); ?>"
                            width="<?php echo (int) $logo['width']; ?>"
                            height="<?php echo (int) $logo['height']; ?>"
                            loading="lazy"
                            decoding="async"
                        >
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

</main>

<?php get_footer(); ?>
