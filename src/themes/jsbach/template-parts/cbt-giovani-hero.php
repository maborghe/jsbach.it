<?php
/**
 * Title block shared by the CBT Giovani pages.
 *
 * @var array $args { 'hero' => [ title, optional subtitle, optional dates ] }
 */
$hero = $args['hero'];
?>
<section class="cbt-giovani-top">
    <h2 class="cbt-giovani-title"><?php echo esc_html( $hero['title'] ); ?></h2>
    <?php if ( ! empty( $hero['subtitle'] ) ) : ?>
        <p class="cbt-giovani-subtitle"><?php echo esc_html( $hero['subtitle'] ); ?></p>
    <?php endif; ?>
    <?php if ( ! empty( $hero['dates'] ) ) : ?>
        <p class="cbt-giovani-dates"><?php echo esc_html( $hero['dates'] ); ?></p>
    <?php endif; ?>
</section>
