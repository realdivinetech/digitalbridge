<?php
/**
 * Elementor Widget: Case_Studies
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Case_Studies extends \Elementor\Widget_Base {
	public function get_name() { return 'db-case-studies'; }
	public function get_title() { return __( 'Case Studies Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Case Studies', 'digitalbridge' ),
		) );
		$this->add_control( 'section_heading', array(
			'label' => __( 'Section Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Proven Results in <span style="color:var(--color-primary);font-style:italic;">Action.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'view_all', array(
			'label' => __( 'View All', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::URL,
			'default' => array( 'url' => home_url( '/services' ) ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label' => $settings['section_label'],
			'section_heading' => $settings['section_heading'],
			'view_all' => isset($settings['view_all']['url']) ? $settings['view_all']['url'] : '',
		);
		get_template_part( 'template-parts/sections/case-studies', null, $args );
	}
}
