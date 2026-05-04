<?php
/**
 * Elementor Widget: Leadership
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Leadership extends \Elementor\Widget_Base {
	public function get_name() { return 'db-leadership'; }
	public function get_title() { return __( 'Leadership Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-person'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Our Stewardship', 'digitalbridge' ) ) );
		$this->add_control( 'subtitle', array( 'label' => __( 'Subtitle', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Guided by experts in pedagogy, digital transformation, and logistics.', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'title'    => $settings['title'],
			'subtitle' => $settings['subtitle'],
		);
		get_template_part( 'template-parts/sections/leadership', null, $args );
	}
}
