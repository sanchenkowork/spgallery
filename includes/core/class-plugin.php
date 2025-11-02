<?php
/**
 * Main Plugin Class
 */

defined('ABSPATH') || exit;

final class SPGallery_Plugin {

    private static ?SPGallery_Plugin $instance = null;

    private SPGallery_Loader $loader;
    private SPGallery_Assets $assets;
    private SPGallery_Template_Loader $templates;

    public static function get_instance(): SPGallery_Plugin {
        return self::$instance ??= new self();
    }

    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies(): void {
        require_once SPG_PLUGIN_PATH . 'includes/core/class-loader.php';
        require_once SPG_PLUGIN_PATH . 'includes/core/class-assets.php';
        require_once SPG_PLUGIN_PATH . 'includes/core/class-template-loader.php';

        $this->loader    = new SPGallery_Loader();
        $this->assets    = new SPGallery_Assets();
        $this->templates = new SPGallery_Template_Loader();
    }

    private function init_hooks(): void {
        add_action('plugins_loaded', [$this, 'init_components'], 5);
        add_action('init', [$this, 'init_plugin'], 10);

        add_action('wp_enqueue_scripts', [$this->assets, 'enqueue_frontend']);
        add_action('admin_enqueue_scripts', [$this->assets, 'enqueue_admin']);
        add_filter('template_include', [$this->templates, 'handle_templates']);
    }

    public function init_components(): void {
        $this->loader->load_dependencies();
    }

    public function init_plugin(): void {
        $this->assets->register_all();

        if (class_exists('SPG_Admin_Handler')) {
            new SPG_Admin_Handler();
        }

        do_action('spgallery_initialized');
    }
}
