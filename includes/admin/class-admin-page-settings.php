<?php
/**
 * Admin Settings Page
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

final class SPG_Admin_Settings_Page {

    private static ?SPG_Admin_Settings_Page $instance = null;

    public static function get_instance(): SPG_Admin_Settings_Page {
        return self::$instance ??= new self();
    }

    private function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'admin_init']);
    }

    /**
     * Register the plugin's top-level admin menu and dashboard submenu.
     */
    public function add_admin_menu(): void {
        add_menu_page(
            __('SP Gallery', 'spgallery'),
            __('SP Gallery', 'spgallery'),
            'manage_options',
            'spgallery-settings',
            [$this, 'display_settings_page'],
            'dashicons-portfolio',
            30
        );

        add_submenu_page(
            'spgallery-settings',
            __('Dashboard - SP Gallery', 'spgallery'),
            __('Dashboard', 'spgallery'),
            'manage_options',
            'spgallery-settings',
            [$this, 'display_settings_page']
        );
    }

    /**
     * Register plugin settings and add settings fields.
     */
    public function admin_init(): void {
        register_setting(
            'spgallery_settings',
            'spg_enable_lightbox',
            [
                'type'              => 'string',
                'default'           => '1',
                'sanitize_callback' => [ $this, 'sanitize_checkbox' ],
            ]
        );

        add_settings_section(
            'spg_lightbox_section',
            __('Gallery Options', 'spgallery'),
            null,
            'spgallery-settings'
        );

        add_settings_field(
            'spg_enable_lightbox',
            __('Enable Lightbox', 'spgallery'),
            [$this, 'render_lightbox_setting'],
            'spgallery-settings',
            'spg_lightbox_section'
        );
    }

    /**
     * Sanitize a checkbox option — returns '1' or '0'.
     *
     * @param mixed $value Raw input value.
     * @return string '1' if checked, '0' otherwise.
     */
    public function sanitize_checkbox( $value ): string {
        return ( '1' === $value ) ? '1' : '0';
    }

    /**
     * Render the lightbox enable/disable checkbox field.
     */
    public function render_lightbox_setting(): void {
        $enabled = get_option('spg_enable_lightbox', '1');
        ?>
        <input type="checkbox" name="spg_enable_lightbox" value="1" <?php checked($enabled, '1'); ?>>
        <label><?php esc_html_e('Enable lightbox effect for gallery images', 'spgallery'); ?></label>
        <?php
    }

    /**
     * Output the admin settings/dashboard page.
     */
    public function display_settings_page(): void {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'spgallery'));
        }

        include_once SPG_PLUGIN_PATH . 'includes/admin/pages/settings-page.php';
    }

    /**
     * Get dashboard stats for display on the admin page.
     *
     * @return array Stats data for projects, products, and their categories.
     */
    public function get_dashboard_stats(): array {
        if ( ! current_user_can( 'manage_options' ) ) {
            return [];
        }

        return [
            'projects'           => $this->build_stat_block( 'spg_project', __( 'Projects', 'spgallery' ), 'dashicons-portfolio' ),
            'products'           => $this->build_stat_block( 'spg_catalog', __( 'Products', 'spgallery' ), 'dashicons-cart' ),
            'project_categories' => $this->build_term_stat( 'spg_category', __( 'Project Categories', 'spgallery' ), 'dashicons-category', 'spg_project' ),
            'product_categories' => $this->build_term_stat( 'spg_catalog_category', __( 'Product Categories', 'spgallery' ), 'dashicons-tag', 'spg_catalog' ),
        ];
    }

    private function build_stat_block(string $post_type, string $label, string $icon): array {
        $count = wp_count_posts($post_type)->publish ?? 0;

        return [
            'count'    => $count,
            'label'    => $label,
            'icon'     => $icon,
            'add_url'  => admin_url("post-new.php?post_type={$post_type}"),
            'all_url'  => admin_url("edit.php?post_type={$post_type}"),
        ];
    }

    private function build_term_stat(string $taxonomy, string $label, string $icon, string $post_type): array {
        $count = wp_count_terms($taxonomy);

        return [
            'count'    => is_wp_error($count) ? 0 : $count,
            'label'    => $label,
            'icon'     => $icon,
            'add_url'  => admin_url("edit-tags.php?taxonomy={$taxonomy}&post_type={$post_type}"),
            'all_url'  => admin_url("edit-tags.php?taxonomy={$taxonomy}&post_type={$post_type}"),
        ];
    }
}
