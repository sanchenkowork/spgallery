<?php
/**
 * Template Name: Portfolio Category
 * Description: Template for single portfolio category page.
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

get_header();

$current_category = get_queried_object();
?>

<div class="spg-portfolio-category-page">
    <?php if ($current_category && !is_wp_error($current_category)) : ?>
        <?php SPG_Gallery_Renderer::render_portfolio_archive($current_category); ?>
    <?php else : ?>
        <p class="spg-category-not-found">
            <?php esc_html_e('Category not found', 'spgallery'); ?>
        </p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
