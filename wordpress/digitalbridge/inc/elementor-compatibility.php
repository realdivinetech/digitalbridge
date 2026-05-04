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
   Elementor Locations (Header/Footer)
   ============================================================ */
function digitalbridge_elementor_register_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'digitalbridge_elementor_register_locations' );

// Category registration moved to digitalbridge-core plugin for consistency.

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

	// Ensure Plugin instance and components are ready
	if ( ! isset( \Elementor\Plugin::$instance ) || ! isset( \Elementor\Plugin::$instance->editor ) || ! isset( \Elementor\Plugin::$instance->preview ) ) {
		return false;
	}

	if ( \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		return true;
	}

	try {
		if ( ! isset( \Elementor\Plugin::$instance->documents ) ) {
			return false;
		}
		$builder = \Elementor\Plugin::$instance->documents->get( $post_id );
		return $builder && $builder->is_built_with_elementor();
	} catch ( Exception $e ) {
		return false;
	}
}
