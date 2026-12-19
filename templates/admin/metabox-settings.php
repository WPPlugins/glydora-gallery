<?php
/**
 * Admin Metabox: Layout & Grid Settings View
 *
 * @package Glydora_Gallery
 */

if (!defined('ABSPATH')) exit;
?>
<div class="glydora-settings-wrap">

    <!-- 1. Crystal-Clear Layout Choices (Zero Ambiguity) -->
    <div class="glydora-setting-group">
        <label class="glydora-group-title"><?php esc_html_e('Choose Gallery Layout:', 'glydora-gallery'); ?></label>
        <div class="glydora-layout-selector glydora-layout-4cols">

            <!-- 1. Masonry Grid -->
            <label class="glydora-layout-card <?php echo esc_attr($layout_type === 'masonry' ? 'active' : ''); ?>">
                <input type="radio" name="glydora_layout_type" value="masonry" <?php checked($layout_type, 'masonry'); ?>>
                <span class="glydora-card-icon dashicons dashicons-grid-view"></span>
                <span class="glydora-card-label"><?php esc_html_e('Masonry Grid', 'glydora-gallery'); ?></span>
                <span class="glydora-card-tag"><?php esc_html_e('Static Layout', 'glydora-gallery'); ?></span>
                <span class="glydora-card-desc"><?php esc_html_e('Natural image heights flowing in columns. No cropping (classic live site layout).', 'glydora-gallery'); ?></span>
            </label>

            <!-- 2. Masonry Slider -->
            <label class="glydora-layout-card <?php echo esc_attr($layout_type === 'masonry_slider' ? 'active' : ''); ?>">
                <input type="radio" name="glydora_layout_type" value="masonry_slider" <?php checked($layout_type, 'masonry_slider'); ?>>
                <span class="glydora-card-icon glydora-icon-purple dashicons dashicons-images-alt2"></span>
                <span class="glydora-card-label"><?php esc_html_e('Masonry Slider', 'glydora-gallery'); ?></span>
                <span class="glydora-card-tag glydora-tag-purple"><?php esc_html_e('Interactive Carousel', 'glydora-gallery'); ?></span>
                <span class="glydora-card-desc"><?php esc_html_e('Slides between pages of natural-height masonry grids with arrows & dots.', 'glydora-gallery'); ?></span>
            </label>

            <!-- 3. Uniform Grid -->
            <label class="glydora-layout-card <?php echo esc_attr($layout_type === 'uniform_grid' ? 'active' : ''); ?>">
                <input type="radio" name="glydora_layout_type" value="uniform_grid" <?php checked($layout_type, 'uniform_grid'); ?>>
                <span class="glydora-card-icon glydora-icon-green dashicons dashicons-screenoptions"></span>
                <span class="glydora-card-label"><?php esc_html_e('Uniform Grid', 'glydora-gallery'); ?></span>
                <span class="glydora-card-tag glydora-tag-green"><?php esc_html_e('Static Matrix', 'glydora-gallery'); ?></span>
                <span class="glydora-card-desc"><?php esc_html_e('Equal 4:3 aspect-ratio images neatly aligned in even rows and columns.', 'glydora-gallery'); ?></span>
            </label>

            <!-- 4. Uniform Slider -->
            <label class="glydora-layout-card <?php echo esc_attr($layout_type === 'uniform_slider' ? 'active' : ''); ?>">
                <input type="radio" name="glydora_layout_type" value="uniform_slider" <?php checked($layout_type, 'uniform_slider'); ?>>
                <span class="glydora-card-icon glydora-icon-blue dashicons dashicons-slides"></span>
                <span class="glydora-card-label"><?php esc_html_e('Uniform Slider', 'glydora-gallery'); ?></span>
                <span class="glydora-card-tag glydora-tag-blue"><?php esc_html_e('Grid Carousel (e.g. 4x5)', 'glydora-gallery'); ?></span>
                <span class="glydora-card-desc"><?php esc_html_e('Slide pages of equal-sized images (e.g. 4 columns × 5 rows) with arrows & dots.', 'glydora-gallery'); ?></span>
            </label>

        </div>
    </div>

    <!-- 2. Columns, Rows, and Spacing -->
    <div class="glydora-setting-row">
        <div class="glydora-setting-col">
            <label for="glydora_columns"><strong><?php esc_html_e('Columns:', 'glydora-gallery'); ?></strong></label>
            <select name="glydora_columns" id="glydora_columns" class="widefat">
                <?php for ($glydora_col_idx = 1; $glydora_col_idx <= 6; $glydora_col_idx++): ?>
                    <option value="<?php echo esc_attr($glydora_col_idx); ?>" <?php selected($columns, (string)$glydora_col_idx); ?>>
                        <?php echo esc_html($glydora_col_idx); ?> <?php echo $glydora_col_idx === 1 ? esc_html__('Column', 'glydora-gallery') : esc_html__('Columns', 'glydora-gallery'); ?>
                    </option>
                <?php endfor; ?>
            </select>
            <span class="description"><?php esc_html_e('Number of columns across the screen on desktop.', 'glydora-gallery'); ?></span>
        </div>

        <div class="glydora-setting-col" id="glydora-rows-col">
            <label for="glydora_rows"><strong><?php esc_html_e('Rows (Items Per Page/Slide):', 'glydora-gallery'); ?></strong></label>
            <select name="glydora_rows" id="glydora_rows" class="widefat">
                <?php for ($glydora_row_idx = 1; $glydora_row_idx <= 6; $glydora_row_idx++): ?>
                    <option value="<?php echo esc_attr($glydora_row_idx); ?>" <?php selected($rows, (string)$glydora_row_idx); ?>>
                        <?php echo esc_html($glydora_row_idx); ?> <?php echo $glydora_row_idx === 1 ? esc_html__('Row', 'glydora-gallery') : esc_html__('Rows', 'glydora-gallery'); ?>
                    </option>
                <?php endfor; ?>
            </select>
            <span class="description" id="glydora-rows-desc">
                <?php echo esc_html($is_slider ? __('For Slider: sets items per slide page (Columns × Rows). E.g. 4 cols × 5 rows = 20 items.', 'glydora-gallery') : __('For Grid: determines row alignment.', 'glydora-gallery')); ?>
            </span>
        </div>

        <div class="glydora-setting-col">
            <label for="glydora_gap"><strong><?php esc_html_e('Item Gap / Spacing:', 'glydora-gallery'); ?></strong></label>
            <select name="glydora_gap" id="glydora_gap" class="widefat">
                <option value="8" <?php selected($gap, '8'); ?>><?php esc_html_e('8px (Compact)', 'glydora-gallery'); ?></option>
                <option value="12" <?php selected($gap, '12'); ?>><?php esc_html_e('12px', 'glydora-gallery'); ?></option>
                <option value="16" <?php selected($gap, '16'); ?>><?php esc_html_e('16px (Standard)', 'glydora-gallery'); ?></option>
                <option value="20" <?php selected($gap, '20'); ?>><?php esc_html_e('20px', 'glydora-gallery'); ?></option>
                <option value="24" <?php selected($gap, '24'); ?>><?php esc_html_e('24px (Spacious)', 'glydora-gallery'); ?></option>
                <option value="30" <?php selected($gap, '30'); ?>><?php esc_html_e('30px', 'glydora-gallery'); ?></option>
            </select>
            <span class="description"><?php esc_html_e('Distance between images/videos.', 'glydora-gallery'); ?></span>
        </div>

        <div class="glydora-setting-col" id="glydora-aspect-col">
            <label for="glydora_aspect"><strong><?php esc_html_e('Row Alignment & Aspect:', 'glydora-gallery'); ?></strong></label>
            <select name="glydora_aspect" id="glydora_aspect" class="widefat">
                <option value="4/3" <?php selected($aspect, '4/3'); ?>><?php esc_html_e('4:3 Landscape (Recommended)', 'glydora-gallery'); ?></option>
                <option value="1/1" <?php selected($aspect, '1/1'); ?>><?php esc_html_e('1:1 Square (Instagram Style / Best for Logos)', 'glydora-gallery'); ?></option>
                <option value="3/2" <?php selected($aspect, '3/2'); ?>><?php esc_html_e('3:2 Classic Photo', 'glydora-gallery'); ?></option>
                <option value="3/4" <?php selected($aspect, '3/4'); ?>><?php esc_html_e('3:4 Portrait (Tall / Full Body)', 'glydora-gallery'); ?></option>
                <option value="16/9" <?php selected($aspect, '16/9'); ?>><?php esc_html_e('16:9 Widescreen (Panoramic)', 'glydora-gallery'); ?></option>
                <option value="auto" <?php selected($aspect, 'auto'); ?>><?php esc_html_e('Natural / Uncropped (Masonry)', 'glydora-gallery'); ?></option>
            </select>
            <span class="description"><?php esc_html_e('Aligns all rows evenly (first, middle, & last row).', 'glydora-gallery'); ?></span>
        </div>

        <div class="glydora-setting-col" id="glydora-fit-col">
            <label for="glydora_fit"><strong><?php esc_html_e('Image Fit Mode:', 'glydora-gallery'); ?></strong></label>
            <select name="glydora_fit" id="glydora_fit" class="widefat">
                <option value="cover" <?php selected($fit, 'cover'); ?>><?php esc_html_e('Cover (Smart Focus - Fill Tile)', 'glydora-gallery'); ?></option>
                <option value="contain" <?php selected($fit, 'contain'); ?>><?php esc_html_e('Contain (No Crop - Full Logo/Photo)', 'glydora-gallery'); ?></option>
                <option value="scale-down" <?php selected($fit, 'scale-down'); ?>><?php esc_html_e('Scale-Down (Crisp Logos & Photos)', 'glydora-gallery'); ?></option>
            </select>
            <span class="description"><?php esc_html_e('Prevents cut-off heads and logos.', 'glydora-gallery'); ?></span>
        </div>
    </div>

    <!-- 3. Slider-Specific Options -->
    <div class="glydora-slider-options <?php echo esc_attr($is_slider ? '' : 'glydora-is-hidden'); ?>" id="glydora-slider-options">
        <h4 class="glydora-slider-heading"><?php esc_html_e('Slider Navigation Controls:', 'glydora-gallery'); ?></h4>
        <div class="glydora-checkbox-grid">
            <label>
                <input type="checkbox" name="glydora_autoplay" value="1" <?php checked($autoplay, '1'); ?>>
                <?php esc_html_e('Autoplay Slides', 'glydora-gallery'); ?>
            </label>
            <label>
                <input type="checkbox" name="glydora_arrows" value="1" <?php checked($arrows, true); ?>>
                <?php esc_html_e('Show Next/Prev Navigation Arrows', 'glydora-gallery'); ?>
            </label>
            <label>
                <input type="checkbox" name="glydora_dots" value="1" <?php checked($dots, true); ?>>
                <?php esc_html_e('Show Pagination Dots', 'glydora-gallery'); ?>
            </label>
            <label>
                <input type="checkbox" name="glydora_loop" value="1" <?php checked($loop, '1'); ?>>
                <?php esc_html_e('Loop Carousel Continuously', 'glydora-gallery'); ?>
            </label>
        </div>
        <div class="glydora-slider-speed-row">
            <label for="glydora_speed"><strong><?php esc_html_e('Autoplay Speed (ms):', 'glydora-gallery'); ?></strong></label>
            <input type="number" name="glydora_speed" id="glydora_speed" min="1000" max="15000" step="250" value="<?php echo esc_attr($speed); ?>" class="small-text">
            <span class="description"><?php esc_html_e('Time between automatic slide transitions in milliseconds (1000–15000ms, default 4000ms).', 'glydora-gallery'); ?></span>
        </div>
    </div>

    <!-- 4. Quick Shortcode Override Tip -->
    <div class="glydora-settings-shortcode-tip">
        <span class="dashicons dashicons-info-outline"></span>
        <span><strong><?php esc_html_e('Shortcode Override Tip:', 'glydora-gallery'); ?></strong> <?php esc_html_e('You can override gallery attributes directly inside any shortcode:', 'glydora-gallery'); ?></span>
        <code>[glydora_gallery layout="uniform_slider" columns="4" rows="3" gap="16" aspect="4/3"]</code>
    </div>

</div>
