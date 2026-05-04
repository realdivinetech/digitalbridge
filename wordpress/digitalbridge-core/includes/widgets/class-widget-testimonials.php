<?php
/**
 * Elementor Widget: Testimonials
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Testimonials extends \Elementor\Widget_Base {
	public function get_name() { return 'db-testimonials'; }
	public function get_title() { return __( 'Testimonials Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Institutional Trust', 'digitalbridge' ),
		) );
		$this->add_control( 'section_title', array(
			'label' => __( 'Section Title', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Voices of <span style="color:var(--color-primary);font-style:italic;">Innovation.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'section_subtitle', array(
			'label' => __( 'Section Subtitle', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Trusted by leading secondary and tertiary institutions to architect the digital future of literacy.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label' => $settings['section_label'],
			'section_title' => $settings['section_title'],
			'section_subtitle' => $settings['section_subtitle'],
		);
		get_template_part( 'template-parts/sections/testimonials', null, $args );
	}
}
