<?php
/*
Template Name: CBT Giovani
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22-cbt-giovani.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cbt22-cbt-giovani">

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
                        <a class="bach300-child-link" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo ! empty( $link['external'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <span class="bach300-child-link__inner">
                                <span class="bach300-child-link__label"><?php echo esc_html( $link['label'] ); ?></span>
                                <span class="bach300-child-link__icon" aria-hidden="true">
                                    <svg viewBox="0 0 60 60" role="presentation" focusable="false">
                                        <path d="M46.5 28.9L20.6 3c-.6-.6-1.6-.6-2.2 0l-4.8 4.8c-.6.6-.6 1.6 0 2.2l19.8 20-19.9 19.9c-.6.6-.6 1.6 0 2.2l4.8 4.8c.6.6 1.6.6 2.2 0l21-21 4.8-4.8c.8-.6.8-1.6.2-2.2z"></path>
                                    </svg>
                                </span>
                            </span>
                        </a>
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

        <?php get_template_part( 'template-parts/cbt-giovani-partners' ); ?>
    </div>

</main>

<?php get_footer(); ?>
