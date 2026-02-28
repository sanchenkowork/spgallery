<?php
/**
 * SPG Admin Handler
 *
 * @package spgallery
 * @since 1.4
 */

defined('ABSPATH') || exit;

class SPG_Admin_Handler {

    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_gallery_metabox']);
        add_action('save_post_spg_project', [$this, 'save_gallery']);
        add_filter('manage_spg_project_posts_columns', [$this, 'add_admin_columns']);
        add_action('manage_spg_project_posts_custom_column', [$this, 'admin_column_content'], 10, 2);
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
    }

    public function add_gallery_metabox(): void {
        add_meta_box(
            'spg_gallery',
            __('Project Gallery', 'spgallery'),
            [$this, 'render_gallery_metabox'],
            'spg_project',
            'normal',
            'high'
        );
    }

    public function render_gallery_metabox(WP_Post $post): void {
        $images       = get_post_meta($post->ID, '_spg_gallery', true);
        $images       = is_array($images) ? $images : [];
        $image_count  = count($images);
        $button_label = $image_count
            ? __('Edit Gallery', 'spgallery')
            : __('Add Images', 'spgallery');

        wp_nonce_field('spg_gallery_nonce', 'spg_gallery_nonce_field');
        ?>
        <div class="spg-gallery-metabox">
            <div id="spg-gallery-container" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:15px;">
                <?php foreach ($images as $image_id) :
                    $thumb_url = wp_get_attachment_thumb_url($image_id);
                    if ($thumb_url) : ?>
                        <div class="spg-thumb" style="width:80px;height:80px;border:2px solid #ddd;border-radius:4px;overflow:hidden;">
                            <img src="<?php echo esc_url($thumb_url); ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                    <?php endif;
                endforeach; ?>
            </div>

            <input type="hidden" id="spg_gallery_input" name="spg_gallery" value="<?php echo esc_attr(implode(',', $images)); ?>">

            <div class="spg-gallery-buttons" style="display:flex;align-items:center;gap:10px;">
                <button type="button" class="button button-primary" id="spg_add_images"><?php echo esc_html($button_label); ?></button>

                <?php if ($image_count) : ?>
                    <button type="button" class="button" id="spg_clear_images"><?php esc_html_e('Clear All', 'spgallery'); ?></button>
                    <span style="color:#666;font-size:13px;"><?php echo esc_html($image_count); ?> <?php esc_html_e('images', 'spgallery'); ?></span>
                <?php endif; ?>
            </div>

            <p class="description" style="margin-top:10px;"><?php esc_html_e('Add images for this project. They will appear in the portfolio gallery.', 'spgallery'); ?></p>
        </div>
        <?php
    }

    public function save_gallery( int $post_id ): void {
        // Skip revisions — they trigger save_post but should never update gallery meta.
        if ( wp_is_post_revision( $post_id ) ) {
            return;
        }

        // Nonce, autosave, and capability checks.
        if (
            ! isset( $_POST['spg_gallery_nonce_field'] ) ||
            ! wp_verify_nonce( sanitize_key( $_POST['spg_gallery_nonce_field'] ), 'spg_gallery_nonce' ) ||
            ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ||
            ! current_user_can( 'edit_post', $post_id )
        ) {
            return;
        }

        // wp_unslash() removes slashes WordPress adds to POST data before sanitizing.
        $gallery_data = isset( $_POST['spg_gallery'] )
            ? sanitize_text_field( wp_unslash( $_POST['spg_gallery'] ) )
            : '';

        // Convert comma-separated string to array of positive integers.
        $raw_ids = array_filter( array_map( 'absint', explode( ',', $gallery_data ) ) );

        // Keep only IDs that are actual image attachments in the media library.
        $valid_ids = array_values( array_filter( $raw_ids, 'wp_attachment_is_image' ) );

        if ( ! empty( $valid_ids ) ) {
            update_post_meta( $post_id, '_spg_gallery', $valid_ids );
        } else {
            delete_post_meta( $post_id, '_spg_gallery' );
        }
    }

    public function add_admin_columns(array $columns): array {
        $new_columns = [];

        foreach ($columns as $key => $value) {
            $new_columns[$key] = $value;
            if ($key === 'title') {
                $new_columns['spg_gallery'] = __('Images', 'spgallery');
            }
        }

        return $new_columns;
    }

    public function admin_column_content(string $column, int $post_id): void {
        if ($column !== 'spg_gallery') {
            return;
        }

        $images = get_post_meta($post_id, '_spg_gallery', true);
        if (!is_array($images) || empty($images)) {
            echo '<span style="color:#ccc;">—</span>';
            return;
        }

        echo '<div style="display:flex;gap:5px;align-items:center;">';
        foreach (array_slice($images, 0, 3) as $image_id) {
            $thumb_url = wp_get_attachment_thumb_url($image_id);
            if ($thumb_url) {
                printf(
                    '<img src="%s" style="width:40px;height:40px;object-fit:cover;border-radius:3px;" alt="">',
                    esc_url($thumb_url)
                );
            }
        }

        if (count($images) > 3) {
            printf('<span style="color:#666;font-size:12px;">+%d</span>', count($images) - 3);
        }

        echo '</div>';
    }

    public function admin_assets(string $hook): void {
        if (!in_array($hook, ['post-new.php', 'post.php'], true)) {
            return;
        }

        global $post;
        if (!$post instanceof WP_Post || $post->post_type !== 'spg_project') {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_script('spg-admin-js');
        wp_enqueue_style('spg-admin-css');

        wp_localize_script('spg-admin-js', 'spg_admin', [
            'title'       => __('Select images for gallery', 'spgallery'),
            'button_text' => __('Add to gallery', 'spgallery'),
            'nonce'       => wp_create_nonce('spg_ajax_nonce'),
        ]);
    }
}
