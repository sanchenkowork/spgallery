<?php
/**
 * Abstract Base Class for CPT Registration
 *
 * @package spgallery
 */

defined('ABSPATH') || exit;

abstract class SPG_CPT_Base {

    protected string $post_type;
    protected string $taxonomy;
    protected string $slug;
    protected string $label_singular;
    protected string $label_plural;

    public function register(): void {
        $this->register_post_type();
        $this->register_taxonomy();
    }

    protected function register_post_type(): void {
        $args = [
            'labels'              => SPG_CPT_Register::get_labels($this->label_singular, $this->label_plural, $this->slug),
            'public'              => true,
            'has_archive'         => true,
            'menu_icon'           => $this->get_menu_icon(),
            'supports'            => $this->get_supported_features(),
            'show_in_rest'        => true,
            'rewrite'             => ['slug' => $this->slug],
            'capability_type'     => 'post',
            'map_meta_cap'        => true,
            'show_in_nav_menus'   => true,
            'exclude_from_search' => false,
        ];

        register_post_type($this->post_type, $args);
    }

    protected function register_taxonomy(): void {
        $args = [
            'labels'            => SPG_CPT_Register::get_taxonomy_labels('Category', 'Categories'),
            'hierarchical'      => true,
            'public'            => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => ['slug' => "{$this->slug}-category"],
            'show_in_nav_menus' => true,
        ];

        register_taxonomy($this->taxonomy, $this->post_type, $args);
    }

    abstract protected function get_menu_icon(): string;

    abstract protected function get_supported_features(): array;

    public function get_post_type(): string {
        return $this->post_type;
    }

    public function get_taxonomy(): string {
        return $this->taxonomy;
    }
}
