<?php
/**
 * Archive Template for All Products
 *
 * @package spgallery
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="spg-catalog-category-page">
    <header class="spg-catalog-header">
        <h1 class="spg-catalog-title"><?php esc_html_e( 'All Products', 'spgallery' ); ?></h1>
    </header>

    <div class="spg-catalog-wrapper">
        <?php
        // Query all published products
        $products_query = new WP_Query( [
            'post_type'      => 'spg_catalog',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'no_found_rows'  => true,
        ] );

        if ( ! $products_query->have_posts() ) :
            ?>
            <p class="spg-no-products"><?php esc_html_e( 'No products found', 'spgallery' ); ?></p>
        <?php
        else :
            $lightbox_enabled = get_option( 'spg_enable_lightbox', '1' ) === '1';

            echo '<div class="spg-catalog-grid">';

            while ( $products_query->have_posts() ) {
                $products_query->the_post();
                $post_id = (int) get_the_ID();

                // Get primary image: featured first, then first image from _spg_gallery
                $img_thumb = '';
                $img_full  = '';
                $img_alt   = '';

                $featured = get_post_thumbnail_id( $post_id );
                if ( $featured ) {
                    $img_thumb = wp_get_attachment_image_url( $featured, 'large' );
                    $img_full  = wp_get_attachment_image_url( $featured, 'full' );
                    $img_alt   = get_post_meta( $featured, '_wp_attachment_image_alt', true ) ?: get_the_title( $post_id );
                }

                if ( empty( $img_thumb ) || empty( $img_full ) ) {
                    $gallery = get_post_meta( $post_id, '_spg_gallery', true );
                    if ( is_array( $gallery ) && ! empty( $gallery ) ) {
                        foreach ( $gallery as $g_id ) {
                            if ( ! is_numeric( $g_id ) ) {
                                continue;
                            }
                            $g_id = (int) $g_id;
                            if ( $g_id <= 0 ) {
                                continue;
                            }
                            $thumb = wp_get_attachment_image_url( $g_id, 'large' );
                            $full  = wp_get_attachment_image_url( $g_id, 'full' );
                            if ( $thumb && $full ) {
                                $img_thumb = $thumb;
                                $img_full  = $full;
                                $img_alt   = get_post_meta( $g_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $post_id );
                                break;
                            }
                        }
                    }
                }

                // If still no image, skip rendering this product
                if ( ! $img_thumb || ! $img_full ) {
                    continue;
                }

                // For grouping in lightbox we don't have parent category here; use 'all' group
                $group = 'catalog-all-all';
                $img_src = esc_url( $img_thumb );
                $img_alt_esc = esc_attr( $img_alt );
                $full_esc = esc_url( $img_full );

                echo '<div class="spg-catalog-product">';
                    echo '<div class="spg-product-image">';

                        $a_attrs = [];
                        $a_attrs[] = 'href="' . $full_esc . '"';
                        if ( $lightbox_enabled ) {
                            $a_attrs[] = 'data-lightbox="' . esc_attr( $group ) . '"';
                            $a_attrs[] = 'data-title="' . $img_alt_esc . '"';
                        }

                        echo '<a ' . implode( ' ', $a_attrs ) . '>';
                            echo '<img src="' . $img_src . '" alt="' . $img_alt_esc . '" loading="lazy" />';
                        echo '</a>';

                    echo '</div>';
                echo '</div>';
            }

            echo '</div>'; // .spg-catalog-grid

            wp_reset_postdata();
        endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>