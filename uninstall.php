<?php
/**
 * Uninstall Script
 *
 * This file is executed when the plugin is uninstalled.
 * It removes all plugin data from the database.
 */

// Exit if accessed directly or not uninstalling
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete options
$options = [
    'ninja_qc_enabled',
    'ninja_qc_position',
    'ninja_qc_main_icon',
    'ninja_qc_main_color',
    'ninja_qc_animation',
    'ninja_qc_buttons',
    'ninja_qc_analytics_enabled',
    'ninja_qc_pixel_events_enabled',
    'ninja_qc_pixel_events',
    'ninja_qc_language',
    'ninja_qc_custom_css',
    'ninja_qc_activation_time',
    'ninja_qc_version',
    'ninja_qc_db_version'
];

foreach ($options as $option) {
    delete_option($option);
}

// Drop analytics table
global $wpdb;
$table_name = $wpdb->prefix . 'ninja_qc_analytics';
$wpdb->query("DROP TABLE IF EXISTS $table_name");

// Clear any cached data
wp_cache_flush();
