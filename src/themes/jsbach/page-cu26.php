<?php
/*
Template Name: CÜ26
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cu26.php';
?>

<main class="wp-site-blocks page-bach300-child page-bach300-cu26">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-cu26-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="bach300-child-content">
        <section class="chi-siamo-wrapper bach300-cu26-intro">
            <div class="chi-siamo-text">
                <?php foreach ( $data['intro'] as $paragraph ) : ?>
                    <p><?php echo wp_kses_post( $paragraph ); ?></p>
                <?php endforeach; ?>

                <?php if ( ! empty( $data['links'] ) ) : ?>
                    <div class="bach300-child-links bach300-cu26-links">
                        <?php foreach ( $data['links'] as $link ) : ?>
                            <a class="bach300-child-link" href="<?php echo esc_url( $link['url'] ); ?>">
                                <span class="bach300-child-link__inner">
                                    <span class="bach300-child-link__label"><?php echo wp_kses_post( $link['label'] ); ?></span>
                                    <span class="bach300-child-link__icon" aria-hidden="true">
                                        <svg viewBox="0 0 60 60" role="presentation" focusable="false">
                                            <path d="M46.5 28.9L20.6 3c-.6-.6-1.6-.6-2.2 0l-4.8 4.8c-.6.6-.6 1.6 0 2.2l19.8 20-19.9 19.9c-.6.6-.6 1.6 0 2.2l4.8 4.8c.6.6 1.6.6 2.2 0l21-21 4.8-4.8c.8-.6.8-1.6.2-2.2z"></path>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php foreach ( $data['sections'] as $section ) : ?>
            <section class="chi-siamo-wrapper bach300-cu26-section">
                <h2 class="chi-siamo-title"><?php echo esc_html( $section['title'] ); ?></h2>
                <div class="chi-siamo-text">
                    <div class="bach300-cu26-tiles">
                        <?php foreach ( $section['items'] as $item ) : ?>
                            <?php if ( 'modal' === $item['type'] ) : ?>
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
                            <?php else : ?>
                                <a
                                    class="bach300-cu26-tile"
                                    href="<?php echo esc_url( $item['url'] ); ?>"
                                >
                                    <img
                                        src="<?php echo esc_url( $item['image'] ); ?>"
                                        alt="<?php echo esc_attr( $item['alt'] ); ?>"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <?php foreach ( $data['sections'] as $section ) : ?>
            <?php foreach ( $section['items'] as $item ) : ?>
                <?php if ( 'modal' !== $item['type'] ) : ?>
                    <?php continue; ?>
                <?php endif; ?>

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
