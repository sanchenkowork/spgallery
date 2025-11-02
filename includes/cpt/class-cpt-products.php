<?php
/**
 * Products Post Type Configuration
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

final class SPG_CPT_Products extends SPG_CPT_Base {

    public function __construct() {
        $this->post_type       = 'spg_catalog';
        $this->taxonomy        = 'spg_catalog_category';
        $this->slug            = 'products';
        $this->label_singular  = 'Product';
        $this->label_plural    = 'SPG Products';
    }

    protected function get_menu_icon(): string {
        return 'dashicons-cart';
    }

    protected function get_supported_features(): array {
        return ['title', 'thumbnail', 'editor'];
    }
}
