<?php
/**
 * Render callback for jsbach/side-heading block.
 *
 * @var array  $attributes Block attributes.
 */
$title = isset( $attributes['title'] ) ? $attributes['title'] : '';
$level = isset( $attributes['level'] ) ? $attributes['level'] : 'h2';

$allowed = [ 'h2', 'h3', 'h4' ];
if ( ! in_array( $level, $allowed, true ) ) {
	$level = 'h2';
}

if ( ! $title ) {
	return;
}
?>
<<?php echo esc_attr( $level ); ?> class="jsbach-side-heading"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $level ); ?>>
