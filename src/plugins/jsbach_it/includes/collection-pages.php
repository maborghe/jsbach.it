<?php
/**
 * Shared helpers for collection-backed page groups.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter( 'request', 'jsbach_it_collection_pages_filter_request' );
add_filter( 'redirect_canonical', 'jsbach_it_collection_pages_filter_redirect_canonical', 10, 2 );

function jsbach_it_collection_pages_register( array $config ) {
    global $jsbach_it_collection_pages_registry;

    if ( ! isset( $jsbach_it_collection_pages_registry ) || ! is_array( $jsbach_it_collection_pages_registry ) ) {
        $jsbach_it_collection_pages_registry = [];
    }

    $key = isset( $config['key'] ) ? sanitize_key( $config['key'] ) : '';

    if ( '' === $key ) {
        return new WP_Error( 'jsbach_it_collection_pages_missing_key', 'Collection config is missing a valid key.' );
    }

    $base_path        = jsbach_it_collection_pages_normalize_path( isset( $config['base_path'] ) ? $config['base_path'] : '' );
    $archive_template = isset( $config['archive_template'] ) ? trim( (string) $config['archive_template'] ) : '';
    $entry_template   = isset( $config['entry_template'] ) ? trim( (string) $config['entry_template'] ) : '';
    $data_file        = isset( $config['data_file'] ) ? (string) $config['data_file'] : '';

    if ( '' === $base_path ) {
        return new WP_Error(
            'jsbach_it_collection_pages_missing_base_path',
            sprintf( 'Collection "%s" is missing a valid base path.', $key )
        );
    }

    if ( '' === $archive_template || '' === $entry_template ) {
        return new WP_Error(
            'jsbach_it_collection_pages_missing_templates',
            sprintf( 'Collection "%s" is missing an archive or entry template.', $key )
        );
    }

    if ( '' === $data_file ) {
        return new WP_Error(
            'jsbach_it_collection_pages_missing_data_file',
            sprintf( 'Collection "%s" is missing its data file path.', $key )
        );
    }

    $config['key']               = $key;
    $config['base_path']         = $base_path;
    $config['archive_template']  = $archive_template;
    $config['entry_template']    = $entry_template;
    $config['data_file']         = $data_file;
    $config['archive_title']     = isset( $config['archive_title'] ) ? trim( (string) $config['archive_title'] ) : '';
    $config['page_meta_key']     = '_jsbach_it_collection_key';
    $config['entry_meta_key']    = '_jsbach_it_collection_entry_key';
    $config['legacy_meta_key']   = '_jsbach_it_collection_legacy_path';
    $config['canonical_meta_key'] = '_jsbach_it_collection_canonical_path';

    $jsbach_it_collection_pages_registry[ $key ] = $config;

    return $config;
}

function jsbach_it_collection_pages_registered() {
    global $jsbach_it_collection_pages_registry;

    if ( ! isset( $jsbach_it_collection_pages_registry ) || ! is_array( $jsbach_it_collection_pages_registry ) ) {
        return [];
    }

    return $jsbach_it_collection_pages_registry;
}

function jsbach_it_collection_pages_config( $key ) {
    $registered = jsbach_it_collection_pages_registered();
    $key        = sanitize_key( $key );

    return isset( $registered[ $key ] ) ? $registered[ $key ] : null;
}

function jsbach_it_collection_pages_normalize_path( $path ) {
    $path = trim( (string) $path );

    if ( '' === $path ) {
        return '';
    }

    if ( 0 === strpos( $path, 'http://' ) || 0 === strpos( $path, 'https://' ) ) {
        $parsed = wp_parse_url( $path, PHP_URL_PATH );
        $path   = is_string( $parsed ) ? $parsed : '';
    }

    $home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );

    if ( is_string( $home_path ) && '/' !== $home_path && '' !== $home_path && 0 === strpos( $path, $home_path ) ) {
        $path = substr( $path, strlen( $home_path ) );
    }

    $path = preg_replace( '#/+#', '/', $path );
    $path = preg_replace_callback(
        '/%[0-9a-f]{2}/i',
        function ( $matches ) {
            return strtoupper( $matches[0] );
        },
        $path
    );

    return trim( $path, '/' );
}

function jsbach_it_collection_pages_url( $path ) {
    $path = jsbach_it_collection_pages_normalize_path( $path );

    if ( '' === $path ) {
        return home_url( '/' );
    }

    return home_url( '/' . user_trailingslashit( $path ) );
}

function jsbach_it_collection_pages_unique_token( $token, array &$used_tokens, $fallback ) {
    $token = trim( (string) $token );

    if ( '' === $token ) {
        $token = trim( (string) $fallback );
    }

    if ( '' === $token ) {
        $token = 'item';
    }

    $base    = $token;
    $counter = 2;

    while ( in_array( $token, $used_tokens, true ) ) {
        $token = $base . '-' . $counter;
        $counter++;
    }

    $used_tokens[] = $token;

    return $token;
}

function jsbach_it_collection_pages_load( array $config ) {
    static $cache = [];

    if ( isset( $cache[ $config['key'] ] ) ) {
        return $cache[ $config['key'] ];
    }

    if ( ! is_readable( $config['data_file'] ) ) {
        $cache[ $config['key'] ] = new WP_Error(
            'jsbach_it_collection_pages_missing_data_file',
            sprintf( 'Collection "%1$s" data file is not readable: %2$s', $config['key'], $config['data_file'] )
        );

        return $cache[ $config['key'] ];
    }

    $data = require $config['data_file'];

    if ( ! is_array( $data ) ) {
        $cache[ $config['key'] ] = new WP_Error(
            'jsbach_it_collection_pages_invalid_data',
            sprintf( 'Collection "%s" data file must return an array.', $config['key'] )
        );

        return $cache[ $config['key'] ];
    }

    $entries = isset( $data['entries'] ) && is_array( $data['entries'] ) ? $data['entries'] : [];

    $collection = [
        'key'             => $config['key'],
        'base_path'       => $config['base_path'],
        'title'           => isset( $data['title'] ) ? trim( (string) $data['title'] ) : '',
        'badge'           => isset( $data['badge'] ) && is_array( $data['badge'] ) ? $data['badge'] : [],
        'entries'         => [],
        'by_key'          => [],
        'by_request_path' => [],
    ];

    $used_keys          = [];
    $used_canonical     = [];

    foreach ( $entries as $index => $entry ) {
        if ( ! is_array( $entry ) ) {
            $cache[ $config['key'] ] = new WP_Error(
                'jsbach_it_collection_pages_invalid_entry',
                sprintf( 'Collection "%1$s" entry %2$d is not an array.', $config['key'], $index + 1 )
            );

            return $cache[ $config['key'] ];
        }

        $title       = isset( $entry['title'] ) ? trim( (string) $entry['title'] ) : '';
        $legacy_path = jsbach_it_collection_pages_normalize_path( isset( $entry['legacy_path'] ) ? $entry['legacy_path'] : '' );

        if ( '' === $title || '' === $legacy_path ) {
            $cache[ $config['key'] ] = new WP_Error(
                'jsbach_it_collection_pages_missing_entry_fields',
                sprintf(
                    'Collection "%1$s" entry %2$d is missing a title or legacy path.',
                    $config['key'],
                    $index + 1
                )
            );

            return $cache[ $config['key'] ];
        }

        $entry_key = isset( $entry['key'] ) ? sanitize_key( $entry['key'] ) : sanitize_key( $title );

        if ( '' === $entry_key ) {
            $entry_key = 'item-' . ( $index + 1 );
        }

        $entry_key = jsbach_it_collection_pages_unique_token( $entry_key, $used_keys, 'item-' . ( $index + 1 ) );

        $canonical_slug_source = isset( $entry['page_slug'] ) ? (string) $entry['page_slug'] : rawurldecode( basename( $legacy_path ) );
        $canonical_slug        = sanitize_title( $canonical_slug_source );

        if ( '' === $canonical_slug ) {
            $canonical_slug = $entry_key;
        }

        $canonical_slug = jsbach_it_collection_pages_unique_token( $canonical_slug, $used_canonical, $entry_key );
        $canonical_path = $config['base_path'] . '/' . $canonical_slug;

        $request_paths = [
            $legacy_path,
            jsbach_it_collection_pages_normalize_path( rawurldecode( '/' . $legacy_path ) ),
            $canonical_path,
        ];

        if ( ! empty( $entry['alias_paths'] ) && is_array( $entry['alias_paths'] ) ) {
            foreach ( $entry['alias_paths'] as $alias_path ) {
                $request_paths[] = jsbach_it_collection_pages_normalize_path( $alias_path );
                $request_paths[] = jsbach_it_collection_pages_normalize_path( rawurldecode( '/' . $alias_path ) );
            }
        }

        $request_paths = array_values( array_unique( array_filter( $request_paths ) ) );
        $preferred_path = $legacy_path;

        if ( false !== stripos( $legacy_path, '%2F' ) ) {
            foreach ( $request_paths as $candidate_path ) {
                if ( $candidate_path === $legacy_path ) {
                    continue;
                }

                if ( false === stripos( $candidate_path, '%2F' ) ) {
                    $preferred_path = $candidate_path;
                    break;
                }
            }
        }

        $prepared_entry = $entry;

        $prepared_entry['title']           = $title;
        $prepared_entry['key']             = $entry_key;
        $prepared_entry['page_title']      = isset( $entry['page_title'] ) ? trim( (string) $entry['page_title'] ) : $title;
        $prepared_entry['legacy_path']     = $legacy_path;
        $prepared_entry['canonical_slug']  = $canonical_slug;
        $prepared_entry['canonical_path']  = $canonical_path;
        $prepared_entry['preferred_path']  = $preferred_path;
        $prepared_entry['request_paths']   = $request_paths;
        $prepared_entry['legacy_url']      = jsbach_it_collection_pages_url( $legacy_path );
        $prepared_entry['url']             = jsbach_it_collection_pages_url( $preferred_path );
        $prepared_entry['canonical_url']   = jsbach_it_collection_pages_url( $canonical_path );
        $prepared_entry['position']        = $index;
        $prepared_entry['previous_key']    = '';
        $prepared_entry['next_key']        = '';

        $collection['entries'][]                = $prepared_entry;
        $collection['by_key'][ $entry_key ]     = $prepared_entry;

        foreach ( $request_paths as $request_path ) {
            $collection['by_request_path'][ $request_path ] = $entry_key;
        }
    }

    $entry_count = count( $collection['entries'] );

    for ( $index = 0; $index < $entry_count; $index++ ) {
        $entry = $collection['entries'][ $index ];

        if ( $index > 0 ) {
            $entry['previous_key'] = $collection['entries'][ $index - 1 ]['key'];
        }

        if ( $index + 1 < $entry_count ) {
            $entry['next_key'] = $collection['entries'][ $index + 1 ]['key'];
        }

        $collection['entries'][ $index ]               = $entry;
        $collection['by_key'][ $entry['key'] ]         = $entry;
        $collection['by_request_path'][ $entry['canonical_path'] ] = $entry['key'];
    }

    $cache[ $config['key'] ] = $collection;

    return $cache[ $config['key'] ];
}

function jsbach_it_collection_pages_request_path_variants() {
    static $variants = null;

    if ( null !== $variants ) {
        return $variants;
    }

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( (string) $_SERVER['REQUEST_URI'] ) : '';
    $request_path = wp_parse_url( $request_uri, PHP_URL_PATH );

    if ( ! is_string( $request_path ) || '' === $request_path ) {
        $variants = [];

        return $variants;
    }

    $raw_path = jsbach_it_collection_pages_normalize_path( $request_path );

    $variants = array_values(
        array_unique(
            array_filter(
                [
                    $raw_path,
                    jsbach_it_collection_pages_normalize_path( rawurldecode( $request_path ) ),
                ]
            )
        )
    );

    return $variants;
}

function jsbach_it_collection_pages_match_current_request() {
    static $resolved = false;
    static $match    = null;

    if ( $resolved ) {
        return $match;
    }

    $resolved      = true;
    $request_paths = jsbach_it_collection_pages_request_path_variants();

    if ( empty( $request_paths ) ) {
        return $match;
    }

    foreach ( jsbach_it_collection_pages_registered() as $config ) {
        $collection = jsbach_it_collection_pages_load( $config );

        if ( is_wp_error( $collection ) ) {
            continue;
        }

        foreach ( $request_paths as $request_path ) {
            if ( $request_path === $config['base_path'] ) {
                $match = [
                    'config'       => $config,
                    'collection'   => $collection,
                    'entry'        => null,
                    'request_path' => $request_path,
                    'target_path'  => $config['base_path'],
                    'match_type'   => 'archive',
                ];

                return $match;
            }

            if ( ! isset( $collection['by_request_path'][ $request_path ] ) ) {
                continue;
            }

            $entry_key = $collection['by_request_path'][ $request_path ];

            if ( ! isset( $collection['by_key'][ $entry_key ] ) ) {
                continue;
            }

            $match = [
                'config'       => $config,
                'collection'   => $collection,
                'entry'        => $collection['by_key'][ $entry_key ],
                'request_path' => $request_path,
                'target_path'  => $collection['by_key'][ $entry_key ]['canonical_path'],
                'match_type'   => 'entry',
            ];

            return $match;
        }
    }

    return $match;
}

function jsbach_it_collection_pages_filter_request( $request ) {
    if ( is_admin() ) {
        return $request;
    }

    $match = jsbach_it_collection_pages_match_current_request();

    if ( ! $match ) {
        return $request;
    }

    return [
        'pagename' => $match['target_path'],
    ];
}

function jsbach_it_collection_pages_filter_redirect_canonical( $redirect_url, $requested_url ) {
    $match = jsbach_it_collection_pages_match_current_request();

    if ( ! $match ) {
        return $redirect_url;
    }

    if ( $match['request_path'] !== $match['target_path'] ) {
        return false;
    }

    return $redirect_url;
}

function jsbach_it_collection_pages_current_entry( $collection_key ) {
    $config = jsbach_it_collection_pages_config( $collection_key );

    if ( ! $config ) {
        return null;
    }

    $collection = jsbach_it_collection_pages_load( $config );

    if ( is_wp_error( $collection ) ) {
        return null;
    }

    global $post;

    if ( $post instanceof WP_Post ) {
        $post_collection_key = get_post_meta( $post->ID, $config['page_meta_key'], true );
        $entry_key           = get_post_meta( $post->ID, $config['entry_meta_key'], true );

        if ( $config['key'] === $post_collection_key && isset( $collection['by_key'][ $entry_key ] ) ) {
            return $collection['by_key'][ $entry_key ];
        }
    }

    $match = jsbach_it_collection_pages_match_current_request();

    if ( $match && $match['config']['key'] === $config['key'] ) {
        return $match['entry'];
    }

    return null;
}

function jsbach_it_collection_pages_adjacent_entry( array $collection, array $entry, $direction ) {
    $direction = 'previous' === $direction ? 'previous' : 'next';
    $key_name  = 'previous' === $direction ? 'previous_key' : 'next_key';
    $entry_key = isset( $entry[ $key_name ] ) ? $entry[ $key_name ] : '';

    if ( '' === $entry_key || ! isset( $collection['by_key'][ $entry_key ] ) ) {
        return null;
    }

    return $collection['by_key'][ $entry_key ];
}

function jsbach_it_collection_pages_paginate_entries( array $entries, $page, $items_per_page ) {
    $items_per_page = max( 1, (int) $items_per_page );
    $total          = count( $entries );
    $total_pages    = max( 1, (int) ceil( $total / $items_per_page ) );
    $page           = max( 1, min( (int) $page, $total_pages ) );
    $offset         = ( $page - 1 ) * $items_per_page;

    return [
        'items'       => array_slice( $entries, $offset, $items_per_page ),
        'page'        => $page,
        'total'       => $total,
        'total_pages' => $total_pages,
        'offset'      => $offset,
    ];
}

function jsbach_it_collection_pages_ensure_page( array $page_args ) {
    $path      = jsbach_it_collection_pages_normalize_path( isset( $page_args['path'] ) ? $page_args['path'] : '' );
    $title     = isset( $page_args['title'] ) ? trim( (string) $page_args['title'] ) : '';
    $template  = isset( $page_args['template'] ) ? trim( (string) $page_args['template'] ) : '';
    $parent_id = 0;

    if ( '' === $path || '' === $title || '' === $template ) {
        return new WP_Error( 'jsbach_it_collection_pages_invalid_page_args', 'Collection page args are missing a path, title, or template.' );
    }

    if ( ! empty( $page_args['parent_path'] ) ) {
        $parent = get_page_by_path( jsbach_it_collection_pages_normalize_path( $page_args['parent_path'] ) );

        if ( ! $parent ) {
            return new WP_Error(
                'jsbach_it_collection_pages_parent_not_found',
                sprintf(
                    'Could not ensure the "%1$s" page because the parent page "%2$s" was not found.',
                    $path,
                    $page_args['parent_path']
                )
            );
        }

        $parent_id = (int) $parent->ID;
    }

    $page         = get_page_by_path( $path );
    $desired_slug = sanitize_title( isset( $page_args['slug'] ) ? $page_args['slug'] : basename( $path ) );
    $meta         = isset( $page_args['meta'] ) && is_array( $page_args['meta'] ) ? $page_args['meta'] : [];

    if ( ! $page ) {
        $page_id = wp_insert_post(
            [
                'post_title'   => $title,
                'post_name'    => $desired_slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_parent'  => $parent_id,
                'post_content' => '',
            ],
            true
        );

        if ( is_wp_error( $page_id ) ) {
            return new WP_Error(
                'jsbach_it_collection_pages_create_failed',
                sprintf( 'Could not create the "%1$s" page: %2$s', $path, $page_id->get_error_message() )
            );
        }
    } else {
        $page_id = (int) $page->ID;
        $update  = [ 'ID' => $page_id ];

        if ( $title !== $page->post_title ) {
            $update['post_title'] = $title;
        }

        if ( (int) $page->post_parent !== $parent_id ) {
            $update['post_parent'] = $parent_id;
        }

        if ( '' !== $desired_slug && $desired_slug !== $page->post_name ) {
            $update['post_name'] = $desired_slug;
        }

        if ( count( $update ) > 1 ) {
            $result = wp_update_post( $update, true );

            if ( is_wp_error( $result ) ) {
                return new WP_Error(
                    'jsbach_it_collection_pages_update_failed',
                    sprintf( 'Could not update the "%1$s" page: %2$s', $path, $result->get_error_message() )
                );
            }
        }
    }

    update_post_meta( $page_id, '_wp_page_template', $template );

    foreach ( $meta as $meta_key => $meta_value ) {
        update_post_meta( $page_id, $meta_key, $meta_value );
    }

    return $page_id;
}

function jsbach_it_collection_pages_sync( array $config ) {
    $collection = jsbach_it_collection_pages_load( $config );

    if ( is_wp_error( $collection ) ) {
        return $collection;
    }

    $archive_title = '' !== $config['archive_title'] ? $config['archive_title'] : ( $collection['title'] ? $collection['title'] : ucfirst( $config['key'] ) );

    $result = jsbach_it_collection_pages_ensure_page(
        [
            'path'     => $config['base_path'],
            'title'    => $archive_title,
            'template' => $config['archive_template'],
        ]
    );

    if ( is_wp_error( $result ) ) {
        return $result;
    }

    foreach ( $collection['entries'] as $entry ) {
        $result = jsbach_it_collection_pages_ensure_page(
            [
                'path'        => $entry['canonical_path'],
                'title'       => $entry['page_title'],
                'template'    => $config['entry_template'],
                'parent_path' => $config['base_path'],
                'slug'        => $entry['canonical_slug'],
                'meta'        => [
                    $config['page_meta_key']      => $config['key'],
                    $config['entry_meta_key']     => $entry['key'],
                    $config['legacy_meta_key']    => $entry['legacy_path'],
                    $config['canonical_meta_key'] => $entry['canonical_path'],
                ],
            ]
        );

        if ( is_wp_error( $result ) ) {
            return $result;
        }
    }

    return true;
}
