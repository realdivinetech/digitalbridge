<?php
/**
 * Elementor Widget: Roadmap
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Roadmap extends \Elementor\Widget_Base {
	public function get_name() { return 'db-roadmap'; }
	public function get_title() { return __( 'Roadmap Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-integration'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array( 'label' => __( 'Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Strategic Outlook', 'digitalbridge' ) ) );
		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Vision 2030 <span class="db-accent">Roadmap.</span>', 'digitalbridge' ) ) );
		$this->add_control( 'subtitle', array( 'label' => __( 'Subtitle', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Our strategic plan to redefine educational access across the continent through high-fidelity digital transformation.', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label'    => $settings['label'],
			'title'    => $settings['title'],
			'subtitle' => $settings['subtitle'],
		);
		get_template_part( 'template-parts/sections/roadmap', null, $args );
	}
}
