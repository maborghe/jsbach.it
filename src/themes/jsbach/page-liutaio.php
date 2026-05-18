<?php
/*
Template Name: JP24 Mostra Liutaio
*/
get_header();

$data = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-jp24-mostra-liutaio.php';

$render_eye_icon = static function() : void {
    ?>
    <svg viewBox="0 0 24 24" role="presentation" focusable="false">
        <path d="M12 5C5.4 5 1.7 10.4 1.3 11.1a1.64 1.64 0 0 0 0 1.8C1.7 13.6 5.4 19 12 19s10.3-5.4 10.7-6.1a1.64 1.64 0 0 0 0-1.8C22.3 10.4 18.6 5 12 5Zm0 11.4A4.4 4.4 0 1 1 16.4 12 4.4 4.4 0 0 1 12 16.4Z"></path>
        <circle cx="12" cy="12" r="2.4"></circle>
    </svg>
    <?php
};
?>

<main class="wp-site-blocks page-bach300-child page-bach300-jp24-mostra-subpage page-bach300-jp24-mostra-liutaio">

    <h1 class="screen-reader-text"><?php echo esc_html( $data['title'] ); ?></h1>

    <figure class="bach300-child-banner bach300-jp24-mostra-subpage-banner">
        <img
            src="<?php echo esc_url( $data['banner']['src'] ); ?>"
            alt="<?php echo esc_attr( $data['banner']['alt'] ); ?>"
            loading="eager"
            decoding="async"
        >
    </figure>

    <div class="bach300-child-content">
        <article class="bach300-jp24-mostra-subpage__content">
            <a class="bach300-jp24-mostra-subpage__back" href="<?php echo esc_url( $data['back_link']['url'] ); ?>">
                <?php echo esc_html( $data['back_link']['label'] ); ?>
            </a>

            <h2 class="bach300-jp24-mostra-subpage__title"><?php echo esc_html( $data['title'] ); ?></h2>

            <section class="bach300-jp24-mostra-liutaio__section" aria-labelledby="bach300-jp24-mostra-liutaio-lead-title">
                <h3 id="bach300-jp24-mostra-liutaio-lead-title" class="bach300-jp24-mostra-liutaio__lead">
                    <?php echo esc_html( $data['lead_title'] ); ?>
                </h3>

                <div class="bach300-jp24-mostra-subpage__body">
                    <?php foreach ( $data['content'] as $block ) : ?>
                        <?php if ( 'example' === $block['type'] ) : ?>
                            <figure class="bach300-jp24-mostra-liutaio__example">
                                <button
                                    type="button"
                                    class="bach300-jp24-mostra-liutaio__example-button"
                                    data-bach300-dialog-trigger="<?php echo esc_attr( $block['modal_id'] ); ?>"
                                    data-bach300-dialog-fallback="<?php echo esc_url( $block['image']['src'] ); ?>"
                                    aria-haspopup="dialog"
                                    aria-label="<?php echo esc_attr( $block['button_label'] ); ?>"
                                >
                                    <img
                                        src="<?php echo esc_url( $block['image']['src'] ); ?>"
                                        alt="<?php echo esc_attr( $block['image']['alt'] ); ?>"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    <span class="bach300-jp24-mostra-liutaio__example-eye" aria-hidden="true">
                                        <?php $render_eye_icon(); ?>
                                    </span>
                                </button>
                            </figure>
                        <?php elseif ( 'illustration' === $block['type'] ) : ?>
                            <figure class="bach300-jp24-mostra-liutaio__illustration">
                                <img
                                    src="<?php echo esc_url( $block['image']['src'] ); ?>"
                                    alt="<?php echo esc_attr( $block['image']['alt'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <figcaption class="bach300-jp24-mostra-liutaio__caption">
                                    <?php echo esc_html( $block['caption'] ); ?>
                                </figcaption>
                            </figure>
                        <?php else : ?>
                            <p class="bach300-jp24-mostra-subpage__paragraph"><?php echo wp_kses_post( $block['html'] ); ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        </article>

        <?php foreach ( $data['content'] as $block ) : ?>
            <?php if ( 'example' !== $block['type'] ) : ?>
                <?php continue; ?>
            <?php endif; ?>

            <dialog
                id="<?php echo esc_attr( $block['modal_id'] ); ?>"
                class="bach300-jp24-mostra-liutaio__dialog"
                aria-labelledby="<?php echo esc_attr( $block['modal_id'] . '-title' ); ?>"
            >
                <div class="bach300-jp24-mostra-liutaio__dialog-inner">
                    <form method="dialog" class="bach300-jp24-mostra-liutaio__dialog-close-form">
                        <button type="submit" class="bach300-jp24-mostra-liutaio__dialog-close" aria-label="Chiudi">
                            ×
                        </button>
                    </form>

                    <p id="<?php echo esc_attr( $block['modal_id'] . '-title' ); ?>" class="screen-reader-text">
                        <?php echo esc_html( $block['dialog_title'] ); ?>
                    </p>

                    <img
                        class="bach300-jp24-mostra-liutaio__dialog-image"
                        src="<?php echo esc_url( $block['image']['src'] ); ?>"
                        alt="<?php echo esc_attr( $block['image']['alt'] ); ?>"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
            </dialog>
        <?php endforeach; ?>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-bach300-dialog-trigger]').forEach((trigger) => {
    const dialog = document.getElementById(trigger.dataset.bach300DialogTrigger);
    const fallbackUrl = trigger.dataset.bach300DialogFallback;

    if (!dialog || typeof dialog.showModal !== 'function') {
      trigger.addEventListener('click', () => {
        if (fallbackUrl) {
          window.open(fallbackUrl, '_blank', 'noopener');
        }
      });
      return;
    }

    trigger.addEventListener('click', () => {
      dialog.showModal();
    });

    dialog.addEventListener('click', (event) => {
      const bounds = dialog.getBoundingClientRect();
      const clickedInsideDialog =
        event.clientX >= bounds.left &&
        event.clientX <= bounds.right &&
        event.clientY >= bounds.top &&
        event.clientY <= bounds.bottom;

      if (!clickedInsideDialog) {
        dialog.close();
      }
    });
  });
});
</script>

<?php get_footer(); ?>
