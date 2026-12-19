<?php
/**
 * Frontend Template: Slider & Grid-Slider Layout
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;
?>
<div class="glydora-gallery-wrapper glydora-slider-layout 
<?php echo esc_attr($is_grid_slider ? 'glydora-grid-slider-mode' : ''); ?>" id="<?php echo esc_attr($unique_id); ?>">
    <div class="glydora-slider-container" data-glydora-config="
    <?php echo esc_attr(wp_json_encode($slider_config)); ?>">
        <div class="glydora-slider-track">
            <?php if ($is_grid_slider): ?>
                <!-- Multi-item Slider Pages (Chunked by Columns x Rows) -->
                <?php foreach ($chunks as $glydora_chunk_media): ?>
                    <div class="glydora-slide glydora-slide-page">
                        <?php if ($style === 'masonry'): ?>
                            <!-- MASONRY SLIDER (True Natural Heights, Cascading Masonry Columns) -->
                            <div class="glydora-slide-masonry" style="--glydora-cols: <?php echo esc_attr($cols); ?>; --glydora-gap: <?php echo esc_attr($gap); ?>px;">
                                <?php foreach ($glydora_chunk_media as $glydora_item_id):
                                    $glydora_item_id = intval($glydora_item_id);
                                    $glydora_url = wp_get_attachment_url($glydora_item_id);
                                    $glydora_is_vid = wp_attachment_is('video', $glydora_item_id);
                                    if (!$glydora_url) continue;
                                    $glydora_img_data = !$glydora_is_vid ? wp_get_attachment_image_src($glydora_item_id, 'large') : false;
                                    $glydora_ratio = ($glydora_img_data && !empty($glydora_img_data[1]) && !empty($glydora_img_data[2]))
                                        ? round($glydora_img_data[1] / $glydora_img_data[2], 4)
                                        : 1.3333;
                                ?>
                                    <a href="<?php echo esc_url($glydora_url); ?>"
                                       class="glydora-item glydora-masonry-item glydora-lightbox-trigger"
                                       data-ratio="<?php echo esc_attr($glydora_ratio); ?>"
                                       data-gallery="gallery-<?php echo esc_attr($unique_id); ?>"
                                       data-type="<?php echo esc_attr($glydora_is_vid ? 'video' : 'image'); ?>">
                                        <?php if ($glydora_is_vid): ?>
                                            <div class="glydora-video-wrapper">
                                                <video muted preload="metadata">
                                                    <source src="<?php echo esc_url($glydora_url); ?>">
                                                </video>
                                                <span class="glydora-play-icon"></span>
                                            </div>
                                        <?php else: ?>
                                            <?php echo wp_kses_post(wp_get_attachment_image($glydora_item_id, 'large', false, ['loading' => 'lazy'])); ?>
                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <!-- UNIFORM SLIDER (Equal Aspect Ratio Matrix) -->
                            <div class="glydora-slide-grid" style="--glydora-cols: <?php echo esc_attr($cols); ?>; --glydora-rows: <?php echo esc_attr($rows); ?>; --glydora-gap: <?php echo esc_attr($gap); ?>px; --glydora-aspect: <?php echo esc_attr($aspect_css); ?>; --glydora-fit: <?php echo esc_attr($fit); ?>;">
                                <?php foreach ($glydora_chunk_media as $glydora_item_id):
                                    $glydora_item_id = intval($glydora_item_id);
                                    $glydora_url = wp_get_attachment_url($glydora_item_id);
                                    $glydora_is_vid = wp_attachment_is('video', $glydora_item_id);
                                    if (!$glydora_url) continue;
                                ?>
                                    <a href="<?php echo esc_url($glydora_url); ?>"
                                       class="glydora-item glydora-grid-item glydora-slider-item glydora-lightbox-trigger"
                                       data-fit="<?php echo esc_attr($fit); ?>"
                                       data-gallery="gallery-<?php echo esc_attr($unique_id); ?>"
                                       data-type="<?php echo esc_attr($glydora_is_vid ? 'video' : 'image'); ?>">
                                        <?php if ($glydora_is_vid): ?>
                                            <div class="glydora-video-wrapper">
                                                <video muted preload="metadata">
                                                    <source src="<?php echo esc_url($glydora_url); ?>">
                                                </video>
                                                <span class="glydora-play-icon"></span>
                                            </div>
                                        <?php else: ?>
                                            <?php echo wp_kses_post(wp_get_attachment_image($glydora_item_id, 'large', false, ['loading' => 'lazy'])); ?>
                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Single-row Carousel ($rows === 1) -->
                <?php foreach ($media as $glydora_item_id):
                    $glydora_item_id = intval($glydora_item_id);
                    $glydora_url = wp_get_attachment_url($glydora_item_id);
                    $glydora_is_vid = wp_attachment_is('video', $glydora_item_id);
                    if (!$glydora_url) continue;
                ?>
                    <div class="glydora-slide glydora-item-slide">
                        <a href="<?php echo esc_url($glydora_url); ?>"
                           class="glydora-item <?php echo esc_attr($style === 'uniform' ? 'glydora-slider-item' : ''); ?> glydora-lightbox-trigger"
                           data-gallery="gallery-<?php echo esc_attr($unique_id); ?>"
                           data-type="<?php echo esc_attr($glydora_is_vid ? 'video' : 'image'); ?>">
                            <?php if ($glydora_is_vid): ?>
                                <div class="glydora-video-wrapper">
                                    <video muted preload="metadata">
                                        <source src="<?php echo esc_url($glydora_url); ?>">
                                    </video>
                                    <span class="glydora-play-icon"></span>
                                </div>
                            <?php else: ?>
                                <?php echo wp_kses_post(wp_get_attachment_image($glydora_item_id, 'large', false, ['loading' => 'lazy'])); ?>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if ($arrows): ?>
            <div class="glydora-arrow-prev"></div>
            <div class="glydora-arrow-next"></div>
        <?php endif; ?>

        <?php if ($dots): ?>
            <div class="glydora-dots"></div>
        <?php endif; ?>
    </div>
</div>
