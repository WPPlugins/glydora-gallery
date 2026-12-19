<?php
/**
 * Frontend Template: Uniform Grid Layout
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;
?>
<div class="glydora-gallery-wrapper glydora-grid-layout" id="<?php echo esc_attr($unique_id); ?>">
    <div class="glydora-uniform-grid" style="--glydora-cols: <?php echo esc_attr($cols); ?>; --glydora-rows: <?php echo esc_attr($rows); ?>; --glydora-gap: <?php echo esc_attr($gap); ?>px; --glydora-aspect: <?php echo esc_attr($aspect_css); ?>; --glydora-fit: <?php echo esc_attr($fit); ?>;">
        <?php foreach ($media as $glydora_item_id):
            $glydora_item_id = intval($glydora_item_id);
            $glydora_url = wp_get_attachment_url($glydora_item_id);
            $glydora_is_vid = wp_attachment_is('video', $glydora_item_id);
            if (!$glydora_url) continue;
        ?>
            <a href="<?php echo esc_url($glydora_url); ?>"
               class="glydora-item glydora-grid-item glydora-lightbox-trigger"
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
</div>
