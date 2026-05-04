<?php
/**
 * Elementor Widget Bridge for DigitalBridge
 * Registers theme sections as native Elementor widgets.
 *
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main registration class for Elementor Widgets.
 */
class DBCORE_Elementor_Widgets {

	private static $instance = null;

	public static function get_instance() {
		if ( ! self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		$this->include_widgets();
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_categories' ) );
	}

	/**
	 * Include widget files automatically from the widgets directory.
	 */
	private function include_widgets() {
		$widgets_dir = DBCORE_DIR . 'includes/widgets/';
		if ( ! is_dir( $widgets_dir ) ) {
			return;
		}

		$files = glob( $widgets_dir . 'class-widget-*.php' );
		if ( ! empty( $files ) ) {
			foreach ( $files as $file ) {
				require_once $file;
			}
		}
	}

	/**
	 * Register Widget Category
	 */
	public function register_categories( $elements_manager ) {
		$elements_manager->add_category(
			'digitalbridge',
			array(
				'title' => __( 'DigitalBridge Sections', 'digitalbridge-core' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	/**
	 * Register Widgets
	 */
	public function register_widgets( $widgets_manager ) {
		$widgets = array(
			'DBCORE_Widget_About',
			'DBCORE_Widget_Case_Studies',
			'DBCORE_Widget_Ecosystem',
			'DBCORE_Widget_Hero',
			'DBCORE_Widget_Process',
			'DBCORE_Widget_Services',
			'DBCORE_Widget_Stats',
			'DBCORE_Widget_Testimonials',
			'DBCORE_Widget_Blog_Preview',
			'DBCORE_Widget_Contact',
			'DBCORE_Widget_Featured_Books',
			'DBCORE_Widget_Impact',
			'DBCORE_Widget_Newsletter',
			'DBCORE_Widget_Partnership',
			'DBCORE_Widget_Resources_CTA',
			'DBCORE_Widget_Spotlight',
			'DBCORE_Widget_Why_Choose_Us',
			'DBCORE_Widget_FAQ',
			'DBCORE_Widget_Offices',
			'DBCORE_Widget_Philosophy',
			'DBCORE_Widget_Roadmap',
			'DBCORE_Widget_Leadership',
			'DBCORE_Widget_CTA',
			'DBCORE_Widget_Education_Shift',
			'DBCORE_Widget_Core_Pillars',
			'DBCORE_Widget_How_Learning',
			'DBCORE_Widget_Who_We_Serve',
		);

		foreach ( $widgets as $widget_class ) {
			if ( class_exists( $widget_class ) ) {
				if ( method_exists( $widgets_manager, 'register' ) ) {
					$widgets_manager->register( new $widget_class() );
				} else {
					$widgets_manager->register_widget_type( new $widget_class() );
				}
			}
		}
	}
}
