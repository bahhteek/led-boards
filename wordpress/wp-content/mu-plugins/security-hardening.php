<?php
/*
 * Plugin Name: Security Hardening
 * Description: Disable XML-RPC and block REST user enumeration. Added 2026-06-06 after malware cleanup.
 */
if (!defined('ABSPATH')) { exit; }
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', function ($m) { return array(); });
add_filter('rest_endpoints', function ($endpoints) {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users']);
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});
