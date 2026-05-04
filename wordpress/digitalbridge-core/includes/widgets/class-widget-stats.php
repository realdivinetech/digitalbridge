<?php
/**
 * Elementor Widget: Stats
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Stats extends \Elementor\Widget_Base {
	public function get_name() { return 'db-stats'; }
	public function get_title() { return __( 'Stats Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'footer_text', array(
			'label' => __( 'Footer Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Empowering individuals and institutions within the <span style="color:#fff;">Afrinoverse Ecosystem.</span>', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'footer_text' => $settings['footer_text'],
		);
		get_template_part( 'template-parts/sections/stats', null, $args );
	}
}
