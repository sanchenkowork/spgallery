# Changelog

All notable changes to SP Gallery will be documented in this file.

## [2.0.0] — 2026-02-27

### Added
- `register_activation_hook()` — sets default options and flushes rewrite rules on activation
- `register_deactivation_hook()` — flushes rewrite rules on deactivation
- `uninstall.php` — removes all plugin options, posts, meta, and taxonomy terms on deletion
- `sanitize_checkbox()` method in `SPG_Admin_Settings_Page`
- PHPDoc blocks added to all public methods across admin classes

### Changed
- `register_setting()` now includes `type`, `default`, and `sanitize_callback` args
- Lightbox assets load conditionally — only when the option is enabled
- Asset registration skips files that do not exist on disk
- Removed undefined `spgallery-catalog` handle from frontend enqueue
- `pll_current_language()` call wrapped in `function_exists()` guard
- All Russian comments replaced with English
- Hardcoded label strings in `get_dashboard_stats()` wrapped in `__()`
- `console.log` debug statement removed from `spg-main.js`
- Lightbox `albumLabel` translated from Russian to English

### Fixed
- `remove_catalog_permalinks()` returned `'#'` instead of `''`
- Missing type hints on `SPG_Catalog_Security` method parameters and return types

### Security
- Added `wp_is_post_revision()` check in `save_gallery()` to prevent revision overwrites
- Added `wp_unslash()` before `sanitize_text_field()` on POST data
- Attachment IDs now validated with `wp_attachment_is_image()` before saving
- Added `sanitize_key()` on nonce field value before `wp_verify_nonce()`
- Added `current_user_can()` check in `get_dashboard_stats()`

## [1.4] — 2025-11-01
### Added
- Abstract class `SPG_CPT_Base` for CPT registration
- Full JS refactor: tabs, sliders, lightbox
- SCSS styles for admin and frontend
- Template `taxonomy-spg_catalog_category.php`

## [1.3] — 2025-10-15
### Changed
- Improved tab system: added ARIA attributes and keyboard navigation
- Updated portfolio category template

## [1.2] — 2025-10-01
### Added
- Lightbox support with configuration
- Subcategory rendering in tabs

## [1.1] — 2025-09-20
### Fixed
- Error with named parameters in `get_labels()`
- Issue with category page visibility

## [1.0] — 2025-09-01
### Initial release
- CPT registration: Products and Projects
- Taxonomies: `spg_catalog_category`, `spg_category`
- Gallery display with tabs
- Basic admin metaboxes
