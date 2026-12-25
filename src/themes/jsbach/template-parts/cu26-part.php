<?php
// Shared layout of the Clavier-Übung part pages (/bach300/cu26-1 to cu26-4).
// $args['data_file']: file name in the jsbach_it plugin's data folder.
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/' . $args['data_file'];

/**
 * Render a grid of square image tiles.
 */
$render_link_tiles = static function ( array $items, $new_tab = false ) {
    ?>
    <div class="bach300-cu26-tiles">
        <?php foreach ( $items as $item ) : ?>
            <a
                class="bach300-cu26-tile"
                href="<?php echo esc_url( $item['url'] ); ?>"
                <?php echo $new_tab ? 'target="_blank" rel="noopener"' : ''; ?>
            >
                <img
                    src="<?php echo esc_url( $item['image'] ); ?>"
                    alt="<?php echo esc_attr( $item['alt'] ); ?>"
                    loading="lazy"
                    decoding="async"
                >
            </a>
        <?php endforeach; ?>
    </div>
    <?php
};
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cu26 page-bach300-cu26-part">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cu26-banner">
        <?php jsbach_banner_picture( $data['banner'] ); ?>
    </figure>

    <div class="bach300-child-content">
        <section class="chi-siamo-wrapper bach300-cu26-intro">
            <div class="chi-siamo-text">
                <?php foreach ( $data['intro'] as $paragraph ) : ?>
                    <p><?php echo wp_kses_post( $paragraph ); ?></p>
                <?php endforeach; ?>
            </div>
        </section>

        <?php foreach ( $data['tile_sections'] as $section ) : ?>
            <section class="chi-siamo-wrapper bach300-cu26-section">
                <h2 class="chi-siamo-title"><?php echo esc_html( $section['title'] ); ?></h2>
                <div class="chi-siamo-text">
                    <div class="bach300-cu26-tiles">
                        <?php foreach ( $section['items'] as $item ) : ?>
                            <button
                                type="button"
                                class="bach300-cu26-tile bach300-cu26-tile--button"
                                data-dialog-trigger="<?php echo esc_attr( $item['modal_id'] ); ?>"
                                aria-haspopup="dialog"
                            >
                                <img
                                    src="<?php echo esc_url( $item['image'] ); ?>"
                                    alt="<?php echo esc_attr( $item['alt'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <?php if ( ! empty( $data['interviews'] ) ) : ?>
        <section class="chi-siamo-wrapper bach300-cu26-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['interviews']['title'] ); ?></h2>
            <div class="chi-siamo-text">
                <div class="bach300-cu26-1-videos">
                    <?php foreach ( $data['interviews']['items'] as $item ) : ?>
                        <a class="bach300-cu26-1-video" href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener">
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
        <?php endif; ?>

        <?php if ( ! empty( $data['rubriche'] ) ) : ?>
        <section class="chi-siamo-wrapper bach300-cu26-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['rubriche']['title'] ); ?></h2>
            <div class="chi-siamo-text">
                <?php $render_link_tiles( $data['rubriche']['items'] ); ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( ! empty( $data['initiatives'] ) ) : ?>
            <section class="chi-siamo-wrapper bach300-cu26-section">
                <h2 class="chi-siamo-title"><?php echo esc_html( $data['initiatives']['title'] ); ?></h2>
                <div class="chi-siamo-text">
                    <?php foreach ( $data['initiatives']['items'] as $event ) : ?>
                        <div class="bach300-cu26-1-event">
                            <p class="bach300-cu26-1-event__date"><?php echo esc_html( $event['date'] ); ?></p>
                            <p><?php echo wp_kses_post( $event['location'] ); ?></p>
                            <p class="bach300-cu26-1-event__title"><?php echo esc_html( $event['title'] ); ?></p>
                            <?php foreach ( $event['lines'] as $line ) : ?>
                                <p><?php echo esc_html( $line ); ?></p>
                            <?php endforeach; ?>
                            <p class="bach300-cu26-1-event__note"><?php echo esc_html( $event['note'] ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( ! empty( $data['concerts'] ) ) : ?>
        <section class="chi-siamo-wrapper bach300-cu26-section">
            <h2 class="chi-siamo-title"><?php echo esc_html( $data['concerts']['title'] ); ?></h2>
            <div class="chi-siamo-text">
                <?php foreach ( $data['concerts']['items'] as $concert ) : ?>
                    <article class="bach300-cu26-1-concert">
                        <p class="bach300-cu26-1-concert__date"><?php echo esc_html( $concert['date'] ); ?></p>
                        <p><?php echo esc_html( $concert['place'] ); ?></p>
                        <p><?php echo esc_html( $concert['performer'] ); ?></p>
                        <p><?php echo esc_html( $concert['program'] ); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php foreach ( $data['tile_sections'] as $section ) : ?>
            <?php foreach ( $section['items'] as $item ) : ?>
                <dialog id="<?php echo esc_attr( $item['modal_id'] ); ?>" class="bach300-cu26-modal">
                    <div class="bach300-cu26-modal__inner">
                        <form method="dialog" class="bach300-cu26-modal__close-form">
                            <button type="submit" class="bach300-cu26-modal__close" aria-label="Chiudi">
                                ×
                            </button>
                        </form>
                        <h2 class="bach300-cu26-modal__title"><?php echo wp_kses_post( $item['modal_title'] ); ?></h2>
                        <div class="bach300-cu26-modal__body">
                            <?php echo wp_kses_post( $item['modal_body'] ); ?>
                        </div>
                    </div>
                </dialog>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-dialog-trigger]').forEach((trigger) => {
    const dialog = document.getElementById(trigger.dataset.dialogTrigger);

    if (!dialog) {
      return;
    }

    trigger.addEventListener('click', () => {
      dialog.showModal();
    });

    dialog.addEventListener('click', (event) => {
      const bounds = dialog.getBoundingClientRect();
      const insideDialog =
        event.clientX >= bounds.left &&
        event.clientX <= bounds.right &&
        event.clientY >= bounds.top &&
        event.clientY <= bounds.bottom;

      if (!insideDialog) {
        dialog.close();
      }
    });
  });
});
</script>

<?php get_footer(); ?>
