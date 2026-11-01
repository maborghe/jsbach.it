<?php
/*
Template Name: Convegno CBT – Programma
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22-convegno-programma.php';

$bi = static function ( $text ) {
    get_template_part( 'template-parts/convegno-bilingual', null, [ 'text' => $text ] );
};
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cbt22-cbt-giovani page-bach300-cbt22-convegno page-bach300-cbt22-convegno-programma">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cbt22-banner">
        <?php jsbach_banner_picture( $data['banner'] ); ?>
    </figure>

    <div class="bach300-child-content">
        <?php get_template_part( 'template-parts/cbt-giovani-hero', null, [ 'hero' => $data['hero'] ] ); ?>

        <section class="chi-siamo-wrapper cbt-giovani-intro">
            <div class="chi-siamo-text">
                <p class="cbt-giovani-lead"><?php echo esc_html( $data['lead'] ); ?></p>
                <p><a class="convegno-pdf-link" href="<?php echo esc_url( $data['pdf']['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $data['pdf']['label'] ); ?></a></p>
            </div>
        </section>

        <?php foreach ( $data['days'] as $day ) : ?>
            <section class="convegno-day">
                <h2 class="convegno-day__date"><?php $bi( $day['date'] ); ?></h2>
                <p class="convegno-day__venue"><?php echo esc_html( $day['venue'] ); ?></p>

                <?php foreach ( $day['items'] as $item ) : ?>
                    <div class="convegno-item">
                        <h3 class="convegno-item__title">
                            <span class="convegno-item__time"><?php echo esc_html( $item['time'] ); ?></span>
                            <?php $bi( $item['title'] ); ?>
                        </h3>

                        <?php if ( ! empty( $item['venue'] ) ) : ?>
                            <p class="convegno-item__venue"><?php echo esc_html( $item['venue'] ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! empty( $item['chair'] ) ) : ?>
                            <p class="convegno-item__chair">Chair: <?php echo esc_html( $item['chair'] ); ?></p>
                        <?php endif; ?>

                        <?php foreach ( $item['talks'] ?? [] as $talk ) : ?>
                            <div class="convegno-talk">
                                <?php if ( ! empty( $talk['speaker'] ) ) : ?>
                                    <p class="convegno-talk__speaker"><?php echo esc_html( $talk['speaker'] ); ?></p>
                                <?php endif; ?>
                                <p class="convegno-talk__title"><?php $bi( $talk['title'] ); ?></p>
                                <?php foreach ( $talk['lines'] ?? [] as $line ) : ?>
                                    <p class="convegno-talk__line"><?php $bi( $line ); ?></p>
                                <?php endforeach; ?>
                                <?php if ( ! empty( $talk['link'] ) ) : ?>
                                    <p class="convegno-talk__line"><a class="convegno-pdf-link" href="<?php echo esc_url( $talk['link']['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php $bi( $talk['link']['label'] ); ?></a></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endforeach; ?>
    </div>

</main>

<?php get_footer(); ?>
