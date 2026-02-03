<?php
// Uninstall hook: remove plugin options
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}
delete_option('quantm_settings');
