<?php
/**
 * Frontend Gallery Rendering & Enqueues
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;

class Glydora_Frontend {

    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'register_frontend_assets']);
        add_shortcode('glydora_gallery', [$this, 'render_gallery']);
    }

    /**
     * Register Frontend Assets (Enqueued only when shortcode renders)
     */
    public function register_frontend_assets() {
        wp_register_style('glydora-css', GLYDORA_PLUGIN_URL . 'assets/css/gallery.css', [], GLYDORA_VERSION);
        wp_register_script('glydora-js', GLYDORA_PLUGIN_URL . 'assets/js/gallery.js', ['jquery'], GLYDORA_VERSION, true);
        wp_localize_script('glydora-js', 'glydoraFrontendL10n', [
            'mediaPreview'     => __('Media Preview', 'glydora-gallery'),
            'closeLabel'       => __('Close (Esc)', 'glydora-gallery'),
            'prevLabel'        => __('Previous', 'glydora-gallery'),
            'nextLabel'        => __('Next', 'glydora-gallery'),
            'prevSlideLabel'   => __('Previous slide', 'glydora-gallery'),
            'nextSlideLabel'   => __('Next slide', 'glydora-gallery'),
            'goToSlidePrefix'  => __('Go to slide ', 'glydora-gallery'),
            'videoUnsupported' => __('Your browser does not support HTML5 video.', 'glydora-gallery'),
        ]);
    }

    /**
     * Render Gallery via Shortcode
     */
    public function render_gallery($atts) {
        $atts = shortcode_atts([
            'id'       => '',
            'slug'     => '',
            'layout'   => '',
            'style'    => '',
            'columns'  => '',
            'rows'     => '',
            'gap'      => '',
            'aspect'   => '',
            'fit'      => '',
            'autoplay' => '',
            'speed'    => '',
            'arrows'   => '',
            'dots'     => '',
            'loop'     => '',
        ], $atts, 'glydora_gallery');

        // Locate gallery post by slug or ID
        $gallery_post = null;
        if (!empty($atts['slug'])) {
            $gallery_post = get_page_by_path($atts['slug'], OBJECT, 'glydora_gallery');
            if (!$gallery_post) {
                $gallery_post = get_page_by_path(sanitize_title($atts['slug']), OBJECT, 'glydora_gallery');
            }
        } elseif (!empty($atts['id'])) {
            $gallery_post = get_post(intval($atts['id']));
        }

        if (!$gallery_post || $gallery_post->post_type !== 'glydora_gallery' || $gallery_post->post_status !== 'publish') {
            return '';
        }

        $gallery_id = $gallery_post->ID;
        $raw_media  = get_post_meta($gallery_id, '_glydora_media', true);

        if (empty($raw_media) || !is_array($raw_media)) {
            return '';
        }

        // PRE-FILTER: Guarantee ONLY valid, existing attachment IDs with real URLs are used.
        $media = [];
        foreach ($raw_media as $mid) {
            $mid = intval($mid);
            if ($mid > 0 && wp_get_attachment_url($mid)) {
                $media[] = $mid;
            }
        }

        if (empty($media)) {
            return '';
        }

        // Block themes render content before wp_enqueue_scripts fires, so make sure assets are registered.
        if (!wp_script_is('glydora-js', 'registered')) {
            $this->register_frontend_assets();
        }

        wp_enqueue_style('glydora-css');
        wp_enqueue_script('glydora-js');

        // Determine Layout & Style
        $raw_layout = get_post_meta($gallery_id, '_glydora_layout', true);
        $raw_style  = get_post_meta($gallery_id, '_glydora_style', true);
        $raw_aspect = get_post_meta($gallery_id, '_glydora_aspect', true);

        // Backward compatibility: default to classic masonry
        $is_legacy = empty($raw_layout);

        if ($is_legacy) {
            $layout = 'grid';
            $style  = 'masonry';
            $aspect = 'auto';
        } else {
            $layout = $raw_layout;
            $style  = $raw_style ?: (($raw_layout === 'grid') ? 'uniform' : 'masonry');
            $aspect = $raw_aspect ?: '4/3';
        }

        $valid_styles  = ['masonry', 'uniform'];
        $valid_aspects = ['4/3', '1/1', '3/2', '3/4', '16/9', 'auto'];
        $valid_fits    = ['cover', 'contain', 'scale-down'];

        // Shortcode layout overrides
        if (!empty($atts['layout'])) {
            $req = sanitize_key($atts['layout']);
            if ($req === 'masonry_slider' || $req === 'masonry-slider') {
                $layout = 'slider';
                $style  = 'masonry';
            } elseif ($req === 'uniform_slider' || $req === 'uniform-slider') {
                $layout = 'slider';
                $style  = 'uniform';
            } elseif ($req === 'uniform_grid' || $req === 'uniform-grid' || $req === 'uniform') {
                $layout = 'grid';
                $style  = 'uniform';
            } elseif ($req === 'masonry' || $req === 'masonry_grid' || $req === 'masonry-grid') {
                $layout = 'grid';
                $style  = 'masonry';
            } elseif ($req === 'slider') {
                $layout = 'slider';
                if (!empty($atts['style'])) {
                    $req_style = sanitize_key($atts['style']);
                    if (in_array($req_style, $valid_styles, true)) {
                        $style = $req_style;
                    }
                }
            }
        }

        if (!empty($atts['style'])) {
            $req_style = sanitize_key($atts['style']);
            if (in_array($req_style, $valid_styles, true)) {
                $style = $req_style;
            }
        }

        if (!empty($atts['aspect'])) {
            $req_aspect = sanitize_text_field($atts['aspect']);
            if (in_array($req_aspect, $valid_aspects, true)) {
                $aspect = $req_aspect;
            }
        }

        $cols = !empty($atts['columns']) ? intval($atts['columns']) : intval(get_post_meta($gallery_id, '_glydora_columns', true) ?: 4);
        $rows = !empty($atts['rows']) ? intval($atts['rows']) : intval(get_post_meta($gallery_id, '_glydora_rows', true) ?: 1);
        $gap  = !empty($atts['gap']) ? intval($atts['gap']) : intval(get_post_meta($gallery_id, '_glydora_gap', true) ?: 16);

        // Slider specific options
        $autoplay = ($atts['autoplay'] !== '') ? ($atts['autoplay'] === '1' || $atts['autoplay'] === 'true') : (get_post_meta($gallery_id, '_glydora_autoplay', true) === '1');
        $speed    = !empty($atts['speed']) ? intval($atts['speed']) : intval(get_post_meta($gallery_id, '_glydora_speed', true) ?: 4000);
        $speed    = max(1000, min(15000, $speed));
        $arrows   = ($atts['arrows'] !== '') ? ($atts['arrows'] === '1' || $atts['arrows'] === 'true') : (get_post_meta($gallery_id, '_glydora_arrows', true) !== '0');
        $dots     = ($atts['dots'] !== '') ? ($atts['dots'] === '1' || $atts['dots'] === 'true') : (get_post_meta($gallery_id, '_glydora_dots', true) !== '0');
        $loop     = ($atts['loop'] !== '') ? ($atts['loop'] === '1' || $atts['loop'] === 'true') : (get_post_meta($gallery_id, '_glydora_loop', true) === '1');

        // Sanitize bounds
        $cols = max(1, min(6, $cols));
        $rows = max(1, min(6, $rows));
        $gap  = max(0, min(60, $gap));

        $req_fit = !empty($atts['fit']) ? sanitize_key($atts['fit']) : (get_post_meta($gallery_id, '_glydora_fit', true) ?: 'cover');
        $fit = in_array($req_fit, $valid_fits, true) ? $req_fit : 'cover';
        $aspect_css = ($aspect === 'auto') ? 'auto' : $aspect;

        $unique_id = wp_unique_id('glydora-' . $gallery_id . '-');

        ob_start();

        if ($layout === 'slider') {
            $is_grid_slider = ($rows > 1);
            $items_per_slide = $is_grid_slider ? ($cols * $rows) : 1;

            if ($is_grid_slider && $style === 'masonry' && count($media) > $items_per_slide) {
                // Distribute items evenly across slides so the final slide is never sparse.
                $slide_count = (int) ceil(count($media) / $items_per_slide);
                $base_size   = (int) floor(count($media) / $slide_count);
                $remainder   = count($media) % $slide_count;
                $chunks      = [];
                $offset      = 0;

                for ($s = 0; $s < $slide_count; $s++) {
                    $len = $base_size + ($s < $remainder ? 1 : 0);
                    $chunks[] = array_slice($media, $offset, $len);
                    $offset += $len;
                }
            } else {
                $chunks = array_chunk($media, $items_per_slide);
            }

            $slider_config = [
                'columns'        => $cols,
                'rows'           => $rows,
                'is_grid_slider' => $is_grid_slider,
                'style'          => $style,
                'gap'            => $gap,
                'autoplay'       => $autoplay,
                'speed'          => $speed,
                'arrows'         => $arrows,
                'dots'           => $dots,
                'loop'           => (bool) $loop,
            ];

            include GLYDORA_PLUGIN_DIR . 'templates/frontend/slider.php';
        } else {
            if ($style === 'uniform') {
                include GLYDORA_PLUGIN_DIR . 'templates/frontend/grid.php';
            } else {
                include GLYDORA_PLUGIN_DIR . 'templates/frontend/masonry.php';
            }
        }

        return ob_get_clean();
    }
}

