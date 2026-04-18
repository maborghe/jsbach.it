<?php
/*
Template Name: Bach300
*/
get_header();

$cards = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300.php';
?>

<main class="wp-site-blocks page-bach300">

    <h1 class="bach300-page-title">300 anni di Bach</h1>

    <p class="bach300-intro">Da secoli ci si stupisce di fronte all&#8217;immortalità della musica di J. S. Bach, studiandola, ascoltandola, suonandola e riscoprendola giorno dopo giorno. JSBach.it &#8211; Società Bachiana Italiana ha scelto di celebrarla ripercorrendo nel corso dei prossimi anni una lunga serie di anniversari, attraverso i quali ricostruire una sezione significativa della carriera e della produzione musicale di Bach.</p>

    <?php if ( ! empty( $cards ) ) : ?>
    <div class="bach300-grid">
        <?php foreach ( $cards as $card ) : ?>
        <a class="bach300-card" href="<?php echo esc_url( $card['link'] ); ?>">
            <img
                src="<?php echo esc_url( $card['image'] ); ?>"
                alt="<?php echo esc_attr( html_entity_decode( $card['alt'], ENT_QUOTES ) ); ?>"
                loading="lazy"
                decoding="async"
            >
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
