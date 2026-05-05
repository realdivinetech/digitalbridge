<?php
/**
 * Elementor Widget: Ecosystem
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Ecosystem extends \Elementor\Widget_Base {
	public function get_name() { return 'db-ecosystem'; }
	public function get_title() { return __( 'Ecosystem Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Part of Afrinoverse', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'The Ecosystem of <span style="color:var(--color-primary);">Impact.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'desc', array(
			'label' => __( 'Desc', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'DigitalBridge operates as a cornerstone of the Afrinoverse Ecosystem. We leverage a parent network of digital logistics, infrastructure, and financial technology to ensure that educational resources are not just created, but delivered to those who need them most.', 'digitalbridge' ),
		) );
		$this->add_control( 'features_raw', array(
			'label' => __( 'Features Raw', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => "Unified Logistics\nDigital Reach\nFintech Integration\nCultural Integrity",
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label' => $settings['label'],
			'heading' => $settings['heading'],
			'desc' => $settings['desc'],
			'features_raw' => $settings['features_raw'],
		);
		get_template_part( 'template-parts/sections/ecosystem', null, $args );
	}
}
