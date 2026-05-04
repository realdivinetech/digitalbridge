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
		$this->add_control( 'sub_description', array(
			'label' => __( 'Sub Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Through DigitalBridgeEdu, we deliver integrated learning solutions that combine publishing, technology, and training to support schools across Nigeria.', 'digitalbridge' ),
		) );
		$this->add_control( 'parent_logo', array(
			'label' => __( 'Parent Logo', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1599305090598-fe179d501227?auto=format&fit=crop&q=80&w=200' ),
		) );
		$this->add_control( 'parent_name', array(
			'label' => __( 'Parent Name', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Ibadan Digital Academy', 'digitalbridge' ),
		) );
		$this->add_control( 'parent_desc', array(
			'label' => __( 'Parent Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'A forward-thinking education technology organization focused on digital literacy, skills training, and educational innovation.', 'digitalbridge' ),
		) );
		$this->add_control( 'about_image', array(
			'label' => __( 'About Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80&w=800' ),
		) );
		$this->add_control( 'badge_num', array(
			'label' => __( 'Badge Number', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => '10+',
		) );
		$this->add_control( 'badge_text', array(
			'label' => __( 'Badge Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Years of Innovation', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading'         => $settings['heading'],
			'description'     => $settings['description'],
			'sub_description' => $settings['sub_description'],
			'parent_logo'     => isset($settings['parent_logo']['url']) ? $settings['parent_logo']['url'] : '',
			'parent_name'     => $settings['parent_name'],
			'parent_desc'     => $settings['parent_desc'],
			'about_image'     => isset($settings['about_image']['url']) ? $settings['about_image']['url'] : '',
			'badge_num'       => $settings['badge_num'],
			'badge_text'      => $settings['badge_text'],
		);
		get_template_part( 'template-parts/sections/about', null, $args );
	}
}
