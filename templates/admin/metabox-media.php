<?php
/**
 * Admin Metabox: Media Manager View
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;
?>
<!-- Single Unified Slug & Shortcode Bar -->
<div class="glydora-slug-top-banner">
    <div class="glydora-banner-shortcode-group">
        <span class="dashicons dashicons-shortcode"></span>
        <span class="glydora-banner-label"><?php esc_html_e('Glydora Shortcode:', 'glydora-gallery'); ?></span>
        <code class="glydora-banner-code glydora-highlight"><?php echo esc_html($shortcode_slug); ?></code>
        <button type="button" class="button button-small button-primary glydora-copy-btn" data-shortcode="<?php echo esc_attr($shortcode_slug); ?>" title="<?php esc_attr_e('Copy full shortcode', 'glydora-gallery'); ?>"><?php esc_html_e('Copy Shortcode', 'glydora-gallery'); ?></button>
    </div>
    <?php if ($slug): ?>
        <div class="glydora-banner-slug-group">
            <span class="dashicons dashicons-admin-links"></span>
            <span class="glydora-banner-label"><?php esc_html_e('Slug:', 'glydora-gallery'); ?></span>
            <code class="glydora-banner-code glydora-slug-code"><?php echo esc_html($slug); ?></code>
            <button type="button" class="button button-small glydora-copy-btn" data-shortcode="<?php echo esc_attr($slug); ?>" title="<?php esc_attr_e('Copy raw slug', 'glydora-gallery'); ?>"><?php esc_html_e('Copy Slug', 'glydora-gallery'); ?></button>
        </div>
    <?php endif; ?>
</div>

<div class="glydora-media-manager-toolbar">
    <button type="button" class="button button-primary button-large glydora-add-media">
        <span class="dashicons dashicons-plus-alt2"></span> <?php esc_html_e('Add Images / Videos', 'glydora-gallery'); ?>
    </button>
    <span class="glydora-media-count-label">
        <span id="glydora-count"><?php echo esc_html(count($media)); ?></span> <?php esc_html_e('item(s) selected', 'glydora-gallery'); ?>
    </span>
    <small class="glydora-media-tip"><?php esc_html_e('Tip: Drag and drop items to reorder the gallery.', 'glydora-gallery'); ?></small>
</div>

<div class="glydora-admin-grid" id="glydora-sortable-media">
    <?php if (!empty($media)):
        foreach ($media as $glydora_item_id):
            $glydora_item_id = intval($glydora_item_id);
            $glydora_is_video = wp_attachment_is('video', $glydora_item_id);
            $glydora_thumb_html = wp_get_attachment_image($glydora_item_id, 'thumbnail', true, ['alt' => '']);
            ?>
            <div class="glydora-admin-item" data-id="<?php echo esc_attr($glydora_item_id); ?>">
                <div class="glydora-item-preview">
                    <?php echo wp_kses_post($glydora_thumb_html); ?>
                    <?php if ($glydora_is_video): ?>
                        <span class="glydora-video-tag"><span class="dashicons dashicons-video-alt3"></span> <?php esc_html_e('Video', 'glydora-gallery'); ?></span>
                    <?php endif; ?>
                </div>
                <button type="button" class="glydora-remove" title="<?php esc_attr_e('Remove Item', 'glydora-gallery'); ?>">&times;</button>
            </div>
        <?php endforeach;
    endif; ?>
</div>

<input type="hidden" name="glydora_media_ids" id="glydora_media_ids" value="<?php echo esc_attr(implode(',', $media)); ?>">
