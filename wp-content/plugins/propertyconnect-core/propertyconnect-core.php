
<?php
/**
 * Plugin Name: PropertyConnect Core
 * Plugin URI: https://example.com
 * Description: Core functionality for the PropertyConnect membership and property investment platform.
 * Version: 1.0.0
 * Author: Code Brainiac
 * Text Domain: propertyconnect-core
 */

if (!defined('ABSPATH')) {
    exit;
}

class PropertyConnect_Core {

    public function __construct() {

        add_action('init', array($this, 'register_post_types'));
        add_action('init', array($this, 'register_taxonomies'));
    }

    public function register_post_types() {

        // Property listings
        register_post_type('pc_property', array(
            'labels' => array(
                'name' => __('Properties', 'propertyconnect-core'),
                'singular_name' => __('Property', 'propertyconnect-core'),
                'add_new' => __('Add Property', 'propertyconnect-core'),
                'add_new_item' => __('Add New Property', 'propertyconnect-core'),
                'edit_item' => __('Edit Property', 'propertyconnect-core'),
                'all_items' => __('All Properties', 'propertyconnect-core'),
            ),

            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-building',
            'supports' => array(
                'title',
                'editor',
                'thumbnail',
                'excerpt',
                'author'
            ),
            'has_archive' => true,
            'rewrite' => array(
                'slug' => 'properties'
            ),
        ));


    }

    public function register_taxonomies() {

        register_taxonomy('pc_property_type', array('pc_property'), array(
            'labels' => array(
                'name' => __('Property Types', 'propertyconnect-core'),
                'singular_name' => __('Property Type', 'propertyconnect-core'),
            ),
            'public' => true,
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite' => array(
                'slug' => 'property-type'
            ),
        ));

    }
}

new PropertyConnect_Core();


function pc_core_activate() {

    $plugin = new PropertyConnect_Core();

    $plugin->register_post_types();
    $plugin->register_taxonomies();

    flush_rewrite_rules();
}

register_activation_hook(__FILE__, 'pc_core_activate');


function pc_core_deactivate() {
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'pc_core_deactivate');

require_once plugin_dir_path(__FILE__) . 'includes/member-system.php';

require_once plugin_dir_path(__FILE__) . 'includes/property-system.php';