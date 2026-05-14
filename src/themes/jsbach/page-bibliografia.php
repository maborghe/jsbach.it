<?php
/*
Template Name: Bibliografia
*/
get_header();
?>

<?php if ( function_exists( 'jsbach_it_bibliografia_render_page' ) ) : ?>
    <?php jsbach_it_bibliografia_render_page(); ?>
<?php else : ?>
    <main class="wp-site-blocks page-bibliografia">
        <p class="bibliografia-empty">La bibliografia non e' disponibile: il plugin JSBach.it non e' attivo.</p>
    </main>
<?php endif; ?>

<?php get_footer(); ?>
