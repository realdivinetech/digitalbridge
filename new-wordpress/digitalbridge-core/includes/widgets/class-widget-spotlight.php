<?php
/**
 * Elementor Widget: Spotlight
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Spotlight extends \Elementor\Widget_Base {
	public function get_name() { return 'db-spotlight'; }
	public function get_title() { return __( 'Spotlight Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-device-desktop'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Innovation Spotlight', 'digitalbridge' ),
		) );
		$this->add_control( 'title', array(
			'label' => __( 'Title', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Where Content Meets <span class="db-accent">Next-Gen Tech.</span>',
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'We don\'t just print books; we build immersive learning ecosystems. From Augmented Reality integration to adaptive digital assessments, our studio brings curriculum to life.', 'digitalbridge' ),
		) );
		$this->add_control( 'image', array(
			'label' => __( 'Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?auto=format&fit=crop&q=80&w=800' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label' => $settings['label'],
			'title' => $settings['title'],
			'description' => $settings['description'],
			'image' => isset($settings['image']['url']) ? $settings['image']['url'] : '',
		);
		get_template_part( 'template-parts/sections/spotlight', null, $args );
	}
}
