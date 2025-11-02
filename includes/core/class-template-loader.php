<?php
/**
 * Template Loader
 */

defined('ABSPATH') || exit;

class SPGallery_Template_Loader {

    private array $template_map = [
        'spg_category'         => 'project/archive-project-category.php',
        'spg_catalog_category' => 'product/archive-product-category.php',
    ];

    public function handle_templates(string $template): string {
        foreach ($this->template_map as $taxonomy => $relative_path) {
            if (is_tax($taxonomy)) {
                $plugin_template = $this->locate_template($relative_path);
                if ($plugin_template) {
                    return $plugin_template;
                }
            }
        }

        if (is_post_type_archive('spg_project')) {
            $plugin_template = $this->locate_template('project/archive-spg_project.php');
            if ($plugin_template) {
                return $plugin_template;
            }
        }

        if (is_post_type_archive('spg_catalog')) {
            $plugin_template = $this->locate_template('product/archive-spg_catalog.php');
            if ($plugin_template) {
                return $plugin_template;
            }
        }

        return $template;
    }

    private function locate_template(string $template_path): string|false {
        $full_path = SPG_PLUGIN_PATH . 'templates/' . $template_path;
        return file_exists($full_path) ? $full_path : false;
    }

    public function get_template_path(string $template_name): string|false {
        return $this->locate_template($template_name);
    }
}
