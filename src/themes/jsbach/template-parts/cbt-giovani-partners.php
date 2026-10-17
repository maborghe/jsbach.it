<?php
/**
 * Organiser / collaborator logo rows shared by the CBT Giovani pages.
 */
$groups = require WP_PLUGIN_DIR . '/jsbach_it/data/bach300-cbt22-cbt-giovani-partners.php';
?>
<?php foreach ( $groups as $group ) : ?>
    <section class="chi-siamo-wrapper cbt-giovani-partners">
        <h2 class="chi-siamo-title"><?php echo wp_kses( $group['title'], [ 'br' => [] ] ); ?></h2>
        <div class="chi-siamo-text cbt-giovani-logos">
            <?php foreach ( $group['logos'] as $logo ) : ?>
                <img
                    src="<?php echo esc_url( $logo['src'] ); ?>"
                    alt="<?php echo esc_attr( $logo['alt'] ); ?>"
                    width="<?php echo (int) $logo['width']; ?>"
                    height="<?php echo (int) $logo['height']; ?>"
                    loading="lazy"
                    decoding="async"
                >
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>
