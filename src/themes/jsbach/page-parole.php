<?php
/*
Template Name: Parole
*/
get_header();
?>

<?php if ( function_exists( 'jsbach_it_parole_render_archive_page' ) ) : ?>
    <?php jsbach_it_parole_render_archive_page(); ?>
<?php else : ?>
    <main class="wp-site-blocks page-parole">
        <p class="parole-empty">La pagina Parole non e' disponibile: il plugin JSBach.it non e' attivo.</p>
    </main>
<?php endif; ?>

<?php get_footer(); ?>
