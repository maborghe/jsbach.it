<?php
/*
Template Name: Organi societari
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/organisocietari.php';

$render_person_card = static function( array $person, string $variant ) : void {
    $card_class = 'organisocietari-card organisocietari-card--' . sanitize_html_class( $variant );
    $loading    = 'honorary' === $variant ? 'eager' : 'lazy';
    ?>
    <article class="<?php echo esc_attr( $card_class ); ?>">
        <img
            class="organisocietari-card__image"
            src="<?php echo esc_url( $person['image']['src'] ); ?>"
            alt="<?php echo esc_attr( $person['image']['alt'] ); ?>"
            width="<?php echo esc_attr( (string) $person['image']['width'] ); ?>"
            height="<?php echo esc_attr( (string) $person['image']['height'] ); ?>"
            loading="<?php echo esc_attr( $loading ); ?>"
            decoding="async"
        >

        <div class="organisocietari-card__body">
            <p class="organisocietari-card__name"><?php echo esc_html( $person['name'] ); ?></p>
            <p class="organisocietari-card__role"><?php echo esc_html( $person['role'] ); ?></p>

            <?php if ( ! empty( $person['cta'] ) ) : ?>
                <a class="organisocietari-card__cta" href="<?php echo esc_url( $person['cta']['url'] ); ?>">
                    <?php echo esc_html( $person['cta']['label'] ); ?>
                </a>
            <?php endif; ?>
        </div>
    </article>
    <?php
};
?>

<main class="wp-site-blocks page-organisocietari">

    <h1 class="wp-block-post-title"><?php echo esc_html( $data['title'] ); ?></h1>

    <div class="organisocietari-intro">
        <?php foreach ( $data['intro'] as $paragraph ) : ?>
            <p><?php echo wp_kses_post( $paragraph ); ?></p>
        <?php endforeach; ?>
    </div>

    <section class="organisocietari-section organisocietari-section--honorary" aria-label="Soci onorari">
        <ul class="organisocietari-grid organisocietari-grid--honorary">
            <?php foreach ( $data['honorary_members'] as $person ) : ?>
                <li class="organisocietari-grid__item">
                    <?php $render_person_card( $person, 'honorary' ); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="organisocietari-section organisocietari-section--board" aria-labelledby="organisocietari-board-title">
        <h2 id="organisocietari-board-title" class="organisocietari-section-title"><?php echo esc_html( $data['board_title'] ); ?></h2>

        <ul class="organisocietari-grid organisocietari-grid--board">
            <?php foreach ( $data['board_members'] as $person ) : ?>
                <li class="organisocietari-grid__item">
                    <?php $render_person_card( $person, 'board' ); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="organisocietari-section organisocietari-section--responsabili" aria-labelledby="organisocietari-responsabili-title">
        <h2 id="organisocietari-responsabili-title" class="organisocietari-section-title"><?php echo esc_html( $data['responsabili_title'] ); ?></h2>

        <ul class="organisocietari-grid organisocietari-grid--responsabili">
            <?php foreach ( $data['responsabili'] as $person ) : ?>
                <li class="organisocietari-grid__item">
                    <?php $render_person_card( $person, 'responsabile' ); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="organisocietari-section organisocietari-section--staff" aria-labelledby="organisocietari-staff-title">
        <h2 id="organisocietari-staff-title" class="organisocietari-section-title"><?php echo esc_html( $data['staff_title'] ); ?></h2>

        <p class="organisocietari-staff-list"><?php echo esc_html( implode( ', ', $data['staff_members'] ) ); ?></p>
    </section>

</main>

<?php get_footer(); ?>
