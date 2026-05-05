<?php
/**
 * Elementor Widget: Offices
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Offices extends \Elementor\Widget_Base {
	public function get_name() { return 'db-offices'; }
	public function get_title() { return __( 'Offices Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-google-maps'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array( 'label' => __( 'Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Global Reach', 'digitalbridge' ) ) );
		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Regional <span class="db-accent">Hubs.</span>', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label' => $settings['label'],
			'title' => $settings['title'],
		);
		get_template_part( 'template-parts/sections/offices', null, $args );
	}
}
