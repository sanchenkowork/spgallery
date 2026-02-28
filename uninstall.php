<?php
/**
 * Uninstall SP Gallery
 *
 * Runs automatically when the plugin is deleted via the WordPress admin.
 * Removes all options, post meta, posts, and taxonomy terms created by the plugin.
 *
 * @package spgallery
 */

// WordPress sets this constant before running uninstall.php.
// Exit immediately if called directly.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// --- Options ---
delete_option( 'spg_enable_lightbox' );

// --- Post meta for all plugin post types ---
$post_types = [ 'spg_project', 'spg_catalog' ];

foreach ( $post_types as $post_type ) {
    $posts = get_posts( [
        'post_type'      => $post_type,
        'post_status'    => 'any',
        'numberposts'    => -1,
        'fields'         => 'ids',
    ] );

    foreach ( $posts as $post_id ) {
        delete_post_meta( $post_id, '_spg_gallery' );
        wp_delete_post( $post_id, true );
    }
}

// --- Taxonomy terms ---
$taxonomies = [ 'spg_category', 'spg_catalog_category' ];

foreach ( $taxonomies as $taxonomy ) {
    $terms = get_terms( [
        'taxonomy'   => $taxonomy,
        'hide_empty' => false,
        'fields'     => 'ids',
    ] );

    if ( is_array( $terms ) ) {
        foreach ( $terms as $term_id ) {
            wp_delete_term( $term_id, $taxonomy );
        }
    }
}

// --- Rewrite rules ---
flush_rewrite_rules();
