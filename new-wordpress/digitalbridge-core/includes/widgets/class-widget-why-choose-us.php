<?php
/**
 * Elementor Widget: Why_Choose_Us
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Why_Choose_Us extends \Elementor\Widget_Base {
	public function get_name() { return 'db-why-choose-us'; }
	public function get_title() { return __( 'Why Choose Us Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-help-o'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'System Integrity', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Why Partner <span class="db-accent">With Us?</span>', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Afrinoverse combines deep pedagogical domain expertise with high-fidelity infrastructure to deliver resources built for 2026 and beyond.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label'   => $settings['label'],
			'section_heading' => $settings['heading'],
			'section_desc'    => $settings['description'],
		);
		get_template_part( 'template-parts/sections/why-choose-us', null, $args );
	}
}
