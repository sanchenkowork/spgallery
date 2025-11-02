<?php
/**
 * Plugin Name: SP Gallery
 * Plugin URI:  https://sanchenko.top
 * Description: A flexible gallery plugin for showcasing products and portfolios with tabs, sliders, and lightbox.
 * Version:     1.4
 * Author:      Kyrylo Sanchenko
 * Author URI:  https://sanchenko.top
 * Text Domain: spgallery
 */

// Security check
if (!defined('ABSPATH')) {
    exit;
}

// Define constants
define('SPG_VERSION', '1.4');
define('SPG_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SPG_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('SPG_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Load main plugin class
require_once SPG_PLUGIN_PATH . 'includes/core/class-plugin.php';

/**
 * Load plugin textdomain on init (not too early)
 */
function spg_load_textdomain(): void {
    load_plugin_textdomain(
        'spgallery',
        false,
        dirname(plugin_basename(__FILE__)) . '/languages'
    );
}
add_action('init', 'spg_load_textdomain');

function spg_init() {
    return SPGallery_Plugin::get_instance();
}

add_action('plugins_loaded', 'spg_init', 1);