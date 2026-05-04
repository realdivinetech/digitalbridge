<?php
/**
 * Elementor Widget: Education_Shift
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBCORE_Widget_Education_Shift extends \Elementor\Widget_Base {
	public function get_name()  { return 'db_education_shift'; }
	public function get_title() { return __( 'DB Education Shift', 'digitalbridge-core' ); }
	public function get_icon()  { return 'eicon-lightbox'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array(
			'label' => __( 'Content', 'digitalbridge-core' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		) );

		$this->add_control( 'caption', array(
			'label'   => __( 'Caption', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'The Challenge', 'digitalbridge-core' ),
		) );

		$this->add_control( 'heading', array(
			'label'   => __( 'Heading', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Education Is Changing. Are You?', 'digitalbridge-core' ),
		) );

		$this->add_control( 'description', array(
			'label'   => __( 'Description', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'The traditional education model was built for a different era.', 'digitalbridge-core' ),
		) );

		$this->add_control( 'image', array(
			'label' => __( 'Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=800' ),
		) );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'text', array(
			'label' => __( 'Item Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
		) );
		$repeater->add_control( 'icon', array(
			'label' => __( 'Icon (SVG/HTML)', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
		) );

		$this->add_control( 'curriculum_data', array(
			'label' => __( 'Curriculum Items', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $repeater->get_controls(),
			'default' => array(
				array( 'text' => __( 'Digital Technologies as a core subject', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Trade & vocational skills as mainstream learning', 'digitalbridge-core' ) ),
				array( 'text' => __( 'Greater focus on employability and entrepreneurship', 'digitalbridge-core' ) ),
			),
			'title_field' => '{{{ text }}}',
		) );

		$this->add_control( 'challenges_raw', array(
			'label' => __( 'Challenges (one per line)', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => "Limited practical teaching resources\nLack of structured digital and trade content\nInsufficient teacher capacity for skill-based learning",
		) );

		$this->add_control( 'closing', array(
			'label'   => __( 'Closing Statement', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'This is where DigitalBridge comes in.<br>We don’t just provide books. We enable schools to deliver the skills layer of the curriculum effectively.', 'digitalbridge-core' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		get_template_part( 'template-parts/sections/education-shift', null, array(
			'caption'        => $s['caption'],
			'heading'        => $s['heading'],
			'description'    => $s['description'],
			'curriculum_data' => isset( $s['curriculum_data'] ) ? $s['curriculum_data'] : array(),
			'challenges_raw'  => $s['challenges_raw'],
			'closing'        => $s['closing'],
			'image_url'      => ! empty( $s['image']['url'] ) ? $s['image']['url'] : '',
		) );
	}
}
