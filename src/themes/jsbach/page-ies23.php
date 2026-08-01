<?php
/*
Template Name: I&S23
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/ies23.php';
?>

<main class="wp-site-blocks page-bach300-child page-ies23">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="ies23-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="ies23-content">
        <section class="ies23-intro">
            <p><?php echo wp_kses_post( $data['intro'] ); ?></p>
        </section>

        <section class="chi-siamo-wrapper ies23-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['cta']['title'] ); ?></h2>
            <div class="chi-siamo-text ies23-section__body">
                <p><?php echo wp_kses_post( $data['cta']['body'] ); ?></p>

                <div class="ies23-cta__actions">
                    <?php foreach ( $data['cta']['actions'] as $action ) : ?>
                        <a
                            class="ies23-cta__action ies23-cta__action--<?php echo esc_attr( sanitize_html_class( $action['variant'] ) ); ?>"
                            href="<?php echo esc_url( $action['url'] ); ?>"
                        >
                            <?php echo esc_html( $action['label'] ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <p class="ies23-cta__deadline"><?php echo esc_html( $data['cta']['deadline'] ); ?></p>
            </div>
        </section>

        <section class="chi-siamo-wrapper ies23-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['rubriche']['title'] ); ?></h2>
            <div class="chi-siamo-text ies23-section__body">
                <p><?php echo wp_kses_post( $data['rubriche']['intro'] ); ?></p>

                <div class="ies23-rubriche-grid">
                    <?php foreach ( $data['rubriche']['items'] as $item ) : ?>
                        <a class="ies23-rubrica-card" href="<?php echo esc_url( $item['url'] ); ?>">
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

        <section class="chi-siamo-wrapper ies23-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['interviews']['title'] ); ?></h2>
            <div class="chi-siamo-text ies23-section__body">
                <p><?php echo wp_kses_post( $data['interviews']['intro'] ); ?></p>

                <div class="ies23-interviews-grid">
                    <?php foreach ( $data['interviews']['items'] as $item ) : ?>
                        <?php
                        echo render_block(
                            [
                                'blockName'    => 'jsbach/caffe-episode',
                                'attrs'        => [
                                    'number'     => 0,
                                    'title'      => $item['title'],
                                    'subtitle'   => $item['subtitle'],
                                    'guest'      => $item['guest'],
                                    'conducono'  => $item['conducono'],
                                    'imageUrl'   => $item['image'],
                                    'youtubeUrl' => $item['url'],
                                ],
                                'innerBlocks'  => [],
                                'innerHTML'    => '',
                                'innerContent' => [],
                            ]
                        );
                        ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="chi-siamo-wrapper ies23-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['arte']['title'] ); ?></h2>
            <div class="chi-siamo-text ies23-section__body">
                <p><?php echo wp_kses_post( $data['arte']['intro'] ); ?></p>

                <a class="ies23-arte-card" href="<?php echo esc_url( $data['arte']['item']['url'] ); ?>">
                    <img
                        src="<?php echo esc_url( $data['arte']['item']['image'] ); ?>"
                        alt="<?php echo esc_attr( $data['arte']['item']['alt'] ); ?>"
                        loading="lazy"
                        decoding="async"
                    >
                </a>
            </div>
        </section>

        <section class="chi-siamo-wrapper ies23-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['initiatives']['title'] ); ?></h2>
            <div class="chi-siamo-text ies23-section__body">
                <p><?php echo wp_kses_post( $data['initiatives']['intro'] ); ?></p>

                <div class="ies23-initiatives-grid">
                    <?php foreach ( $data['initiatives']['items'] as $item ) : ?>
                        <article class="ies23-initiative-card">
                            <a class="ies23-initiative-card__media" href="<?php echo esc_url( $item['url'] ); ?>">
                                <img
                                    src="<?php echo esc_url( $item['image'] ); ?>"
                                    alt="<?php echo esc_attr( $item['alt'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>
                            <div class="ies23-initiative-card__body">
                                <p class="ies23-initiative-card__headline"><?php echo esc_html( $item['headline'] ); ?></p>
                                <p class="ies23-initiative-card__meta"><?php echo esc_html( $item['meta'] ); ?></p>
                                <p class="ies23-initiative-card__title"><?php echo esc_html( $item['title'] ); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>

</main>

<?php get_footer(); ?>
