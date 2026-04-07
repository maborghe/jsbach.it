<?php
/**
 * Plugin Name: CPT Parole
 * Author: Matteo Borghesi
 */

function parole_cpt_init() {
    $labels = array(
        'name' => 'Parole',
        'singular_name' => 'Parola',
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'parole'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    );

    register_post_type('parole', $args);
}
add_action('init', 'parole_cpt_init');
