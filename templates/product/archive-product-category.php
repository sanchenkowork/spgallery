<?php
/**
 * Template for catalog category pages
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

get_header();

$current_category = get_queried_object();
?>

<div class="spg-catalog-category-page">
    <?php if ($current_category && !is_wp_error($current_category)) : ?>
        <header class="spg-catalog-header">
            <h1 class="spg-catalog-title"><?php echo esc_html($current_category->name); ?></h1>

            <?php if (!empty($current_category->description)) : ?>
                <div class="spg-catalog-description">
                    <?php echo wp_kses_post($current_category->description); ?>
                </div>
            <?php endif; ?>
        </header>

        <?php
        $terms_args = [
            'taxonomy'   => 'spg_catalog_category',
            'parent'     => $current_category->term_id,
            'hide_empty' => true,
        ];

        if ( function_exists( 'pll_current_language' ) ) {
            $terms_args['lang'] = pll_current_language();
        }

        $subcategories = get_terms( $terms_args );
        ?>

        <div class="spg-catalog-wrapper">
            <!-- Tabs Navigation -->
            <nav class="spg-catalog-tabs" role="tablist">
                <button
                    class="spg-tab active"
                    role="tab"
                    aria-selected="true"
                    aria-controls="tab-all"
                    id="tab-btn-all"
                    data-tab="all"
                >
                    <?php esc_html_e('All', 'spgallery'); ?>
                </button>

                <?php foreach ($subcategories as $subcategory) : ?>
                    <button
                        class="spg-tab"
                        role="tab"
                        aria-selected="false"
                        aria-controls="tab-<?php echo esc_attr($subcategory->slug); ?>"
                        id="tab-btn-<?php echo esc_attr($subcategory->slug); ?>"
                        data-tab="<?php echo esc_attr($subcategory->slug); ?>"
                        tabindex="-1"
                    >
                        <?php echo esc_html($subcategory->name); ?>
                    </button>
                <?php endforeach; ?>
            </nav>

            <!-- Tabs Content -->
            <section class="spg-catalog-content">
                <div
                    class="spg-tab-content active"
                    id="tab-all"
                    role="tabpanel"
                    aria-labelledby="tab-btn-all"
                    tabindex="0"
                >
                    <?php SPG_Catalog_Renderer::display_catalog_products($current_category->term_id, 'all', 'all'); ?>
                </div>

                <?php foreach ($subcategories as $subcategory) : ?>
                    <div
                        class="spg-tab-content"
                        id="tab-<?php echo esc_attr($subcategory->slug); ?>"
                        role="tabpanel"
                        aria-labelledby="tab-btn-<?php echo esc_attr($subcategory->slug); ?>"
                        tabindex="0"
                        hidden
                    >
                        <?php SPG_Catalog_Renderer::display_catalog_products(
                            $current_category->term_id,
                            $subcategory->term_id,
                            $subcategory->slug
                        ); ?>
                    </div>
                <?php endforeach; ?>
            </section>
        </div>
    <?php else : ?>
        <p class="spg-category-not-found">
            <?php esc_html_e('Category not found', 'spgallery'); ?>
        </p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
