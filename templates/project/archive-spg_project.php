<?php
/**
 * Template Name: Portfolio Archive
 * Description: Template for full portfolio archive page.
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

get_header();
?>

<div class="spg-portfolio-category-page">
    <?php SPG_Gallery_Renderer::render_portfolio_gallery([
        'limit'              => -1,
        'posts_per_category' => -1,
        'show_category_link' => true,
        'current_category'   => null,
    ]); ?>
</div>

<?php get_footer(); ?>