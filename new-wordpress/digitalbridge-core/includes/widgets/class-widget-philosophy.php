<?php
/**
 * Elementor Widget: Philosophy
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Philosophy extends \Elementor\Widget_Base {
	public function get_name() { return 'db-philosophy'; }
	public function get_title() { return __( 'Philosophy Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-info-circle'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Our Core Philosophy', 'digitalbridge' ) ) );
		$this->add_control( 'description', array( 'label' => __( 'Description', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'We believe that education is the fundamental bridge to the future. In an era of rapid digital transformation, the way we consume, process, and share knowledge must evolve.', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'title'       => $settings['title'],
			'description' => $settings['description'],
		);
		get_template_part( 'template-parts/sections/philosophy', null, $args );
	}
}
