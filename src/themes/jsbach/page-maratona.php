<?php
/*
Template Name: Maratona CBT22
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22-maratona.php';

$render_credit = static function( array $item, string $emoji, string $label ) : void {
    ?>
    <article class="maratona-entry">
        <a class="maratona-entry__image" href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer">
            <img
                src="<?php echo esc_url( $item['image'] ); ?>"
                alt="<?php echo esc_attr( $item['alt'] ); ?>"
                width="384"
                height="249"
                loading="lazy"
                decoding="async"
            >
        </a>
        <h3 class="maratona-entry__title">
            <?php echo esc_html( $item['heading'] ); ?>
            <span aria-hidden="true"><?php echo esc_html( $emoji ); ?></span>
        </h3>
        <p class="maratona-entry__role"><?php echo esc_html( $label ); ?></p>
        <p class="maratona-entry__name"><?php echo esc_html( $item['name'] ); ?></p>
    </article>
    <?php
};
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cbt22-maratona">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cbt22-banner">
        <?php jsbach_banner_picture( $data['banner'] ); ?>
    </figure>

    <div class="bach300-child-content">
        <section class="maratona-top">
            <h2 class="maratona-title"><?php echo esc_html( $data['hero']['title'] ); ?></h2>
            <p class="maratona-subtitle"><?php echo esc_html( $data['hero']['subtitle'] ); ?></p>

            <a class="bach300-child-link maratona-back" href="<?php echo esc_url( $data['back']['url'] ); ?>">
                <span class="bach300-child-link__inner">
                    <span class="bach300-child-link__label"><?php echo esc_html( $data['back']['label'] ); ?></span>
                    <span class="bach300-child-link__icon" aria-hidden="true">
                        <svg viewBox="0 0 60 60" role="presentation" focusable="false">
                            <path d="M46.5 28.9L20.6 3c-.6-.6-1.6-.6-2.2 0l-4.8 4.8c-.6.6-.6 1.6 0 2.2l19.8 20-19.9 19.9c-.6.6-.6 1.6 0 2.2l4.8 4.8c.6.6 1.6.6 2.2 0l21-21 4.8-4.8c.8-.6.8-1.6.2-2.2z"></path>
                        </svg>
                    </span>
                </span>
            </a>
        </section>

        <?php foreach ( $data['sections'] as $section ) : ?>
            <section class="chi-siamo-wrapper maratona-intro">
                <h2 class="chi-siamo-title"><?php echo esc_html( $section['title'] ); ?></h2>
                <div class="chi-siamo-text">
                    <p><?php echo wp_kses_post( $section['text'] ); ?></p>
                </div>
            </section>
        <?php endforeach; ?>

        <section class="maratona-list" aria-label="<?php echo esc_attr( $data['hero']['subtitle'] ); ?>">
            <?php foreach ( $data['entries'] as $entry ) : ?>
                <?php
                $heading = sprintf( '%s. %s BWV %s', $entry['numeral'], $entry['title'], $entry['bwv'] );
                $render_credit( $entry['presenter'] + [ 'heading' => $heading ], "\u{1F4DA}", 'presentato da' );
                $render_credit( $entry['performer'] + [ 'heading' => $heading ], "\u{1F3B6}", 'eseguito da' );
                ?>
            <?php endforeach; ?>
        </section>
    </div>

</main>

<?php get_footer(); ?>
