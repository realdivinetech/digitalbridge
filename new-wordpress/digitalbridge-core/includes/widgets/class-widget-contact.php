<?php
/**
 * Elementor Widget: Contact
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Contact extends \Elementor\Widget_Base {
	public function get_name() { return 'db-contact'; }
	public function get_title() { return __( 'Contact Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-mail'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( "Let's Build Better <br />Learning Together", 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Have a publishing project or want to collaborate on institutional solutions? Reach out to our team of experts.', 'digitalbridge' ),
		) );
		$this->add_control( 'email', array(
			'label' => __( 'Email', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => 'hello@digitalbridge.pub',
		) );
		$this->add_control( 'phone', array(
			'label' => __( 'Phone', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => '+234 800 DIGITAL',
		) );
		$this->add_control( 'address', array(
			'label' => __( 'Address', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Innovation District, Lagos, Nigeria', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading' => $settings['heading'],
			'desc'    => $settings['description'],
			'email'   => $settings['email'],
			'phone'   => $settings['phone'],
			'address' => $settings['address'],
		);
		get_template_part( 'template-parts/sections/contact', null, $args );
	}
}
