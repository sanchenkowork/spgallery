<?php
/**
 * Settings Page Template
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

$stats = SPG_Admin_Settings_Page::get_instance()->get_dashboard_stats();
?>

<div class="wrap spg-admin-dashboard">
    <h1 class="spg-admin-title">
        <span class="dashicons dashicons-portfolio"></span>
        <?php esc_html_e('SP Gallery Dashboard', 'spgallery'); ?>
    </h1>

    <!-- Tabs Navigation -->
    <div class="spg-admin-tabs">
        <?php
        $tabs = [
            'projects' => ['icon' => 'portfolio', 'label' => __('Projects', 'spgallery')],
            'products' => ['icon' => 'cart', 'label' => __('Products', 'spgallery')],
        ];
        foreach ($tabs as $slug => $tab) :
        ?>
            <button class="spg-tab-button<?php echo $slug === 'projects' ? ' active' : ''; ?>" data-tab="<?php echo esc_attr($slug); ?>">
                <span class="dashicons dashicons-<?php echo esc_attr($tab['icon']); ?>"></span>
                <?php echo esc_html($tab['label']); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Tab Content -->
    <?php
    $sections = [
        'projects' => [
            [
                'key'   => 'projects',
                'icon'  => 'portfolio',
                'title' => __('Projects', 'spgallery'),
            ],
            [
                'key'   => 'project_categories',
                'icon'  => 'category',
                'title' => __('Project Categories', 'spgallery'),
            ],
        ],
        'products' => [
            [
                'key'   => 'products',
                'icon'  => 'cart',
                'title' => __('Products', 'spgallery'),
            ],
            [
                'key'   => 'product_categories',
                'icon'  => 'tag',
                'title' => __('Product Categories', 'spgallery'),
            ],
        ],
    ];

    foreach ($sections as $tab_slug => $cards) :
    ?>
        <div class="spg-tab-content<?php echo $tab_slug === 'projects' ? ' active' : ''; ?>" id="<?php echo esc_attr($tab_slug); ?>-tab">
            <div class="spg-stats-grid">
                <?php foreach ($cards as $card) :
                    $data = $stats[$card['key']];
                ?>
                    <div class="spg-stat-card">
                        <div class="spg-stat-header">
                            <span class="dashicons dashicons-<?php echo esc_attr($card['icon']); ?>"></span>
                            <h3><?php echo esc_html($card['title']); ?></h3>
                        </div>
                        <div class="spg-stat-count">
                            <?php echo esc_html(intval($data['count'])); ?>
                        </div>
                        <div class="spg-stat-actions">
                            <a href="<?php echo esc_url($data['add_url']); ?>" class="button button-primary">
                                <?php esc_html_e('Add New', 'spgallery'); ?>
                            </a>
                            <a href="<?php echo esc_url($data['all_url']); ?>" class="button">
                                <?php esc_html_e('View All', 'spgallery'); ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="spg-settings-form">
                <h2><?php esc_html_e('Gallery Settings', 'spgallery'); ?></h2>
                <form method="post" action="options.php">
                    <?php
                    settings_fields('spgallery_settings');
                    do_settings_sections('spgallery-settings');
                    submit_button();
                    ?>
                </form>
            </div>

            <div class="spg-quick-actions">
                <?php if ($tab_slug === 'projects') : ?>
                    <h3><?php esc_html_e('Shortcodes for Projects', 'spgallery'); ?></h3>
                    <div class="spg-shortcode-example">
                        <code>[portfolio_gallery]</code> – <?php esc_html_e('Display all projects', 'spgallery'); ?>
                    </div>
                    <div class="spg-shortcode-example">
                        <code>[portfolio_gallery category="web-design"]</code> – <?php esc_html_e('Projects by category', 'spgallery'); ?>
                    </div>
                    <div class="spg-shortcode-example">
                        <code>[portfolio_gallery limit="10" posts_per_category="3"]</code> – <?php esc_html_e('With limits', 'spgallery'); ?>
                    </div>
                <?php else : ?>
                    <h3><?php esc_html_e('About Products', 'spgallery'); ?></h3>
                    <p><?php esc_html_e('Products are displayed automatically on category pages. No shortcodes needed.', 'spgallery'); ?></p>
                    <p><?php esc_html_e('Visit your site to see product categories with interactive tabs.', 'spgallery'); ?></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
