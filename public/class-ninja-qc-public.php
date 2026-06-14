<?php
/**
 * Public-facing functionality
 */

if (!defined('ABSPATH')) {
    exit;
}

class Ninja_QC_Public {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_footer', [$this, 'render_widget']);
    }

    /**
     * Enqueue scripts and styles
     */
    public function enqueue_scripts() {
        // Check if widget is enabled
        if (!Ninja_QC_Settings::get('enabled', 1)) {
            return;
        }

        // Widget styles (with timestamp for cache busting)
        wp_enqueue_style(
            'nqc-public-styles',
            NINJA_QC_PLUGIN_URL . 'public/css/ninja-qc-public.css',
            [],
            NINJA_QC_VERSION . '.' . time()
        );

        // Widget script (with timestamp for cache busting)
        wp_enqueue_script(
            'nqc-public-script',
            NINJA_QC_PLUGIN_URL . 'public/js/ninja-qc-public.js',
            ['jquery'],
            NINJA_QC_VERSION . '.' . time(),
            true
        );

        // Localize script
        $settings = Ninja_QC_Settings::get_all();
        $buttons = Ninja_QC_Settings::get_buttons();

        wp_localize_script('nqc-public-script', 'ninjaQcData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ninja_qc_nonce'),
            'settings' => $settings,
            'buttons' => $buttons,
            'analyticsEnabled' => $settings['analytics_enabled'],
            'pixelEventsEnabled' => $settings['pixel_events_enabled'],
            'pixelEvents' => $settings['pixel_events'],
            'language' => $settings['language']
        ]);

        // Custom CSS
        $custom_css = Ninja_QC_Settings::get('custom_css', '');
        if (!empty($custom_css)) {
            wp_add_inline_style('nqc-public-styles', $custom_css);
        }
    }

    /**
     * Render widget HTML
     */
    public function render_widget() {
        // Check if widget is enabled
        if (!Ninja_QC_Settings::get('enabled', 1)) {
            return;
        }

        $settings = Ninja_QC_Settings::get_all();
        $buttons = Ninja_QC_Settings::get_buttons();

        // Always show widget (buttons will filter in template)
        include NINJA_QC_PLUGIN_DIR . 'public/templates/widget.php';
    }
}
