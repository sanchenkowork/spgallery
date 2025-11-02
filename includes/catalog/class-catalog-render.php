<?php
/**
 * Catalog Renderer - Refactored
 *
 * @package spgallery
 * @since 1.4
 */

defined( 'ABSPATH' ) || exit;

class SPG_Catalog_Renderer {

    /**
     * Display catalog products for a parent category and optional subcategory
     *
     * @param int            $parent_category_id Parent category term_id.
     * @param int|string     $subcategory_id     Subcategory term_id or 'all'.
     * @param string         $tab_slug           Grouping slug for lightbox grouping.
     * @return void
     */
    public static function display_catalog_products( int $parent_category_id, int|string $subcategory_id = 'all', string $tab_slug = 'all' ): void {
        $parent_category_id = absint( $parent_category_id );
        if ( $parent_category_id <= 0 ) {
            echo '<p class="spg-no-products">' . esc_html__( 'No products found', 'spgallery' ) . '</p>';
            return;
        }

        $query_args = self::build_query_args( $parent_category_id, $subcategory_id );
        $query_args = apply_filters( 'spg_catalog_query_args', $query_args, $parent_category_id, $subcategory_id );

        $products = new WP_Query( $query_args );

        if ( ! $products->have_posts() ) {
            echo '<p class="spg-no-products">' . esc_html__( 'No products found', 'spgallery' ) . '</p>';
            wp_reset_postdata();
            return;
        }

        echo '<div class="spg-catalog-grid">';
        while ( $products->have_posts() ) {
            $products->the_post();
            self::render_product( (int) get_the_ID(), $parent_category_id, $tab_slug );
        }
        echo '</div>';

        wp_reset_postdata();
    }

    /**
     * Build WP_Query args for catalog products
     *
     * @param int            $parent_category_id
     * @param int|string     $subcategory_id
     * @return array
     */
    private static function build_query_args( int $parent_category_id, int|string $subcategory_id ): array {
        $tax_query = [];

        // If subcategory set to 'all' use parent_category_id; otherwise use provided subcategory
        if ( $subcategory_id === 'all' ) {
            $terms = (int) $parent_category_id;
            $field = 'term_id';
        } else {
            // Accept int or numeric string
            if ( is_numeric( $subcategory_id ) ) {
                $terms = (int) $subcategory_id;
                $field = 'term_id';
            } else {
                // Fallback to parent if unexpected value provided
                $terms = (int) $parent_category_id;
                $field = 'term_id';
            }
        }

        $tax_query[] = [
            'taxonomy' => 'spg_catalog_category',
            'field'    => $field,
            'terms'    => $terms,
        ];

        $query_args = [
            'post_type'      => 'spg_catalog',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'tax_query'      => $tax_query,
            'no_found_rows'  => true,
        ];

        return $query_args;
    }

    /**
     * Render single product card
     *
     * @param int    $post_id
     * @param int    $parent_category_id
     * @param string $tab_slug
     * @return void
     */
    private static function render_product( int $post_id, int $parent_category_id, string $tab_slug ): void {
        if ( $post_id <= 0 ) {
            return;
        }

        $image = self::get_primary_product_image( $post_id );
        if ( ! $image ) {
            return;
        }

        $group = 'catalog-' . absint( $parent_category_id ) . '-' . sanitize_title( $tab_slug );
        $lightbox_enabled = get_option( 'spg_enable_lightbox', '1' ) === '1';

        $img_src = esc_url( $image['thumb'] );
        $img_alt = esc_attr( $image['alt'] );
        $full    = esc_url( $image['full'] );

        echo '<div class="spg-catalog-product">';
            echo '<div class="spg-product-image">';

                $a_attrs = [];
                $a_attrs[] = 'href="' . $full . '"';
                if ( $lightbox_enabled ) {
                    $a_attrs[] = 'data-lightbox="' . esc_attr( $group ) . '"';
                    $a_attrs[] = 'data-title="' . $img_alt . '"';
                }

                echo '<a ' . implode( ' ', $a_attrs ) . '>';
                    echo '<img src="' . $img_src . '" alt="' . $img_alt . '" loading="lazy" />';
                echo '</a>';

            echo '</div>';
        echo '</div>';
    }

    /**
     * Get primary image for a product: prefers featured image, then first gallery image
     *
     * @param int $post_id
     * @return array|null ['thumb' => url, 'full' => url, 'alt' => alt] or null if none
     */
    private static function get_primary_product_image( int $post_id ): ?array {
        // Featured image first
        $featured = get_post_thumbnail_id( $post_id );
        if ( $featured ) {
            $thumb = wp_get_attachment_image_url( $featured, 'large' );
            $full  = wp_get_attachment_image_url( $featured, 'full' );
            $alt   = get_post_meta( $featured, '_wp_attachment_image_alt', true ) ?: get_the_title( $post_id );
            if ( $thumb && $full ) {
                return [
                    'thumb' => $thumb,
                    'full'  => $full,
                    'alt'   => $alt,
                ];
            }
        }

        // Fallback to gallery meta
        $images = get_post_meta( $post_id, '_spg_gallery', true );
        if ( empty( $images ) || ! is_array( $images ) ) {
            return null;
        }

        // Take first valid image id
        foreach ( $images as $img_id ) {
            if ( ! is_numeric( $img_id ) ) {
                continue;
            }
            $img_id = (int) $img_id;
            if ( $img_id <= 0 ) {
                continue;
            }
            $thumb = wp_get_attachment_image_url( $img_id, 'large' );
            $full  = wp_get_attachment_image_url( $img_id, 'full' );
            if ( $thumb && $full ) {
                $alt = get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $post_id );
                return [
                    'thumb' => $thumb,
                    'full'  => $full,
                    'alt'   => $alt,
                ];
            }
        }

        return null;
    }
}
