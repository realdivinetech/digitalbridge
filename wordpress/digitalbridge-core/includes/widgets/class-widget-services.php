<?php
/**
 * Elementor Widget: Services
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Services extends \Elementor\Widget_Base {
	public function get_name() { return 'db-services'; }
	public function get_title() { return __( 'Services Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_caption', array(
			'label' => __( 'Section Caption', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Strategic Core', 'digitalbridge' ),
		) );
		$this->add_control( 'section_heading', array(
			'label' => __( 'Section Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Empowering Minds <span style="color:var(--color-primary);font-style:italic;">Through Systemic Innovation.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'section_tagline', array(
			'label' => __( 'Section Tagline', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'DigitalBridge infrastructure enables high-fidelity educational media distribution at scale.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_caption' => $settings['section_caption'],
			'section_heading' => $settings['section_heading'],
			'section_tagline' => $settings['section_tagline'],
		);
		get_template_part( 'template-parts/sections/services', null, $args );
	}
}
