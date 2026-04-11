<?php
/**
 * Plugin Name: JSBach.it
 * Author: Matteo Borghesi
 */

add_action( 'init', function () {
    register_block_type( __DIR__ . '/build/titled-paragraph' );
    register_block_type( __DIR__ . '/build/caffe-episode' );
    register_block_type( __DIR__ . '/build/side-heading' );
    register_block_type( __DIR__ . '/build/site-nav' );
});


add_action( 'enqueue_block_editor_assets', function () {
    error_log( 'Editor assets enqueued' );
});