<?php
/**
 * Plugin Name: Glydora - Masonry, Grid, Slider
 * Description: Modern, responsive gallery plugin for WordPress with Masonry, Uniform Grid, and Carousel Slider layouts.
 * Version: 1.0.0
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * Author: theaashishpathak
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: glydora-gallery
 */

if (!defined('ABSPATH')) exit;

/**
 * Admin notice shown when the server runs an unsupported PHP version.
 */
function glydora_php_version_notice() {
    echo '<div class="notice notice-error"><p>' . esc_html(sprintf(
        /* translators: 1: required PHP version, 2: current PHP version */
        __('Glydora requires PHP %1$s or higher. Your site is running PHP %2$s. Please upgrade PHP to use this plugin.', 'glydora-gallery'),
        '7.4',
        PHP_VERSION
    )) . '</p></div>';
}

// Bail out early (with an admin notice) on unsupported PHP versions, before loading PHP 7 code.
if (version_compare(PHP_VERSION, '7.4', '<')) {
    add_action('admin_notices', 'glydora_php_version_notice');
    return;
}

// Core Constants
define('GLYDORA_VERSION', '1.0.0');
define('GLYDORA_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GLYDORA_PLUGIN_URL', plugin_dir_url(__FILE__));

// Load Modular Classes
require_once GLYDORA_PLUGIN_DIR . 'includes/class-glydora-cpt.php';
require_once GLYDORA_PLUGIN_DIR . 'includes/class-glydora-admin.php';
require_once GLYDORA_PLUGIN_DIR . 'includes/class-glydora-frontend.php';

/**
 * Main Plugin Bootstrap Class
 */
class Glydora_Gallery {

    public $cpt;
    public $admin;
    public $frontend;

    public function __construct() {
        $this->cpt = new Glydora_CPT();

        if (is_admin()) {
            $this->admin = new Glydora_Admin();
        }

        $this->frontend = new Glydora_Frontend();
    }
}

// Initialize the plugin
new Glydora_Gallery();
