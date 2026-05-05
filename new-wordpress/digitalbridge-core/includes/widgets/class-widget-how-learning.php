<?php
/**
 * Elementor Widget: How_Learning
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_How_Learning extends \Elementor\Widget_Base {

	public function get_name()  { return 'db_how_learning'; }
	public function get_title() { return __( 'DB How Learning Works', 'digitalbridge-core' ); }
	public function get_icon()  { return 'eicon-flow'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array(
			'label' => __( 'Content', 'digitalbridge-core' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		) );

		$this->add_control( 'caption', array(
			'label'   => __( 'Caption', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'The Process', 'digitalbridge-core' ),
		) );

		$this->add_control( 'heading', array(
			'label'   => __( 'Heading', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'How Learning Comes Alive.', 'digitalbridge-core' ),
		) );

		$this->add_control( 'description', array(
			'label'   => __( 'Description', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'From concept to classroom — our proven methodology turns raw knowledge into engaging experiences.', 'digitalbridge-core' ),
		) );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'num', array(
			'label'   => __( 'Number (e.g. 01)', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '01',
		) );
		$repeater->add_control( 'title', array(
			'label'   => __( 'Title', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Step Title', 'digitalbridge-core' ),
		) );
		$repeater->add_control( 'desc', array(
			'label'   => __( 'Description', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
		) );

		$this->add_control( 'steps', array(
			'label'   => __( 'Steps', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => array(
				array( 'num' => '01', 'title' => 'Learn', 'desc' => 'Clear, simplified concepts' ),
				array( 'num' => '02', 'title' => 'Practice', 'desc' => 'Guided exercises and activities' ),
				array( 'num' => '03', 'title' => 'Build', 'desc' => 'Real-world projects' ),
				array( 'num' => '04', 'title' => 'Apply', 'desc' => 'Skills linked to income opportunities' ),
			),
			'title_field' => '{{{ num }}} - {{{ title }}}',
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		get_template_part( 'template-parts/sections/how-learning-works', null, array(
			'caption'     => $s['caption'],
			'heading'     => $s['heading'],
			'description' => $s['description'],
			'steps'       => isset( $s['steps'] ) && is_array( $s['steps'] ) ? $s['steps'] : array(),
		) );
	}
}
