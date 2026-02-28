<?php
/**
 * Main CPT Registrar
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

final class SPG_CPT_Register {

    private static ?SPG_CPT_Register $instance = null;

    private SPG_CPT_Projects $projects;
    private SPG_CPT_Products $products;

    public static function get_instance(): SPG_CPT_Register {
        return self::$instance ??= new self();
    }

    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies(): void {
        require_once SPG_PLUGIN_PATH . 'includes/cpt/class-cpt-base.php';
        require_once SPG_PLUGIN_PATH . 'includes/cpt/class-cpt-projects.php';
        require_once SPG_PLUGIN_PATH . 'includes/cpt/class-cpt-products.php';

        $this->projects = new SPG_CPT_Projects();
        $this->products = new SPG_CPT_Products();
    }

    private function init_hooks(): void {
        add_action('init', [$this, 'register_all_post_types']);
    }

    public function register_all_post_types(): void {
        $this->projects->register();
        $this->products->register();

        do_action('spg_cpt_registered');
    }

    /**
     * Generate labels for post types
     */
    public static function get_labels(string $singular, string $plural, string $context = 'default'): array {
        $labels = [
            'name'                  => __($plural, 'spgallery'),
            'singular_name'         => __($singular, 'spgallery'),
            'add_new'               => sprintf(__('Add New %s', 'spgallery'), $singular),
            'add_new_item'          => sprintf(__('Add New %s', 'spgallery'), $singular),
            'edit_item'             => sprintf(__('Edit %s', 'spgallery'), $singular),
            'new_item'              => sprintf(__('New %s', 'spgallery'), $singular),
            'view_item'             => sprintf(__('View %s', 'spgallery'), $singular),
            'view_items'            => sprintf(__('View %s', 'spgallery'), $plural),
            'search_items'          => sprintf(__('Search %s', 'spgallery'), $plural),
            'not_found'             => sprintf(__('No %s found', 'spgallery'), $plural),
            'not_found_in_trash'    => sprintf(__('No %s found in Trash', 'spgallery'), $plural),
            'all_items'             => sprintf(__('All %s', 'spgallery'), $plural),
            'archives'              => sprintf(__('%s Archives', 'spgallery'), $singular),
            'attributes'            => sprintf(__('%s Attributes', 'spgallery'), $singular),
            'insert_into_item'      => sprintf(__('Insert into %s', 'spgallery'), $singular),
            'uploaded_to_this_item' => sprintf(__('Uploaded to this %s', 'spgallery'), $singular),
            'menu_name'             => __($plural, 'spgallery'),
        ];

        return apply_filters("spg_{$context}_labels", $labels);
    }

    /**
     * Generate labels for taxonomies
     */
    public static function get_taxonomy_labels(string $singular, string $plural): array {
        $labels = [
            'name'                       => __($plural, 'spgallery'),
            'singular_name'              => __($singular, 'spgallery'),
            'search_items'               => sprintf(__('Search %s', 'spgallery'), $plural),
            'popular_items'              => sprintf(__('Popular %s', 'spgallery'), $plural),
            'all_items'                  => sprintf(__('All %s', 'spgallery'), $plural),
            'parent_item'                => sprintf(__('Parent %s', 'spgallery'), $singular),
            'parent_item_colon'          => sprintf(__('Parent %s:', 'spgallery'), $singular),
            'edit_item'                  => sprintf(__('Edit %s', 'spgallery'), $singular),
            'update_item'                => sprintf(__('Update %s', 'spgallery'), $singular),
            'add_new_item'               => sprintf(__('Add New %s', 'spgallery'), $singular),
            'new_item_name'              => sprintf(__('New %s Name', 'spgallery'), $singular),
            'separate_items_with_commas' => sprintf(__('Separate %s with commas', 'spgallery'), $plural),
            'add_or_remove_items'        => sprintf(__('Add or remove %s', 'spgallery'), $plural),
            'choose_from_most_used'      => sprintf(__('Choose from the most used %s', 'spgallery'), $plural),
            'not_found'                  => sprintf(__('No %s found', 'spgallery'), $plural),
            'menu_name'                  => __($plural, 'spgallery'),
        ];

        return $labels;
    }
}

// Автоматическая инициализация
SPG_CPT_Register::get_instance();
