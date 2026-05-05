<?php
/**
 * Elementor Widget: Partnership
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Partnership extends \Elementor\Widget_Base {
	public function get_name() { return 'db-partnership'; }
	public function get_title() { return __( 'Partnership Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-nerd-chapeau'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Connected for <br />Empowerment', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Digital Bridge doesn\'t work in isolation. We are a specialized hub within the Afrinoverse ecosystem, focused on bridging the skills gap through tech-driven education.', 'digitalbridge' ),
		) );
		$this->add_control( 'cta_text', array(
			'label' => __( 'Cta Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Join the Network', 'digitalbridge' ),
		) );
		$this->add_control( 'partners_raw', array(
			'label' => __( 'Partners (one per line)', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => "EduBoard\nLogisticsSync\nAfrinoPay\nEduTech Africa",
		) );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'text', array(
			'label' => __( 'Item Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
		) );

		$this->add_control( 'partnership_items', array(
			'label' => __( 'Partnership Items', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $repeater->get_controls(),
			'default' => array(
				array( 'text' => __( 'Implement digital and trade subjects effectively', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Access curriculum-aligned learning resources', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Equip teachers with modern teaching tools', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Prepare students for real-world opportunities', 'digitalbridge-core' ) ),
			),
			'title_field' => '{{{ text }}}',
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		$items_array = array();
		if ( ! empty( $settings['partnership_items'] ) ) {
			foreach ( $settings['partnership_items'] as $item ) {
				$items_array[] = $item;
			}
		}

		$args = array(
			'heading'      => $settings['heading'],
			'desc'         => $settings['description'],
			'cta_text'     => $settings['cta_text'],
			'partners_raw' => $settings['partners_raw'],
			'partnership_items' => $items_array,
		);
		get_template_part( 'template-parts/sections/partnership', null, $args );
	}
}
