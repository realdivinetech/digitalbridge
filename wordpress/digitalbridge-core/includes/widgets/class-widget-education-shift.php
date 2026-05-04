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

		$this->add_control( 'stat_1_value', array(
			'label'   => __( 'Stat 1 Value', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '87%',
		) );

		$this->add_control( 'stat_1_label', array(
			'label'   => __( 'Stat 1 Label', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'of students prefer digital learning materials', 'digitalbridge-core' ),
		) );

		$this->add_control( 'stat_2_value', array(
			'label'   => __( 'Stat 2 Value', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '3x',
		) );

		$this->add_control( 'stat_2_label', array(
			'label'   => __( 'Stat 2 Label', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'faster knowledge retention with interactive content', 'digitalbridge-core' ),
		) );

		$this->add_control( 'stat_3_value', array(
			'label'   => __( 'Stat 3 Value', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '60%',
		) );

		$this->add_control( 'stat_3_label', array(
			'label'   => __( 'Stat 3 Label', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'of African schools lack modern digital resources', 'digitalbridge-core' ),
		) );

		$this->add_control( 'closing', array(
			'label'   => __( 'Closing Statement', 'digitalbridge-core' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'DigitalBridge exists to close this gap.', 'digitalbridge-core' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		get_template_part( 'template-parts/sections/education-shift', null, array(
			'caption'    => $s['caption'],
			'heading'    => $s['heading'],
			'description' => $s['description'],
			'stat_1_value' => $s['stat_1_value'],
			'stat_1_label' => $s['stat_1_label'],
			'stat_2_value' => $s['stat_2_value'],
			'stat_2_label' => $s['stat_2_label'],
			'stat_3_value' => $s['stat_3_value'],
			'stat_3_label' => $s['stat_3_label'],
			'closing'     => $s['closing'],
		) );
	}
}
