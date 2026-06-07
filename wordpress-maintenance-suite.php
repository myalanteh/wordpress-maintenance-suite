<?php
/**
 * Plugin Name: WordPress Maintenance Suite
 * Description: Admin health and maintenance report plugin for WordPress websites.
 * Version: 1.0.0
 * Author: Alan Teh
 */
if (!defined('ABSPATH')) exit;
add_action('admin_menu', function () {
    add_management_page('Maintenance Suite', 'Maintenance Suite', 'manage_options', 'maintenance-suite', 'ams_page');
});
function ams_page() {
    echo '<div class="wrap"><h1>WordPress Maintenance Suite</h1>';
    echo '<table class="widefat striped"><tbody>';
    echo '<tr><td>PHP Version</td><td>' . esc_html(PHP_VERSION) . '</td></tr>';
    echo '<tr><td>WordPress Version</td><td>' . esc_html(get_bloginfo('version')) . '</td></tr>';
    echo '<tr><td>Debug Mode</td><td>' . (defined('WP_DEBUG') && WP_DEBUG ? 'Enabled' : 'Disabled') . '</td></tr>';
    echo '<tr><td>SSL</td><td>' . (is_ssl() ? 'Enabled' : 'Not detected') . '</td></tr>';
    echo '</tbody></table><p>Use this starter plugin to expand backup checks, security scanning, and reports.</p></div>';
}
