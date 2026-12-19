<?php
/**
 * Admin Metaboxes, Saving & Scripts
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;

class Glydora_Admin {

    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_gallery_metaboxes']);
        add_action('save_post_glydora_gallery', [$this, 'save_gallery_data']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin']);
    }

    /**
     * Register Metaboxes
     */
    public function add_gallery_metaboxes() {
        // Main Media Uploader
        add_meta_box(
            'glydora_gallery_media',
            __('Gallery Media (Images & Videos)', 'glydora-gallery'),
            [$this, 'metabox_media_html'],
            'glydora_gallery',
            'normal',
            'high'
        );

        // Layout & Settings
        add_meta_box(
            'glydora_gallery_settings',
            __('Gallery Layout & Grid Settings', 'glydora-gallery'),
            [$this, 'metabox_settings_html'],
            'glydora_gallery',
            'normal',
            'high'
        );
    }

    /**
     * Media Uploader Metabox HTML
     */
    public function metabox_media_html($post) {
        $raw_media = get_post_meta($post->ID, '_glydora_media', true);
        if (!is_array($raw_media)) $raw_media = [];

        // Prune any deleted / invalid attachment IDs so admin matches frontend perfectly
        $media = [];
        foreach ($raw_media as $mid) {
            $mid = intval($mid);
            if ($mid > 0 && wp_get_attachment_url($mid)) {
                $media[] = $mid;
            }
        }
        wp_nonce_field('glydora_save_gallery_action', 'glydora_gallery_nonce');

        $slug = $post->post_name ?: sanitize_title($post->post_title);
        $shortcode_slug = $slug ? '[glydora_gallery slug="' . esc_attr($slug) . '"]' : '[glydora_gallery id="' . esc_attr($post->ID) . '"]';

        include GLYDORA_PLUGIN_DIR . 'templates/admin/metabox-media.php';
    }

    /**
     * Settings Metabox HTML
     */
    public function metabox_settings_html($post) {
        $raw_layout = get_post_meta($post->ID, '_glydora_layout', true);
        $raw_style  = get_post_meta($post->ID, '_glydora_style', true);

        if ($raw_layout === 'slider' && $raw_style === 'masonry') {
            $layout_type = 'masonry_slider';
        } elseif ($raw_layout === 'slider') {
            $layout_type = 'uniform_slider';
        } elseif ($raw_style === 'uniform') {
            $layout_type = 'uniform_grid';
        } else {
            $layout_type = 'masonry'; // default
        }

        $columns  = get_post_meta($post->ID, '_glydora_columns', true) ?: '4';
        $rows     = get_post_meta($post->ID, '_glydora_rows', true) ?: '1';
        $gap      = get_post_meta($post->ID, '_glydora_gap', true) ?: '16';
        $aspect   = get_post_meta($post->ID, '_glydora_aspect', true) ?: '4/3';
        $fit      = get_post_meta($post->ID, '_glydora_fit', true) ?: 'cover';
        $autoplay = get_post_meta($post->ID, '_glydora_autoplay', true) ?: '0';
        $speed    = get_post_meta($post->ID, '_glydora_speed', true) ?: '4000';
        $arrows   = get_post_meta($post->ID, '_glydora_arrows', true) !== '0';
        $dots     = get_post_meta($post->ID, '_glydora_dots', true) !== '0';
        $loop     = get_post_meta($post->ID, '_glydora_loop', true) ?: '0';

        $is_slider = ($layout_type === 'masonry_slider' || $layout_type === 'uniform_slider');

        include GLYDORA_PLUGIN_DIR . 'templates/admin/metabox-settings.php';
    }

    /**
     * Save Gallery Data
     */
    public function save_gallery_data($post_id) {
        // Verify nonce
        if (!isset($_POST['glydora_gallery_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['glydora_gallery_nonce'])), 'glydora_save_gallery_action')) {
            return;
        }

        // Autosave and revision checks
        if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
            return;
        }

        // Permissions check
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save Media IDs
        if (isset($_POST['glydora_media_ids'])) {
            $raw_ids = explode(',', sanitize_text_field(wp_unslash($_POST['glydora_media_ids'])));
            $media_ids = [];
            foreach ($raw_ids as $raw_id) {
                $mid = absint($raw_id);
                if ($mid > 0 && get_post_type($mid) === 'attachment') {
                    $media_ids[] = $mid;
                }
            }
            update_post_meta($post_id, '_glydora_media', $media_ids);
        }

        // Save Layout Type
        if (isset($_POST['glydora_layout_type'])) {
            $type = sanitize_key(wp_unslash($_POST['glydora_layout_type']));
            switch ($type) {
                case 'masonry_slider':
                    update_post_meta($post_id, '_glydora_layout', 'slider');
                    update_post_meta($post_id, '_glydora_style', 'masonry');
                    break;
                case 'uniform_grid':
                    update_post_meta($post_id, '_glydora_layout', 'grid');
                    update_post_meta($post_id, '_glydora_style', 'uniform');
                    break;
                case 'uniform_slider':
                    update_post_meta($post_id, '_glydora_layout', 'slider');
                    update_post_meta($post_id, '_glydora_style', 'uniform');
                    break;
                case 'masonry':
                default:
                    update_post_meta($post_id, '_glydora_layout', 'grid');
                    update_post_meta($post_id, '_glydora_style', 'masonry');
                    break;
            }
        }

        // Save Columns
        if (isset($_POST['glydora_columns'])) {
            $cols = max(1, min(6, intval(wp_unslash($_POST['glydora_columns']))));
            update_post_meta($post_id, '_glydora_columns', $cols);
        }

        // Save Rows
        if (isset($_POST['glydora_rows'])) {
            $rows = max(1, min(6, intval(wp_unslash($_POST['glydora_rows']))));
            update_post_meta($post_id, '_glydora_rows', $rows);
        }

        // Save Gap
        if (isset($_POST['glydora_gap'])) {
            $gap = max(0, min(60, intval(wp_unslash($_POST['glydora_gap']))));
            update_post_meta($post_id, '_glydora_gap', $gap);
        }

        // Save Aspect Ratio
        if (isset($_POST['glydora_aspect'])) {
            $valid_aspects = ['4/3', '1/1', '3/2', '3/4', '16/9', 'auto'];
            $posted_aspect = sanitize_text_field(wp_unslash($_POST['glydora_aspect']));
            $aspect_val = in_array($posted_aspect, $valid_aspects, true) ? $posted_aspect : '4/3';
            update_post_meta($post_id, '_glydora_aspect', $aspect_val);
        }

        // Save Fit Mode
        if (isset($_POST['glydora_fit'])) {
            $valid_fits = ['cover', 'contain', 'scale-down'];
            $posted_fit = sanitize_key(wp_unslash($_POST['glydora_fit']));
            $fit_val = in_array($posted_fit, $valid_fits, true) ? $posted_fit : 'cover';
            update_post_meta($post_id, '_glydora_fit', $fit_val);
        }

        // Save Slider Options (checkbox fields — sanitize even for boolean checks per WPCS)
        update_post_meta($post_id, '_glydora_autoplay', ! empty(sanitize_text_field(wp_unslash($_POST['glydora_autoplay'] ?? ''))) ? '1' : '0');
        if (isset($_POST['glydora_speed'])) {
            $speed = max(1000, min(15000, intval(wp_unslash($_POST['glydora_speed']))));
            update_post_meta($post_id, '_glydora_speed', $speed);
        }
        update_post_meta($post_id, '_glydora_arrows', ! empty(sanitize_text_field(wp_unslash($_POST['glydora_arrows'] ?? ''))) ? '1' : '0');
        update_post_meta($post_id, '_glydora_dots', ! empty(sanitize_text_field(wp_unslash($_POST['glydora_dots'] ?? ''))) ? '1' : '0');
        update_post_meta($post_id, '_glydora_loop', ! empty(sanitize_text_field(wp_unslash($_POST['glydora_loop'] ?? ''))) ? '1' : '0');
    }

    /**
     * Enqueue Admin Assets
     */
    public function enqueue_admin() {
        $screen = get_current_screen();

        if ($screen && $screen->post_type === 'glydora_gallery') {
            wp_enqueue_media();
            wp_enqueue_script('jquery-ui-sortable');
            wp_enqueue_style('glydora-admin-css', GLYDORA_PLUGIN_URL . 'assets/css/admin.css', [], GLYDORA_VERSION);
            wp_enqueue_script('glydora-admin-js', GLYDORA_PLUGIN_URL . 'assets/js/admin.js', ['jquery', 'jquery-ui-sortable'], GLYDORA_VERSION, true);
            wp_localize_script('glydora-admin-js', 'glydoraAdminL10n', [
                'mediaTitle' => __('Select Gallery Images or Videos', 'glydora-gallery'),
                'videoLabel' => __('Video', 'glydora-gallery'),
                'removeItem' => __('Remove Item', 'glydora-gallery'),
                'copied'     => __('Copied!', 'glydora-gallery'),
                'rowsSlider' => __('For Slider: sets items per slide page (Columns × Rows). E.g. 4 cols × 3 rows = 12 items.', 'glydora-gallery'),
                'rowsGrid'   => __('For Grid: determines row alignment.', 'glydora-gallery'),
            ]);
        }
    }
}

