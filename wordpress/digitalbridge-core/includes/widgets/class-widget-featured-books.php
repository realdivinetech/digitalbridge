<?php
/**
 * Elementor Widget: Featured_Books
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Featured_Books extends \Elementor\Widget_Base {
	public function get_name() { return 'db-featured-books'; }
	public function get_title() { return __( 'Featured Books Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-library-save'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Media Catalog', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Featured <span class="db-accent">Publications.</span>', 'digitalbridge' ),
		) );
		$this->add_control( 'browse_text', array(
			'label' => __( 'Browse Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Browse All Media', 'digitalbridge' ),
		) );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'image', array(
			'label' => __( 'Product Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
		) );
		$repeater->add_control( 'icon', array(
			'label' => __( 'Icon (SVG/HTML)', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
		) );
		$repeater->add_control( 'title', array(
			'label' => __( 'Title', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
		) );
		$repeater->add_control( 'desc', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
		) );
		$repeater->add_control( 'list_text', array(
			'label' => __( 'List Items (one per line)', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
		) );

		$this->add_control( 'products', array(
			'label' => __( 'Products', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $repeater->get_controls(),
			'default' => array(
				array( 'title' => __( 'Curriculum-Aligned Publications', 'digitalbridge-core' ) ),
				array( 'title' => __( 'E-Learning Platform', 'digitalbridge-core' ) ),
				array( 'title' => __( 'Training & Capacity Building', 'digitalbridge-core' ) ),
			),
			'title_field' => '{{{ title }}}',
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		$products_array = array();
		if ( ! empty( $settings['products'] ) && is_array( $settings['products'] ) ) {
			foreach ( $settings['products'] as $p ) {
				$list = !empty($p['list_text']) ? array_filter( array_map( 'trim', explode( "\n", $p['list_text'] ) ) ) : array();
				$products_array[] = array(
					'image' => ! empty( $p['image']['url'] ) ? $p['image']['url'] : '',
					'icon'  => $p['icon'],
					'title' => $p['title'],
					'desc'  => $p['desc'],
					'list'  => $list,
				);
			}
		}

		$args = array(
			'section_caption' => $settings['label'],
			'section_heading' => $settings['heading'],
			'browse_text'     => $settings['browse_text'],
			'products'        => $products_array,
		);
		get_template_part( 'template-parts/sections/featured-books', null, $args );
	}
}
