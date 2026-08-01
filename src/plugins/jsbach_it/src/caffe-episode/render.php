<?php
/**
 * Render callback for jsbach_it/caffe-episode block.
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Inner block content (unused).
 */
$number    = isset( $attributes['number'] ) ? (int) $attributes['number'] : 0;
$title     = isset( $attributes['title'] ) ? $attributes['title'] : '';
$subtitle  = isset( $attributes['subtitle'] ) ? $attributes['subtitle'] : '';
$guest     = isset( $attributes['guest'] ) ? $attributes['guest'] : '';
$conducono = isset( $attributes['conducono'] ) ? $attributes['conducono'] : '';
$image_url = isset( $attributes['imageUrl'] ) ? $attributes['imageUrl'] : '';
$yt_url    = isset( $attributes['youtubeUrl'] ) ? $attributes['youtubeUrl'] : '';
?>
<div class="caffe-episode-card">
    <?php if ( $image_url ) : ?>
    <a class="caffe-episode-thumbnail" href="<?php echo esc_url( $yt_url ); ?>" target="_blank" rel="noopener">
        <img
            src="<?php echo esc_url( $image_url ); ?>"
            alt="<?php echo esc_attr( $title ); ?>"
            loading="lazy"
            width="304"
            height="199"
        />
    </a>
    <?php endif; ?>
    <div class="caffe-episode-info">
        <h2 class="caffe-episode-title"><?php echo esc_html( $title ); ?></h2>
        <?php if ( $subtitle ) : ?>
        <p class="caffe-episode-subtitle"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>
        <?php if ( $guest ) : ?>
        <p class="caffe-episode-guest"><?php echo esc_html( $guest ); ?></p>
        <?php endif; ?>
        <?php if ( $conducono ) : ?>
        <p class="caffe-episode-conducono"><?php echo esc_html( $conducono ); ?></p>
        <?php endif; ?>
    </div>
</div>
