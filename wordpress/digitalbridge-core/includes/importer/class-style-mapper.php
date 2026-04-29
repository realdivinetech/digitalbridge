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
		$sections = array( 'colors', 'fonts', 'typography', 'layout', 'header', 'footer', 'hero', 'contact', 'social', 'branding', 'animations' );

		foreach ( $sections as $section ) {
			if ( isset( $styles[ $section ] ) && is_array( $styles[ $section ] ) ) {
				$this->apply_section( $styles[ $section ] );
			}
		}

		DBCORE_Import_Logger::success( sprintf( 'Mapped %d style settings from React theme to WordPress Customizer.', $this->mapped_count ) );
	}

	/**
	 * Apply a section of theme_mods.
	 */
	private function apply_section( $settings ) {
		foreach ( $settings as $key => $value ) {
			/* Skip if already set to same value */
			$current = get_theme_mod( $key );
			if ( $current === $value ) {
				DBCORE_Import_Logger::info( sprintf( 'Style already set: %s', $key ) );
				continue;
			}

			set_theme_mod( $key, $value );
			$this->mapped_count++;
			DBCORE_Import_Logger::info( sprintf( 'Set %s = %s', $key, is_bool( $value ) ? ( $value ? 'true' : 'false' ) : $value ) );
		}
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
