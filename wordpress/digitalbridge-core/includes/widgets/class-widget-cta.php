<?php
/**
 * Elementor Widget: CTA
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_CTA extends \Elementor\Widget_Base {
	public function get_name() { return 'db-cta'; }
	public function get_title() { return __( 'Main CTA Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Ready to shape the future?', 'digitalbridge' ) ) );
		$this->add_control( 'description', array( 'label' => __( 'Description', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'We are always looking for visionary partners, authors, and institutions to join our ecosystem.', 'digitalbridge' ) ) );
		$this->add_control( 'btn_1_text', array( 'label' => __( 'Button 1 Text', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Work With Us', 'digitalbridge' ) ) );
		$this->add_control( 'btn_1_link', array( 'label' => __( 'Button 1 Link', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => home_url( '/contact' ) ) ) );
		$this->add_control( 'btn_2_text', array( 'label' => __( 'Button 2 Text', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Explore Solutions', 'digitalbridge' ) ) );
		$this->add_control( 'btn_2_link', array( 'label' => __( 'Button 2 Link', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => home_url( '/services' ) ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'title'       => $settings['title'],
			'description' => $settings['description'],
			'btn_1_text'  => $settings['btn_1_text'],
			'btn_1_link'  => isset($settings['btn_1_link']['url']) ? $settings['btn_1_link']['url'] : '',
			'btn_2_text'  => $settings['btn_2_text'],
			'btn_2_link'  => isset($settings['btn_2_link']['url']) ? $settings['btn_2_link']['url'] : '',
		);
		get_template_part( 'template-parts/sections/cta', null, $args );
	}
}
