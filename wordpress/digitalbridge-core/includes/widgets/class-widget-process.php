<?php
/**
 * Elementor Widget: Process
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Process extends \Elementor\Widget_Base {
	public function get_name() { return 'db-process'; }
	public function get_title() { return __( 'Process Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Our Methodology', 'digitalbridge' ),
		) );
		$this->add_control( 'section_heading', array(
			'label' => __( 'Section Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Precision from <br /><span style="color:var(--color-primary);font-style:italic;">Research to Results.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'section_desc', array(
			'label' => __( 'Section Desc', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'A systematic multi-stage workflow designed for institutional scaling and pedagogical integrity.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label' => $settings['section_label'],
			'section_heading' => $settings['section_heading'],
			'section_desc' => $settings['section_desc'],
		);
		get_template_part( 'template-parts/sections/process', null, $args );
	}
}
