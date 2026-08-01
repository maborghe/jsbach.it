<?php
/*
Template Name: JP24
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-jp24.php';

$render_button = static function( array $button, string $extra_classes = '' ) : void {
    $link_class = 'bach300-jp24-link';

    if ( ! empty( $extra_classes ) ) {
        $link_class .= ' ' . $extra_classes;
    }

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

<main class="wp-site-blocks page-bach300-child page-bach300-jp24">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-jp24-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="bach300-child-content">
        <?php if ( ! empty( $data['links'] ) ) : ?>
            <nav class="bach300-jp24-links" aria-label="Sezioni JP24">
                <?php foreach ( $data['links'] as $link ) : ?>
                    <?php $render_button( $link ); ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <section class="chi-siamo-wrapper bach300-jp24-section" id="jp24-mostra">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['mostra']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-jp24-section__body">
                <?php foreach ( $data['mostra']['paragraphs'] as $paragraph ) : ?>
                    <p><?php echo wp_kses_post( $paragraph ); ?></p>
                <?php endforeach; ?>

                <?php $render_button( $data['mostra']['link'], 'bach300-jp24-link--inline' ); ?>
            </div>
        </section>

        <section class="chi-siamo-wrapper bach300-jp24-section" id="jp24-convegni">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['convegni']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-jp24-section__body">
                <div class="bach300-jp24-conferences">
                    <?php foreach ( $data['convegni']['events'] as $event ) : ?>
                        <article class="bach300-jp24-conference">
                            <div class="bach300-jp24-conference__intro">
                                <p><?php echo wp_kses_post( $event['intro'] ); ?></p>
                            </div>

                            <div class="bach300-jp24-conference__days">
                                <?php foreach ( $event['days'] as $day ) : ?>
                                    <div class="bach300-jp24-conference__day">
                                        <p class="bach300-jp24-conference__date"><?php echo esc_html( $day['date'] ); ?></p>
                                        <p class="bach300-jp24-conference__location"><?php echo esc_html( $day['location'] ); ?></p>

                                        <div class="bach300-jp24-conference__entries">
                                            <?php foreach ( $day['entries'] as $entry ) : ?>
                                                <?php if ( ! empty( $entry['type'] ) && 'label' === $entry['type'] ) : ?>
                                                    <p class="bach300-jp24-conference__entry-label"><?php echo esc_html( $entry['text'] ); ?></p>
                                                <?php else : ?>
                                                    <div class="bach300-jp24-conference__entry">
                                                        <p class="bach300-jp24-conference__entry-title"><?php echo esc_html( $entry['title'] ); ?></p>

                                                        <?php if ( ! empty( $entry['speaker'] ) ) : ?>
                                                            <p class="bach300-jp24-conference__entry-speaker"><?php echo esc_html( $entry['speaker'] ); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>

                                        <?php if ( ! empty( $day['notes'] ) ) : ?>
                                            <?php foreach ( $day['notes'] as $note ) : ?>
                                                <p class="bach300-jp24-conference__note"><?php echo esc_html( $note ); ?></p>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="chi-siamo-wrapper bach300-jp24-section" id="jp24-pacchetto-didattico">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['didattico']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-jp24-section__body">
                <?php foreach ( $data['didattico']['paragraphs'] as $paragraph ) : ?>
                    <p><?php echo esc_html( $paragraph ); ?></p>
                <?php endforeach; ?>

                <div class="bach300-jp24-lessons">
                    <?php foreach ( $data['didattico']['lessons'] as $lesson ) : ?>
                        <article class="bach300-jp24-lesson">
                            <a class="bach300-jp24-lesson__image" href="<?php echo esc_url( $lesson['url'] ); ?>">
                                <img
                                    src="<?php echo esc_url( $lesson['image'] ); ?>"
                                    alt="<?php echo esc_attr( $lesson['alt'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>

                            <div class="bach300-jp24-lesson__body">
                                <p class="bach300-jp24-lesson__label"><?php echo esc_html( $lesson['label'] ); ?></p>
                                <h2 class="bach300-jp24-lesson__title"><?php echo esc_html( $lesson['title'] ); ?></h2>
                                <p class="bach300-jp24-lesson__author"><?php echo esc_html( $lesson['author'] ); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="bach300-jp24-resource">
                    <p class="bach300-jp24-resource__link">
                        <a href="<?php echo esc_url( $data['didattico']['bibliography']['url'] ); ?>">
                            <?php echo esc_html( $data['didattico']['bibliography']['label'] ); ?>
                        </a>
                    </p>

                    <div class="bach300-jp24-previews">
                        <?php foreach ( $data['didattico']['bibliography']['previews'] as $preview ) : ?>
                            <a class="bach300-jp24-preview" href="<?php echo esc_url( $data['didattico']['bibliography']['url'] ); ?>">
                                <img
                                    src="<?php echo esc_url( $preview['image'] ); ?>"
                                    alt="<?php echo esc_attr( $preview['alt'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <p><?php echo wp_kses_post( $data['didattico']['quiz']['paragraph'] ); ?></p>
            </div>
        </section>

        <section class="chi-siamo-wrapper bach300-jp24-section" id="jp24-iniziative">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['initiatives']['title'] ); ?></h2>
            <div class="chi-siamo-text bach300-jp24-section__body">
                <?php foreach ( $data['initiatives']['intro'] as $paragraph ) : ?>
                    <p><?php echo wp_kses_post( $paragraph ); ?></p>
                <?php endforeach; ?>

                <div class="bach300-jp24-initiatives">
                    <?php foreach ( $data['initiatives']['items'] as $item ) : ?>
                        <article class="bach300-jp24-initiative">
                            <?php if ( ! empty( $item['date'] ) ) : ?>
                                <p class="bach300-jp24-initiative__date"><?php echo esc_html( $item['date'] ); ?></p>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['location'] ) ) : ?>
                                <p class="bach300-jp24-initiative__location"><?php echo esc_html( $item['location'] ); ?></p>
                            <?php endif; ?>

                            <h2 class="bach300-jp24-initiative__title"><?php echo esc_html( $item['title'] ); ?></h2>

                            <?php foreach ( $item['lines'] as $line ) : ?>
                                <?php
                                $line_class = 'bach300-jp24-initiative__line';

                                if ( ! empty( $line['variant'] ) ) {
                                    $line_class .= ' bach300-jp24-initiative__line--' . sanitize_html_class( $line['variant'] );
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
