<?php
/**
 * Elementor Widget: Who_We_Serve
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Who_We_Serve extends \Elementor\Widget_Base {

	public function get_name()  { return 'db_who_we_serve'; }
	public function get_title() { return __( 'DB Who We Serve', 'digitalbridge-core' ); }
	public function get_icon()  { return 'eicon-person'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array(
			'label' => __( 'Content', 'digitalbridge-core' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		) );

		$this->add_control( 'caption', array(
			'label'   => __( 'Caption', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Our Audience', 'digitalbridge-core' ),
		) );

		$this->add_control( 'heading', array(
			'label'   => __( 'Heading', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Who We Serve.', 'digitalbridge-core' ),
		) );

		$this->add_control( 'description', array(
			'label'   => __( 'Description', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'We partner with the people and institutions shaping the future of education.', 'digitalbridge-core' ),
		) );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'title', array(
			'label'   => __( 'Title', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Audience Title', 'digitalbridge-core' ),
		) );
		$repeater->add_control( 'desc', array(
			'label'   => __( 'Description', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
		) );
		$repeater->add_control( 'icon', array(
			'label'   => __( 'Icon (SVG/HTML)', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
		) );

		$this->add_control( 'audiences', array(
			'label'   => __( 'Audiences', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => array(
				array( 'title' => 'Primary & Secondary Schools', 'desc' => 'Equipping schools...' ),
			),
			'title_field' => '{{{ title }}}',
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		get_template_part( 'template-parts/sections/who-we-serve', null, array(
			'caption'     => $s['caption'],
			'heading'     => $s['heading'],
			'description' => $s['description'],
			'audiences'   => isset($s['audiences']) && is_array($s['audiences']) ? $s['audiences'] : array(),
		) );
	}
}
