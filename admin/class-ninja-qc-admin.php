<?php
/**
 * Admin functionality
 */

if (!defined('ABSPATH')) {
    exit;
}

class Ninja_QC_Admin {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_ajax_ninja_qc_save_settings', [$this, 'save_settings']);
        add_action('wp_ajax_ninja_qc_get_analytics', [$this, 'get_analytics']);
        add_action('wp_ajax_ninja_qc_export_analytics', [$this, 'export_analytics']);
        add_filter('plugin_action_links_' . NINJA_QC_PLUGIN_BASENAME, [$this, 'add_action_links']);
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        // Custom SVG icon
        $icon_svg = 'data:image/svg+xml;base64,' . base64_encode('
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 3 .97 4.29L2 22l5.71-.97C9 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.38 0-2.68-.28-3.87-.78l-.28-.12-2.89.49.49-2.89-.12-.28C4.78 14.68 4.5 13.38 4.5 12c0-4.14 3.36-7.5 7.5-7.5s7.5 3.36 7.5 7.5-3.36 7.5-7.5 7.5zm4-5.5c-.22-.11-1.31-.65-1.51-.72-.21-.07-.36-.11-.51.11-.15.21-.58.72-.71.87-.13.15-.26.17-.48.06-.22-.11-.93-.34-1.77-1.09-.65-.58-1.09-1.3-1.22-1.52-.13-.21-.01-.33.09-.44.1-.1.22-.26.33-.39.11-.13.15-.21.22-.36.07-.15.04-.28-.02-.39-.06-.11-.51-1.23-.7-1.69-.19-.45-.38-.39-.51-.39h-.44c-.15 0-.39.06-.59.28-.21.21-.78.76-.78 1.86s.8 2.16.91 2.31c.11.15 1.57 2.4 3.8 3.37.53.23.94.37 1.26.47.53.17 1.01.14 1.39.09.42-.06 1.31-.54 1.49-1.05.18-.51.18-.95.13-1.05-.06-.1-.21-.15-.43-.26z"/>
            </svg>
        ');

        add_menu_page(
            __('Ninja Quick Contact', 'ninja-quick-contact'),
            __('Quick Contact', 'ninja-quick-contact'),
            'manage_options',
            'ninja-quick-contact',
            [$this, 'render_dashboard'],
            $icon_svg,
            30
        );

        add_submenu_page(
            'ninja-quick-contact',
            __('Dashboard', 'ninja-quick-contact'),
            __('Dashboard', 'ninja-quick-contact'),
            'manage_options',
            'ninja-quick-contact',
            [$this, 'render_dashboard']
        );

        add_submenu_page(
            'ninja-quick-contact',
            __('Settings', 'ninja-quick-contact'),
            __('Settings', 'ninja-quick-contact'),
            'manage_options',
            'ninja-quick-contact-settings',
            [$this, 'render_settings']
        );

        add_submenu_page(
            'ninja-quick-contact',
            __('Analytics', 'ninja-quick-contact'),
            __('Analytics', 'ninja-quick-contact'),
            'manage_options',
            'ninja-quick-contact-analytics',
            [$this, 'render_analytics']
        );

        add_submenu_page(
            'ninja-quick-contact',
            __('Pixel Events', 'ninja-quick-contact'),
            __('Pixel Events', 'ninja-quick-contact'),
            'manage_options',
            'ninja-quick-contact-pixels',
            [$this, 'render_pixels']
        );
    }

    /**
     * Enqueue admin scripts
     */
    public function enqueue_scripts($hook) {
        // Only load on plugin pages
        if (strpos($hook, 'ninja-quick-contact') === false) {
            return;
        }

        // Font Awesome for admin icons
        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
            [],
            '6.4.0'
        );

        // Admin styles (with cache busting)
        wp_enqueue_style(
            'nqc-admin-styles',
            NINJA_QC_PLUGIN_URL . 'admin/css/ninja-qc-admin.css',
            ['font-awesome'],
            NINJA_QC_VERSION . '.' . time()
        );

