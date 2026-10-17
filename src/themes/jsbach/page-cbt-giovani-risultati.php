<?php
/*
Template Name: CBT Giovani Risultati
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22-cbt-giovani-risultati.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cbt22-cbt-giovani page-bach300-cbt22-cbt-giovani-risultati">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cbt22-banner">
        <?php jsbach_banner_picture( $data['banner'] ); ?>
    </figure>

    <div class="bach300-child-content">
        <?php get_template_part( 'template-parts/cbt-giovani-hero', null, [ 'hero' => $data['hero'] ] ); ?>

        <section class="chi-siamo-wrapper cbt-giovani-intro">
            <div class="chi-siamo-text">
                <p class="cbt-giovani-lead"><?php echo wp_kses( $data['lead']['title'], [ 'strong' => [] ] ); ?></p>
                <p><?php echo esc_html( $data['lead']['text'] ); ?></p>
            </div>
        </section>

        <section class="cbt-giovani-profiles">
            <?php foreach ( $data['profiles'] as $profile ) : ?>
                <article class="cbt-giovani-profile">
                    <img
                        class="cbt-giovani-profile__image"
                        src="<?php echo esc_url( $profile['image'] ); ?>"
                        alt="<?php echo esc_attr( $profile['name'] ); ?>"
                        width="165"
                        height="165"
                        loading="lazy"
                        decoding="async"
                    >
                    <div class="cbt-giovani-profile__body">
                        <h3 class="cbt-giovani-profile__name"><?php echo esc_html( $profile['name'] ); ?></h3>
                        <p class="cbt-giovani-profile__role"><?php echo esc_html( $profile['role'] ); ?></p>
                        <?php if ( ! empty( $profile['note'] ) ) : ?>
                            <p class="cbt-giovani-profile__note"><?php echo esc_html( $profile['note'] ); ?></p>
                        <?php endif; ?>
                        <?php foreach ( $profile['bio'] as $paragraph ) : ?>
                            <p><?php echo wp_kses_post( $paragraph ); ?></p>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <?php get_template_part( 'template-parts/cbt-giovani-partners' ); ?>
    </div>

</main>

<?php get_footer(); ?>
