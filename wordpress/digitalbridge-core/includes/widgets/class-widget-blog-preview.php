<?php
/**
 * Elementor Widget: Blog_Preview
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Blog_Preview extends \Elementor\Widget_Base {
	public function get_name() { return 'db-blog-preview'; }
	public function get_title() { return __( 'Blog Preview Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-posts-grid'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array(
			'label' => __( 'Title', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Latest Insights', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Exploring the intersection of technology, education, and publishing excellence.', 'digitalbridge' ),
		) );
		$this->add_control( 'count', array(
			'label' => __( 'Post Count', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::NUMBER,
			'default' => 3,
		) );
		$this->add_control( 'view_all_text', array(
			'label' => __( 'View All Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'View All Articles', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'count'         => $settings['count'],
			'section_title' => $settings['title'],
			'section_desc'  => $settings['description'],
			'view_all_text' => $settings['view_all_text'],
		);
		get_template_part( 'template-parts/sections/blog-preview', null, $args );
	}
}
