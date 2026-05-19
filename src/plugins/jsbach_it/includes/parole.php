<?php
/**
 * Parole archive and entry rendering helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const JSBACH_IT_PAROLE_ITEMS_PER_PAGE = 12;

add_action( 'init', 'jsbach_it_parole_bootstrap', 20 );
add_action( 'admin_notices', 'jsbach_it_parole_admin_notice' );

function jsbach_it_parole_activate() {
    jsbach_it_parole_bootstrap();
}

function jsbach_it_parole_bootstrap() {
    static $bootstrapped = false;

    if ( $bootstrapped ) {
        return;
    }

    $bootstrapped = true;

    delete_option( 'jsbach_it_parole_last_error' );

    $config = jsbach_it_parole_config();

    if ( is_wp_error( $config ) ) {
        jsbach_it_parole_record_error( $config->get_error_message() );
        return;
    }

    $result = jsbach_it_collection_pages_sync( $config );

    if ( is_wp_error( $result ) ) {
        jsbach_it_parole_record_error( $result->get_error_message() );
    }
}

function jsbach_it_parole_config() {
    static $config = null;

    if ( null !== $config ) {
        return $config;
    }

    $config = jsbach_it_collection_pages_register(
        [
            'key'              => 'parole',
            'base_path'        => 'parole',
            'archive_title'    => 'Parole di JSBach.it',
            'archive_template' => 'page-parole.php',
            'entry_template'   => 'page-parole-entry.php',
            'data_file'        => JSBACH_IT_PLUGIN_DIR . 'data/parole.php',
        ]
    );

    return $config;
}

function jsbach_it_parole_collection() {
    $config = jsbach_it_parole_config();

    if ( is_wp_error( $config ) ) {
        return $config;
    }

    return jsbach_it_collection_pages_load( $config );
}

function jsbach_it_parole_archive_url() {
    $config = jsbach_it_parole_config();

    if ( is_wp_error( $config ) ) {
        return home_url( '/' );
    }

    return jsbach_it_collection_pages_url( $config['base_path'] );
}

function jsbach_it_parole_request_int( $key, $default ) {
    if ( ! isset( $_GET[ $key ] ) ) {
        return (int) $default;
    }

    return max( 1, (int) $_GET[ $key ] );
}

function jsbach_it_parole_archive_state() {
    return [
        'page' => jsbach_it_parole_request_int( 'parole_paged', 1 ),
    ];
}

function jsbach_it_parole_render_archive_page() {
    jsbach_it_parole_bootstrap();

    $collection = jsbach_it_parole_collection();

    if ( is_wp_error( $collection ) ) {
        jsbach_it_parole_render_message(
            'page-parole',
            'La pagina Parole non e\' disponibile: ' . $collection->get_error_message()
        );

        return;
    }

    $state      = jsbach_it_parole_archive_state();
    $pagination = jsbach_it_collection_pages_paginate_entries(
        $collection['entries'],
        $state['page'],
        JSBACH_IT_PAROLE_ITEMS_PER_PAGE
    );
    ?>
    <main class="wp-site-blocks page-parole">
        <div class="parole-shell">
            <h1 class="parole-title"><?php echo esc_html( $collection['title'] ); ?></h1>

            <?php if ( ! empty( $pagination['items'] ) ) : ?>
                <div class="parole-grid">
                    <?php foreach ( $pagination['items'] as $entry ) : ?>
                        <article class="parole-card">
                            <a class="parole-card__image-link" href="<?php echo esc_url( $entry['url'] ); ?>">
                                <img
                                    class="parole-card__image"
                                    src="<?php echo esc_url( $entry['image'] ); ?>"
                                    alt="<?php echo esc_attr( isset( $entry['image_alt'] ) ? $entry['image_alt'] : $entry['title'] ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>

                            <h2 class="parole-card__title">
                                <a class="parole-card__title-link" href="<?php echo esc_url( $entry['url'] ); ?>">
                                    <?php echo esc_html( $entry['title'] ); ?>
                                </a>
                            </h2>

                            <p class="parole-card__more">
                                <a class="parole-card__more-link" href="<?php echo esc_url( $entry['url'] ); ?>">Leggi di piu'</a>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php jsbach_it_parole_render_archive_pagination( $pagination ); ?>
            <?php else : ?>
                <p class="parole-empty">Nessuna voce disponibile.</p>
            <?php endif; ?>
        </div>
    </main>
    <?php
}

function jsbach_it_parole_render_archive_pagination( array $pagination ) {
    if ( $pagination['total_pages'] < 2 ) {
        return;
    }

    $base_url = remove_query_arg( 'parole_paged', jsbach_it_parole_archive_url() );
    ?>
    <nav class="parole-pagination" aria-label="Paginazione parole">
        <ul class="parole-pagination__list">
            <li class="parole-pagination__item parole-pagination__item--prev">
                <?php if ( $pagination['page'] > 1 ) : ?>
                    <a class="parole-pagination__link" href="<?php echo esc_url( add_query_arg( 'parole_paged', $pagination['page'] - 1, $base_url ) ); ?>" aria-label="Pagina precedente">&lsaquo;</a>
                <?php else : ?>
                    <span class="parole-pagination__link parole-pagination__link--disabled" aria-hidden="true">&lsaquo;</span>
                <?php endif; ?>
            </li>

            <?php for ( $page = 1; $page <= $pagination['total_pages']; $page++ ) : ?>
                <li class="parole-pagination__item">
                    <?php if ( $page === $pagination['page'] ) : ?>
                        <span class="parole-pagination__link parole-pagination__link--current"><?php echo esc_html( $page ); ?></span>
                    <?php else : ?>
                        <a class="parole-pagination__link" href="<?php echo esc_url( add_query_arg( 'parole_paged', $page, $base_url ) ); ?>"><?php echo esc_html( $page ); ?></a>
                    <?php endif; ?>
                </li>
            <?php endfor; ?>

            <li class="parole-pagination__item parole-pagination__item--next">
                <?php if ( $pagination['page'] < $pagination['total_pages'] ) : ?>
                    <a class="parole-pagination__link" href="<?php echo esc_url( add_query_arg( 'parole_paged', $pagination['page'] + 1, $base_url ) ); ?>" aria-label="Pagina successiva">&rsaquo;</a>
                <?php else : ?>
                    <span class="parole-pagination__link parole-pagination__link--disabled" aria-hidden="true">&rsaquo;</span>
                <?php endif; ?>
            </li>
        </ul>
    </nav>
    <?php
}

function jsbach_it_parole_render_entry_page() {
    jsbach_it_parole_bootstrap();

    $collection = jsbach_it_parole_collection();

    if ( is_wp_error( $collection ) ) {
        jsbach_it_parole_render_message(
            'page-parole-entry',
            'La voce Parole non e\' disponibile: ' . $collection->get_error_message()
        );

        return;
    }

    $entry = jsbach_it_collection_pages_current_entry( 'parole' );

    if ( ! $entry ) {
        jsbach_it_parole_render_message( 'page-parole-entry', 'La voce richiesta non e\' disponibile.' );
        return;
    }

    $previous = jsbach_it_collection_pages_adjacent_entry( $collection, $entry, 'previous' );
    $next     = jsbach_it_collection_pages_adjacent_entry( $collection, $entry, 'next' );
    $badge    = isset( $collection['badge'] ) && is_array( $collection['badge'] ) ? $collection['badge'] : [];
    ?>
    <main class="wp-site-blocks page-parole-entry">
        <div class="parole-entry-shell">
            <p class="parole-entry-back">
                <a class="parole-entry-back__link" href="<?php echo esc_url( jsbach_it_parole_archive_url() ); ?>">&lt; Torna indietro</a>
            </p>

            <h1 class="parole-entry-title"><?php echo esc_html( $entry['title'] ); ?></h1>

            <div class="parole-entry-content">
                <?php foreach ( $entry['body'] as $paragraph ) : ?>
                    <p class="parole-entry-paragraph"><?php echo esc_html( $paragraph ); ?></p>
                <?php endforeach; ?>

                <?php if ( ! empty( $entry['byline'] ) ) : ?>
                    <p class="parole-entry-byline"><?php echo esc_html( $entry['byline'] ); ?></p>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $badge['src'] ) ) : ?>
                <p class="parole-entry-badge">
                    <img
                        src="<?php echo esc_url( $badge['src'] ); ?>"
                        alt="<?php echo esc_attr( isset( $badge['alt'] ) ? $badge['alt'] : '' ); ?>"
                        loading="lazy"
                        decoding="async"
                    >
                </p>
            <?php endif; ?>

            <nav class="parole-entry-nav" aria-label="Navigazione tra le voci">
                <div class="parole-entry-nav__item parole-entry-nav__item--prev">
                    <?php if ( $previous ) : ?>
                        <a class="parole-entry-nav__link" href="<?php echo esc_url( $previous['url'] ); ?>">&lt; Precedente</a>
                    <?php else : ?>
                        <span class="parole-entry-nav__link parole-entry-nav__link--disabled">&lt; Precedente</span>
                    <?php endif; ?>
                </div>

                <div class="parole-entry-nav__item parole-entry-nav__item--next">
                    <?php if ( $next ) : ?>
                        <a class="parole-entry-nav__link" href="<?php echo esc_url( $next['url'] ); ?>">Successivo &gt;</a>
                    <?php else : ?>
                        <span class="parole-entry-nav__link parole-entry-nav__link--disabled">Successivo &gt;</span>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </main>
    <?php
}

function jsbach_it_parole_render_message( $page_class, $message ) {
    ?>
    <main class="wp-site-blocks <?php echo esc_attr( $page_class ); ?>">
        <p class="parole-empty"><?php echo esc_html( $message ); ?></p>
    </main>
    <?php
}

function jsbach_it_parole_record_error( $message ) {
    update_option( 'jsbach_it_parole_last_error', (string) $message );
    error_log( 'JSBach.it Parole: ' . $message );
}

function jsbach_it_parole_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $message = get_option( 'jsbach_it_parole_last_error' );

    if ( ! $message ) {
        return;
    }
    ?>
    <div class="notice notice-error">
        <p><?php echo esc_html( $message ); ?></p>
    </div>
    <?php
}
