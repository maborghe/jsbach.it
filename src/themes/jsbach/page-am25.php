<?php
/*
Template Name: AM25
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-am25.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-am25">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-am25-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="bach300-child-content">
        <section class="bach300-am25-intro">
            <?php foreach ( $data['intro'] as $paragraph ) : ?>
                <p><?php echo wp_kses_post( $paragraph ); ?></p>
            <?php endforeach; ?>
        </section>

        <section class="chi-siamo-wrapper bach300-am25-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['video']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-am25-section__body">
                <p><?php echo wp_kses_post( $data['video']['intro'] ); ?></p>

                <div class="bach300-am25-video-grid">
                    <?php foreach ( $data['video']['items'] as $item ) : ?>
                        <a class="bach300-am25-video-card" href="<?php echo esc_url( $item['url'] ); ?>">
                            <img
                                src="<?php echo esc_url( $item['image'] ); ?>"
                                alt="<?php echo esc_attr( $item['alt'] ); ?>"
                                loading="lazy"
                                decoding="async"
                            >
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="chi-siamo-wrapper bach300-am25-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['rubriche']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-am25-section__body">
                <p><?php echo wp_kses_post( $data['rubriche']['intro'] ); ?></p>

                <div class="bach300-am25-rubriche-grid">
                    <?php foreach ( $data['rubriche']['items'] as $item ) : ?>
                        <a class="bach300-am25-rubrica-card" href="<?php echo esc_url( $item['url'] ); ?>">
                            <img
                                src="<?php echo esc_url( $item['image'] ); ?>"
                                alt="<?php echo esc_attr( $item['alt'] ); ?>"
                                loading="lazy"
                                decoding="async"
                            >
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="chi-siamo-wrapper bach300-am25-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['studies']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-am25-section__body">
                <p><?php echo wp_kses_post( $data['studies']['intro'] ); ?></p>

                <div class="bach300-am25-studies-grid">
                    <?php foreach ( $data['studies']['items'] as $item ) : ?>
                        <article class="bach300-am25-study">
                            <a class="bach300-am25-study__cover" href="<?php echo esc_url( $item['url'] ); ?>">
                                <img
                                    src="<?php echo esc_url( $item['image'] ); ?>"
                                    alt="<?php echo esc_attr( $item['alt'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>
                            <p class="bach300-am25-study__citation">
                                <span class="bach300-am25-study__authors"><?php echo esc_html( $item['authors'] ); ?></span>,
                                <span class="bach300-am25-study__title"><?php echo esc_html( $item['title'] ); ?></span>,
                                <span class="bach300-am25-study__publication"><?php echo esc_html( $item['publication'] ); ?></span>,
                                <span class="bach300-am25-study__year"><?php echo esc_html( $item['year'] ); ?></span>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="chi-siamo-wrapper bach300-am25-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['initiatives']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-am25-section__body">
                <div class="bach300-am25-initiatives">
                    <?php foreach ( $data['initiatives']['items'] as $item ) : ?>
                        <article class="bach300-am25-initiative">
                            <p class="bach300-am25-initiative__date"><?php echo esc_html( $item['date'] ); ?></p>
                            <p class="bach300-am25-initiative__location"><?php echo esc_html( $item['location'] ); ?></p>
                            <h2 class="bach300-am25-initiative__title"><?php echo esc_html( $item['title'] ); ?></h2>

                            <?php foreach ( $item['lines'] as $line ) : ?>
                                <?php
                                $line_class = 'bach300-am25-initiative__line';

                                if ( ! empty( $line['variant'] ) ) {
                                    $line_class .= ' bach300-am25-initiative__line--' . sanitize_html_class( $line['variant'] );
                                }
                                ?>
                                <p class="<?php echo esc_attr( $line_class ); ?>"><?php echo esc_html( $line['text'] ); ?></p>
                            <?php endforeach; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>

</main>

<?php get_footer(); ?>
