<?php
/**
 * Plugin Name:       Ninja Quick Contact
 * Plugin URI:        https://github.com/7ussamninja/Ninja-Quick-Contact-Plugin
 * Description:       Professional floating contact widget with advanced customization options, click analytics, and pixel events integration. Adds a floating button that opens quick contact options such as WhatsApp, phone, email, Telegram, social media, and location.
 * Version:           1.0.1
 * Author:            Ninja (7ussam)
 * Author URI:        https://github.com/7ussamninja
 * Text Domain:       ninja-quick-contact
 * Domain Path:       /languages
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Tested up to:      6.7
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('NINJA_QC_VERSION', '1.0.1');
define('NINJA_QC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('NINJA_QC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('NINJA_QC_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('NINJA_QC_PLUGIN_FILE', __FILE__);

/**
 * Main Plugin Class
 */
final class Ninja_Quick_Contact {

    /**
     * Instance
     * @var Ninja_Quick_Contact
     */
    private static $instance = null;

    /**
     * Get Instance
     */
    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->define_hooks();
    }

    /**
     * Load dependencies
     */
    private function load_dependencies() {
        // Core files
        require_once NINJA_QC_PLUGIN_DIR . 'includes/class-ninja-qc-activator.php';
        require_once NINJA_QC_PLUGIN_DIR . 'includes/class-ninja-qc-deactivator.php';
        require_once NINJA_QC_PLUGIN_DIR . 'includes/class-ninja-qc-database.php';
        require_once NINJA_QC_PLUGIN_DIR . 'includes/class-ninja-qc-settings.php';
        require_once NINJA_QC_PLUGIN_DIR . 'includes/class-ninja-qc-analytics.php';
        require_once NINJA_QC_PLUGIN_DIR . 'includes/class-ninja-qc-icons.php';
        require_once NINJA_QC_PLUGIN_DIR . 'includes/class-ninja-qc-upgrade.php';

        // Admin
        if (is_admin()) {
            require_once NINJA_QC_PLUGIN_DIR . 'admin/class-ninja-qc-admin.php';
        }

        // Public
        require_once NINJA_QC_PLUGIN_DIR . 'public/class-ninja-qc-public.php';
    }

    /**
     * Define hooks
     */
    private function define_hooks() {
        // Activation/Deactivation
        register_activation_hook(NINJA_QC_PLUGIN_FILE, ['Ninja_QC_Activator', 'activate']);
        register_deactivation_hook(NINJA_QC_PLUGIN_FILE, ['Ninja_QC_Deactivator', 'deactivate']);

        // Init plugin
        add_action('plugins_loaded', [$this, 'init_plugin']);

        // Load text domain
        add_action('init', [$this, 'load_textdomain']);

        // Initialize admin
        if (is_admin()) {
            new Ninja_QC_Admin();
        }

        // Initialize public
        new Ninja_QC_Public();
    }

    /**
     * Initialize plugin
     */
    public function init_plugin() {
        do_action('ninja_qc_init');
    }

    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'ninja-quick-contact',
            false,
            dirname(NINJA_QC_PLUGIN_BASENAME) . '/languages/'
        );
    }
}

/**
 * Initialize the plugin
 */
function ninja_quick_contact() {
    return Ninja_Quick_Contact::instance();
}

// Start the plugin
ninja_quick_contact();
