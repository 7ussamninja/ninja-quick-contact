<?php
/**
 * Analytics Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class Ninja_QC_Analytics {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('wp_ajax_ninja_qc_track_click', [$this, 'track_click']);
        add_action('wp_ajax_nopriv_ninja_qc_track_click', [$this, 'track_click']);
    }

    /**
     * Track button click
     */
    public function track_click() {
        check_ajax_referer('ninja_qc_nonce', 'nonce');

        $button_type = sanitize_text_field($_POST['button_type'] ?? '');
        $button_label = sanitize_text_field($_POST['button_label'] ?? '');
        $page_url = esc_url_raw($_POST['page_url'] ?? '');
        $referrer = esc_url_raw($_POST['referrer'] ?? '');

        if (empty($button_type)) {
            wp_send_json_error(['message' => 'Invalid button type']);
        }

        // Check if analytics is enabled
        if (!Ninja_QC_Settings::get('analytics_enabled', 1)) {
            wp_send_json_success(['message' => 'Analytics disabled']);
        }

        // Insert analytics record
        $id = Ninja_QC_Database::insert_analytics([
            'button_type' => $button_type,
            'button_label' => $button_label,
            'page_url' => $page_url,
            'referrer' => $referrer
        ]);

        if ($id) {
            wp_send_json_success(['message' => 'Click tracked', 'id' => $id]);
        } else {
            wp_send_json_error(['message' => 'Failed to track click']);
        }
    }

    /**
     * Get stats
     */
    public static function get_stats($date_from = '', $date_to = '') {
        return Ninja_QC_Database::get_stats($date_from, $date_to);
    }
}

// Initialize
new Ninja_QC_Analytics();
