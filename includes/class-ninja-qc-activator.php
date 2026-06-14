<?php
/**
 * Plugin Activator
 */

if (!defined('ABSPATH')) {
    exit;
}

class Ninja_QC_Activator {

    /**
     * Activate plugin
     */
    public static function activate() {
        // Create database tables
        self::create_tables();

        // Set default options
        self::set_default_options();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Set activation time
        update_option('ninja_qc_activation_time', current_time('timestamp'));
        update_option('ninja_qc_version', NINJA_QC_VERSION);
    }

    /**
     * Create database tables
     */
    private static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        $table_name = $wpdb->prefix . 'ninja_qc_analytics';

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            button_type varchar(50) NOT NULL,
            button_label varchar(255) DEFAULT NULL,
            user_ip varchar(45) DEFAULT NULL,
            user_agent text DEFAULT NULL,
            device_type varchar(20) DEFAULT 'desktop',
            browser varchar(50) DEFAULT 'other',
            page_url text DEFAULT NULL,
            referrer text DEFAULT NULL,
            timestamp datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY button_type (button_type),
            KEY device_type (device_type),
            KEY browser (browser),
            KEY timestamp (timestamp)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * Set default options
     */
    private static function set_default_options() {
        $default_settings = [
            'ninja_qc_enabled' => 1,
            'ninja_qc_position' => 'bottom-right',
            'ninja_qc_main_icon' => 'fas fa-comments',
            'ninja_qc_main_color' => '#667eea',
            'ninja_qc_animation' => 'pulse',
            'ninja_qc_buttons' => json_encode([
                [
                    'type' => 'phone',
                    'enabled' => true,
                    'icon' => 'fas fa-phone',
                    'label' => 'Call Us',
                    'value' => '',
                    'color' => '#11998e',
                    'order' => 1
                ],
                [
                    'type' => 'whatsapp',
                    'enabled' => true,
                    'icon' => 'fab fa-whatsapp',
                    'label' => 'WhatsApp',
                    'value' => '',
                    'message' => 'Hello! I need help',
                    'color' => '#25D366',
                    'order' => 2
                ],
                [
                    'type' => 'email',
                    'enabled' => true,
                    'icon' => 'fas fa-envelope',
                    'label' => 'Email',
                    'value' => '',
                    'color' => '#ff7b7b',
                    'order' => 3
                ],
                [
                    'type' => 'telegram',
                    'enabled' => false,
                    'icon' => 'fab fa-telegram',
                    'label' => 'Telegram',
                    'value' => '',
                    'color' => '#0088cc',
                    'order' => 4
                ],
                [
                    'type' => 'facebook',
                    'enabled' => false,
                    'icon' => 'fab fa-facebook-f',
                    'label' => 'Facebook',
                    'value' => '',
                    'color' => '#1877f2',
                    'order' => 5
                ],
                [
                    'type' => 'instagram',
                    'enabled' => false,
                    'icon' => 'fab fa-instagram',
                    'label' => 'Instagram',
                    'value' => '',
                    'color' => '#E4405F',
                    'order' => 6
                ],
                [
                    'type' => 'location',
                    'enabled' => false,
                    'icon' => 'fas fa-map-marker-alt',
                    'label' => 'Location',
                    'value' => '',
                    'color' => '#EA4335',
                    'order' => 7
                ],
                [
                    'type' => 'twitter',
                    'enabled' => false,
                    'icon' => 'fab fa-twitter',
                    'label' => 'Twitter',
                    'value' => '',
                    'color' => '#1DA1F2',
                    'order' => 8
                ],
                [
                    'type' => 'custom',
                    'enabled' => false,
                    'icon' => 'fas fa-link',
                    'label' => 'Custom Link',
                    'value' => '',
                    'color' => '#6B7280',
                    'order' => 9
                ]
            ]),
            'ninja_qc_analytics_enabled' => 1,
            'ninja_qc_pixel_events_enabled' => 0,
            'ninja_qc_pixel_events' => json_encode([]),
            'ninja_qc_language' => 'en',
            'ninja_qc_custom_css' => ''
        ];

        foreach ($default_settings as $key => $value) {
            if (get_option($key) === false) {
                add_option($key, $value);
            }
        }
    }
}
