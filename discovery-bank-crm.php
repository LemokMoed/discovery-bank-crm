<?php
/**
 * Plugin Name: Discovery Bank CRM
 * Plugin URI: https://moed.co.za
 * Description: Complete CRM system for managing Discovery Bank lead applications with Google Sheets integration
 * Version: 1.0.0
 * Author: PartnerForge
 * Author URI: https://moed.co.za
 * Text Domain: discovery-bank-crm
 * License: GPL v2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('DISCOVERY_BANK_CRM_VERSION', '1.0.0');
define('DISCOVERY_BANK_CRM_PATH', plugin_dir_path(__FILE__));
define('DISCOVERY_BANK_CRM_URL', plugin_dir_url(__FILE__));

// Commission settings
define('DISCOVERY_BANK_COMMISSION_AMOUNT', 750.00); // R750 ex VAT per successful account opening

/**
 * Main Plugin Class
 */
class Discovery_Bank_CRM {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }
    
    /**
     * Load required files
     */
    private function load_dependencies() {
        // Load core classes
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-database.php';
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-security.php';
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-api.php';
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-admin.php';
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-google-sheets.php';
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-email.php';
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-performance.php';
        require_once DISCOVERY_BANK_CRM_PATH . 'includes/class-marketing.php';
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Initialize components
        new Discovery_Bank_API();
        new Discovery_Bank_Admin();
        new Discovery_Bank_Performance();
        new Discovery_Bank_Marketing();
    }
}

/**
 * Plugin Activation
 */
function activate_discovery_bank_crm() {
    // Load database class
    require_once plugin_dir_path(__FILE__) . 'includes/class-database.php';
    $database = new Discovery_Bank_Database();
    
    // Create tables
    $database->create_tables();
    
    // Add any missing columns (for updates)
    $database->add_missing_columns();
    
    // Generate API key if not exists
    if (!get_option('discovery_crm_api_key')) {
        update_option('discovery_crm_api_key', wp_generate_password(32, false));
    }
    
    // Set default options
    if (!get_option('discovery_crm_settings')) {
        update_option('discovery_crm_settings', array(
            'google_sheets_enabled' => false,
            'sheet_id' => '',
            'service_account_json' => ''
        ));
    }
    
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'activate_discovery_bank_crm');

/**
 * Plugin Deactivation
 */
function deactivate_discovery_bank_crm() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'deactivate_discovery_bank_crm');

/**
 * Initialize the plugin
 */
function init_discovery_bank_crm() {
    Discovery_Bank_CRM::get_instance();
}
add_action('plugins_loaded', 'init_discovery_bank_crm');

/**
 * Add Settings Link to Plugin Page
 */
function discovery_bank_crm_plugin_links($links) {
    $settings_link = '<a href="' . admin_url('admin.php?page=discovery-crm-settings') . '">Settings</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'discovery_bank_crm_plugin_links');