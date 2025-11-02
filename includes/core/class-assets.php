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
        $this->register_assets('style', $this->styles);
        $this->register_assets('script', $this->scripts);
    }

private function register_assets(string $type, array $assets): void {
    foreach ($assets as $handle => $data) {
        $url = SPG_PLUGIN_URL . $data[0];
        if ($type === 'style') {
            [$path, $deps, $ver] = $data;
            wp_register_style($handle, $url, $deps, $ver);
        } else {
            [$path, $deps, $ver, $in_footer] = $data;
            wp_register_script($handle, $url, $deps, $ver, $in_footer ?? false);
        }
    }
}

    public function enqueue_frontend(): void {
        $this->enqueue_styles(['spgallery-frontend', 'spgallery-catalog', 'spgallery-lightbox', 'spgallery-swiper']);
        $this->enqueue_scripts(['spgallery-lightbox', 'spgallery-swiper', 'spgallery-frontend']);

        wp_localize_script('spgallery-lightbox', 'lightbox_settings', [
            'imagePath' => esc_url(SPG_PLUGIN_URL . 'assets/vendors/lightbox2/images/')
        ]);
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
