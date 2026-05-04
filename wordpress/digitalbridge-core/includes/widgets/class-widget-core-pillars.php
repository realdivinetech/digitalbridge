<?php
/**
 * Elementor Widget: Core_Pillars
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Core_Pillars extends \Elementor\Widget_Base {

	public function get_name()  { return 'db_core_pillars'; }
	public function get_title() { return __( 'DB Core Pillars', 'digitalbridge-core' ); }
	public function get_icon()  { return 'eicon-columns'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array(
			'label' => __( 'Content', 'digitalbridge-core' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		) );

		$this->add_control( 'caption', array(
			'label'   => __( 'Caption', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Our Foundation', 'digitalbridge-core' ),
		) );

		$this->add_control( 'heading', array(
			'label'   => __( 'Heading', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Built on Four Core Pillars.', 'digitalbridge-core' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		get_template_part( 'template-parts/sections/core-pillars', null, array(
			'caption' => $s['caption'],
			'heading' => $s['heading'],
		) );
	}
}
