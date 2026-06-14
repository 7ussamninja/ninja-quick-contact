<?php
/**
 * Plugin Upgrade Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class Ninja_QC_Upgrade {

    /**
     * Check and run upgrades
     */
    public static function check_upgrades() {
        $current_version = get_option('ninja_qc_db_version', '1.0.0');

        if (version_compare($current_version, '1.1.0', '<')) {
            self::upgrade_to_1_1_0();
        }
    }

    /**
     * Upgrade to version 1.1.0 - Add device_type and browser columns
     */
    private static function upgrade_to_1_1_0() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'ninja_qc_analytics';

        // Check if columns exist
        $device_type_exists = $wpdb->get_results("SHOW COLUMNS FROM `{$table_name}` LIKE 'device_type'");
        $browser_exists = $wpdb->get_results("SHOW COLUMNS FROM `{$table_name}` LIKE 'browser'");

        // Add device_type column if not exists
        if (empty($device_type_exists)) {
            $wpdb->query("ALTER TABLE `{$table_name}` ADD COLUMN `device_type` varchar(20) DEFAULT 'desktop' AFTER `user_agent`");
        }

        // Add browser column if not exists
        if (empty($browser_exists)) {
            $wpdb->query("ALTER TABLE `{$table_name}` ADD COLUMN `browser` varchar(50) DEFAULT 'other' AFTER `device_type`");
        }

        // Add indexes
        $wpdb->query("ALTER TABLE `{$table_name}` ADD INDEX `device_type` (`device_type`)");
        $wpdb->query("ALTER TABLE `{$table_name}` ADD INDEX `browser` (`browser`)");

        // Update version
        update_option('ninja_qc_db_version', '1.1.0');
    }
}

// Run upgrades on admin init
add_action('admin_init', ['Ninja_QC_Upgrade', 'check_upgrades']);
