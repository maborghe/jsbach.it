<?php
/*
Template Name: Collaborazioni
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/collaborazioni.php';
?>

<main class="wp-site-blocks page-collaborazioni">

    <h1 class="wp-block-post-title collaborazioni-page-title"><?php echo esc_html( $data['title'] ); ?></h1>

    <div class="collaborazioni-intro">
        <p class="collaborazioni-intro__text">
            <?php echo esc_html( $data['intro']['text'] ); ?>
            <a href="<?php echo esc_url( $data['intro']['link']['url'] ); ?>"><?php echo esc_html( $data['intro']['link']['label'] ); ?></a>!
        </p>
    </div>

    <ul class="collaborazioni-list">
        <?php foreach ( $data['items'] as $index => $item ) : ?>
            <li class="collaborazioni-item">
                <a class="collaborazioni-item__link" href="<?php echo esc_url( $item['url'] ); ?>">
                    <img
                        class="collaborazioni-item__image"
                        src="<?php echo esc_url( $item['image']['src'] ); ?>"
                        alt="<?php echo esc_attr( $item['image']['alt'] ); ?>"
                        width="99"
                        height="99"
                        loading="<?php echo esc_attr( $index < 6 ? 'eager' : 'lazy' ); ?>"
                        decoding="async"
                    >
                    <span class="collaborazioni-item__name"><?php echo esc_html( $item['name'] ); ?></span>
                    <svg class="collaborazioni-item__chevron" viewBox="0 0 60 60" aria-hidden="true" focusable="false">
                        <path d="M46.5 28.9L20.6 3c-.6-.6-1.6-.6-2.2 0l-4.8 4.8c-.6.6-.6 1.6 0 2.2l19.8 20-19.9 19.9c-.6.6-.6 1.6 0 2.2l4.8 4.8c.6.6 1.6.6 2.2 0l21-21 4.8-4.8c.8-.6.8-1.6.2-2.2z"></path>
                    </svg>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

</main>

<?php get_footer(); ?>
