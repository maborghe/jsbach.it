<?php
/*
Template Name: Risorse
*/
get_header();

$data          = require WP_PLUGIN_DIR . '/jsbach_it/data/risorse.php';
$summary_links = $data['summary_links'] ?? [];
$cards         = $data['cards'] ?? [];
?>

<main class="wp-site-blocks page-risorse">

    <div class="risorse-shell">
        <h1 class="risorse-title"><?php echo esc_html( $data['title'] ); ?></h1>

        <?php if ( ! empty( $summary_links ) ) : ?>
        <nav class="risorse-summary" aria-label="Sezioni risorse">
            <ul class="risorse-summary__list">
                <?php foreach ( $summary_links as $link ) : ?>
                <li class="risorse-summary__item">
                    <a class="risorse-summary__link" href="<?php echo esc_url( home_url( $link['url'] ) ); ?>">
                        <?php echo esc_html( $link['label'] ); ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php if ( ! empty( $cards ) ) : ?>
        <ul class="risorse-grid">
            <?php foreach ( $cards as $card ) : ?>
            <li class="risorse-grid__item">
                <article class="risorse-card">
                    <h2 class="risorse-card__title">
                        <a class="risorse-card__link" href="<?php echo esc_url( home_url( $card['url'] ) ); ?>">
                            <?php echo esc_html( $card['title'] ); ?>
                        </a>
                    </h2>

                    <p class="risorse-card__description"><?php echo esc_html( $card['description'] ); ?></p>
                </article>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>

</main>

<?php get_footer(); ?>
