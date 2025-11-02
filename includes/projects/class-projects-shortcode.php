<?php
/**
 * Gallery Shortcodes Handler
 * 
 * @package spgallery
 * @since 1.4
 */

if (!defined('ABSPATH')) {
    exit;
}

class SPG_Gallery_Shortcodes {
    
    public function __construct() {
        add_shortcode('portfolio_gallery', [$this, 'portfolio_shortcode']);
    }
    
    public function portfolio_shortcode($atts) {
        $atts = shortcode_atts([
            'category' => '',
            'limit' => -1,
            'posts_per_category' => -1,
            'show_category_link' => 'true',
        ], $atts);
        
        $args = [
            'category' => $atts['category'],
            'limit' => intval($atts['limit']),
            'posts_per_category' => intval($atts['posts_per_category']),
            'show_category_link' => filter_var($atts['show_category_link'], FILTER_VALIDATE_BOOLEAN),
        ];
        
        ob_start();
        SPG_Gallery_Renderer::render_portfolio_gallery($args);
        return ob_get_clean();
    }
}