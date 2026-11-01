<?php
/*
Template Name: Convegno CBT – Call for papers
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22-convegno-call-for-papers.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cbt22-cbt-giovani page-bach300-cbt22-convegno page-bach300-cbt22-convegno-cfp">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cbt22-banner">
        <?php jsbach_banner_picture( $data['banner'] ); ?>
    </figure>

    <div class="bach300-child-content">
        <?php get_template_part( 'template-parts/cbt-giovani-hero', null, [ 'hero' => $data['hero'] ] ); ?>

        <section class="chi-siamo-wrapper cbt-giovani-intro">
            <div class="chi-siamo-text">
                <p class="cbt-giovani-lead"><?php echo esc_html( $data['lead'] ); ?></p>
                <p><a class="convegno-pdf-link" href="<?php echo esc_url( $data['pdf']['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $data['pdf']['label'] ); ?></a></p>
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
