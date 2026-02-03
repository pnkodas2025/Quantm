<?php

if (!defined('ABSPATH')) {
    exit;
}

class Quantm_API {
    public static function init() {
        // could be used for hooks later
    }

    // Proxy incoming REST requests to the configured Quantm API base URL
    public static function proxy_request($request) {
        $options = get_option('quantm_settings', []);
        $base = isset($options['api_base']) ? rtrim($options['api_base'], '/') : '';
        if (empty($base)) {
            return new WP_Error('no_api_base', 'Quantm API base URL is not configured.', ['status' => 500]);
        }

        $path = $request->get_param('path');
        $method = $request->get_method();

        $url = $base . '/' . ltrim($path, '/');

        $args = [
            'method' => $method,
            'timeout' => 15,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ];

        // Pass through body and query
        if (!empty($request->get_body())) {
            $args['body'] = $request->get_body();
        }

        // Add authorization header if configured
        if (!empty($options['api_key'])) {
            $args['headers']['Authorization'] = 'Bearer ' . $options['api_key'];
        }

        $resp = wp_remote_request($url, $args);
        if (is_wp_error($resp)) {
            return new WP_Error('request_failed', $resp->get_error_message(), ['status' => 500]);
        }

        $code = wp_remote_retrieve_response_code($resp);
        $body = wp_remote_retrieve_body($resp);
        $headers = wp_remote_retrieve_headers($resp);

        $response = new WP_REST_Response();
        $response->set_status($code);

        // Forward important headers
        if (!empty($headers['content-type'])) {
            $response->header('Content-Type', $headers['content-type']);
        }

        $response->set_body($body);
        return $response;
    }
}
