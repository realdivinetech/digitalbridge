<?php
/**
 * Elementor Widget: About
 *
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_About extends \Elementor\Widget_Base {
	public function get_name() { return 'db-about'; }
	public function get_title() { return __( 'About Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Empowering the <br />Next Generation of <br /><span style="color:var(--color-primary);font-style:italic;">Learners.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Digital Bridge is a specialized innovation hub within the Afrinoverse Ecosystem. We are focused on delivering impactful educational media, master digital literacies, and scalable knowledge-sharing solutions for the modern age.', 'digitalbridge' ),
		) );
		$this->add_control( 'image', array(
			'label' => __( 'Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=1000' ),
		) );
		$this->add_control( 'quote_text', array(
			'label' => __( 'Quote Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'We don\'t just publish books; we bridge the gap between static content and dynamic learning futures.', 'digitalbridge' ),
		) );
		$this->add_control( 'quote_author', array(
			'label' => __( 'Quote Author', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Digital Bridge Team', 'digitalbridge' ),
		) );
		$this->add_control( 'quote_role', array(
			'label' => __( 'Quote Role', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Innovation Hub', 'digitalbridge' ),
		) );
		$this->add_control( 'btn_text', array(
			'label' => __( 'Btn Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Learn More About Us', 'digitalbridge' ),
		) );
		$this->add_control( 'highlights_raw', array(
			'label' => __( 'Highlights Raw', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => "Educational publishing excellence\nPrint and digital solutions\nInnovation-driven learning resources\nInstitutional partnerships",
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading' => $settings['heading'],
			'description' => $settings['description'],
			'image' => isset($settings['image']['url']) ? $settings['image']['url'] : '',
			'quote_text' => $settings['quote_text'],
			'quote_author' => $settings['quote_author'],
			'quote_role' => $settings['quote_role'],
			'btn_text' => $settings['btn_text'],
			'highlights_raw' => $settings['highlights_raw'],
		);
		get_template_part( 'template-parts/sections/about', null, $args );
	}
}
