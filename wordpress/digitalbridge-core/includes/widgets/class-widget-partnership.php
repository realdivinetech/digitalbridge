<?php
/**
 * Elementor Widget: Partnership
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Partnership extends \Elementor\Widget_Base {
	public function get_name() { return 'db-partnership'; }
	public function get_title() { return __( 'Partnership Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-nerd-chapeau'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Connected for <br />Empowerment', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Digital Bridge doesn\'t work in isolation. We are a specialized hub within the Afrinoverse ecosystem, focused on bridging the skills gap through tech-driven education.', 'digitalbridge' ),
		) );
		$this->add_control( 'cta_text', array(
			'label' => __( 'Cta Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Join the Network', 'digitalbridge' ),
		) );
		$this->add_control( 'partners_raw', array(
			'label' => __( 'Partners (one per line)', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => "EduBoard\nLogisticsSync\nAfrinoPay\nEduTech Africa",
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading'      => $settings['heading'],
			'desc'         => $settings['description'],
			'cta_text'     => $settings['cta_text'],
			'partners_raw' => $settings['partners_raw'],
		);
		get_template_part( 'template-parts/sections/partnership', null, $args );
	}
}
