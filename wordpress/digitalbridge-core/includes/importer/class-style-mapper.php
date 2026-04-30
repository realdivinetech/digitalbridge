<?php
/**
 * Style Mapper
 * Maps design tokens from the React manifest to WordPress Customizer theme_mods.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Style_Mapper {
	private $mapped_count = 0;

	/**
	 * Apply all styles from a manifest's styles section.
	 */
	public function apply( $styles ) {
		if ( empty( $styles ) || ! is_array( $styles ) ) {
			return;
		}

		$sections = array( 'colors', 'fonts', 'typography', 'layout', 'header', 'footer', 'hero', 'contact', 'social', 'branding', 'animations' );
		$found_section = false;

		foreach ( $sections as $section ) {
			if ( isset( $styles[ $section ] ) && is_array( $styles[ $section ] ) ) {
				$this->apply_section( $styles[ $section ] );
				$found_section = true;
			}
		}

		/* If no recognized sections found, assume it's a flat array of settings */
		if ( ! $found_section ) {
			$this->apply_section( $styles );
		}

		DBCORE_Import_Logger::success( sprintf( 'Mapped %d style settings from React theme to WordPress Customizer.', $this->mapped_count ) );
	}

	/**
	 * Apply a section of theme_mods.
	 */
	private function apply_section( $settings ) {
		foreach ( $settings as $key => $value ) {
			$key = sanitize_key( $key );
			if ( empty( $key ) ) {
				continue;
			}

			$sanitized_value = $this->sanitize_theme_mod_value( $key, $value );

			$current = get_theme_mod( $key );
			if ( $current === $sanitized_value ) {
				DBCORE_Import_Logger::info( sprintf( 'Style already set: %s', $key ) );
				continue;
			}

			set_theme_mod( $key, $sanitized_value );
			$this->mapped_count++;
			DBCORE_Import_Logger::info( sprintf( 'Set %s = %s', $key, is_bool( $sanitized_value ) ? ( $sanitized_value ? 'true' : 'false' ) : $sanitized_value ) );
		}
	}

	private function sanitize_theme_mod_value( $key, $value ) {
		if ( is_bool( $value ) || is_int( $value ) || is_float( $value ) ) {
			return $value;
		}

		if ( ! is_string( $value ) ) {
			return $value;
		}

		if ( strpos( $key, 'color' ) !== false || strpos( $key, 'bg' ) !== false || strpos( $key, '_color_' ) !== false ) {
			$hex = sanitize_hex_color( $value );
			if ( $hex ) {
				return $hex;
			}
			if ( preg_match( '/^rgba?\([^)]+\)$/i', $value ) ) {
				return $value;
			}
			return sanitize_text_field( $value );
		}

		if ( in_array( $key, array( 'custom_css', 'custom_js' ), true ) ) {
			return wp_strip_all_tags( $value, true );
		}

		return sanitize_text_field( $value );
	}

	/**
	 * Get the current theme_mods as a comparison against the manifest.
	 */
	public function get_current_settings() {
		return get_theme_mods();
	}

	public function get_mapped_count() {
		return $this->mapped_count;
	}
}
