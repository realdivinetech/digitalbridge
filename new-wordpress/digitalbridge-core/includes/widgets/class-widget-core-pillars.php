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

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'title', array(
			'label'   => __( 'Title', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Pillar Title', 'digitalbridge-core' ),
		) );
		$repeater->add_control( 'desc', array(
			'label'   => __( 'Description', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
		) );
		$repeater->add_control( 'icon', array(
			'label'   => __( 'Icon (SVG/HTML)', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
		) );
		$repeater->add_control( 'list_text', array(
			'label'       => __( 'List Items (one per line)', 'digitalbridge-core' ),
			'type'        => \Elementor\Controls_Manager::TEXTAREA,
			'description' => __( 'Enter each list item on a new line.', 'digitalbridge-core' ),
		) );

		$this->add_control( 'pillars', array(
			'label'   => __( 'Pillars', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => array(
				array( 'title' => 'Digital Skills Education' ),
				array( 'title' => 'Trade & Vocational Skills' ),
				array( 'title' => 'Entrepreneurship & Income Skills' ),
			),
			'title_field' => '{{{ title }}}',
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		
		$pillars_array = array();
		if ( ! empty( $s['pillars'] ) && is_array( $s['pillars'] ) ) {
			foreach ( $s['pillars'] as $p ) {
				$list = !empty($p['list_text']) ? array_filter( array_map( 'trim', explode( "\n", $p['list_text'] ) ) ) : array();
				$pillars_array[] = array(
					'title' => $p['title'],
					'desc'  => $p['desc'],
					'icon'  => $p['icon'],
					'list'  => $list,
				);
			}
		}

		get_template_part( 'template-parts/sections/core-pillars', null, array(
			'caption' => $s['caption'],
			'heading' => $s['heading'],
			'pillars' => $pillars_array,
		) );
	}
}
