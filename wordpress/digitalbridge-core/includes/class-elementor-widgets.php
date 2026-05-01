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

// Loaded via elementor/loaded hook — Elementor is guaranteed active.

// Main registration class moved to bottom to ensure all widget classes are parsed first.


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
			'type' => \Elementor\Controls_Manager::TEXT,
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

class DBCORE_Widget_Case_Studies extends \Elementor\Widget_Base {
	public function get_name() { return 'db-case-studies'; }
	public function get_title() { return __( 'Case Studies Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Case Studies', 'digitalbridge' ),
		) );
		$this->add_control( 'section_heading', array(
			'label' => __( 'Section Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Proven Results in <span style="color:var(--color-primary);font-style:italic;">Action.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'view_all', array(
			'label' => __( 'View All', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::URL,
			'default' => array( 'url' => __( 'View All Solutions', 'digitalbridge' ) ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label' => $settings['section_label'],
			'section_heading' => $settings['section_heading'],
			'view_all' => isset($settings['view_all']['url']) ? $settings['view_all']['url'] : '',
		);
		get_template_part( 'template-parts/sections/case-studies', null, $args );
	}
}

class DBCORE_Widget_Ecosystem extends \Elementor\Widget_Base {
	public function get_name() { return 'db-ecosystem'; }
	public function get_title() { return __( 'Ecosystem Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Part of Afrinoverse', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'The Ecosystem of <span style="color:var(--color-primary);">Impact.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'desc', array(
			'label' => __( 'Desc', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'DigitalBridge operates as a cornerstone of the Afrinoverse Ecosystem. We leverage a parent network of digital logistics, infrastructure, and financial technology to ensure that educational resources are not just created, but delivered to those who need them most.', 'digitalbridge' ),
		) );
		$this->add_control( 'features_raw', array(
			'label' => __( 'Features Raw', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => "Unified Logistics\nDigital Reach\nFintech Integration\nCultural Integrity",
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label' => $settings['label'],
			'heading' => $settings['heading'],
			'desc' => $settings['desc'],
			'features_raw' => $settings['features_raw'],
		);
		get_template_part( 'template-parts/sections/ecosystem', null, $args );
	}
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
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=1200' ),
		) );
		$this->add_control( 'hud_text', array(
			'label' => __( 'Hud Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Bridging traditional education with digital transformation paradigms.', 'digitalbridge' ),
		) );
		$this->add_control( 'creators_count', array(
			'label' => __( 'Creators Count', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( '2.5k+ Creators', 'digitalbridge' ),
		) );
		$this->add_control( 'orbital_value', array(
			'label' => __( 'Orbital Value', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => '100%',
		) );
		$this->add_control( 'orbital_label', array(
			'label' => __( 'Orbital Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'EMPOWERMENT', 'digitalbridge' ),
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
			'orbital_value' => $settings['orbital_value'],
			'orbital_label' => $settings['orbital_label'],
		);
		get_template_part( 'template-parts/sections/hero', null, $args );
	}
}

class DBCORE_Widget_Process extends \Elementor\Widget_Base {
	public function get_name() { return 'db-process'; }
	public function get_title() { return __( 'Process Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Our Methodology', 'digitalbridge' ),
		) );
		$this->add_control( 'section_heading', array(
			'label' => __( 'Section Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Precision from <br /><span style="color:var(--color-primary);font-style:italic;">Research to Results.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'section_desc', array(
			'label' => __( 'Section Desc', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'A systematic multi-stage workflow designed for institutional scaling and pedagogical integrity.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label' => $settings['section_label'],
			'section_heading' => $settings['section_heading'],
			'section_desc' => $settings['section_desc'],
		);
		get_template_part( 'template-parts/sections/process', null, $args );
	}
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

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_caption' => $settings['section_caption'],
			'section_heading' => $settings['section_heading'],
			'section_tagline' => $settings['section_tagline'],
		);
		get_template_part( 'template-parts/sections/services', null, $args );
	}
}

class DBCORE_Widget_Stats extends \Elementor\Widget_Base {
	public function get_name() { return 'db-stats'; }
	public function get_title() { return __( 'Stats Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'footer_text', array(
			'label' => __( 'Footer Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Empowering individuals and institutions within the <span style="color:#fff;">Afrinoverse Ecosystem.</span>', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'footer_text' => $settings['footer_text'],
		);
		get_template_part( 'template-parts/sections/stats', null, $args );
	}
}

class DBCORE_Widget_Testimonials extends \Elementor\Widget_Base {
	public function get_name() { return 'db-testimonials'; }
	public function get_title() { return __( 'Testimonials Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-post-content'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'section_label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Institutional Trust', 'digitalbridge' ),
		) );
		$this->add_control( 'section_title', array(
			'label' => __( 'Section Title', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Voices of <span style="color:var(--color-primary);font-style:italic;">Innovation.</span>', 'digitalbridge-core' ),
			'dynamic' => array( 'active' => true ),
		) );
		$this->add_control( 'section_subtitle', array(
			'label' => __( 'Section Subtitle', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Trusted by leading secondary and tertiary institutions to architect the digital future of literacy.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label' => $settings['section_label'],
			'section_title' => $settings['section_title'],
			'section_subtitle' => $settings['section_subtitle'],
		);
		get_template_part( 'template-parts/sections/testimonials', null, $args );
	}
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
		// Bulletproof instantiation
		if ( class_exists( 'DBCORE_Widget_About' ) ) { $widgets_manager->register( new DBCORE_Widget_About() ); }
		if ( class_exists( 'DBCORE_Widget_Case_Studies' ) ) { $widgets_manager->register( new DBCORE_Widget_Case_Studies() ); }
		if ( class_exists( 'DBCORE_Widget_Ecosystem' ) ) { $widgets_manager->register( new DBCORE_Widget_Ecosystem() ); }
		if ( class_exists( 'DBCORE_Widget_Hero' ) ) { $widgets_manager->register( new DBCORE_Widget_Hero() ); }
		if ( class_exists( 'DBCORE_Widget_Process' ) ) { $widgets_manager->register( new DBCORE_Widget_Process() ); }
		if ( class_exists( 'DBCORE_Widget_Services' ) ) { $widgets_manager->register( new DBCORE_Widget_Services() ); }
		if ( class_exists( 'DBCORE_Widget_Stats' ) ) { $widgets_manager->register( new DBCORE_Widget_Stats() ); }
		if ( class_exists( 'DBCORE_Widget_Testimonials' ) ) { $widgets_manager->register( new DBCORE_Widget_Testimonials() ); }
	}
}
