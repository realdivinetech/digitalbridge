<?php
/**
 * Elementor Widget: Newsletter
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Newsletter extends \Elementor\Widget_Base {
	public function get_name() { return 'db-newsletter'; }
	public function get_title() { return __( 'Newsletter Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-email-field'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Stay at the Forefront of Education', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Weekly insights delivered directly to your inbox. No fluff, just results of our ongoing research.', 'digitalbridge' ),
		) );
		$this->add_control( 'subtext', array(
			'label' => __( 'Subtext', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Join 12,000+ educational leaders worldwide.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading' => $settings['heading'],
			'desc'    => $settings['description'],
			'subtext' => $settings['subtext'],
		);
		get_template_part( 'template-parts/sections/newsletter', null, $args );
	}
}
