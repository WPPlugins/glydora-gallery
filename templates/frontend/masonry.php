<?php
/**
 * Frontend Template: Classic Masonry Layout
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;
?>
<div class="glydora-horizontal-gallery" data-glydora-cols="<?php echo esc_attr($cols); ?>" data-glydora-gap="<?php echo esc_attr($gap); ?>" style="--glydora-cols: <?php echo esc_attr($cols); ?>; --glydora-gap: <?php echo esc_attr($gap); ?>px; column-gap: <?php echo esc_attr($gap); ?>px;" id="<?php echo esc_attr($unique_id); ?>">
    <?php foreach ($media as $glydora_item_id):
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
           class="glydora-item glydora-lightbox-trigger"
           data-ratio="<?php echo esc_attr($glydora_ratio); ?>"
           data-gallery="gallery-<?php echo esc_attr($unique_id); ?>"
           data-type="<?php echo esc_attr($glydora_is_vid ? 'video' : 'image'); ?>">
            <?php if ($glydora_is_vid): ?>
                <video muted preload="metadata">
                    <source src="<?php echo esc_url($glydora_url); ?>">
                </video>
            <?php else: ?>
                <?php echo wp_kses_post(wp_get_attachment_image($glydora_item_id, 'large', false, ['loading' => 'lazy'])); ?>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>
