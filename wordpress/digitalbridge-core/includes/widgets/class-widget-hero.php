<?php
/**
 * Elementor Widget: Hero
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Hero extends \Elementor\Widget_Base {
	public function get_name() { return 'db-hero'; }
	public function get_title() { return __( 'Hero Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'badge_text', array(
			'label' => __( 'Badge Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Master Digital Literacies', 'digitalbridge' ),
		) );
		$this->add_control( 'heading_1', array(
			'label' => __( 'Heading 1', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Empowering', 'digitalbridge' ),
		) );
		$this->add_control( 'highlight', array(
			'label' => __( 'Highlight', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Creativity.', 'digitalbridge' ),
		) );
		$this->add_control( 'heading_2', array(
			'label' => __( 'Heading 2', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Bridging Dreams.', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Transforming individual potential through modern digital skills, innovative publishing, and the power of collaborative knowledge sharing.', 'digitalbridge' ),
		) );
		$this->add_control( 'cta_primary', array(
			'label' => __( 'Cta Primary', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Start Your Journey', 'digitalbridge' ),
		) );
		$this->add_control( 'cta_primary_link', array(
			'label' => __( 'Cta Primary Link', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::URL,
			'default' => array( 'url' => home_url( '/services' ) ),
		) );
		$this->add_control( 'cta_secondary', array(
			'label' => __( 'Cta Secondary', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Our Mission', 'digitalbridge' ),
		) );
		$this->add_control( 'cta_secondary_link', array(
			'label' => __( 'Cta Secondary Link', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::URL,
			'default' => array( 'url' => home_url( '/about' ) ),
		) );
		$this->add_control( 'hero_image', array(
			'label' => __( 'Hero Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80&w=1200' ),
		) );
		$this->add_control( 'hud_text', array(
			'label' => __( 'Hud Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Bridging traditional education with digital transformation paradigms.', 'digitalbridge' ),
		) );
		$this->add_control( 'creators_count', array(
			'label' => __( 'Creators Count', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Nigeria\'s Schools', 'digitalbridge' ),
		) );
		$this->add_control( 'creators_label', array(
			'label' => __( 'Creators Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Skill-Building Environments', 'digitalbridge' ),
		) );
		$this->add_control( 'orbital_value', array(
			'label' => __( 'Orbital Value', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => 'BEYOND',
		) );
		$this->add_control( 'orbital_label', array(
			'label' => __( 'Orbital Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'BOOKS → SKILLS', 'digitalbridge' ),
		) );
		$this->add_control( 'side_indicators_raw', array(
			'label' => __( 'Side Indicators (one per line)', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => "VISION\nLEARN\nHUB\nGROW",
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'badge_text' => $settings['badge_text'],
			'heading_1' => $settings['heading_1'],
			'highlight' => $settings['highlight'],
			'heading_2' => $settings['heading_2'],
			'description' => $settings['description'],
			'cta_primary' => $settings['cta_primary'],
			'cta_primary_link' => isset($settings['cta_primary_link']['url']) ? $settings['cta_primary_link']['url'] : '',
			'cta_secondary' => $settings['cta_secondary'],
			'cta_secondary_link' => isset($settings['cta_secondary_link']['url']) ? $settings['cta_secondary_link']['url'] : '',
			'hero_image' => isset($settings['hero_image']['url']) ? $settings['hero_image']['url'] : '',
			'hud_text' => $settings['hud_text'],
			'creators_count' => $settings['creators_count'],
			'creators_label' => $settings['creators_label'],
			'orbital_value' => $settings['orbital_value'],
			'orbital_label' => $settings['orbital_label'],
			'side_indicators_raw' => $settings['side_indicators_raw'],
			'sub_description' => $settings['hud_text'], // Alias for hud_text
		);
		get_template_part( 'template-parts/sections/hero', null, $args );
	}
}
