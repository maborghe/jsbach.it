<?php
/*
Template Name: JP24 Mostra
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-jp24-mostra.php';

$render_button = static function( array $button ) : void {
    $link_class = 'bach300-jp24-link';

    if ( ! empty( $button['variant'] ) ) {
        $link_class .= ' bach300-jp24-link--' . sanitize_html_class( $button['variant'] );
    }
    ?>
    <a class="<?php echo esc_attr( $link_class ); ?>" href="<?php echo esc_url( $button['url'] ); ?>">
        <span class="bach300-jp24-link__inner">
            <span class="bach300-jp24-link__label"><?php echo esc_html( $button['label'] ); ?></span>
            <span class="bach300-jp24-link__icon" aria-hidden="true">
                <svg viewBox="0 0 60 60" role="presentation" focusable="false">
                    <path d="M46.5 28.9L20.6 3c-.6-.6-1.6-.6-2.2 0l-4.8 4.8c-.6.6-.6 1.6 0 2.2l19.8 20-19.9 19.9c-.6.6-.6 1.6 0 2.2l4.8 4.8c.6.6 1.6.6 2.2 0l21-21 4.8-4.8c.8-.6.8-1.6.2-2.2z"></path>
                </svg>
            </span>
        </span>
    </a>
    <?php
};
?>

<main class="wp-site-blocks page-bach300-child page-bach300-jp24-mostra">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-jp24-mostra-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="bach300-child-content">
        <section class="bach300-jp24-mostra-top">
            <h2 class="bach300-jp24-mostra-title"><?php echo esc_html( $data['hero']['title'] ); ?></h2>
            <p class="bach300-jp24-mostra-subtitle"><?php echo esc_html( $data['hero']['subtitle'] ); ?></p>

            <?php if ( ! empty( $data['links'] ) ) : ?>
                <nav class="bach300-jp24-mostra-links" aria-label="Navigazione della mostra JP24">
                    <?php foreach ( $data['links'] as $link ) : ?>
                        <?php $render_button( $link ); ?>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <?php if ( ! empty( $data['cards'] ) ) : ?>
                <div class="bach300-jp24-mostra-grid">
                    <?php foreach ( $data['cards'] as $card ) : ?>
                        <a class="bach300-jp24-mostra-card" href="<?php echo esc_url( $card['url'] ); ?>">
                            <img
                                src="<?php echo esc_url( $card['image'] ); ?>"
                                alt="<?php echo esc_attr( $card['alt'] ); ?>"
                                loading="lazy"
                                decoding="async"
                            >
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="chi-siamo-wrapper bach300-jp24-mostra-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['presentations']['title'] ); ?></h2>

            <div class="chi-siamo-text bach300-jp24-mostra-section__body">
                <p class="bach300-jp24-mostra-intro"><?php echo esc_html( $data['presentations']['intro'] ); ?></p>

                <div class="bach300-jp24-mostra-presentations">
                    <?php foreach ( $data['presentations']['items'] as $item ) : ?>
                        <article class="bach300-jp24-mostra-presentation">
                            <p class="bach300-jp24-mostra-presentation__venue"><?php echo esc_html( $item['venue'] ); ?></p>
                            <p class="bach300-jp24-mostra-presentation__date"><?php echo esc_html( $item['date'] ); ?></p>
                            <p class="bach300-jp24-mostra-presentation__headline"><?php echo esc_html( $item['headline'] ); ?></p>

                            <?php if ( ! empty( $item['subheadline'] ) ) : ?>
                                <p class="bach300-jp24-mostra-presentation__headline"><?php echo esc_html( $item['subheadline'] ); ?></p>
                            <?php endif; ?>

                            <?php foreach ( $item['details'] as $detail ) : ?>
                                <p class="bach300-jp24-mostra-presentation__detail"><?php echo esc_html( $detail ); ?></p>
                            <?php endforeach; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>

</main>

<?php get_footer(); ?>
