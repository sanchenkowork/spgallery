# SP Gallery

**SP Gallery** is a powerful and flexible WordPress plugin for displaying products and portfolios as interactive galleries with tabs, sliders, and lightbox functionality. Perfect for shops, studios, and agencies that want to showcase their work or catalog in a stylish way.

## 🔧 Features

- Custom Post Types: `Products` and `Projects`
- Taxonomies: Product and Portfolio Categories
- Responsive product grid layout
- Tab-based navigation for subcategories
- Swiper.js-powered sliders
- Lightbox image viewer
- Admin dashboard with stats and quick actions
- Fully localized (Text Domain: `spgallery`)
- Clean architecture with base classes and extendable components

## 📦 Installation

1. Download or clone the repository into `wp-content/plugins/spgallery`
2. Activate the plugin via the WordPress admin panel
3. Navigate to “Catalog” or “Portfolio” to manage content

## 🧩 Structure

└── 📁spgallery
    └── 📁assets
        └── 📁css
            └── 📁admin
                ├── admin.css
                ├── admin.css.map
                ├── admin.scss
            └── 📁frontend
                ├── _base.scss
                ├── _catalog.scss
                ├── _gallery.scss
                ├── _tabs.scss
                ├── _variables.scss
                ├── frontend.css
                ├── frontend.css.map
                ├── frontend.scss
                ├── responsive.scss
        └── 📁js
            ├── spg-admin.js
            ├── spg-main.js
        └── 📁vendors
            └── 📁lightbox2
                └── 📁css
                    ├── lightbox.min.css
                └── 📁images
                    ├── close.png
                    ├── loading.gif
                    ├── next.png
                    ├── prev.png
                └── 📁js
                    ├── lightbox.min.js
            └── 📁swiper
                ├── swiper-bundle.min.css
                ├── swiper-bundle.min.js
    └── 📁includes
        └── 📁admin
            └── 📁pages
                ├── settings-page.php
            ├── class-admin-gallery-metabox.php
            ├── class-admin-page-settings.php
        └── 📁catalog
            ├── class-catalog-render.php
            ├── class-catalog-security.php
        └── 📁core
            ├── class-assets.php
            ├── class-loader.php
            ├── class-plugin.php
            ├── class-template-loader.php
        └── 📁cpt
            ├── class-cpt-base.php
            ├── class-cpt-products.php
            ├── class-cpt-projects.php
            ├── class-cpt-register.php
        └── 📁projects
            ├── class-projects-render.php
            ├── class-projects-shortcode.php
    └── 📁templates
        └── 📁product
            ├── archive-product-category.php
        └── 📁project
            ├── archive-project-category.php
    ├── README.md
    └── spgallery.php


## 🗣 Localization

Translation files are stored in `/languages`. Use Poedit or Loco Translate to generate `.mo` files.

## 🧪 Requirements

- WordPress 5.8+
- PHP 7.4+
- jQuery and Swiper.js must be available on the frontend

## 📄 License

MIT — free to use, modify, and distribute.