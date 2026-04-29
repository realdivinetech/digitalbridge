<?php
/**
 * Gutenberg Block Patterns for DigitalBridge Theme
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================
   Register Block Pattern Category
   ============================================================ */
function digitalbridge_register_pattern_categories() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'digitalbridge',
			array(
				'label'       => __( 'DigitalBridge', 'digitalbridge' ),
				'description' => __( 'Premium patterns matching the DigitalBridge design system.', 'digitalbridge' ),
			)
		);

		register_block_pattern_category(
			'digitalbridge/sections',
			array(
				'label'       => __( 'DigitalBridge Sections', 'digitalbridge' ),
				'description' => __( 'Full section patterns for pages.', 'digitalbridge' ),
			)
		);

		register_block_pattern_category(
			'digitalbridge/components',
			array(
				'label'       => __( 'DigitalBridge Components', 'digitalbridge' ),
				'description' => __( 'Reusable component patterns.', 'digitalbridge' ),
			)
		);

		register_block_pattern_category(
			'digitalbridge/headers',
			array(
				'label'       => __( 'DigitalBridge Headers', 'digitalbridge' ),
				'description' => __( 'Hero and page header patterns.', 'digitalbridge' ),
			)
		);
	}
}
add_action( 'init', 'digitalbridge_register_pattern_categories' );

/* ============================================================
   Register Block Patterns
   ============================================================ */
