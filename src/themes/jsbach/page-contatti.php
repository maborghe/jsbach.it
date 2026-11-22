<?php
/*
Template Name: Contatti
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/contatti.php';
$diesis = $data['diesis'];
?>

<main class="wp-site-blocks page-contatti">

    <h1 class="wp-block-post-title contatti-page-title"><?php echo esc_html( $data['title'] ); ?></h1>

    <div class="contatti-columns">

        <section class="contatti-write">
            <div class="contatti-heading">
                <img class="contatti-heading__icon" src="<?php echo esc_url( $diesis['src'] ); ?>" alt="" width="<?php echo (int) $diesis['width']; ?>" height="<?php echo (int) $diesis['height']; ?>">
                <h2 class="contatti-heading__text"><?php echo esc_html( $data['write_us']['heading'] ); ?></h2>
            </div>

            <p class="contatti-org"><?php echo esc_html( $data['write_us']['name'] ); ?></p>

            <?php foreach ( $data['write_us']['emails'] as $item ) : ?>
                <div class="contatti-contact">
                    <?php if ( $item['label'] ) : ?>
                        <p class="contatti-contact__label"><?php echo esc_html( $item['label'] ); ?></p>
                    <?php endif; ?>
                    <p class="contatti-contact__email"><a href="mailto:<?php echo esc_attr( $item['email'] ); ?>"><?php echo esc_html( $item['email'] ); ?></a></p>
                </div>
            <?php endforeach; ?>

            <p class="contatti-disclaimer"><?php echo esc_html( $data['write_us']['disclaimer'] ); ?></p>
        </section>

        <section class="contatti-follow">
            <div class="contatti-heading">
                <img class="contatti-heading__icon" src="<?php echo esc_url( $diesis['src'] ); ?>" alt="" width="<?php echo (int) $diesis['width']; ?>" height="<?php echo (int) $diesis['height']; ?>">
                <h2 class="contatti-heading__text"><?php echo esc_html( $data['follow_us']['heading'] ); ?></h2>
            </div>

            <ul class="contatti-social">
                <?php foreach ( $data['follow_us']['links'] as $link ) : ?>
                    <li>
                        <a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $link['name'] ); ?>">
                            <img src="<?php echo esc_url( $link['icon'] ); ?>" alt="" width="62" height="62">
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

    </div>

</main>

<?php get_footer(); ?>
