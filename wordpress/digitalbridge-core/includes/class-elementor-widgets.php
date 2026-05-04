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
			'default' => array( 'url' => home_url( '/services' ) ),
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
			'type' => \Elementor\Controls_Manager::TEXTAREA,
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

class DBCORE_Widget_Blog_Preview extends \Elementor\Widget_Base {
	public function get_name() { return 'db-blog-preview'; }
	public function get_title() { return __( 'Blog Preview Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-posts-grid'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array(
			'label' => __( 'Title', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Latest Insights', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Exploring the intersection of technology, education, and publishing excellence.', 'digitalbridge' ),
		) );
		$this->add_control( 'count', array(
			'label' => __( 'Post Count', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::NUMBER,
			'default' => 3,
		) );
		$this->add_control( 'view_all_text', array(
			'label' => __( 'View All Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'View All Articles', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'count'         => $settings['count'],
			'section_title' => $settings['title'],
			'section_desc'  => $settings['description'],
			'view_all_text' => $settings['view_all_text'],
		);
		get_template_part( 'template-parts/sections/blog-preview', null, $args );
	}
}

class DBCORE_Widget_Contact extends \Elementor\Widget_Base {
	public function get_name() { return 'db-contact'; }
	public function get_title() { return __( 'Contact Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-mail'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( "Let's Build Better <br />Learning Together", 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Have a publishing project or want to collaborate on institutional solutions? Reach out to our team of experts.', 'digitalbridge' ),
		) );
		$this->add_control( 'email', array(
			'label' => __( 'Email', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => 'hello@digitalbridge.pub',
		) );
		$this->add_control( 'phone', array(
			'label' => __( 'Phone', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => '+234 800 DIGITAL',
		) );
		$this->add_control( 'address', array(
			'label' => __( 'Address', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Innovation District, Lagos, Nigeria', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading' => $settings['heading'],
			'desc'    => $settings['description'],
			'email'   => $settings['email'],
			'phone'   => $settings['phone'],
			'address' => $settings['address'],
		);
		get_template_part( 'template-parts/sections/contact', null, $args );
	}
}

class DBCORE_Widget_Featured_Books extends \Elementor\Widget_Base {
	public function get_name() { return 'db-featured-books'; }
	public function get_title() { return __( 'Featured Books Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-library-save'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Section Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Media Catalog', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Featured <span class="db-accent">Publications.</span>', 'digitalbridge' ),
		) );
		$this->add_control( 'browse_text', array(
			'label' => __( 'Browse Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Browse All Media', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label'   => $settings['label'],
			'section_heading' => $settings['heading'],
			'browse_text'     => $settings['browse_text'],
		);
		get_template_part( 'template-parts/sections/featured-books', null, $args );
	}
}

class DBCORE_Widget_Impact extends \Elementor\Widget_Base {
	public function get_name() { return 'db-impact'; }
	public function get_title() { return __( 'Impact Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-counter'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'stat_1_val', array( 'label' => __( 'Stat 1 Value', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '500' ) );
		$this->add_control( 'stat_1_label', array( 'label' => __( 'Stat 1 Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Institutions Partnered', 'digitalbridge' ) ) );
		$this->add_control( 'stat_2_val', array( 'label' => __( 'Stat 2 Value', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '1.2' ) );
		$this->add_control( 'stat_2_label', array( 'label' => __( 'Stat 2 Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Million Learners Reached', 'digitalbridge' ) ) );
		$this->add_control( 'stat_3_val', array( 'label' => __( 'Stat 3 Value', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '24' ) );
		$this->add_control( 'stat_3_label', array( 'label' => __( 'Stat 3 Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Regional Hubs Globally', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		// The original template uses hardcoded data-target, but we can pass these as args if we modify template or just use them here.
		// For now, we'll assume the template is updated or we just use default if no args passed.
		get_template_part( 'template-parts/sections/impact' );
	}
}

class DBCORE_Widget_Newsletter extends \Elementor\Widget_Base {
	public function get_name() { return 'db-newsletter'; }
	public function get_title() { return __( 'Newsletter Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-email-field'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Stay at the Forefront of Education', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Weekly insights delivered directly to your inbox. No fluff, just results of our ongoing research.', 'digitalbridge' ),
		) );
		$this->add_control( 'subtext', array(
			'label' => __( 'Subtext', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Join 12,000+ educational leaders worldwide.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading' => $settings['heading'],
			'desc'    => $settings['description'],
			'subtext' => $settings['subtext'],
		);
		get_template_part( 'template-parts/sections/newsletter', null, $args );
	}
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

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'heading'      => $settings['heading'],
			'desc'         => $settings['description'],
			'cta_text'     => $settings['cta_text'],
			'partners_raw' => $settings['partners_raw'],
		);
		get_template_part( 'template-parts/sections/partnership', null, $args );
	}
}

class DBCORE_Widget_Resources_CTA extends \Elementor\Widget_Base {
	public function get_name() { return 'db-resources-cta'; }
	public function get_title() { return __( 'Resources CTA', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Knowledge Share', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Access our institutional <br />resource library.', 'digitalbridge' ),
		) );
		$this->add_control( 'btn_text', array(
			'label' => __( 'Btn Text', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Browse All Resources', 'digitalbridge' ),
		) );
		$this->add_control( 'btn_link', array(
			'label' => __( 'Btn Link', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::URL,
			'default' => array( 'url' => home_url( '/resources' ) ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label'    => $settings['label'],
			'heading'  => $settings['heading'],
			'btn_text' => $settings['btn_text'],
			'btn_link' => isset($settings['btn_link']['url']) ? $settings['btn_link']['url'] : '',
		);
		get_template_part( 'template-parts/sections/resources-cta', null, $args );
	}
}

class DBCORE_Widget_Spotlight extends \Elementor\Widget_Base {
	public function get_name() { return 'db-spotlight'; }
	public function get_title() { return __( 'Spotlight Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-device-desktop'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'Innovation Spotlight', 'digitalbridge' ),
		) );
		$this->add_control( 'title', array(
			'label' => __( 'Title', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Where Content Meets <span class="db-accent">Next-Gen Tech.</span>',
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'We don\'t just print books; we build immersive learning ecosystems. From Augmented Reality integration to adaptive digital assessments, our studio brings curriculum to life.', 'digitalbridge' ),
		) );
		$this->add_control( 'image', array(
			'label' => __( 'Image', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?auto=format&fit=crop&q=80&w=800' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		// Add logic to pass args if needed, or update template
		get_template_part( 'template-parts/sections/spotlight' );
	}
}

class DBCORE_Widget_Why_Choose_Us extends \Elementor\Widget_Base {
	public function get_name() { return 'db-why-choose-us'; }
	public function get_title() { return __( 'Why Choose Us Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-help-o'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array(
			'label' => __( 'Label', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'default' => __( 'System Integrity', 'digitalbridge' ),
		) );
		$this->add_control( 'heading', array(
			'label' => __( 'Heading', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Why Partner <span class="db-accent">With Us?</span>', 'digitalbridge' ),
		) );
		$this->add_control( 'description', array(
			'label' => __( 'Description', 'digitalbridge-core' ),
			'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => __( 'Afrinoverse combines deep pedagogical domain expertise with high-fidelity infrastructure to deliver resources built for 2026 and beyond.', 'digitalbridge' ),
		) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'section_label'   => $settings['label'],
			'section_heading' => $settings['heading'],
			'section_desc'    => $settings['description'],
		);
		get_template_part( 'template-parts/sections/why-choose-us', null, $args );
	}
}

class DBCORE_Widget_FAQ extends \Elementor\Widget_Base {
	public function get_name() { return 'db-faq'; }
	public function get_title() { return __( 'FAQ Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-accordion'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array( 'label' => __( 'Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Inquiries', 'digitalbridge' ) ) );
		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Frequently Asked <span class="db-accent">Questions.</span>', 'digitalbridge' ) ) );
		$this->add_control( 'subtitle', array( 'label' => __( 'Subtitle', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Quick answers to common inquiries about our services, technology, and collaboration models.', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label'    => $settings['label'],
			'title'    => $settings['title'],
			'subtitle' => $settings['subtitle'],
		);
		get_template_part( 'template-parts/sections/faq', null, $args );
	}
}

class DBCORE_Widget_Offices extends \Elementor\Widget_Base {
	public function get_name() { return 'db-offices'; }
	public function get_title() { return __( 'Offices Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-google-maps'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'label', array( 'label' => __( 'Label', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Global Reach', 'digitalbridge' ) ) );
		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Regional <span class="db-accent">Hubs.</span>', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'label' => $settings['label'],
			'title' => $settings['title'],
		);
		get_template_part( 'template-parts/sections/offices', null, $args );
	}
}

class DBCORE_Widget_Philosophy extends \Elementor\Widget_Base {
	public function get_name() { return 'db-philosophy'; }
	public function get_title() { return __( 'Philosophy Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-info-circle'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Our Core Philosophy', 'digitalbridge' ) ) );
		$this->add_control( 'description', array( 'label' => __( 'Description', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'We believe that education is the fundamental bridge to the future. In an era of rapid digital transformation, the way we consume, process, and share knowledge must evolve.', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'title'       => $settings['title'],
			'description' => $settings['description'],
		);
		get_template_part( 'template-parts/sections/philosophy', null, $args );
	}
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

class DBCORE_Widget_Leadership extends \Elementor\Widget_Base {
	public function get_name() { return 'db-leadership'; }
	public function get_title() { return __( 'Leadership Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-person'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Our Stewardship', 'digitalbridge' ) ) );
		$this->add_control( 'subtitle', array( 'label' => __( 'Subtitle', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Guided by experts in pedagogy, digital transformation, and logistics.', 'digitalbridge' ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'title'    => $settings['title'],
			'subtitle' => $settings['subtitle'],
		);
		get_template_part( 'template-parts/sections/leadership', null, $args );
	}
}

class DBCORE_Widget_CTA extends \Elementor\Widget_Base {
	public function get_name() { return 'db-cta'; }
	public function get_title() { return __( 'Main CTA Section', 'digitalbridge-core' ); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array( 'digitalbridge' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Content', 'digitalbridge-core' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'title', array( 'label' => __( 'Title', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Ready to shape the future?', 'digitalbridge' ) ) );
		$this->add_control( 'description', array( 'label' => __( 'Description', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'We are always looking for visionary partners, authors, and institutions to join our ecosystem.', 'digitalbridge' ) ) );
		$this->add_control( 'btn_1_text', array( 'label' => __( 'Button 1 Text', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Work With Us', 'digitalbridge' ) ) );
		$this->add_control( 'btn_1_link', array( 'label' => __( 'Button 1 Link', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => home_url( '/contact' ) ) ) );
		$this->add_control( 'btn_2_text', array( 'label' => __( 'Button 2 Text', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Explore Solutions', 'digitalbridge' ) ) );
		$this->add_control( 'btn_2_link', array( 'label' => __( 'Button 2 Link', 'digitalbridge-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => home_url( '/services' ) ) ) );

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'title'       => $settings['title'],
			'description' => $settings['description'],
			'btn_1_text'  => $settings['btn_1_text'],
			'btn_1_link'  => isset($settings['btn_1_link']['url']) ? $settings['btn_1_link']['url'] : '',
			'btn_2_text'  => $settings['btn_2_text'],
			'btn_2_link'  => isset($settings['btn_2_link']['url']) ? $settings['btn_2_link']['url'] : '',
		);
		get_template_part( 'template-parts/sections/cta', null, $args );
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
		// Use the new hook (Elementor 3.5+)
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		// Legacy hook support
		add_action( 'elementor/widgets/widgets_registered', array( $this, 'register_widgets' ) );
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
		$widgets = array(
			'DBCORE_Widget_About',
			'DBCORE_Widget_Case_Studies',
			'DBCORE_Widget_Ecosystem',
			'DBCORE_Widget_Hero',
			'DBCORE_Widget_Process',
			'DBCORE_Widget_Services',
			'DBCORE_Widget_Stats',
			'DBCORE_Widget_Testimonials',
			'DBCORE_Widget_Blog_Preview',
			'DBCORE_Widget_Contact',
			'DBCORE_Widget_Featured_Books',
			'DBCORE_Widget_Impact',
			'DBCORE_Widget_Newsletter',
			'DBCORE_Widget_Partnership',
			'DBCORE_Widget_Resources_CTA',
			'DBCORE_Widget_Spotlight',
			'DBCORE_Widget_Why_Choose_Us',
			'DBCORE_Widget_FAQ',
			'DBCORE_Widget_Offices',
			'DBCORE_Widget_Philosophy',
			'DBCORE_Widget_Roadmap',
			'DBCORE_Widget_Leadership',
			'DBCORE_Widget_CTA',
		);

		foreach ( $widgets as $widget_class ) {
			if ( class_exists( $widget_class ) ) {
				if ( method_exists( $widgets_manager, 'register' ) ) {
					$widgets_manager->register( new $widget_class() );
				} else {
					$widgets_manager->register_widget_type( new $widget_class() );
				}
			}
		}
	}
}
