<?php
/**
 * Elementor Widget: Impact
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Impact extends \Elementor\Widget_Base {
	public function get_name() { return 'db-impact'; }
	public function get_title() { return __( 'Impact Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-counter'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'stat_1_val', array( 'label' => __( 'Stat 1 Value', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '500' ) );
		$this->add_control( 'stat_1_label', array( 'label' => __( 'Stat 1 Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Institutions Partnered', 'digitalbridge' ) ) );
		$this->add_control( 'stat_2_val', array( 'label' => __( 'Stat 2 Value', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '1.2' ) );
		$this->add_control( 'stat_2_label', array( 'label' => __( 'Stat 2 Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Million Learners Reached', 'digitalbridge' ) ) );
		$this->add_control( 'stat_3_val', array( 'label' => __( 'Stat 3 Value', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '24' ) );
		$this->add_control( 'stat_3_label', array( 'label' => __( 'Stat 3 Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Regional Hubs Globally', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'stat_1_val'   => $settings['stat_1_val'],
			'stat_1_label' => $settings['stat_1_label'],
			'stat_2_val'   => $settings['stat_2_val'],
			'stat_2_label' => $settings['stat_2_label'],
			'stat_3_val'   => $settings['stat_3_val'],
			'stat_3_label' => $settings['stat_3_label'],
		);
		get_template_part( 'template-parts/sections/impact', null, $args );
	}
}
