<?php
/**
 * Elementor Widget: Stats
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Stats extends \Elementor\Widget_Base {
	public function get_name() { return 'db-stats'; }
	public function get_title() { return __( 'Stats Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'caption', array(
			'label' => __( 'Caption', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'OUR IMPACT VISION', 'digitalbridge' ),
		) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Building a Generation That Can <span class="db-accent">Create, Not Just Consume.</span>', 'digitalbridge' ),
		) );

		$this->add_control( 'footer_text', array(
			'label' => __( 'Footer Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'We are committed to expanding access to digital and vocational education, equipping learners with employable skills, supporting schools in curriculum transformation, and driving innovation and entrepreneurship among young people.', 'digitalbridge' ),
		) );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'text', array(
			'label' => __( 'Vision Item', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
		) );

		$this->add_control( 'vision_items', array(
			'label' => __( 'Vision Items', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $repeater->get_controls(),
			'default' => array(
				array( 'text' => __( 'Expanding access to digital and vocational education', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Equipping learners with employable skills', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Supporting schools in curriculum transformation', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Driving innovation and entrepreneurship among young people', 'digitalbridge-core' ) ),
			),
			'title_field' => '{{{ text }}}',
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		$vision_array = array();
		if ( ! empty( $settings['vision_items'] ) ) {
			foreach ( $settings['vision_items'] as $item ) {
				$vision_array[] = $item['text'];
			}
		}

		$args = array(
			'caption'      => $settings['caption'],
			'heading'      => $settings['heading'],
			'footer_text'  => $settings['footer_text'],
			'vision_items' => $vision_array,
		);
		get_template_part( 'template-parts/sections/stats', null, $args );
	}
}
