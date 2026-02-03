<?php

if (!defined('ABSPATH')) {
    exit;
}

class Quantm_Admin {
    public static function init() {
        add_action('admin_menu', [__CLASS__, 'add_settings_page']);
        add_action('admin_init', [__CLASS__, 'register_settings']);
    }

    public static function add_settings_page() {
        add_options_page('Quantm Integration', 'Quantm', 'manage_options', 'quantm-integration', [__CLASS__, 'settings_page']);
    }

    public static function register_settings() {
        register_setting('quantm_options', 'quantm_settings', [__CLASS__, 'sanitize_settings']);

        add_settings_section('quantm_main', 'API Settings', function () {
            echo '<p>Configure connection to your Quantm backend API.</p>';
        }, 'quantm-integration');

        add_settings_field('api_base', 'API Base URL', [__CLASS__, 'field_api_base'], 'quantm-integration', 'quantm_main');
        add_settings_field('api_key', 'API Key (optional)', [__CLASS__, 'field_api_key'], 'quantm-integration', 'quantm_main');
        add_settings_field('map_wp_users', 'Map WP users', [__CLASS__, 'field_map_wp_users'], 'quantm-integration', 'quantm_main');
    }

    public static function sanitize_settings($input) {
        $out = [];
        if (isset($input['api_base'])) {
            $out['api_base'] = esc_url_raw(trim($input['api_base']));
        }
        if (isset($input['api_key'])) {
            $out['api_key'] = sanitize_text_field($input['api_key']);
        }
        $out['map_wp_users'] = !empty($input['map_wp_users']) ? 1 : 0;
        return $out;
    }

    public static function field_api_base() {
        $options = get_option('quantm_settings', []);
        $val = isset($options['api_base']) ? esc_attr($options['api_base']) : '';
        echo "<input type=\"text\" name=\"quantm_settings[api_base]\" value=\"{$val}\" class=\"regular-text\" placeholder=\"https://api.example.com\" />";
    }

    public static function field_api_key() {
        $options = get_option('quantm_settings', []);
        $val = isset($options['api_key']) ? esc_attr($options['api_key']) : '';
        echo "<input type=\"text\" name=\"quantm_settings[api_key]\" value=\"{$val}\" class=\"regular-text\" />";
    }

    public static function field_map_wp_users() {
        $options = get_option('quantm_settings', []);
        $val = !empty($options['map_wp_users']) ? 'checked' : '';
        echo "<label><input type=\"checkbox\" name=\"quantm_settings[map_wp_users]\" value=1 {$val} /> Map remote users to WordPress users</label>";
    }

    public static function settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1>Quantm Integration</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('quantm_options');
                do_settings_sections('quantm-integration');
                submit_button();
                ?>
            </form>
            <h2>Shortcodes</h2>
            <p>Use <code>[quantm_login]</code>, <code>[quantm_dashboard]</code>, <code>[quantm_trades]</code>, <code>[quantm_rules]</code>.</p>
        </div>
        <?php
    }

    public static function activate() {
        // default options
        $defaults = [
            'api_base' => '',
            'api_key' => '',
            'map_wp_users' => 0
        ];
        add_option('quantm_settings', $defaults);
    }

    public static function deactivate() {
        // nothing for now
    }
}
