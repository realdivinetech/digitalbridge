<?php
/**
 * Elementor Widget: Featured_Books
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Featured_Books extends \Elementor\Widget_Base {
	public function get_name() { return 'db-featured-books'; }
	public function get_title() { return __( 'Featured Books Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-library-save'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Media Catalog', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Featured <span class="db-accent">Publications.</span>', 'digitalbridge' ),
		) );
		$this->add_control( 'browse_text', array(
			'label' => __( 'Browse Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Browse All Media', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label'   => $settings['label'],
			'section_heading' => $settings['heading'],
			'browse_text'     => $settings['browse_text'],
		);
		get_template_part( 'template-parts/sections/featured-books', null, $args );
	}
}
