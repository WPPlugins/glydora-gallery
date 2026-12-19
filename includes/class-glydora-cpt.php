<?php
/**
 * Post Type & Admin Columns Registration
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;

class Glydora_CPT {

    public function __construct() {
        add_action('init', [$this, 'register_gallery_cpt']);
        add_filter('manage_glydora_gallery_posts_columns', [$this, 'register_admin_columns']);
        add_action('manage_glydora_gallery_posts_custom_column', [$this, 'render_admin_columns'], 10, 2);
    }

    /**
     * Register CPT
     */
    public function register_gallery_cpt() {
        $labels = [
            'name'               => __('Glydora Galleries', 'glydora-gallery'),
            'singular_name'      => __('Glydora Gallery', 'glydora-gallery'),
            'menu_name'          => __('Glydora Gallery', 'glydora-gallery'),
            'all_items'          => __('All Galleries', 'glydora-gallery'),
            'add_new'            => __('Add New Gallery', 'glydora-gallery'),
            'add_new_item'       => __('Add New Gallery', 'glydora-gallery'),
            'edit_item'          => __('Edit Gallery', 'glydora-gallery'),
            'new_item'           => __('New Gallery', 'glydora-gallery'),
            'view_item'          => __('View Gallery', 'glydora-gallery'),
            'search_items'       => __('Search Galleries', 'glydora-gallery'),
            'not_found'          => __('No galleries found', 'glydora-gallery'),
            'not_found_in_trash' => __('No galleries found in trash', 'glydora-gallery'),
        ];

        register_post_type('glydora_gallery', [
            'labels'       => $labels,
            'public'       => false,
            'show_ui'      => true,
            'show_in_menu' => true,
            'supports'     => ['title'],
            'menu_icon'    => 'dashicons-format-gallery',
        ]);
    }

    /**
     * Custom Admin List Columns
     */
    public function register_admin_columns($columns) {
        $new_columns = [];
        foreach ($columns as $key => $title) {
            $new_columns[$key] = $title;
            if ($key === 'title') {
                $new_columns['glydora_shortcode'] = __('Shortcode & Slug', 'glydora-gallery');
                $new_columns['glydora_layout']    = __('Layout', 'glydora-gallery');
                $new_columns['glydora_grid']      = __('Cols × Rows', 'glydora-gallery');
                $new_columns['glydora_count']     = __('Media Items', 'glydora-gallery');
            }
        }
        return $new_columns;
    }

    /**
     * Render Admin Column Content
     */
    public function render_admin_columns($column, $post_id) {
        $post = get_post($post_id);
        $slug = $post ? $post->post_name : '';
        if (!$slug && $post) {
            $slug = sanitize_title($post->post_title);
        }

        switch ($column) {
            case 'glydora_shortcode':
                $shortcode = !empty($slug) ? '[glydora_gallery slug="' . esc_attr($slug) . '"]' : '[glydora_gallery id="' . esc_attr($post_id) . '"]';
                echo '<div class="glydora-col-shortcode-wrap">';
                echo '<div class="glydora-col-shortcode-row">';
                echo '<code class="glydora-code-badge glydora-highlight-badge">' . esc_html($shortcode) . '</code> ';
                echo '<button type="button" class="button button-small button-primary glydora-copy-btn" data-shortcode="' . esc_attr($shortcode) . '" title="' . esc_attr__('Copy shortcode', 'glydora-gallery') . '">' . esc_html__('Copy', 'glydora-gallery') . '</button>';
                echo '</div>';
                if (!empty($slug)) {
                    echo '<div class="glydora-col-slug-sub"><span class="glydora-col-slug-label">' . esc_html__('Slug:', 'glydora-gallery') . '</span> <code class="glydora-slug-sub-badge glydora-copy-btn" data-shortcode="' . esc_attr($slug) . '" title="' . esc_attr__('Click to copy slug', 'glydora-gallery') . '">' . esc_html($slug) . '</code></div>';
                }
                echo '</div>';
                break;

            case 'glydora_layout':
                $raw_layout = get_post_meta($post_id, '_glydora_layout', true);
                $style      = get_post_meta($post_id, '_glydora_style', true);

                $is_slider  = ($raw_layout === 'slider');
                $is_masonry = empty($style) ? ($raw_layout !== 'grid') : ($style === 'masonry');

                if ($is_slider && $is_masonry) {
                    echo '<span class="glydora-pill glydora-badge-purple">' . esc_html__('Masonry Slider', 'glydora-gallery') . '</span>';
                } elseif ($is_slider && !$is_masonry) {
                    echo '<span class="glydora-pill glydora-badge-slider">' . esc_html__('Uniform Slider', 'glydora-gallery') . '</span>';
                } elseif (!$is_slider && $is_masonry) {
                    echo '<span class="glydora-pill glydora-badge-masonry">' . esc_html__('Masonry Grid', 'glydora-gallery') . '</span>';
                } else {
                    echo '<span class="glydora-pill glydora-badge-grid">' . esc_html__('Uniform Grid', 'glydora-gallery') . '</span>';
                }
                break;

            case 'glydora_grid':
                $cols = get_post_meta($post_id, '_glydora_columns', true) ?: '4';
                $rows = get_post_meta($post_id, '_glydora_rows', true) ?: '1';
                echo '<strong>' . esc_html($cols) . '</strong> ' . esc_html__('cols', 'glydora-gallery') . ' × <strong>' . esc_html($rows) . '</strong> ' . esc_html__('rows', 'glydora-gallery');
                break;

            case 'glydora_count':
                $media = get_post_meta($post_id, '_glydora_media', true);
                $count = is_array($media) ? count($media) : 0;
                echo esc_html($count) . ' ' . esc_html(_n('item', 'items', $count, 'glydora-gallery'));
                break;
        }
    }
}

