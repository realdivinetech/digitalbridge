<?php
/**
 * Elementor Compatibility for DigitalBridge Theme
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================
   Declare Elementor Support
   ============================================================ */
function digitalbridge_elementor_compatibility() {
	/* Declare theme supports Elementor */
	add_theme_support( 'elementor' );
}
add_action( 'after_setup_theme', 'digitalbridge_elementor_compatibility' );

/* ============================================================
   Elementor Locations (Header/Footer)
   ============================================================ */
function digitalbridge_elementor_register_locations() {
	if ( class_exists( '\Elementor\Plugin' ) ) {
		$elementor_theme_manager = \Elementor\Plugin::$instance->theme_manager;
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'digitalbridge_elementor_register_locations' );

/* ============================================================
   Enqueue Elementor Custom CSS
   ============================================================ */
function digitalbridge_elementor_styles() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	?>
	<style>
		/* Ensure Elementor sections respect theme container */
		.elementor-section.elementor-section-stretched {
			max-width: 100% !important;
		}
		.elementor-container {
			max-width: var(--max-width) !important;
			margin: 0 auto !important;
		}
		/* Elementor buttons inherit theme styles */
		.elementor-button {
			font-family: var(--font-sans) !important;
			border-radius: var(--radius-full) !important;
			transition: all var(--transition-normal) !important;
		}
		.elementor-button:hover {
			transform: translateY(-2px) !important;
		}
		/* Elementor headings use theme fonts */
		.elementor-heading-title {
			font-family: var(--font-display) !important;
			letter-spacing: var(--typo-letter-spacing) !important;
		}
		/* Dark mode support for Elementor widgets */
		:where(.dark) .elementor-section { background-color: var(--bg-body) !important; }
		:where(.dark) .elementor-widget-heading .elementor-heading-title { color: var(--color-white) !important; }
		:where(.dark) .elementor-widget-text-editor { color: rgba(255,255,255,0.7) !important; }
		:where(.dark) .elementor-divider__separator { border-color: rgba(255,255,255,0.1) !important; }
	</style>
	<?php
}
add_action( 'wp_head', 'digitalbridge_elementor_styles', 100 );

/* ============================================================
   Add DigitalBridge Widgets Category to Elementor
   ============================================================ */
function digitalbridge_elementor_add_category( $elements_manager ) {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	$elements_manager->add_category(
		'digitalbridge',
		array(
			'title' => __( 'DigitalBridge', 'digitalbridge' ),
			'icon'  => 'fa fa-plug',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'digitalbridge_elementor_add_category' );

/* ============================================================
   Override Elementor Default Settings
   ============================================================ */
function digitalbridge_elementor_settings_override() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	if ( 'yes' !== get_option( 'elementor_disable_color_schemes' ) ) {
		add_option( 'elementor_disable_color_schemes', 'yes' );
	}
	if ( 'yes' !== get_option( 'elementor_disable_typography_schemes' ) ) {
		add_option( 'elementor_disable_typography_schemes', 'yes' );
	}

	$container_width = absint( get_theme_mod( 'digitalbridge_container_width', '80' ) );
	if ( $container_width > 0 && get_option( 'elementor_container_width' ) !== $container_width . 'rem' ) {
		update_option( 'elementor_container_width', $container_width . 'rem' );
	}
}
add_action( 'elementor/init', 'digitalbridge_elementor_settings_override' );

/* ============================================================
   Elementor Admin Notice
   ============================================================ */
function digitalbridge_elementor_admin_notice() {
	if ( ! class_exists( '\Elementor\Plugin' ) && current_user_can( 'install_plugins' ) ) {
		$screen = get_current_screen();
		if ( $screen && 'page' === $screen->post_type ) {
			echo '<div class="notice notice-info is-dismissible"><p>';
			echo wp_kses(
				sprintf(
					__( 'DigitalBridge theme works great with <a href="%s">Elementor</a> for drag-and-drop page building.', 'digitalbridge' ),
					esc_url( admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' ) )
				),
				array( 'a' => array( 'href' => array() ) )
			);
			echo '</p></div>';
		}
	}
}
add_action( 'admin_notices', 'digitalbridge_elementor_admin_notice' );

/* ============================================================
   Check if Elementor is Active
   ============================================================ */
function digitalbridge_is_elementor_active() {
	return class_exists( '\Elementor\Plugin' );
}

/* ============================================================
    Get Elementor Page Template Check
    ============================================================ */
function digitalbridge_is_elementor_page( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	if ( ! digitalbridge_is_elementor_active() ) {
		return false;
	}

	/* Force true if we are in the Elementor Editor */
	if ( \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		return true;
	}

	try {
		$builder = \Elementor\Plugin::$instance->documents->get( $post_id );
		return $builder && $builder->is_built_with_elementor();
	} catch ( Exception $e ) {
		return false;
	}
}
