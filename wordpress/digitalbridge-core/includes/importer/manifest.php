<?php
/**
 * DigitalBridge Import Manifest
 * Defines all pages, templates, and content for import.
 *
 * @package DigitalBridge Core
 */

class DBCORE_Manifest {
	
	/**
	 * Get the full manifest definition.
	 */
	public static function get() {
		return array(
			'version' => '1.0.0',
			'pages' => self::get_pages(),
			'posts' => self::get_posts(),
			'customizer' => self::get_customizer_settings(),
			'nav_menus' => self::get_nav_menus(),
			'cpts' => self::get_cpt_data(),
		);
	}

	/**
	 * Pages definition - matches React routing structure.
	 */
	private static function get_pages() {
		return array(
			array(
				'title'    => 'Home',
				'slug'     => 'home',
				'template' => 'front-page.php',
				'is_front_page' => true,
				'content'  => '[digitalbridge_hero][digitalbridge_education_shift][digitalbridge_services][digitalbridge_core_pillars][digitalbridge_how_learning][digitalbridge_books][digitalbridge_who_we_serve][digitalbridge_why_choose_us][digitalbridge_stats][digitalbridge_partnership][digitalbridge_about][digitalbridge_testimonials][digitalbridge_contact][digitalbridge_newsletter]',
				'meta'     => array(),
			),
			array(
				'title'    => 'About',
				'slug'     => 'about',
				'template' => 'page-about.php',
				'content'  => '[digitalbridge_page_header caption="Our Identity" title="Pioneering the Future of Literacy." subtitle="DigitalBridge Publishing Studio is the architectural engine for the next generation of global education."][digitalbridge_about][digitalbridge_stats]',
				'meta'     => array(),
			),
			array(
				'title'    => 'Services',
				'slug'     => 'services',
				'template' => 'page-services.php',
				'content'  => '[digitalbridge_page_header caption="Solutions" title="Precision-Built Solutions." subtitle="Infrastructure-grade services designed for educational publishers and institutions."][digitalbridge_services][digitalbridge_process][digitalbridge_case_studies]',
				'meta'     => array(),
			),
			array(
				'title'    => 'Resources',
				'slug'     => 'resources',
				'template' => 'page-resources.php',
				'content'  => '[digitalbridge_page_header caption="Knowledge Base" title="Resource Library." subtitle="Access curated resources, guides, and publications from the DigitalBridge ecosystem."][digitalbridge_books][digitalbridge_resources_cta]',
				'meta'     => array(),
			),
			array(
				'title'    => 'Insights',
				'slug'     => 'insights',
				'template' => 'page-insights.php',
				'content'  => '[digitalbridge_page_header caption="Editorial" title="Digital Insights." subtitle="Exploring the intersection of technology, education, and publishing excellence."][digitalbridge_blog_preview count="6"]',
				'meta'     => array(),
			),
			array(
				'title'    => 'Contact',
				'slug'     => 'contact',
				'template' => 'page-contact.php',
				'content'  => '[digitalbridge_page_header caption="Get in Touch" title="Start a Conversation." subtitle="Whether you are an institution, author, or partner — we would love to hear from you."]',
				'meta'     => array(),
			),
		);
	}

	/**
	 * Sample blog posts.
	 */
	private static function get_posts() {
		return array(
			array(
				'title'   => 'Digital Literacy in Modern Education',
				'content' => 'Exploring how digital literacy transforms traditional learning environments and empowers students.',
				'category' => 'Education',
				'image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=800',
			),
			array(
				'title'   => 'The Future of Publishing',
				'content' => 'How innovative publishing models are reshaping content delivery in the digital age.',
				'category' => 'Publishing',
				'image_url' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=800',
			),
			array(
				'title'   => 'Building Knowledge Hubs',
				'content' => 'Creating collaborative spaces for knowledge sharing and community-driven learning initiatives.',
				'category' => 'Innovation',
				'image_url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=800',
			),
		);
	}

