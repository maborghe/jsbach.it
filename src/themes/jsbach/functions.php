<?php
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'jsbach-theme-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
});

/**
 * Outputs a banner <picture>. When the banner data has a `src_mobile` entry,
 * that image is served at mobile widths (matches the 760px CSS breakpoint).
 *
 * @param array $banner { src: string, alt: string, src_mobile?: string }
 */
function jsbach_banner_picture( array $banner ) {
    $has_mobile = ! empty( $banner['src_mobile'] );
    ?>
    <picture class="banner-picture<?php echo $has_mobile ? ' banner-picture--mobile' : ''; ?>">
        <?php if ( $has_mobile ) : ?>
            <source media="(max-width: 760px)" srcset="<?php echo esc_url( $banner['src_mobile'] ); ?>">
        <?php endif; ?>
        <img
            src="<?php echo esc_url( $banner['src'] ); ?>"
            alt="<?php echo esc_attr( $banner['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </picture>
    <?php
}
