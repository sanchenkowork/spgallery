<?php
/**
 * Plugin Name: SP Gallery
 * Plugin URI:  https://sanchenko.dev
 * Description: A flexible gallery plugin for showcasing products and portfolios with tabs, sliders, and lightbox.
 * Version:     2.0.0
 * Author:      Kyrylo Sanchenko
 * Author URI:  https://sanchenko.dev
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

/**
 * Run on plugin activation.
 * Sets default option values and flushes rewrite rules so CPT slugs work immediately.
 */
function spg_activate(): void {
    // Register CPTs first so flush_rewrite_rules() picks them up.
    require_once SPG_PLUGIN_PATH . 'includes/cpt/class-cpt-base.php';
    require_once SPG_PLUGIN_PATH . 'includes/cpt/class-cpt-projects.php';
    require_once SPG_PLUGIN_PATH . 'includes/cpt/class-cpt-products.php';
    require_once SPG_PLUGIN_PATH . 'includes/cpt/class-cpt-register.php';

    // Set default options only if they don't already exist.
    add_option( 'spg_enable_lightbox', '1' );

    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'spg_activate' );

/**
 * Run on plugin deactivation.
 * Flushes rewrite rules so CPT slugs are removed cleanly.
 */
function spg_deactivate(): void {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'spg_deactivate' );

// Initialize plugin.
function spg_init(): SPGallery_Plugin {
    return SPGallery_Plugin::get_instance();
}

// Run after all plugins are loaded.
add_action( 'plugins_loaded', 'spg_init', 1 );
