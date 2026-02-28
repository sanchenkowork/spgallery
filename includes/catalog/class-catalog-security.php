<?php
/**
 * Catalog Security - отключение одиночных страниц
 * 
 * @package spgallery
 */

if (!defined('ABSPATH')) {
    exit;
}

class SPG_Catalog_Security {
    
    public function __construct() {
        add_action('template_redirect', [$this, 'disable_catalog_single_pages']);
        add_filter('post_row_actions', [$this, 'remove_catalog_view_links'], 10, 2);
        add_filter('post_type_link', [$this, 'remove_catalog_permalinks'], 10, 2);
        add_filter('template_include', [$this, 'catalog_category_template']);
    }
    
    /**
     * Redirect catalog single post pages to 404 — they have no public view.
     */
    public function disable_catalog_single_pages(): void {
        if ( is_singular( 'spg_catalog' ) ) {
            global $wp_query;
            $wp_query->set_404();
            status_header( 404 );
            get_template_part( 404 );
            exit();
        }
    }

    /**
     * Remove "View" row action for catalog posts in admin list table.
     */
    public function remove_catalog_view_links( array $actions, WP_Post $post ): array {
        if ( $post->post_type === 'spg_catalog' ) {
            unset( $actions['view'] );
        }
        return $actions;
    }

    /**
     * Remove permalink for catalog single posts — they have no public page.
     */
    public function remove_catalog_permalinks( string $permalink, WP_Post $post ): string {
        if ( $post->post_type === 'spg_catalog' ) {
            return '';
        }
        return $permalink;
    }

    /**
     * Load plugin template for catalog category taxonomy archive.
     */
    public function catalog_category_template( string $template ): string {
        if (is_tax('spg_catalog_category')) {
            $plugin_template = SPG_PLUGIN_PATH . 'templates/product/category-product-template.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }
        return $template;
    }
}