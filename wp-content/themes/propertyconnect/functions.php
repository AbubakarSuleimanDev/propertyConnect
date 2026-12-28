
<?php

if (!defined('ABSPATH')) {
    exit;
}

function propertyconnect_setup() {

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'propertyconnect'),
    ));
}

add_action('after_setup_theme', 'propertyconnect_setup');


function propertyconnect_enqueue_assets() {

    wp_enqueue_style(
        'propertyconnect-style',
        get_stylesheet_uri(),
        array(),
        '1.0.0'
    );
}

add_action('wp_enqueue_scripts', 'propertyconnect_enqueue_assets');
