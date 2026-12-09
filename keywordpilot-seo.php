<?php
/**
 * Plugin Name: KeywordPilot SEO
 * Description: A lightweight SEO plugin for managing unlimited keywords with clean, minimal interface.
 * Version: 1.0
 * Author: Sachinraj CP
 * Text Domain: keywordpilot-seo
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * Tested up to: 7.2
 */

defined('ABSPATH') or die('No direct access allowed!');

// Define plugin constants
define('KEYWORDPILOT_SEO_VERSION', '1.0.0');
define('KEYWORDPILOT_SEO_PATH', plugin_dir_path(__FILE__));
define('KEYWORDPILOT_SEO_URL', plugin_dir_url(__FILE__));

// Include required files
require_once KEYWORDPILOT_SEO_PATH . 'includes/meta-handler.php';
require_once KEYWORDPILOT_SEO_PATH . 'includes/admin-interface.php';
require_once KEYWORDPILOT_SEO_PATH . 'includes/frontend-output.php';

// Initialize the plugin
function keywordpilot_seo_init() {
    // Initialize components
    KeywordPilot_SEO_Meta_Handler::init();
    KeywordPilot_SEO_Admin_Interface::init();
    KeywordPilot_SEO_Frontend_Output::init();
}
add_action('plugins_loaded', 'keywordpilot_seo_init');

// Activation hook
register_activation_hook(__FILE__, function() {
    // Future activation tasks if needed
});

// Deactivation hook
register_deactivation_hook(__FILE__, function() {
    // Future deactivation tasks if needed
});