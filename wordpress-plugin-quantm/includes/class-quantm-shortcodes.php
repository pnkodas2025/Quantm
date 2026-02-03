<?php

if (!defined('ABSPATH')) {
    exit;
}

class Quantm_Shortcodes {
    public static function init() {
        add_shortcode('quantm_login', [__CLASS__, 'render_login']);
        add_shortcode('quantm_dashboard', [__CLASS__, 'render_dashboard']);
        add_shortcode('quantm_trades', [__CLASS__, 'render_trades']);
        add_shortcode('quantm_rules', [__CLASS__, 'render_rules']);
    }

    public static function render_login($atts = []) {
        wp_enqueue_script('quantm-js');
        wp_enqueue_style('quantm-style');
        ob_start();
        ?>
        <div class="quantm-login">
            <form id="quantm-login-form">
                <p><label>Email: <input type="email" name="email" required></label></p>
                <p><label>Password: <input type="password" name="password" required></label></p>
                <p><button type="submit">Login</button></p>
                <div class="quantm-login-result" style="color: red;"></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function render_dashboard($atts = []) {
        wp_enqueue_script('quantm-js');
        wp_enqueue_style('quantm-style');
        ob_start();
        ?>
        <div class="quantm-dashboard">
            <h2>Dashboard</h2>
            <div class="quantm-dashboard-content">Loading...</div>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function render_trades($atts = []) {
        wp_enqueue_script('quantm-js');
        wp_enqueue_style('quantm-style');
        ob_start();
        ?>
        <div class="quantm-trades">
            <h3>Recent Trades</h3>
            <div class="quantm-trades-list">Loading...</div>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function render_rules($atts = []) {
        wp_enqueue_script('quantm-js');
        wp_enqueue_style('quantm-style');
        ob_start();
        ?>
        <div class="quantm-rules">
            <h3>Mirror Rules</h3>
            <div class="quantm-rules-list">Loading...</div>
        </div>
        <?php
        return ob_get_clean();
    }
}
