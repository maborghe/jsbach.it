<?php
/*
Template Name: Regolamenti
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/regolamenti.php';

$normalize_blocks = static function( string $content ) : array {
    $content = str_replace( [ "\r\n", "\r", "\xc2\xa0" ], [ "\n", "\n", ' ' ], trim( $content ) );
    $content = preg_replace( "/\n{3,}/u", "\n\n", $content );

    if ( ! is_string( $content ) || '' === $content ) {
        return [];
    }

    $raw_blocks = preg_split( "/\n\s*\n/u", $content ) ?: [];
    $blocks     = [];

    foreach ( $raw_blocks as $raw_block ) {
        $block = trim( preg_replace( "/[ \t]+\n/u", "\n", $raw_block ) );

        if ( '' === $block ) {
            continue;
        }

        if ( ! empty( $blocks ) ) {
            $previous_index = count( $blocks ) - 1;
            $previous_block = $blocks[ $previous_index ];

            if (
                preg_match( '/^[[:lower:]]/u', $block ) ||
                preg_match( '/\b(?:e|ed|o|od|di|da|del|della|dei|degli|delle|nel|nella|nelle|al|alla|alle|ai|agli|con|per|tra|fra|che)\s*$/u', $previous_block ) ||
                preg_match( '/:\s*$/u', $previous_block )
            ) {
                $blocks[ $previous_index ] .= "\n" . $block;
                continue;
            }
        }

        $blocks[] = $block;
    }

    return $blocks;
};

$render_block_text = static function( string $text ) : string {
    $text = esc_html( $text );
    $text = str_replace(
        [ 'info@jsbach.it', 'www.jsbach.it' ],
        [
            '<a href="mailto:info@jsbach.it">info@jsbach.it</a>',
            '<a href="' . esc_url( home_url( '/' ) ) . '">www.jsbach.it</a>',
        ],
        $text
    );

    return nl2br( $text );
};

$render_section_body = static function( string $content, string $section_id ) use ( $normalize_blocks, $render_block_text ) : void {
    foreach ( $normalize_blocks( $content ) as $block ) {
        $plain_text = preg_replace( '/\s+/u', ' ', $block );
        $classes    = [ 'regolamenti-section__paragraph' ];
        $tag        = 'p';

        if ( 'regolamento' === $section_id && preg_match( '/^(Premessa|\d+\.\s)/u', $plain_text ) ) {
            $tag       = 'h3';
            $classes[] = 'regolamenti-section__subheading';
        } elseif ( preg_match( '/^(?:\d+\.\s(?!\d)|[a-z]\.\s|- )/u', $plain_text ) ) {
            $classes[] = 'regolamenti-section__paragraph--compact';
        }

        printf(
            '<%1$s class="%2$s">%3$s</%1$s>',
            esc_attr( $tag ),
            esc_attr( implode( ' ', $classes ) ),
            wp_kses_post( $render_block_text( $block ) )
        );
    }
};
?>

<main class="wp-site-blocks page-regolamenti">

    <h1 class="wp-block-post-title"><?php echo esc_html( $data['title'] ); ?></h1>

    <nav class="regolamenti-nav" aria-label="Sezioni della pagina">
        <?php foreach ( $data['navigation'] as $item ) : ?>
            <a class="regolamenti-nav__link" href="<?php echo esc_url( $item['target'] ); ?>">
                <?php echo esc_html( $item['label'] ); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="regolamenti-intro">
        <p><?php echo esc_html( $data['intro'] ); ?></p>
    </div>

    <?php foreach ( $data['sections'] as $section ) : ?>
        <section
            id="<?php echo esc_attr( $section['id'] ); ?>"
            class="regolamenti-section regolamenti-section--<?php echo esc_attr( sanitize_html_class( $section['id'] ) ); ?>"
            aria-labelledby="regolamenti-<?php echo esc_attr( sanitize_html_class( $section['id'] ) ); ?>-title"
        >
            <h2 id="regolamenti-<?php echo esc_attr( sanitize_html_class( $section['id'] ) ); ?>-title" class="regolamenti-section__title">
                <?php echo esc_html( $section['title'] ); ?>
            </h2>

            <div class="regolamenti-section__body">
                <?php $render_section_body( $section['content'], $section['id'] ); ?>
            </div>
        </section>
    <?php endforeach; ?>

</main>

<?php get_footer(); ?>
