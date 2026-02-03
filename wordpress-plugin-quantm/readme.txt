=== Quantm Integration ===
Contributors: quantm
Tags: api, integration, mirror, trades
Requires at least: 6.0
Tested up to: 6.5
Stable tag: 0.1.0
License: GPLv2 or later

A plugin to integrate the Quantm app backend with WordPress by proxying API calls and providing shortcodes.

Installation:
1. Upload the `wordpress-plugin-quantm` folder to your `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Visit Settings → Quantm and set `API Base URL` to your backend API, and optionally an API Key.
4. Add the shortcodes to pages: `[quantm_login]`, `[quantm_dashboard]`, `[quantm_trades]`, `[quantm_rules]`.

Notes:
- This plugin proxies requests to your existing API. Configure CORS and auth on your backend accordingly.
- For production, enhance authentication handling to store tokens securely and map WP users if desired.
