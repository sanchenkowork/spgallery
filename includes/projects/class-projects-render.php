<?php
/**
 * Gallery Renderer - Refactored
 *
 * @package spgallery
 * @since 1.4
 */

defined( 'ABSPATH' ) || exit;

class SPG_Gallery_Renderer {

    /**
     * Render portfolio grouped by categories
     *
     * @param array $args {
     *   @type string|int|array $category           Slug, ID or array of slugs/IDs to restrict query.
     *   @type int             $limit              Number of posts to query (-1 = all).
     *   @type int             $posts_per_category Max projects per category (-1 = unlimited).
     *   @type bool            $show_category_link Show "More projects" link.
     *   @type WP_Term|null    $current_category   If provided, show only this term.
     * }
     * @return void
     */
    public static function render_portfolio_gallery( $args = [] ) {
        $defaults = [
            'category'           => '',
            'limit'              => -1,
            'posts_per_category' => -1,
            'show_category_link' => true,
            'current_category'   => null,
        ];

        $args = wp_parse_args( $args, $defaults );

        $query_args = self::build_project_query_args( $args );

        $projects = new WP_Query( $query_args );

        if ( ! $projects->have_posts() ) {
            echo '<p class="spg-no-projects">' . esc_html__( 'No projects found', 'spgallery' ) . '</p>';
            wp_reset_postdata();
            return;
        }

        $categories = self::collect_projects_by_category( $projects, (int) $args['posts_per_category'] );

        wp_reset_postdata();

        if ( empty( $categories ) ) {
            echo '<p class="spg-no-projects">' . esc_html__( 'No projects found', 'spgallery' ) . '</p>';
            return;
        }

        echo '<div class="spg-portfolio-wrapper">';
        foreach ( $categories as $cat_data ) {
            self::render_category_block( $cat_data, $args );
        }
        echo '</div>';
    }

    /**
     * Render portfolio archive for a single category
     *
     * @param WP_Term|null $current_category
     * @return void
     */
    public static function render_portfolio_archive( $current_category = null ) {
        self::render_portfolio_gallery( [
            'current_category'   => $current_category,
            'show_category_link' => false,
            'posts_per_category' => -1,
            'limit'              => -1,
        ] );
    }

    /**
     * Build WP_Query args for projects
     *
     * @param array $args
     * @return array
     */
    protected static function build_project_query_args( $args ) {
        $query_args = [
            'post_type'      => 'spg_project',
            'posts_per_page' => (int) $args['limit'],
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ];

        // current_category takes precedence if provided
        if ( ! empty( $args['current_category'] ) && is_object( $args['current_category'] ) && isset( $args['current_category']->term_id ) ) {
            $query_args['tax_query'] = [
                [
                    'taxonomy' => 'spg_category',
                    'field'    => 'term_id',
                    'terms'    => (int) $args['current_category']->term_id,
                ],
            ];
            $query_args['posts_per_page'] = -1;
            return $query_args;
        }

        // Accept slug, id or array; sanitize based on type
        if ( ! empty( $args['category'] ) ) {
            $terms = $args['category'];

            if ( is_string( $terms ) ) {
                $terms = array_map( 'trim', explode( ',', $terms ) );
                $terms = array_filter( $terms );
            }

            if ( is_array( $terms ) ) {
                // sanitize each term (could be slug or numeric)
                $sanitized = [];
                foreach ( $terms as $t ) {
                    if ( is_numeric( $t ) ) {
                        $sanitized[] = (int) $t;
                    } else {
                        $sanitized[] = sanitize_text_field( $t );
                    }
                }
                if ( ! empty( $sanitized ) ) {
                    $query_args['tax_query'] = [
                        [
                            'taxonomy' => 'spg_category',
                            'field'    => 'slug',
                            'terms'    => $sanitized,
                        ],
                    ];
                }
            } elseif ( is_numeric( $terms ) ) {
                $query_args['tax_query'] = [
                    [
                        'taxonomy' => 'spg_category',
                        'field'    => 'term_id',
                        'terms'    => (int) $terms,
                    ],
                ];
            } elseif ( is_string( $terms ) ) {
                $query_args['tax_query'] = [
                    [
                        'taxonomy' => 'spg_category',
                        'field'    => 'slug',
                        'terms'    => sanitize_text_field( $terms ),
                    ],
                ];
            }
        }

        /**
         * Allow customization of the query args before executing
         * Hook: spg_project_query_args
         */
        return apply_filters( 'spg_project_query_args', $query_args, $args );
    }

