<?php
/**
 * Plugin Name: Quantm Integration
 * Plugin URI:  https://example.com
 * Description: Integrates the Quantm app with WordPress via its REST API. Adds shortcodes, admin settings, and REST proxies for frontend usage.
 * Version:     0.1.0
 * Author:      Quantm
 * Text Domain: quantm-integration
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

define('QUANTM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('QUANTM_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once QUANTM_PLUGIN_DIR . 'includes/class-quantm-api.php';
require_once QUANTM_PLUGIN_DIR . 'includes/class-quantm-admin.php';
require_once QUANTM_PLUGIN_DIR . 'includes/class-quantm-shortcodes.php';

register_activation_hook(__FILE__, ['Quantm_Admin', 'activate']);
register_deactivation_hook(__FILE__, ['Quantm_Admin', 'deactivate']);

function quantm_plugin_init() {
    Quantm_Admin::init();
    Quantm_Shortcodes::init();
    Quantm_API::init();
}
add_action('plugins_loaded', 'quantm_plugin_init');

// Load assets for frontend
function quantm_enqueue_assets() {
    wp_register_style('quantm-style', QUANTM_PLUGIN_URL . 'assets/css/quantm-style.css', [], '0.1.0');
    wp_register_script('quantm-js', QUANTM_PLUGIN_URL . 'assets/js/quantm.js', ['jquery'], '0.1.0', true);
    wp_localize_script('quantm-js', 'quantmConfig', [
        'restRoot' => esc_url_raw(rest_url('quantm/v1')),
        'nonce' => wp_create_nonce('wp_rest')
    ]);
}
add_action('wp_enqueue_scripts', 'quantm_enqueue_assets');

// Register a simple proxy REST route
add_action('rest_api_init', function () {
    register_rest_route('quantm/v1', '/proxy/(?P<path>.+)', [
        'methods' => WP_REST_Server::ALLMETHODS,
        'callback' => ['Quantm_API', 'proxy_request'],
        'permission_callback' => '__return_true'
    ]);
});
