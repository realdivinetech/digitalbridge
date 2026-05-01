<?php
/**
 * Plugin Name: DigitalBridge Core
 * Plugin URI: https://digitalbridge.pub
 * Description: Core functionality plugin for the DigitalBridge theme. Handles custom post types, taxonomies, shortcodes, REST endpoints, settings pages, and all business logic.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: DigitalBridge Team
 * Author URI: https://digitalbridge.pub
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: digitalbridge-core
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DBCORE_VERSION', '1.0.0' );
define( 'DBCORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'DBCORE_URL', plugin_dir_url( __FILE__ ) );
define( 'DBCORE_BASENAME', plugin_basename( __FILE__ ) );

/* ============================================================
   Autoload includes
   ============================================================ */
require_once DBCORE_DIR . 'includes/class-post-types.php';
require_once DBCORE_DIR . 'includes/class-taxonomies.php';
require_once DBCORE_DIR . 'includes/class-shortcodes.php';
require_once DBCORE_DIR . 'includes/class-ajax-handlers.php';
require_once DBCORE_DIR . 'includes/class-rest-api.php';
require_once DBCORE_DIR . 'includes/class-meta-boxes.php';
/* ============================================================
   Elementor Integration
   ============================================================ */
function dbcore_init_elementor() {
	if ( ! did_action( 'elementor/loaded' ) && ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	require_once DBCORE_DIR . 'includes/class-elementor-widgets.php';
	require_once DBCORE_DIR . 'includes/class-elementor-image-fields.php';
	
	if ( class_exists( 'DBCORE_Elementor_Widgets' ) ) {
		DBCORE_Elementor_Widgets::get_instance();
	}
	if ( class_exists( 'DBCORE_Elementor_Image_Fields' ) ) {
		DBCORE_Elementor_Image_Fields::get_instance();
	}
}

// If Elementor is already loaded, init now. Otherwise, wait for it.
if ( did_action( 'elementor/loaded' ) ) {
	dbcore_init_elementor();
} else {
	add_action( 'elementor/loaded', 'dbcore_init_elementor' );
}

/* ============================================================
   Admin Dashboard (New Unified Menu)
   ============================================================ */
require_once DBCORE_DIR . 'includes/class-admin-dashboard.php';

/* ============================================================
   Importer Engine
   ============================================================ */
require_once DBCORE_DIR . 'includes/importer/manifest.php';
require_once DBCORE_DIR . 'includes/importer/class-import-logger.php';
require_once DBCORE_DIR . 'includes/importer/class-importer-utils.php';
require_once DBCORE_DIR . 'includes/importer/class-content-importer.php';
require_once DBCORE_DIR . 'includes/importer/class-media-importer.php';
require_once DBCORE_DIR . 'includes/importer/class-style-mapper.php';
require_once DBCORE_DIR . 'includes/importer/class-page-generator.php';
require_once DBCORE_DIR . 'includes/importer/class-cpt-importer.php';
require_once DBCORE_DIR . 'includes/importer/class-sample-content-importer.php';
require_once DBCORE_DIR . 'includes/importer/class-nav-menu-importer.php';

/* ============================================================
   Activation / Deactivation
   ============================================================ */
function dbcore_activate() {
	require_once DBCORE_DIR . 'includes/class-post-types.php';
	DBCORE_Post_Types::register_all();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'dbcore_activate' );

function dbcore_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'dbcore_deactivate' );

/* ============================================================
   Init
   ============================================================ */
function dbcore_init() {
	DBCORE_Post_Types::register_all();
	DBCORE_Taxonomies::register_all();
	DBCORE_Shortcodes::register_all();
	DBCORE_REST_API::register_all();

	load_plugin_textdomain( 'digitalbridge-core', false, dirname( DBCORE_BASENAME ) . '/languages' );
}
add_action( 'init', 'dbcore_init' );

/* Admin-only initialization — don't load on frontend */
if ( is_admin() ) {
	DBCORE_Admin_Dashboard::init();
	DBCORE_Meta_Boxes::init();
	DBCORE_Ajax_Handlers::register_all();
}

/* ============================================================
   Enqueue admin styles
   ============================================================ */
function dbcore_admin_enqueue( $hook ) {
	wp_enqueue_style( 'dbcore-admin', DBCORE_URL . 'assets/css/admin.css', array(), DBCORE_VERSION );
}
add_action( 'admin_enqueue_scripts', 'dbcore_admin_enqueue' );

/* ============================================================
   Plugin action links
   ============================================================ */
function dbcore_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=digitalbridge' ) ) . '">' . esc_html__( 'Settings', 'digitalbridge-core' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . DBCORE_BASENAME, 'dbcore_action_links' );

// Remove legacy (broken) Import Demo menu if present. Keep only unified Import Content path.
function dbcore_remove_legacy_import_menu() {
    if ( function_exists( 'remove_menu_page' ) ) {
        remove_menu_page( 'digitalbridge-dashboard' );
    }
    if ( function_exists( 'remove_submenu_page' ) ) {
        remove_submenu_page( 'digitalbridge-dashboard', 'digitalbridge-dashboard' );
        remove_submenu_page( 'digitalbridge-dashboard', 'digitalbridge-import' );
    }
}
add_action( 'admin_menu', 'dbcore_remove_legacy_import_menu', 999 );
