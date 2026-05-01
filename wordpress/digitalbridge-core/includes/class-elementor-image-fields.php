<?php
/**
 * Elementor Image Fields Bridge for DigitalBridge
 * Adds image override fields to DigitalBridge Elementor widgets.
 *
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Loaded via elementor/loaded hook — Elementor is guaranteed active.

class DBCORE_Elementor_Image_Fields {

	private static $instance = null;

	public static function get_instance() {
		if ( ! self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		add_action( 'elementor/element/db-hero/content_section/after_section_end', array( $this, 'add_hero_image_field' ), 10, 2 );
		add_action( 'elementor/element/db-ecosystem/content_section/after_section_end', array( $this, 'add_ecosystem_image_field' ), 10, 2 );
		add_action( 'elementor/element/db-services/content_section/after_section_end', array( $this, 'add_services_image_field' ), 10, 2 );
		add_action( 'elementor/element/db-about/content_section/after_section_end', array( $this, 'add_about_image_field' ), 10, 2 );
		add_action( 'elementor/element/db-testimonials/content_section/after_section_end', array( $this, 'add_testimonials_image_field' ), 10, 2 );
		add_action( 'elementor/element/db-case-studies/content_section/after_section_end', array( $this, 'add_case_studies_image_field' ), 10, 2 );
	}

	public function add_hero_image_field( $element, $args ) {
		$element->add_control(
			'hero_image_override',
			array(
				'label'       => __( 'Hero Image Override', 'digitalbridge-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => __( 'Replace the default hero image with your own. This overrides the theme mod setting.', 'digitalbridge-core' ),
			)
		);
	}

	public function add_ecosystem_image_field( $element, $args ) {
		$element->add_control(
			'ecosystem_image_override',
			array(
				'label'       => __( 'Ecosystem Image Override', 'digitalbridge-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => __( 'Replace the default ecosystem visual with your own.', 'digitalbridge-core' ),
			)
		);
	}

	public function add_services_image_field( $element, $args ) {
		$element->add_control(
			'services_image_override',
			array(
				'label'       => __( 'Services Image Override', 'digitalbridge-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => __( 'Replace the default services section image with your own.', 'digitalbridge-core' ),
			)
		);
	}

	public function add_about_image_field( $element, $args ) {
		$element->add_control(
			'about_image_override',
			array(
				'label'       => __( 'About Image Override', 'digitalbridge-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => __( 'Replace the default about section image with your own.', 'digitalbridge-core' ),
			)
		);
	}

	public function add_testimonials_image_field( $element, $args ) {
		$element->add_control(
			'testimonials_image_override',
			array(
				'label'       => __( 'Testimonials Image Override', 'digitalbridge-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => __( 'Replace the default testimonials section image with your own.', 'digitalbridge-core' ),
			)
		);
	}

	public function add_case_studies_image_field( $element, $args ) {
		$element->add_control(
			'case_studies_image_override',
			array(
				'label'       => __( 'Case Studies Image Override', 'digitalbridge-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => __( 'Replace the default case studies section image with your own.', 'digitalbridge-core' ),
			)
		);
	}
}
