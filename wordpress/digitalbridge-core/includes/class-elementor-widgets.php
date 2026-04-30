<?php
/**
 * Elementor Widget Bridge for DigitalBridge
 * Registers theme sections as native Elementor widgets.
 *
 * @package DigitalBridge Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
	return;
}

class DBCORE_Elementor_Widgets {

	private static $instance = null;

	public static function get_instance() {
		if ( ! self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_categories' ) );
	}

	public function register_categories( $elements_manager ) {
		$elements_manager->add_category(
			'digitalbridge',
			array(
				'title' => __( 'DigitalBridge Sections', 'digitalbridge-core' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	public function register_widgets( $widgets_manager ) {
		$widgets_manager->register( new DBCORE_Widget_Hero() );
		$widgets_manager->register( new DBCORE_Widget_Ecosystem() );
		$widgets_manager->register( new DBCORE_Widget_Services() );
		$widgets_manager->register( new DBCORE_Widget_About() );
		$widgets_manager->register( new DBCORE_Widget_Testimonials() );
		$widgets_manager->register( new DBCORE_Widget_Stats() );
		$widgets_manager->register( new DBCORE_Widget_Process() );
		$widgets_manager->register( new DBCORE_Widget_Case_Studies() );
	}
}

abstract class DBCORE_Widget_Base extends \Elementor\Widget_Base {

	public function get_categories() {
		return array( 'digitalbridge' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => __( 'Settings', 'digitalbridge-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'notice',
			array(
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'raw'  => __( 'This widget renders the premium theme section. Content is managed via Customizer or Manifest.', 'digitalbridge-core' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		get_template_part( 'template-parts/sections/' . $this->get_template_slug() );
	}

	abstract protected function get_template_slug();
}

class DBCORE_Widget_Hero extends DBCORE_Widget_Base {
	public function get_name() { return 'db-hero'; }
	public function get_title() { return __( 'Hero Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'hero'; }
}

class DBCORE_Widget_Ecosystem extends DBCORE_Widget_Base {
	public function get_name() { return 'db-ecosystem'; }
	public function get_title() { return __( 'Ecosystem Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'ecosystem'; }
}

class DBCORE_Widget_Services extends DBCORE_Widget_Base {
	public function get_name() { return 'db-services'; }
	public function get_title() { return __( 'Services Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'services'; }
}

class DBCORE_Widget_About extends DBCORE_Widget_Base {
	public function get_name() { return 'db-about'; }
	public function get_title() { return __( 'About Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'about'; }
}

class DBCORE_Widget_Testimonials extends DBCORE_Widget_Base {
	public function get_name() { return 'db-testimonials'; }
	public function get_title() { return __( 'Testimonials Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'testimonials'; }
}

class DBCORE_Widget_Stats extends DBCORE_Widget_Base {
	public function get_name() { return 'db-stats'; }
	public function get_title() { return __( 'Stats Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'stats'; }
}

class DBCORE_Widget_Process extends DBCORE_Widget_Base {
	public function get_name() { return 'db-process'; }
	public function get_title() { return __( 'Process Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'process'; }
}

class DBCORE_Widget_Case_Studies extends DBCORE_Widget_Base {
	public function get_name() { return 'db-case-studies'; }
	public function get_title() { return __( 'Case Studies Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	protected function get_template_slug() { return 'case-studies'; }
}
