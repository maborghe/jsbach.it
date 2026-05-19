<?php
/*
Template Name: Concerti
*/
get_header();
?>

<?php if ( function_exists( 'jsbach_it_concerti_render_page' ) ) : ?>
    <?php jsbach_it_concerti_render_page(); ?>
<?php else : ?>
    <main class="wp-site-blocks page-concerti">
        <p class="concerti-empty">La pagina Concerti non e' disponibile: il plugin JSBach.it non e' attivo.</p>
    </main>
<?php endif; ?>

<?php get_footer(); ?>
