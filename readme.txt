=== SP Gallery ===
Contributors: kyrylo-sanchenko  
Tags: gallery, portfolio, products, tabs, slider, lightbox, custom post type  
Requires at least: 5.8  
Tested up to: 6.5  
Requires PHP: 7.4  
Stable tag: 1.4  
License: MIT  
License URI: https://opensource.org/licenses/MIT

A flexible WordPress plugin for showcasing products and portfolios with tabs, sliders, and lightbox.

== Description ==

SP Gallery is a powerful and extendable gallery plugin designed for product catalogs and portfolio showcases. It features custom post types, category-based tab navigation, responsive grid layouts, Swiper-powered sliders, and Lightbox integration. Ideal for agencies, studios, and online shops.

**Features:**

* Custom Post Types: Products and Projects
* Taxonomies: Product and Portfolio Categories
* Tab-based navigation for subcategories
* Responsive grid layout
* Swiper.js slider integration
* Lightbox image viewer
* Admin dashboard with stats and quick actions
* Fully localized (Text Domain: `spgallery`)
* Clean architecture with base classes for easy extension

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/spgallery`
2. Activate the plugin via the WordPress admin panel
3. Navigate to "Catalog" or "Portfolio" to begin adding content

== Frequently Asked Questions ==

= Does this plugin support translations? =
Yes. All strings are localized and translation-ready. Use Poedit or Loco Translate to create `.mo` files.

= Can I use this with WooCommerce? =
SP Gallery is designed to work independently, but it can complement WooCommerce product pages with custom galleries.

= How do I customize the templates? =
Templates are located in the `/templates` folder. You can override them in your theme by copying them into your theme directory.

== Screenshots ==

1. Admin dashboard with tabs and stats
2. Frontend product grid with tab navigation
3. Lightbox image viewer in action

== Changelog ==

= 1.4 =
* Added abstract CPT base class
* Refactored JavaScript for tabs, sliders, and lightbox
* Added SCSS styles for admin and frontend
* Created taxonomy archive template

= 1.3 =
* Improved tab accessibility with ARIA and keyboard support
* Updated portfolio category template

= 1.2 =
* Added lightbox support with configuration
* Enabled subcategory tab rendering

= 1.1 =
* Fixed named parameter bug in get_labels()
* Resolved missing category page issue

= 1.0 =
* Initial release with Products and Projects CPTs
* Taxonomies for catalog and portfolio categories
* Gallery display with tabs and sliders
* Basic admin metaboxes

== Upgrade Notice ==

= 1.4 =
Major refactor with new CPT architecture and frontend enhancements. Please clear permalinks after updating.

== Credits ==

Developed by Kyrylo Sanchenko  
Website: https://sanchenko.top

== License ==

SP Gallery is released under the MIT License. See LICENSE file for details.
