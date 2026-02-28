<?php
/**
 * Dependency Loader
 */

if (!defined('ABSPATH')) {
    exit;
}

class SPGallery_Loader {
    
    public function load_dependencies() {
        $dependencies = [
            // Projects
            'includes/projects/class-projects-render.php',
            'includes/projects/class-projects-shortcode.php',
        
            // Catalog  
            'includes/catalog/class-catalog-render.php',
            'includes/catalog/class-catalog-security.php',

            'includes/cpt/class-cpt-register.php',
        ];

        foreach ($dependencies as $file) {
            $file_path = SPG_PLUGIN_PATH . $file;
            if (file_exists($file_path)) {
                require_once $file_path;
            } else {
                error_log( 'SPGallery: Missing dependency file - ' . $file_path );
            }
        }

        if ( is_admin() ) {
            $admin_files = [
                'includes/admin/class-admin-page-settings.php',
                'includes/admin/class-admin-gallery-metabox.php',
            ];
            foreach ( $admin_files as $file ) {
                $file_path = SPG_PLUGIN_PATH . $file;
                if ( file_exists( $file_path ) ) {
                    require_once $file_path;
                }
            }
        }

        $this->initialize_components();
    }

    private function initialize_components(): void {
        new SPG_Gallery_Shortcodes();
        new SPG_Catalog_Security();

        if ( is_admin() ) {
            SPG_Admin_Settings_Page::get_instance();
        }
    }
    
}