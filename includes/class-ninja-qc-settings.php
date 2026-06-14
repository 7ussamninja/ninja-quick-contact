<?php
/**
 * Settings Management
 */

if (!defined('ABSPATH')) {
    exit;
}

class Ninja_QC_Settings {

    /**
     * Get setting
     */
    public static function get($key, $default = '') {
        return get_option('ninja_qc_' . $key, $default);
    }

    /**
     * Update setting
     */
    public static function update($key, $value) {
        return update_option('ninja_qc_' . $key, $value);
    }

    /**
     * Delete setting
     */
    public static function delete($key) {
        return delete_option('ninja_qc_' . $key);
    }

    /**
     * Get all settings
     */
    public static function get_all() {
        return [
            'enabled' => self::get('enabled', 1),
            'position' => self::get('position', 'bottom-right'),
            'main_icon' => self::get('main_icon', 'fa-comments'),
            'main_icon_type' => self::get('main_icon_type', 'preset'), // preset or custom
            'main_icon_custom_svg' => self::get('main_icon_custom_svg', ''),
            'main_color' => self::get('main_color', '#667eea'),
            'animation' => self::get('animation', 'pulse'),
            'buttons' => json_decode(self::get('buttons', '[]'), true),
            'analytics_enabled' => self::get('analytics_enabled', 1),
            'pixel_events_enabled' => self::get('pixel_events_enabled', 0),
            'pixel_events' => json_decode(self::get('pixel_events', '[]'), true),
            'language' => self::get('language', 'en'),
            'custom_css' => self::get('custom_css', '')
        ];
    }

    /**
     * Get buttons
     */
    public static function get_buttons() {
        $buttons_json = self::get('buttons', '[]');

        // Handle both array and JSON string
        if (is_array($buttons_json)) {
            $buttons = $buttons_json;
        } else {
            $buttons = json_decode($buttons_json, true);
        }

        // Make sure it's an array
        if (!is_array($buttons)) {
            return [];
        }

        // Sort by order
        usort($buttons, function($a, $b) {
            return ($a['order'] ?? 0) - ($b['order'] ?? 0);
        });

        // Filter enabled buttons ONLY
        // Support boolean true, 1, "1", "true"
        $enabled_buttons = array_filter($buttons, function($button) {
            if (!isset($button['enabled'])) {
                return false;
            }
            // Convert to boolean properly
            $enabled = $button['enabled'];
            if (is_bool($enabled)) {
                return $enabled;
            }
            if (is_numeric($enabled)) {
                return (int)$enabled === 1;
            }
            if (is_string($enabled)) {
                return in_array(strtolower($enabled), ['true', '1', 'yes', 'on']);
            }
            return false;
        });

        // Re-index array
        return array_values($enabled_buttons);
    }

    /**
     * Update buttons
     */
    public static function update_buttons($buttons) {
        return self::update('buttons', json_encode($buttons));
    }

    /**
     * Get pixel events
     */
    public static function get_pixel_events() {
        return json_decode(self::get('pixel_events', '[]'), true);
    }

    /**
     * Update pixel events
     */
    public static function update_pixel_events($events) {
        return self::update('pixel_events', json_encode($events));
    }
}
