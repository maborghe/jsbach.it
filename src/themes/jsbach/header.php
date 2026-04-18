<?php
// Pre-render the header block so its styles are enqueued before wp_head() fires.
$header_template = get_block_template( get_stylesheet() . '//header', 'wp_template_part' );
$header_html     = ( $header_template && ! empty( $header_template->content ) )
    ? do_blocks( $header_template->content )
    : '';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html( wp_get_document_title() ); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="wp-site-blocks">
<header class="wp-block-template-part">
<?php echo $header_html; ?>
</header>
