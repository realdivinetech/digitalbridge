<?php
/**
 * Elementor Widget: Resources_CTA
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Resources_CTA extends \Elementor\Widget_Base {
	public function get_name() { return 'db-resources-cta'; }
	public function get_title() { return __( 'Resources CTA', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Knowledge Share', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Access our institutional <br />resource library.', 'digitalbridge' ),
		) );
		$this->add_control( 'btn_text', array(
			'label' => __( 'Btn Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Browse All Resources', 'digitalbridge' ),
		) );
		$this->add_control( 'btn_link', array(
			'label' => __( 'Btn Link', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::URL,
			'default' => array( 'url' => home_url( '/resources' ) ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label'    => $settings['label'],
			'heading'  => $settings['heading'],
			'btn_text' => $settings['btn_text'],
			'btn_link' => isset($settings['btn_link']['url']) ? $settings['btn_link']['url'] : '',
		);
		get_template_part( 'template-parts/sections/resources-cta', null, $args );
	}
}
