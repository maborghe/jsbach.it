<?php
/**
 * Renders an Italian | English string pair.
 *
 * @var array $args { 'text' => string|array [ it, en ] }
 */
$text = (array) $args['text'];
?>
<span class="convegno-it"><?php echo esc_html( $text[0] ); ?></span><?php if ( ! empty( $text[1] ) ) : ?> <span class="convegno-sep">|</span> <span class="convegno-en"><?php echo esc_html( $text[1] ); ?></span><?php endif; ?>