	/**
	 * Customizer settings to match React theme.
	 */
	private static function get_customizer_settings() {
		return array(
			// Colors
			'digitalbridge_color_primary'   => '#EE6C4D',
			'digitalbridge_color_secondary' => '#293241',
			'digitalbridge_color_dark'      => '#0D0D0D',
			'digitalbridge_color_light'     => '#F8F9FA',
			'digitalbridge_color_gray'      => '#B8B8B8',
			'digitalbridge_color_white'     => '#FFFFFF',

			// Fonts
			'digitalbridge_font_heading' => 'Space Grotesk',
			'digitalbridge_font_body'    => 'Inter',
			'digitalbridge_font_mono'    => 'JetBrains Mono',

			// Typography
			'digitalbridge_typo_h1_size'   => 80,
			'digitalbridge_typo_h1_weight' => 700,
			'digitalbridge_typo_h1_height' => 0.85,
			'digitalbridge_typo_h2_size'   => 56,
			'digitalbridge_typo_h2_weight' => 700,
			'digitalbridge_typo_h2_height' => 0.92,
			'digitalbridge_typo_body_size'  => 16,
			'digitalbridge_typo_letter_spacing' => -0.02,

			// Hero section
			'digitalbridge_hero_badge'        => 'Master Digital Literacies',
			'digitalbridge_hero_heading_1'    => 'Empowering',
			'digitalbridge_hero_highlight'    => 'Creativity.',
			'digitalbridge_hero_heading_2'    => 'Bridging Dreams.',
			'digitalbridge_hero_desc'        => 'Transforming individual potential through modern digital skills, innovative publishing, and the power of collaborative knowledge sharing.',
			'digitalbridge_hero_cta_primary' => 'Explore Solutions',
			'digitalbridge_hero_cta_primary_link' => '/#solutions',
			'digitalbridge_hero_cta_secondary' => 'Our Mission',
			'digitalbridge_hero_cta_secondary_link' => '/#about',
			'digitalbridge_hero_image'       => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=1200',

			// Ecosystem section
			'digitalbridge_ecosystem_label'   => 'Part of Afrinoverse',
			'digitalbridge_ecosystem_heading' => 'The Ecosystem of <span style="color:var(--color-primary);">Impact.</span>',
			'digitalbridge_ecosystem_desc'   => 'DigitalBridge operates as a cornerstone of the Afrinoverse Ecosystem. We leverage a parent network of digital logistics, infrastructure, and financial technology to ensure that educational resources are not just created, but delivered to those who need them most.',
			'digitalbridge_ecosystem_features' => "Unified Logistics\nDigital Reach\nFintech Integration\nCultural Integrity",

			// About section
			'digitalbridge_about_heading' => 'Empowering the <br />Next Generation of <br /><span style="color:var(--color-primary);font-style:italic;">Learners.</span>',
			'digitalbridge_about_desc'    => 'Digital Bridge is a specialized innovation hub within the Afrinoverse Ecosystem. We are focused on delivering impactful educational media, master digital literacies, and scalable knowledge-sharing solutions for the modern age.',
			'digitalbridge_about_quote'  => 'We don\'t just publish books; we bridge the gap between static content and dynamic learning futures.',
			'digitalbridge_about_quote_author' => 'Digital Bridge Team',
			'digitalbridge_about_quote_role'   => 'Innovation Hub',
			'digitalbridge_about_highlights'   => "Educational publishing excellence\nPrint and digital solutions\nInnovation-driven learning resources\nInstitutional partnerships",
			'digitalbridge_about_btn'        => 'Learn More About Us',

			// Footer
			'digitalbridge_footer_description' => 'A specialized innovation hub within the Afrinoverse Ecosystem. Bridging the gap through digital literacy, master skills, and collaborative knowledge sharing.',
			'digitalbridge_footer_copyright'  => '&copy; 2026 DIGITAL BRIDGE HUB. A SUBSECTION OF AFRINOVERSE.',

			// Brand
			'digitalbridge_brand_suffix' => 'Bridge',
		);
	}

	/**
	 * Navigation menus — anchor-based for one-page experience.
	 */
	private static function get_nav_menus() {
		return array(
			'primary' => array(
				array( 'title' => 'Home',        'url' => '/#hero' ),
				array( 'title' => 'Solutions',   'url' => '/#solutions' ),
				array( 'title' => 'Products',    'url' => '/#products' ),
				array( 'title' => 'Partnership', 'url' => '/#partnership' ),
				array( 'title' => 'About',       'url' => '/#about' ),
				array( 'title' => 'Contact',     'url' => '/#contact' ),
			),
		);

	}

	/**
	 * Custom Post Type sample data.
	 */
	private static function get_cpt_data() {
		return array(
			'db_case_study' => array(
				array(
					'title' => 'Regional Math Digital Suite',
					'excerpt' => 'A complete overhaul of secondary school mathematics materials into a 100% interactive digital suite.',
					'meta' => array(
						'_db_case_study_client' => 'Minister of Education, West Africa',
					),
					'image_url' => 'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=600',
				),
				array(
					'title' => 'Eco-Literacy Series',
					'excerpt' => 'Developing a 10-part book series focused on environmental stewardship for high school students.',
					'meta' => array(
						'_db_case_study_client' => 'Global Sustainability Foundation',
					),
					'image_url' => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&q=80&w=600',
				),
				array(
					'title' => 'Adaptive Learning Engine',
					'excerpt' => 'Custom AI-driven content refinement for a network of 40+ private secondary schools.',
					'meta' => array(
						'_db_case_study_client' => 'Elite School Network',
					),
					'image_url' => 'https://images.unsplash.com/photo-1510070112810-d4e9a46d9e91?auto=format&fit=crop&q=80&w=600',
				),
			),
		);
	}
}
