<?php
/**
 * Projects Post Type Configuration
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

final class SPG_CPT_Projects extends SPG_CPT_Base {

    public function __construct() {
        $this->post_type       = 'spg_project';
        $this->taxonomy        = 'spg_category';
        $this->slug            = 'projects';
        $this->label_singular  = 'Project';
        $this->label_plural    = 'SPG Projects';
    }

    protected function get_menu_icon(): string {
        return 'dashicons-portfolio';
    }

    protected function get_supported_features(): array {
        return ['title', 'thumbnail'];
    }
}
