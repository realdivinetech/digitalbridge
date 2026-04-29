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
		update_option( 'elementor_disable_color_schemes', 'yes' );
	}
	if ( 'yes' !== get_option( 'elementor_disable_typography_schemes' ) ) {
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}

	$container_width = absint( get_theme_mod( 'digitalbridge_container_width', '80' ) );
	if ( $container_width > 0 && get_option( 'elementor_container_width' ) !== $container_width . 'rem' ) {
		update_option( 'elementor_container_width', $container_width . 'rem' );
	}
}
add_action( 'init', 'digitalbridge_elementor_settings_override', 20 );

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

	$builder = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $builder && $builder->is_built_with_elementor();
}