    /**
     * Collect projects grouped by category
     *
     * @param WP_Query $projects
     * @param int      $max_per_category
     * @return array
     */
    protected static function collect_projects_by_category( WP_Query $projects, $max_per_category = -1 ) {
        $categories = [];

        while ( $projects->have_posts() ) {
            $projects->the_post();
            $project_id = get_the_ID();
            $terms      = get_the_terms( $project_id, 'spg_category' );

            if ( ! $terms || is_wp_error( $terms ) ) {
                continue;
            }

            foreach ( $terms as $term ) {
                $term_id = (int) $term->term_id;

                if ( ! isset( $categories[ $term_id ] ) ) {
                    $categories[ $term_id ] = [
                        'term'     => $term,
                        'projects' => [],
                    ];
                }

                if ( $max_per_category === -1 || count( $categories[ $term_id ]['projects'] ) < (int) $max_per_category ) {
                    $categories[ $term_id ]['projects'][] = $project_id;
                }
            }
        }

        /**
         * Preserve order: convert associative by term_id to indexed array
         */
        return array_values( $categories );
    }

    /**
     * Render single category block
     *
     * @param array $cat_data
     * @param array $args
     */
    protected static function render_category_block( $cat_data, $args ) {
        /** @var WP_Term $term */
        $term = $cat_data['term'];
        $projects = $cat_data['projects'];

        $term_name        = esc_html( $term->name );
        $term_description = wp_kses_post( $term->description );

        echo '<div class="spg-project-wrapper">';

        echo '<div class="spg-project-background-title"><h2>' . $term_name . '</h2></div>';

        echo '<div class="spg-project-grid">';

        // Info column
        echo '<div class="spg-project-info">';
        echo '<h2 class="spg-project-title">' . $term_name . '</h2>';
        if ( $term_description ) {
            echo '<div class="spg-description">' . $term_description . '</div>';
        }

        if ( ! empty( $args['show_category_link'] ) && empty( $args['current_category'] ) ) {
            $term_link = get_term_link( $term );
            if ( ! is_wp_error( $term_link ) ) {
                echo '<a href="' . esc_url( $term_link ) . '" class="spg-view-more-btn">';
                echo esc_html__( 'More projects', 'spgallery' );
                echo '</a>';
            }
        }
        echo '</div>'; // .spg-project-info

        // Projects grid
        foreach ( $projects as $project_id ) {
            self::render_project_gallery( (int) $project_id );
        }

        echo '</div>'; // .spg-project-grid
        echo '</div>'; // .spg-project-wrapper
    }

    /**
     * Render gallery for a single project
     *
     * @param int $project_id
     */
    public static function render_project_gallery( $project_id ) {
        $project_id = (int) $project_id;
        if ( $project_id <= 0 ) {
            return;
        }

        $images = get_post_meta( $project_id, '_spg_gallery', true );
        if ( empty( $images ) || ! is_array( $images ) ) {
            return;
        }

        // Filter out invalid image IDs early
        $images = array_filter( $images, function( $id ) {
            return is_numeric( $id ) && (int) $id > 0;
        } );
        if ( empty( $images ) ) {
            return;
        }

        $image_count       = count( $images );
        $lightbox_enabled  = get_option( 'spg_enable_lightbox', '1' ) === '1';
        $class_attr        = $lightbox_enabled ? 'spg-slide-image' : '';

        echo '<div class="spg-project-single-gallery" data-project-id="' . esc_attr( $project_id ) . '">';
        echo '<div class="swiper spg-gallery-slider">';
        echo '<div class="swiper-wrapper">';

        foreach ( $images as $image_id ) {
            $image_id = (int) $image_id;
            $thumb    = wp_get_attachment_image_url( $image_id, 'large' );
            $full     = wp_get_attachment_image_url( $image_id, 'full' );

            if ( ! $thumb || ! $full ) {
                continue;
            }

            $alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
            if ( ! $alt ) {
                $alt = get_the_title( $project_id ) ?: '';
            }
            $alt_esc = esc_attr( $alt );

            echo '<div class="swiper-slide">';
            $a_attrs = [];
            $a_attrs[] = 'href="' . esc_url( $full ) . '"';
            if ( $class_attr ) {
                $a_attrs[] = 'class="' . esc_attr( $class_attr ) . '"';
            }
            if ( $lightbox_enabled ) {
                $a_attrs[] = 'data-lightbox="project-' . esc_attr( $project_id ) . '"';
                $a_attrs[] = 'data-title="' . $alt_esc . '"';
            }
            echo '<a ' . implode( ' ', $a_attrs ) . '>';
            echo '<img src="' . esc_url( $thumb ) . '" alt="' . $alt_esc . '" loading="lazy" />';
            echo '</a>';
            echo '</div>';
        }

        echo '</div>'; // .swiper-wrapper

        if ( $image_count > 1 ) {
            // controls
            echo '<div class="swiper-button-prev-custom">';
            echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">';
            echo '<path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
            echo '</svg>';
            echo '</div>';

            echo '<div class="swiper-button-next-custom">';
            echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">';
            echo '<path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
            echo '</svg>';
            echo '</div>';

            echo '<div class="swiper-pagination" aria-hidden="true"></div>';
        }

        echo '</div>'; // .swiper
        echo '</div>'; // .spg-project-single-gallery
    }
}