function digitalbridge_register_patterns() {

	/* ---- Hero Section Pattern ---- */
	register_block_pattern(
		'digitalbridge/hero-section',
		array(
			'title'       => __( 'DigitalBridge Hero', 'digitalbridge' ),
			'description' => __( 'Full hero section with badge, heading, CTA buttons, and image.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/headers', 'digitalbridge/sections' ),
			'content'     => '<!-- wp:group {"align":"full","className":"db-hero","style":{"spacing":{"padding":{"top":"10rem","bottom":"8rem"}}}} -->
<div class="wp-block-group alignfull db-hero" style="padding-top:10rem;padding-bottom:8rem">
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:paragraph {"className":"caption-mono"} -->
<p class="caption-mono">Master Digital Literacies</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"heading-xl"} -->
<h1 class="heading-xl">Empowering <br><span style="color:var(--color-primary);font-style:italic;">Creativity.</span><br>Bridging Dreams.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"db-hero__description"} -->
<p class="db-hero__description">Transforming individual potential through modern digital skills, innovative publishing, and the power of collaborative knowledge sharing.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"pill-button is-style-fill"} -->
<div class="wp-block-button is-style-fill pill-button"><a class="wp-block-button__link" href="/services">Start Your Journey &#8594;</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"pill-button is-style-outline"} -->
<div class="wp-block-button is-style-outline pill-button"><a class="wp-block-button__link" href="/about">Our Mission</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:image {"sizeSlug":"large","className":"db-hero__image"} -->
<figure class="wp-block-image size-large db-hero__image"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&amp;fit=crop&amp;q=80&amp;w=1200" alt="Digital Literacy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- Services Bento Grid Pattern ---- */
	register_block_pattern(
		'digitalbridge/services-bento',
		array(
			'title'       => __( 'Services Bento Grid', 'digitalbridge' ),
			'description' => __( 'Modern bento grid layout for services display.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/sections' ),
			'content'     => '<!-- wp:group {"align":"full","className":"db-services","style":{"spacing":{"padding":{"top":"8rem","bottom":"8rem"}},"backgroundColor":"light"}} -->
<div class="wp-block-group alignfull db-services has-light-background-color has-background" style="padding-top:8rem;padding-bottom:8rem">
<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"className":"heading-lg"} -->
<h2 class="heading-lg">What We <span style="color:var(--color-primary);font-style:italic;">Deliver.</span></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Bridging the gap between traditional publishing and the digital future of education.</p>
<!-- /wp:paragraph -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%">
<!-- wp:group {"className":"db-services__card","style":{"border":{"radius":"2.8rem"},"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}}}} -->
<div class="wp-block-group db-services__card" style="border-radius:2.8rem;padding:2rem">
<!-- wp:heading {"level":3} -->
<h3>Digital Publishing</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Immersive learning experiences with embedded assessments and interactive diagrams.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"33%"} -->
<div class="wp-block-column" style="flex-basis:33%">
<!-- wp:group {"className":"db-services__card","style":{"border":{"radius":"2.8rem"},"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}}}} -->
<div class="wp-block-group db-services__card" style="border-radius:2.8rem;padding:2rem">
<!-- wp:heading {"level":3} -->
<h3>Curriculum Design</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Redefining content for the digital-first student.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- Philosophy/Values Grid Pattern ---- */
	register_block_pattern(
		'digitalbridge/philosophy-grid',
		array(
			'title'       => __( 'Philosophy & Values', 'digitalbridge' ),
			'description' => __( 'Two-column layout with values grid and image.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/sections' ),
			'content'     => '<!-- wp:group {"align":"full","className":"db-philosophy","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem"}}}} -->
<div class="wp-block-group alignfull db-philosophy" style="padding-top:6rem;padding-bottom:6rem">
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"caption-mono"} -->
<p class="caption-mono">Our Philosophy</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2>Our Core Philosophy</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We believe that education is the fundamental bridge to the future.</p>
<!-- /wp:paragraph -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"border":{"radius":"1rem","width":"1px"},"spacing":{"padding":{"top":"1.5rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}}}} -->
<div class="wp-block-group" style="border-radius:1rem;border-width:1px;padding:1.5rem">
<!-- wp:heading {"level":4,"fontSize":"medium"} -->
<h4 class="has-medium-font-size">Excellence</h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Setting the highest standards in educational publishing.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"border":{"radius":"1rem","width":"1px"},"spacing":{"padding":{"top":"1.5rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}}}} -->
<div class="wp-block-group" style="border-radius:1rem;border-width:1px;padding:1.5rem">
<!-- wp:heading {"level":4,"fontSize":"medium"} -->
<h4 class="has-medium-font-size">Innovation</h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Pioneering new approaches to digital learning.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&amp;fit=crop&amp;q=80&amp;w=1000" alt="Philosophy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- Testimonial Slider Pattern ---- */
	register_block_pattern(
		'digitalbridge/testimonial-card',
		array(
			'title'       => __( 'Testimonial Card', 'digitalbridge' ),
			'description' => __( 'Elegant testimonial card with quote and author.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/components' ),
			'content'     => '<!-- wp:group {"className":"db-testimonial__card","style":{"border":{"radius":"2.5rem"},"spacing":{"padding":{"top":"3rem","right":"3rem","bottom":"3rem","left":"3rem"}},"backgroundColor":"white"}} -->
<div class="wp-block-group db-testimonial__card has-white-background-color has-background" style="border-radius:2.5rem;padding:3rem">
<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem","fontStyle":"italic"}}} -->
<p style="font-size:1.5rem;font-style:italic">"DigitalBridge transformed our entire curriculum. The transition from print to digital was seamless and our students love the interactive content."</p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
<div class="wp-block-group" style="margin-top:2rem">
<!-- wp:heading {"level":4,"fontSize":"medium"} -->
<h4 class="has-medium-font-size">Dr. Sarah Jenkins</h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"primary"} -->
<p class="has-primary-color has-text-color" style="font-size:0.875rem">Director of Education, Lagos State Ministry</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- CTA Banner Pattern ---- */
	register_block_pattern(
		'digitalbridge/cta-banner',
		array(
			'title'       => __( 'CTA Banner', 'digitalbridge' ),
			'description' => __( 'Call-to-action banner with dark background.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/components' ),
			'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem","left":"2rem","right":"2rem"}},"backgroundColor":"dark","textColor":"white"}} -->
<div class="wp-block-group alignfull has-white-color has-dark-background-color has-text-color has-background" style="padding-top:6rem;padding-right:2rem;padding-bottom:6rem;padding-left:2rem">
<!-- wp:group {"align":"wide","style":{"border":{"radius":"3rem"},"spacing":{"padding":{"top":"4rem","right":"4rem","bottom":"4rem","left":"4rem"}}}} -->
<div class="wp-block-group alignwide" style="border-radius:3rem;padding:4rem">
<!-- wp:heading {"textAlign":"center","level":2,"textColor":"white"} -->
<h2 class="has-text-align-center has-white-color has-text-color">Ready to Transform Your Institution?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"gray"} -->
<p class="has-text-align-center has-gray-color has-text-color">Join hundreds of schools already using DigitalBridge.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"pill-button"} -->
<div class="wp-block-button pill-button"><a class="wp-block-button__link" href="/contact">Get Started Today</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- Stats Counter Pattern ---- */
	register_block_pattern(
		'digitalbridge/stats-grid',
		array(
			'title'       => __( 'Stats Grid', 'digitalbridge' ),
			'description' => __( 'Four-column statistics display.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/components' ),
			'content'     => '<!-- wp:group {"align":"full","className":"db-stats","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem"}},"backgroundColor":"dark","textColor":"white"}} -->
<div class="wp-block-group alignfull db-stats has-white-color has-dark-background-color has-text-color has-background" style="padding-top:6rem;padding-bottom:6rem">
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"4rem"}},"textColor":"primary"} -->
<h3 class="has-text-align-center has-primary-color has-text-color" style="font-size:4rem">1,200+</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Schools Impacted</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"4rem"}},"textColor":"primary"} -->
<h3 class="has-text-align-center has-primary-color has-text-color" style="font-size:4rem">400+</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Eco-Resources</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"4rem"}},"textColor":"primary"} -->
<h3 class="has-text-align-center has-primary-color has-text-color" style="font-size:4rem">50K+</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Students Reached</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"4rem"}},"textColor":"primary"} -->
<h3 class="has-text-align-center has-primary-color has-text-color" style="font-size:4rem">98%</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Satisfaction Rate</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- FAQ Accordion Pattern ---- */
	register_block_pattern(
		'digitalbridge/faq-section',
		array(
			'title'       => __( 'FAQ Section', 'digitalbridge' ),
			'description' => __( 'Frequently asked questions with accordion.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/sections' ),
			'content'     => '<!-- wp:group {"align":"full","className":"db-faq","style":{"spacing":{"padding":{"top":"8rem","bottom":"8rem"}}}} -->
<div class="wp-block-group alignfull db-faq" style="padding-top:8rem;padding-bottom:8rem">
<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center">Frequently Asked <span style="color:var(--color-primary);font-style:italic;">Questions.</span></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"db-faq__subtitle"} -->
<p class="has-text-align-center db-faq__subtitle">Quick answers to common inquiries.</p>
<!-- /wp:paragraph -->
<!-- wp:details {"className":"db-faq__item"} -->
<details class="wp-block-details db-faq__item">
<summary>What is DigitalBridge?</summary>
<!-- wp:paragraph -->
<p>DigitalBridge is a specialized innovation hub within the Afrinoverse Ecosystem, focused on bridging the gap between traditional publishing and digital education.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details {"className":"db-faq__item"} -->
<details class="wp-block-details db-faq__item">
<summary>How do I get started?</summary>
<!-- wp:paragraph -->
<p>Contact our team through the contact form or reach out via email. We\'ll schedule a consultation to understand your needs.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details {"className":"db-faq__item"} -->
<details class="wp-block-details db-faq__item">
<summary>Do you offer institutional partnerships?</summary>
<!-- wp:paragraph -->
<p>Yes, we work with schools, ministries, and educational institutions to deliver comprehensive digital transformation solutions.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- Newsletter Signup Pattern ---- */
	register_block_pattern(
		'digitalbridge/newsletter',
		array(
			'title'       => __( 'Newsletter Signup', 'digitalbridge' ),
			'description' => __( 'Newsletter subscription form.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/components' ),
			'content'     => '<!-- wp:group {"align":"full","className":"db-newsletter","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem"}}}} -->
<div class="wp-block-group alignfull db-newsletter" style="padding-top:6rem;padding-bottom:6rem">
<!-- wp:group {"align":"wide","style":{"border":{"radius":"3rem"},"spacing":{"padding":{"top":"4rem","right":"4rem","bottom":"4rem","left":"4rem"}},"backgroundColor":"light"}} -->
<div class="wp-block-group alignwide has-light-background-color has-background" style="border-radius:3rem;padding:4rem">
<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="has-text-align-center">Stay Updated</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Get the latest insights on digital education and publishing.</p>
<!-- /wp:paragraph -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1rem"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"70%"} -->
<div class="wp-block-column" style="flex-basis:70%">
<!-- wp:paragraph -->
<p><input type="email" placeholder="Enter your email" style="width:100%;padding:1rem 1.5rem;border-radius:1rem;border:1px solid rgba(0,0,0,0.05);"/></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"pill-button is-style-fill","style":{"color":{"background":"var(--color-primary)"}}} -->
<div class="wp-block-button is-style-fill pill-button"><a class="wp-block-button__link has-background" style="background-color:var(--color-primary)">Subscribe</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		)
	);

	/* ---- Partnership Section Pattern ---- */
	register_block_pattern(
		'digitalbridge/partnership',
		array(
			'title'       => __( 'Partnership Section', 'digitalbridge' ),
			'description' => __( 'Ecosystem partnership showcase.', 'digitalbridge' ),
			'categories'  => array( 'digitalbridge/sections' ),
			'content'     => '<!-- wp:group {"align":"full","className":"db-partnership","style":{"spacing":{"padding":{"top":"8rem","bottom":"8rem"}}}} -->
<div class="wp-block-group alignfull db-partnership" style="padding-top:8rem;padding-bottom:8rem">
<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center">Connected for <span style="color:var(--color-primary);font-style:italic;">Empowerment</span></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Digital Bridge doesn\'t work in isolation. We are a specialized hub within the Afrinoverse ecosystem.</p>
<!-- /wp:paragraph -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":4,"textColor":"primary"} -->
<h4 class="has-text-align-center has-primary-color has-text-color">EduBoard</h4>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":4,"textColor":"primary"} -->
<h4 class="has-text-align-center has-primary-color has-text-color">LogisticsSync</h4>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":4,"textColor":"primary"} -->
<h4 class="has-text-align-center has-primary-color has-text-color">AfrinoPay</h4>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"textAlign":"center","level":4,"textColor":"primary"} -->
<h4 class="has-text-align-center has-primary-color has-text-color">EduTech Africa</h4>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'digitalbridge_register_patterns' );
