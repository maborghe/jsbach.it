<?php
/*
Template Name: Parole Entry
*/
get_header();
?>

<?php if ( function_exists( 'jsbach_it_parole_render_entry_page' ) ) : ?>
    <?php jsbach_it_parole_render_entry_page(); ?>
<?php else : ?>
    <main class="wp-site-blocks page-parole-entry">
        <p class="parole-empty">La voce Parole non e' disponibile: il plugin JSBach.it non e' attivo.</p>
    </main>
<?php endif; ?>

<?php get_footer(); ?>
