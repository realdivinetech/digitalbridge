<?php
/**
 * Elementor Widget: Services
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Services extends \Elementor\Widget_Base {
	public function get_name() { return 'db-services'; }
	public function get_title() { return __( 'Services Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_caption', array(
			'label' => __( 'Section Caption', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Strategic Core', 'digitalbridge' ),
		) );
		$this->add_control( 'section_heading', array(
			'label' => __( 'Section Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Empowering Minds <span style="color:var(--color-primary);font-style:italic;">Through Systemic Innovation.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'section_tagline', array(
			'label' => __( 'Section Tagline', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'DigitalBridge infrastructure enables high-fidelity educational media distribution at scale.', 'digitalbridge' ),
		) );

		$this->add_control( 'image', array(
			'label' => __( 'Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=800' ),
		) );

		$this->add_control( 'quote_text', array(
			'label' => __( 'Quote Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( '"We don’t just publish books; we bridge the gap between static content and dynamic learning futures."', 'digitalbridge-core' ),
		) );

		$this->add_control( 'quote_author', array(
			'label' => __( 'Quote Author', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Digital Bridge Team', 'digitalbridge-core' ),
		) );

		$this->add_control( 'quote_role', array(
			'label' => __( 'Quote Role', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Innovation Hub', 'digitalbridge-core' ),
		) );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'text', array(
			'label' => __( 'Feature Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
		) );

		$this->add_control( 'features', array(
			'label' => __( 'Features', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $repeater->get_controls(),
			'default' => array(
				array( 'text' => __( 'Educational publishing excellence', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Print and digital solutions', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Innovation-driven learning resources', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Institutional partnerships', 'digitalbridge-core' ) ),
			),
			'title_field' => '{{{ text }}}',
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		$features_array = array();
		if ( ! empty( $settings['features'] ) ) {
			foreach ( $settings['features'] as $item ) {
				$features_array[] = $item['text'];
			}
		}

		$args = array(
			'section_caption' => $settings['section_caption'],
			'section_heading' => $settings['section_heading'],
			'section_tagline' => $settings['section_tagline'],
			'image_url'       => ! empty( $settings['image']['url'] ) ? $settings['image']['url'] : '',
			'quote_text'      => $settings['quote_text'],
			'quote_author'    => $settings['quote_author'],
			'quote_role'      => $settings['quote_role'],
			'features'        => $features_array,
		);
		get_template_part( 'template-parts/sections/services', null, $args );
	}
}
