<?php
/**
 * Assets Management
 */

defined('ABSPATH') || exit;

class SPGallery_Assets {

    private array $styles = [
        'spgallery-frontend' => ['assets/css/frontend/frontend.css', [], SPG_VERSION],
        'spgallery-lightbox' => ['assets/vendors/lightbox2/css/lightbox.min.css', [], '2.11.4'],
        'spgallery-swiper'   => ['assets/vendors/swiper/swiper-bundle.min.css', [], '11.0.5'],
        'spgallery-admin'    => ['assets/css/admin/admin.css', [], SPG_VERSION],
    ];

    private array $scripts = [
        'spgallery-lightbox' => ['assets/vendors/lightbox2/js/lightbox.min.js', ['jquery'], '2.11.4', true],
        'spgallery-swiper'   => ['assets/vendors/swiper/swiper-bundle.min.js', [], '11.0.5', true],
        'spgallery-frontend' => ['assets/js/spg-main.js', ['jquery', 'spgallery-swiper'], SPG_VERSION, true],
        'spgallery-admin'    => ['assets/js/spg-admin.js', ['jquery'], SPG_VERSION, true],
    ];

    public function register_all(): void {
        $this->register_assets( 'style', $this->styles );
        $this->register_assets( 'script', $this->scripts );
    }

    /**
     * Register styles or scripts only if the file exists on disk.
     *
     * @param string $type  'style' or 'script'.
     * @param array  $assets Associative array of handle => asset config.
     */
    private function register_assets( string $type, array $assets ): void {
        foreach ( $assets as $handle => $data ) {
            $relative_path = $data[0];
            $full_path     = SPG_PLUGIN_PATH . $relative_path;

            // Skip registration silently if the file does not exist.
            if ( ! file_exists( $full_path ) ) {
                continue;
            }

            $url = SPG_PLUGIN_URL . $relative_path;

            if ( $type === 'style' ) {
                [ , $deps, $ver ] = $data;
                wp_register_style( $handle, $url, $deps, $ver );
            } else {
                [ , $deps, $ver, $in_footer ] = $data;
                wp_register_script( $handle, $url, $deps, $ver, $in_footer ?? false );
            }
        }
    }

    public function enqueue_frontend(): void {
        $lightbox_enabled = get_option( 'spg_enable_lightbox', '1' ) === '1';

        // Core frontend styles — always loaded.
        $styles  = [ 'spgallery-frontend', 'spgallery-swiper' ];
        $scripts = [ 'spgallery-swiper', 'spgallery-frontend' ];

        // Lightbox assets — only when the option is enabled.
        if ( $lightbox_enabled ) {
            $styles[]  = 'spgallery-lightbox';
            $scripts[] = 'spgallery-lightbox';

            wp_localize_script( 'spgallery-lightbox', 'lightbox_settings', [
                'imagePath' => esc_url( SPG_PLUGIN_URL . 'assets/vendors/lightbox2/images/' ),
            ] );
        }

        $this->enqueue_styles( $styles );
        $this->enqueue_scripts( $scripts );
    }

    public function enqueue_admin(string $hook): void {
        if (!current_user_can('edit_posts')) {
            return;
        }

        if (str_contains($hook, 'spgallery')) {
            $this->enqueue_styles(['spgallery-admin']);
            $this->enqueue_scripts(['spgallery-admin']);
        }

        if (in_array($hook, ['post-new.php', 'post.php'])) {
            global $post;
            if ($post && $post->post_type === 'spg_project') {
                wp_enqueue_media();
                $this->enqueue_styles(['spgallery-admin']);
                $this->enqueue_scripts(['spgallery-admin']);
            }
        }
    }

    private function enqueue_styles(array $handles): void {
        foreach ($handles as $handle) {
            wp_enqueue_style($handle);
        }
    }

    private function enqueue_scripts(array $handles): void {
        foreach ($handles as $handle) {
            wp_enqueue_script($handle);
        }
    }
}