        // Color picker
        wp_enqueue_style('wp-color-picker');

        // Chart.js
        wp_enqueue_script(
            'nqc-chartjs',
            'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js',
            [],
            '4.4.0',
            true
        );

        // Admin script (with cache busting)
        wp_enqueue_script(
            'nqc-admin-script',
            NINJA_QC_PLUGIN_URL . 'admin/js/ninja-qc-admin.js',
            ['jquery', 'wp-color-picker', 'jquery-ui-sortable'],
            NINJA_QC_VERSION . '.' . time(),
            true
        );

        // Localize script
        wp_localize_script('nqc-admin-script', 'ninjaQcAdmin', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ninja_qc_admin_nonce'),
            'settings' => Ninja_QC_Settings::get_all(),
            'strings' => [
                'saved' => __('Settings saved successfully!', 'ninja-quick-contact'),
                'error' => __('Error saving settings.', 'ninja-quick-contact'),
                'confirm_delete' => __('Are you sure you want to delete this?', 'ninja-quick-contact')
            ]
        ]);
    }

    /**
     * Add plugin action links
     */
    public function add_action_links($links) {
        $settings_link = '<a href="' . admin_url('admin.php?page=ninja-quick-contact-settings') . '">' . __('Settings', 'ninja-quick-contact') . '</a>';
        array_unshift($links, $settings_link);
        return $links;
    }

    /**
     * Render dashboard
     */
    public function render_dashboard() {
        include NINJA_QC_PLUGIN_DIR . 'admin/templates/dashboard.php';
    }

    /**
     * Render settings page
     */
    public function render_settings() {
        include NINJA_QC_PLUGIN_DIR . 'admin/templates/settings.php';
    }

    /**
     * Render analytics page
     */
    public function render_analytics() {
        include NINJA_QC_PLUGIN_DIR . 'admin/templates/analytics.php';
    }

    /**
     * Render pixels page
     */
    public function render_pixels() {
        include NINJA_QC_PLUGIN_DIR . 'admin/templates/pixels.php';
    }

    /**
     * Save settings via AJAX
     */
    public function save_settings() {
        check_ajax_referer('ninja_qc_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Permission denied']);
        }

        $settings = $_POST['settings'] ?? [];

        // Save each setting
        foreach ($settings as $key => $value) {
            if ($key === 'buttons' || $key === 'pixel_events') {
                $value = json_encode($value);
            }
            Ninja_QC_Settings::update($key, $value);
        }

        wp_send_json_success(['message' => 'Settings saved successfully']);
    }

    /**
     * Get analytics data via AJAX
     */
    public function get_analytics() {
        check_ajax_referer('ninja_qc_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Permission denied']);
        }

        $date_from = sanitize_text_field($_POST['date_from'] ?? '');
        $date_to = sanitize_text_field($_POST['date_to'] ?? '');

        $stats = Ninja_QC_Analytics::get_stats($date_from, $date_to);

        wp_send_json_success($stats);
    }

    /**
     * Export analytics
     */
    public function export_analytics() {
        check_ajax_referer('ninja_qc_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die('Permission denied');
        }

        $date_from = sanitize_text_field($_GET['date_from'] ?? '');
        $date_to = sanitize_text_field($_GET['date_to'] ?? '');

        $data = Ninja_QC_Database::get_analytics([
            'date_from' => $date_from,
            'date_to' => $date_to,
            'limit' => 10000
        ]);

        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=nqc-analytics-' . date('Y-m-d') . '.csv');

        // Open output stream
        $output = fopen('php://output', 'w');

        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Add headers
        fputcsv($output, ['ID', 'Button Type', 'Button Label', 'Date', 'Time', 'Page URL', 'User IP']);

        // Add data
        foreach ($data as $row) {
            fputcsv($output, [
                $row->id,
                $row->button_type,
                $row->button_label,
                date('Y-m-d', strtotime($row->timestamp)),
                date('H:i:s', strtotime($row->timestamp)),
                $row->page_url,
                $row->user_ip
            ]);
        }

        fclose($output);
        exit;
    }
}
