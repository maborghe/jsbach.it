<?php
/*
Template Name: Patrocini
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/patrocini.php';

/**
 * Computes the [row, column] (1-indexed) of the $index-th item in a grid
 * that fills column by column (matching the order of the data arrays),
 * balancing item count across columns the same way CSS multi-column
 * layout does: the first columns get one extra item before the rest.
 */
function jsbach_it_patrocini_grid_position( int $index, int $total, int $columns ): array {
    $rows      = (int) ceil( $total / $columns );
    $shortfall = $rows * $columns - $total;
    $full_columns = $columns - $shortfall;

    $remaining = $index;
    for ( $col = 1; $col <= $columns; $col++ ) {
        $items_in_col = $col <= $full_columns ? $rows : $rows - 1;
        if ( $remaining < $items_in_col ) {
            return [ $remaining + 1, $col ];
        }
        $remaining -= $items_in_col;
    }

    return [ 1, 1 ];
}
?>

<main class="wp-site-blocks page-patrocini">

    <h1 class="wp-block-post-title patrocini-page-title"><?php echo esc_html( $data['title'] ); ?></h1>

    <div class="patrocini-intro">
        <nav class="patrocini-nav" aria-label="Sezioni della pagina">
            <?php foreach ( $data['navigation'] as $index => $item ) : ?>
                <a class="patrocini-nav__link" href="<?php echo esc_url( $item['target'] ); ?>">
                    <?php echo esc_html( $item['label'] ); ?>
                </a>
                <?php if ( $index < count( $data['navigation'] ) - 1 ) : ?>
                    <span class="patrocini-nav__separator" aria-hidden="true">&ndash;</span>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <p class="patrocini-intro__text">
            <?php echo esc_html( $data['intro']['text'] ); ?>
            <a href="<?php echo esc_url( $data['intro']['link']['url'] ); ?>">
                <?php echo esc_html( $data['intro']['link']['label'] ); ?>
            </a>!
        </p>
    </div>

    <?php foreach ( $data['sections'] as $section ) : ?>
        <section
            id="<?php echo esc_attr( $section['id'] ); ?>"
            class="patrocini-section patrocini-section--<?php echo esc_attr( sanitize_html_class( $section['id'] ) ); ?>"
            aria-labelledby="patrocini-<?php echo esc_attr( sanitize_html_class( $section['id'] ) ); ?>-title"
        >
            <h2 id="patrocini-<?php echo esc_attr( sanitize_html_class( $section['id'] ) ); ?>-title" class="patrocini-section__title">
                <?php foreach ( $section['title_lines'] as $line ) : ?>
                    <span><?php echo esc_html( $line ); ?></span>
                <?php endforeach; ?>
            </h2>

            <ul class="patrocini-grid patrocini-grid--<?php echo esc_attr( sanitize_html_class( $section['id'] ) ); ?>">
                <?php
                $item_count = count( $section['items'] );
                foreach ( $section['items'] as $index => $item ) :
                    [ $row3, $col3 ] = jsbach_it_patrocini_grid_position( $index, $item_count, 3 );
                    [ $row2, $col2 ] = jsbach_it_patrocini_grid_position( $index, $item_count, 2 );
                    $grid_position_style = sprintf(
                        '--pg-row3:%1$d;--pg-col3:%2$d;--pg-row2:%3$d;--pg-col2:%4$d;',
                        $row3,
                        $col3,
                        $row2,
                        $col2
                    );
                    ?>
                    <li class="patrocini-item" style="<?php echo esc_attr( $grid_position_style ); ?>">
                        <a class="patrocini-item__image-link" href="<?php echo esc_url( $item['url'] ); ?>">
                            <img
                                class="patrocini-item__image"
                                src="<?php echo esc_url( $item['image']['src'] ); ?>"
                                alt="<?php echo esc_attr( $item['image']['alt'] ); ?>"
                                width="<?php echo esc_attr( (string) $item['image']['width'] ); ?>"
                                height="<?php echo esc_attr( (string) $item['image']['height'] ); ?>"
                                loading="<?php echo esc_attr( $index < 3 ? 'eager' : 'lazy' ); ?>"
                                decoding="async"
                            >
                        </a>

                        <div class="patrocini-item__body">
                            <p class="patrocini-item__description">
                                <?php foreach ( $item['lines'] as $line_index => $line ) : ?>
                                    <span class="patrocini-item__line<?php echo esc_attr( 0 === $line_index ? ' patrocini-item__line--lead' : '' ); ?>">
                                        <?php echo esc_html( $line ); ?>
                                    </span>
                                <?php endforeach; ?>
                            </p>

                            <?php if ( ! empty( $item['cta'] ) ) : ?>
                                <?php if ( ! empty( $item['cta']['url'] ) ) : ?>
                                    <a class="patrocini-item__cta" href="<?php echo esc_url( $item['cta']['url'] ); ?>">
                                        <?php echo esc_html( $item['cta']['label'] ); ?>
                                    </a>
                                <?php else : ?>
                                    <span class="patrocini-item__cta patrocini-item__cta--text">
                                        <?php echo esc_html( $item['cta']['label'] ); ?>
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>

</main>

<?php get_footer(); ?>
