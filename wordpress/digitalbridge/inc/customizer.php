<?php
/**
 * Premium Customizer for DigitalBridge Theme
 * Full customization: Colors, Typography, Fonts, Layouts, Images, Animations
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================
   Helper: Register setting + control
   ============================================================ */
function db_customizer_field( $wp_customize, $id, $args ) {
	$defaults = array(
		'default'           => '',
		'type'              => 'theme_mod',
		'capability'        => 'edit_theme_options',
		'transport'         => 'refresh',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
		'label'             => '',
		'section'           => '',
		'priority'          => 10,
		'choices'           => array(),
		'input_attrs'       => array(),
		'description'       => '',
	);
	$args = wp_parse_args( $args, $defaults );

	$wp_customize->add_setting( $id, array(
		'default'           => $args['default'],
		'type'              => $args['type'],
		'capability'        => $args['capability'],
		'transport'         => $args['transport'],
		'sanitize_callback' => $args['sanitize_callback'],
	) );

	$control_args = array(
		'label'       => $args['label'],
		'description' => $args['description'],
		'section'     => $args['section'],
		'priority'    => $args['priority'],
		'choices'     => $args['choices'],
		'input_attrs' => $args['input_attrs'],
	);

	switch ( $args['control_type'] ) {
		case 'color':
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $control_args ) );
			break;
		case 'image':
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $control_args ) );
			break;
		case 'textarea':
			$wp_customize->add_control( $id, array(
				'label'       => $args['label'],
				'description' => $args['description'],
				'section'     => $args['section'],
				'type'        => 'textarea',
				'priority'    => $args['priority'],
			) );
			break;
		case 'select':
			$wp_customize->add_control( $id, array_merge( $control_args, array( 'type' => 'select' ) ) );
			break;
		case 'checkbox':
			$wp_customize->add_control( $id, array_merge( $control_args, array( 'type' => 'checkbox' ) ) );
			break;
		case 'number':
			$wp_customize->add_control( $id, array_merge( $control_args, array( 'type' => 'number' ) ) );
			break;
		case 'range':
			$wp_customize->add_control( new WP_Customize_Range_Control( $wp_customize, $id, $control_args ) );
			break;
		default:
			$wp_customize->add_control( $id, array_merge( $control_args, array( 'type' => $args['control_type'] ) ) );
	}
}

/* ============================================================
   Register All Customizer Sections & Controls
   ============================================================ */
function digitalbridge_customizer_register( $wp_customize ) {

	/* ============================================================
	   1. GLOBAL COLORS
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_colors', array(
		'title'    => __( 'Global Colors', 'digitalbridge' ),
		'priority' => 20,
	) );

	$color_fields = array(
		'digitalbridge_color_primary'       => array( 'label' => __( 'Primary Color', 'digitalbridge' ), 'default' => '#EE6C4D', 'desc' => __( 'Main brand color used for buttons, links, and accents.', 'digitalbridge' ) ),
		'digitalbridge_color_secondary'     => array( 'label' => __( 'Secondary Color', 'digitalbridge' ), 'default' => '#293241', 'desc' => __( 'Secondary brand color.', 'digitalbridge' ) ),
		'digitalbridge_color_dark'          => array( 'label' => __( 'Dark/Text Color', 'digitalbridge' ), 'default' => '#0D0D0D', 'desc' => __( 'Primary text and dark backgrounds.', 'digitalbridge' ) ),
		'digitalbridge_color_light'         => array( 'label' => __( 'Light Background', 'digitalbridge' ), 'default' => '#F8F9FA', 'desc' => __( 'Light page background.', 'digitalbridge' ) ),
		'digitalbridge_color_gray'          => array( 'label' => __( 'Gray/Muted Text', 'digitalbridge' ), 'default' => '#B8B8B8', 'desc' => __( 'Secondary text and muted elements.', 'digitalbridge' ) ),
		'digitalbridge_color_white'         => array( 'label' => __( 'White', 'digitalbridge' ), 'default' => '#FFFFFF', 'desc' => __( 'White surface color.', 'digitalbridge' ) ),
		'digitalbridge_color_dark_bg'       => array( 'label' => __( 'Dark Mode Background', 'digitalbridge' ), 'default' => '#0D0D0D', 'desc' => __( 'Background color in dark mode.', 'digitalbridge' ) ),
		'digitalbridge_color_dark_surface'  => array( 'label' => __( 'Dark Mode Surface', 'digitalbridge' ), 'default' => 'rgba(255,255,255,0.05)', 'desc' => __( 'Surface/card background in dark mode.', 'digitalbridge' ) ),
	);

	foreach ( $color_fields as $id => $args ) {
		/* Use custom sanitizer for rgba-allowed fields */
		$sanitize = 'sanitize_hex_color';
		if ( 'digitalbridge_color_dark_surface' === $id ) {
			$sanitize = 'sanitize_text_field';
		}
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'description'       => $args['desc'],
			'section'           => 'digitalbridge_colors',
			'default'           => $args['default'],
			'sanitize_callback' => $sanitize,
			'control_type'      => 'color',
		) );
	}

	/* ============================================================
	   2. TYPOGRAPHY
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_typography', array(
		'title'    => __( '🔤 Typography', 'digitalbridge' ),
		'priority' => 21,
	) );

	$wp_customize->add_section( 'digitalbridge_fonts', array(
		'title'    => __( 'Font Families', 'digitalbridge' ),
		'priority' => 22,
	) );

	/* Font Families */
	$google_fonts = array(
		'Inter'           => 'Inter (Default Body)',
		'Space Grotesk'   => 'Space Grotesk (Default Display)',
		'JetBrains Mono'  => 'JetBrains Mono (Default Mono)',
		'Roboto'          => 'Roboto',
		'Open Sans'       => 'Open Sans',
		'Lato'            => 'Lato',
		'Montserrat'      => 'Montserrat',
		'Poppins'         => 'Poppins',
		'Raleway'         => 'Raleway',
		'Nunito'          => 'Nunito',
		'Playfair Display'=> 'Playfair Display',
		'Merriweather'    => 'Merriweather',
		'Oswald'          => 'Oswald',
		'Rubik'           => 'Rubik',
		'Work Sans'       => 'Work Sans',
		'Fira Sans'       => 'Fira Sans',
		'Karla'           => 'Karla',
		'Crimson Text'    => 'Crimson Text',
		'Libre Baskerville'=>'Libre Baskerville',
		'Outfit'          => 'Outfit',
		'Plus Jakarta Sans'=>'Plus Jakarta Sans',
		'DM Sans'         => 'DM Sans',
		'Epilogue'        => 'Epilogue',
		'Syne'            => 'Syne',
		'Clash Display'   => 'Clash Display (Upload required)',
	);

	db_customizer_field( $wp_customize, 'digitalbridge_font_heading', array(
		'label'             => __( 'Heading/Display Font', 'digitalbridge' ),
		'section'           => 'digitalbridge_fonts',
		'default'           => 'Space Grotesk',
		'control_type'      => 'select',
		'choices'           => $google_fonts,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_font_body', array(
		'label'             => __( 'Body Font', 'digitalbridge' ),
		'section'           => 'digitalbridge_fonts',
		'default'           => 'Inter',
		'control_type'      => 'select',
		'choices'           => $google_fonts,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_font_mono', array(
		'label'             => __( 'Monospace Font', 'digitalbridge' ),
		'section'           => 'digitalbridge_fonts',
		'default'           => 'JetBrains Mono',
		'control_type'      => 'select',
		'choices'           => $google_fonts,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	/* Typography Sizes */
	$typo_sizes = array(
		'digitalbridge_typo_h1_size'     => array( 'label' => __( 'H1 Font Size (px)', 'digitalbridge' ), 'default' => '80', 'desc' => __( 'Desktop H1 size. Scales on mobile.', 'digitalbridge' ) ),
		'digitalbridge_typo_h1_weight'   => array( 'label' => __( 'H1 Font Weight', 'digitalbridge' ), 'default' => '700', 'desc' => __( '300=Light, 400=Normal, 500=Medium, 600=Semibold, 700=Bold, 800=ExtraBold, 900=Black', 'digitalbridge' ) ),
		'digitalbridge_typo_h1_height'   => array( 'label' => __( 'H1 Line Height', 'digitalbridge' ), 'default' => '0.85', 'desc' => __( 'Line height multiplier (e.g. 0.85, 1.0, 1.2).', 'digitalbridge' ) ),
		'digitalbridge_typo_h2_size'     => array( 'label' => __( 'H2 Font Size (px)', 'digitalbridge' ), 'default' => '56', 'desc' => __( 'Desktop H2 size.', 'digitalbridge' ) ),
		'digitalbridge_typo_h2_weight'   => array( 'label' => __( 'H2 Font Weight', 'digitalbridge' ), 'default' => '700', 'desc' => '' ),
		'digitalbridge_typo_h2_height'   => array( 'label' => __( 'H2 Line Height', 'digitalbridge' ), 'default' => '0.92', 'desc' => '' ),
		'digitalbridge_typo_h3_size'     => array( 'label' => __( 'H3 Font Size (px)', 'digitalbridge' ), 'default' => '40', 'desc' => __( 'Desktop H3 size.', 'digitalbridge' ) ),
		'digitalbridge_typo_h3_weight'   => array( 'label' => __( 'H3 Font Weight', 'digitalbridge' ), 'default' => '700', 'desc' => '' ),
		'digitalbridge_typo_h3_height'   => array( 'label' => __( 'H3 Line Height', 'digitalbridge' ), 'default' => '1.05', 'desc' => '' ),
		'digitalbridge_typo_h4_size'     => array( 'label' => __( 'H4 Font Size (px)', 'digitalbridge' ), 'default' => '32', 'desc' => __( 'Desktop H4 size.', 'digitalbridge' ) ),
		'digitalbridge_typo_h4_weight'   => array( 'label' => __( 'H4 Font Weight', 'digitalbridge' ), 'default' => '700', 'desc' => '' ),
		'digitalbridge_typo_h4_height'   => array( 'label' => __( 'H4 Line Height', 'digitalbridge' ), 'default' => '1.1', 'desc' => '' ),
		'digitalbridge_typo_h5_size'     => array( 'label' => __( 'H5 Font Size (px)', 'digitalbridge' ), 'default' => '24', 'desc' => __( 'Desktop H5 size.', 'digitalbridge' ) ),
		'digitalbridge_typo_h5_weight'   => array( 'label' => __( 'H5 Font Weight', 'digitalbridge' ), 'default' => '700', 'desc' => '' ),
		'digitalbridge_typo_h5_height'   => array( 'label' => __( 'H5 Line Height', 'digitalbridge' ), 'default' => '1.2', 'desc' => '' ),
		'digitalbridge_typo_h6_size'     => array( 'label' => __( 'H6 Font Size (px)', 'digitalbridge' ), 'default' => '20', 'desc' => __( 'Desktop H6 size.', 'digitalbridge' ) ),
		'digitalbridge_typo_h6_weight'   => array( 'label' => __( 'H6 Font Weight', 'digitalbridge' ), 'default' => '700', 'desc' => '' ),
		'digitalbridge_typo_h6_height'   => array( 'label' => __( 'H6 Line Height', 'digitalbridge' ), 'default' => '1.3', 'desc' => '' ),
		'digitalbridge_typo_body_size'   => array( 'label' => __( 'Body Font Size (px)', 'digitalbridge' ), 'default' => '16', 'desc' => __( 'Default body text size.', 'digitalbridge' ) ),
		'digitalbridge_typo_body_weight' => array( 'label' => __( 'Body Font Weight', 'digitalbridge' ), 'default' => '400', 'desc' => '' ),
		'digitalbridge_typo_body_height' => array( 'label' => __( 'Body Line Height', 'digitalbridge' ), 'default' => '1.625', 'desc' => '' ),
		'digitalbridge_typo_letter_spacing'=> array( 'label' => __( 'Heading Letter Spacing (em)', 'digitalbridge' ), 'default' => '-0.02', 'desc' => __( 'Negative values tighten, positive values loosen.', 'digitalbridge' ) ),
	);

	foreach ( $typo_sizes as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'description'       => $args['desc'],
			'section'           => 'digitalbridge_typography',
			'default'           => $args['default'],
			'sanitize_callback' => 'sanitize_text_field',
			'control_type'      => 'text',
		) );
	}

	/* ============================================================
	   3. LAYOUT
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_layout', array(
		'title'    => __( '📐 Layout', 'digitalbridge' ),
		'priority' => 23,
	) );

	$layout_fields = array(
		'digitalbridge_container_width'    => array( 'label' => __( 'Max Container Width (rem)', 'digitalbridge' ), 'default' => '80', 'desc' => __( 'Maximum width of content container.', 'digitalbridge' ) ),
		'digitalbridge_container_wide'     => array( 'label' => __( 'Wide Container Width (rem)', 'digitalbridge' ), 'default' => '90', 'desc' => __( 'Maximum width for wide sections.', 'digitalbridge' ) ),
		'digitalbridge_section_padding'    => array( 'label' => __( 'Section Vertical Padding (rem)', 'digitalbridge' ), 'default' => '8', 'desc' => __( 'Top/bottom padding for each section.', 'digitalbridge' ) ),
		'digitalbridge_border_radius_sm'   => array( 'label' => __( 'Small Border Radius (rem)', 'digitalbridge' ), 'default' => '0.5', 'desc' => '' ),
		'digitalbridge_border_radius_md'   => array( 'label' => __( 'Medium Border Radius (rem)', 'digitalbridge' ), 'default' => '1', 'desc' => '' ),
		'digitalbridge_border_radius_lg'   => array( 'label' => __( 'Large Border Radius (rem)', 'digitalbridge' ), 'default' => '2', 'desc' => '' ),
		'digitalbridge_border_radius_xl'   => array( 'label' => __( 'XL Border Radius (rem)', 'digitalbridge' ), 'default' => '2.5', 'desc' => '' ),
		'digitalbridge_border_radius_card' => array( 'label' => __( 'Card Border Radius (rem)', 'digitalbridge' ), 'default' => '3', 'desc' => '' ),
	);

	foreach ( $layout_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'description'       => $args['desc'],
			'section'           => 'digitalbridge_layout',
			'default'           => $args['default'],
			'sanitize_callback' => 'sanitize_text_field',
			'control_type'      => 'text',
		) );
	}

	/* ============================================================
	   4. HEADER
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_header', array(
		'title'    => __( '🔝 Header / Navbar', 'digitalbridge' ),
		'priority' => 24,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_header_sticky', array(
		'label'             => __( 'Sticky Header', 'digitalbridge' ),
		'section'           => 'digitalbridge_header',
		'default'           => true,
		'sanitize_callback' => 'wp_validate_boolean',
		'control_type'      => 'checkbox',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_header_transparent', array(
		'label'             => __( 'Transparent Header on Hero', 'digitalbridge' ),
		'section'           => 'digitalbridge_header',
		'default'           => true,
		'sanitize_callback' => 'wp_validate_boolean',
		'control_type'      => 'checkbox',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_header_bg_color', array(
		'label'             => __( 'Header Background Color', 'digitalbridge' ),
		'section'           => 'digitalbridge_header',
		'default'           => '#F8F9FA',
		'sanitize_callback' => 'sanitize_hex_color',
		'control_type'      => 'color',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_header_text_color', array(
		'label'             => __( 'Header Text Color', 'digitalbridge' ),
		'section'           => 'digitalbridge_header',
		'default'           => '#0D0D0D',
		'sanitize_callback' => 'sanitize_hex_color',
		'control_type'      => 'color',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_header_logo_size', array(
		'label'             => __( 'Logo Size (px)', 'digitalbridge' ),
		'section'           => 'digitalbridge_header',
		'default'           => '40',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_header_logo_image', array(
		'label'             => __( 'Header Logo Image', 'digitalbridge' ),
		'description'       => __( 'Upload a custom logo. Leave empty to use text logo.', 'digitalbridge' ),
		'section'           => 'digitalbridge_header',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	/* ============================================================
	   5. FOOTER
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_footer_settings', array(
		'title'    => __( '🔻 Footer', 'digitalbridge' ),
		'priority' => 25,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_bg_color', array(
		'label'             => __( 'Footer Background Color', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => '#0D0D0D',
		'sanitize_callback' => 'sanitize_hex_color',
		'control_type'      => 'color',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_text_color', array(
		'label'             => __( 'Footer Text Color', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => '#FFFFFF',
		'sanitize_callback' => 'sanitize_hex_color',
		'control_type'      => 'color',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_columns', array(
		'label'             => __( 'Footer Columns', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => '4',
		'control_type'      => 'select',
		'choices'           => array( '2' => '2', '3' => '3', '4' => '4', '5' => '5' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_description', array(
		'label'             => __( 'Footer Description', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => 'The curriculum implementation brand of Ibadan Digital Academy. Making quality skills education accessible to every Nigerian student.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_tagline', array(
		'label'             => __( 'Footer Tagline', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => 'Beyond Books. Into Skills.',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_solutions', array(
		'label'             => __( 'Footer Solutions (one per line)', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => "Digital Skills\nTrade & Vocational\nEntrepreneurship",
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_copyright', array(
		'label'             => __( 'Footer Copyright', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => '© 2026 DigitalBridge. A brand of Ibadan Digital Academy.',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_footer_logo', array(
		'label'             => __( 'Footer Logo Image', 'digitalbridge' ),
		'section'           => 'digitalbridge_footer_settings',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	/* ============================================================
	   6. HERO SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_hero', array(
		'title'    => __( '🏠 Hero Section', 'digitalbridge' ),
		'priority' => 30,
	) );

	$hero_fields = array(
		'digitalbridge_hero_badge'             => array( 'label' => __( 'Badge Text', 'digitalbridge' ), 'default' => 'DigitalBridgeEdu', 'type' => 'text' ),
		'digitalbridge_hero_heading_1'         => array( 'label' => __( 'Heading Line 1', 'digitalbridge' ), 'default' => 'Powering Nigeria\'s Digital', 'type' => 'text' ),
		'digitalbridge_hero_highlight'         => array( 'label' => __( 'Highlighted Word', 'digitalbridge' ), 'default' => '& Skills-Based Curriculum.', 'type' => 'text' ),
		'digitalbridge_hero_heading_2'         => array( 'label' => __( 'Heading Line 2', 'digitalbridge' ), 'default' => '', 'type' => 'text' ),
		'digitalbridge_hero_desc'              => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'We equip schools to deliver digital, vocational, and entrepreneurship education—preparing students for real-world careers, innovation, and income opportunities.', 'type' => 'textarea' ),
		'digitalbridge_hero_cta_primary'       => array( 'label' => __( 'Primary CTA Text', 'digitalbridge' ), 'default' => 'Explore Our Solutions', 'type' => 'text' ),
		'digitalbridge_hero_cta_primary_link'  => array( 'label' => __( 'Primary CTA Link', 'digitalbridge' ), 'default' => '#solutions', 'type' => 'text' ),
		'digitalbridge_hero_cta_secondary'     => array( 'label' => __( 'Secondary CTA Text', 'digitalbridge' ), 'default' => 'Partner With Us', 'type' => 'text' ),
		'digitalbridge_hero_cta_secondary_link'=> array( 'label' => __( 'Secondary CTA Link', 'digitalbridge' ), 'default' => '#partnership', 'type' => 'text' ),
		'digitalbridge_hero_hud_text'          => array( 'label' => __( 'HUD Overlay Text', 'digitalbridge' ), 'default' => 'Bridging traditional education with digital transformation paradigms.', 'type' => 'textarea' ),
		'digitalbridge_hero_creators'          => array( 'label' => __( 'Creators Count', 'digitalbridge' ), 'default' => '2.5k+ Creators', 'type' => 'text' ),
		'digitalbridge_hero_orbital_value'     => array( 'label' => __( 'Orbital Value', 'digitalbridge' ), 'default' => '100%', 'type' => 'text' ),
		'digitalbridge_hero_orbital_label'     => array( 'label' => __( 'Orbital Label', 'digitalbridge' ), 'default' => 'EMPOWERMENT', 'type' => 'text' ),
		'digitalbridge_hero_side_indicators'   => array( 'label' => __( 'Side Indicators (one per line)', 'digitalbridge' ), 'default' => "Innovation\nPublishing\nLiteracy\nEmpowerment", 'type' => 'textarea' ),
	);

	foreach ( $hero_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_hero',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	db_customizer_field( $wp_customize, 'digitalbridge_hero_image', array(
		'label'             => __( 'Hero Image', 'digitalbridge' ),
		'section'           => 'digitalbridge_hero',
		'default'           => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=1200',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_hero_bg_color', array(
		'label'             => __( 'Hero Background Color', 'digitalbridge' ),
		'section'           => 'digitalbridge_hero',
		'default'           => '#F8F9FA',
		'sanitize_callback' => 'sanitize_hex_color',
		'control_type'      => 'color',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_hero_overlay_color', array(
		'label'             => __( 'Hero Overlay Color', 'digitalbridge' ),
		'section'           => 'digitalbridge_hero',
		'default'           => 'rgba(238,108,77,0.05)',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	/* ============================================================
	   7. ABOUT SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_about', array(
		'title'    => __( 'About Section', 'digitalbridge' ),
		'priority' => 31,
	) );

	$about_fields = array(
		'digitalbridge_about_heading'   => array( 'label' => __( 'Heading (HTML allowed)', 'digitalbridge' ), 'default' => 'About <span class="db-accent">DigitalBridge.</span>', 'type' => 'textarea' ),
		'digitalbridge_about_desc'      => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'DigitalBridge Publishing Studio is the educational publishing arm of Ibadan Digital Academy, focused on developing curriculum-aligned learning resources in digital and vocational education.', 'type' => 'textarea' ),
		'digitalbridge_about_quote'     => array( 'label' => __( 'Overlay Quote', 'digitalbridge' ), 'default' => "We don't just publish books; we bridge the gap between static content and dynamic learning futures.", 'type' => 'textarea' ),
		'digitalbridge_about_quote_author'=> array( 'label' => __( 'Quote Author', 'digitalbridge' ), 'default' => 'Digital Bridge Team', 'type' => 'text' ),
		'digitalbridge_about_quote_role'=> array( 'label' => __( 'Quote Role', 'digitalbridge' ), 'default' => 'Innovation Hub', 'type' => 'text' ),
		'digitalbridge_about_btn'       => array( 'label' => __( 'Button Text', 'digitalbridge' ), 'default' => 'Learn More About Us', 'type' => 'text' ),
		'digitalbridge_about_highlights'=> array( 'label' => __( 'Highlights (one per line)', 'digitalbridge' ), 'default' => "Curriculum-aligned resources\nPrint and digital delivery\nTeacher training programmes\nSchool onboarding and support", 'type' => 'textarea' ),
	);

	foreach ( $about_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_about',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	db_customizer_field( $wp_customize, 'digitalbridge_about_image', array(
		'label'             => __( 'About Image', 'digitalbridge' ),
		'section'           => 'digitalbridge_about',
		'default'           => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=1000',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	/* ============================================================
	   7.1 PARENT ORGANIZATION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_parent_org', array(
		'title'    => __( '🏢 Parent Organization', 'digitalbridge' ),
		'priority' => 31.5,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_parent_logo', array(
		'label'             => __( 'Parent Logo', 'digitalbridge' ),
		'section'           => 'digitalbridge_parent_org',
		'default'           => 'https://images.unsplash.com/photo-1599305090598-fe179d501227?auto=format&fit=crop&q=80&w=200',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_parent_name', array(
		'label'             => __( 'Parent Name', 'digitalbridge' ),
		'section'           => 'digitalbridge_parent_org',
		'default'           => __( 'Ibadan Digital Academy', 'digitalbridge' ),
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_parent_desc', array(
		'label'             => __( 'Parent Description', 'digitalbridge' ),
		'section'           => 'digitalbridge_parent_org',
		'default'           => __( 'A forward-thinking education technology organization focused on digital literacy, skills training, and educational innovation.', 'digitalbridge' ),
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_parent_link', array(
		'label'             => __( 'Parent Website Link', 'digitalbridge' ),
		'section'           => 'digitalbridge_parent_org',
		'default'           => '#',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'text',
	) );

	/* ============================================================
	   8. SERVICES SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_services_section', array(
		'title'    => __( '⚙️ Services Section', 'digitalbridge' ),
		'priority' => 32,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_services_heading', array(
		'label'             => __( 'Section Heading (HTML allowed)', 'digitalbridge' ),
		'section'           => 'digitalbridge_services_section',
		'default'           => 'We Build Curriculum-Aligned <span class="db-accent">Learning Systems.</span>',
		'sanitize_callback' => 'wp_kses_post',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_services_desc', array(
		'label'             => __( 'Section Description', 'digitalbridge' ),
		'section'           => 'digitalbridge_services_section',
		'default'           => 'DigitalBridge combines textbooks, e-learning, and teacher training into one integrated solution designed for real classroom implementation.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_services_bg_color', array(
		'label'             => __( 'Services Background Color', 'digitalbridge' ),
		'section'           => 'digitalbridge_services_section',
		'default'           => '#F8F9FA',
		'sanitize_callback' => 'sanitize_hex_color',
		'control_type'      => 'color',
	) );

	/* ============================================================
	   9. PHILOSOPHY SECTION (About Page)
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_philosophy', array(
		'title'    => __( 'Philosophy Section', 'digitalbridge' ),
		'priority' => 33,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_philosophy_title', array(
		'label'             => __( 'Section Title', 'digitalbridge' ),
		'section'           => 'digitalbridge_philosophy',
		'default'           => 'Our Core Philosophy',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_philosophy_desc', array(
		'label'             => __( 'Description', 'digitalbridge' ),
		'section'           => 'digitalbridge_philosophy',
		'default'           => 'We believe that education is the fundamental bridge to the future.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_philosophy_image', array(
		'label'             => __( 'Philosophy Section Image', 'digitalbridge' ),
		'section'           => 'digitalbridge_philosophy',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	/* ============================================================
	   10. ROADMAP SECTION (About Page)
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_roadmap', array(
		'title'    => __( '🗺️ Roadmap Section', 'digitalbridge' ),
		'priority' => 34,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_roadmap_title', array(
		'label'             => __( 'Section Title (HTML allowed)', 'digitalbridge' ),
		'section'           => 'digitalbridge_roadmap',
		'default'           => 'Vision 2030 <span class="db-accent">Roadmap.</span>',
		'sanitize_callback' => 'wp_kses_post',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_roadmap_subtitle', array(
		'label'             => __( 'Subtitle', 'digitalbridge' ),
		'section'           => 'digitalbridge_roadmap',
		'default'           => 'Our strategic plan to redefine educational access across the continent.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_roadmap_bg', array(
		'label'             => __( 'Roadmap Background Image', 'digitalbridge' ),
		'section'           => 'digitalbridge_roadmap',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	/* ============================================================
	   11. LEADERSHIP SECTION (About Page)
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_leadership', array(
		'title'    => __( '👥 Leadership Section', 'digitalbridge' ),
		'priority' => 35,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_leadership_title', array(
		'label'             => __( 'Section Title', 'digitalbridge' ),
		'section'           => 'digitalbridge_leadership',
		'default'           => 'Our Stewardship',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_leadership_subtitle', array(
		'label'             => __( 'Subtitle', 'digitalbridge' ),
		'section'           => 'digitalbridge_leadership',
		'default'           => 'Guided by experts in pedagogy, digital transformation, and logistics.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	/* ============================================================
	   12. FAQ SECTION (Contact Page)
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_faq_section', array(
		'title'    => __( '❓ FAQ Section', 'digitalbridge' ),
		'priority' => 36,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_faq_title', array(
		'label'             => __( 'Section Title (HTML allowed)', 'digitalbridge' ),
		'section'           => 'digitalbridge_faq_section',
		'default'           => 'Frequently Asked <span class="db-accent">Questions.</span>',
		'sanitize_callback' => 'wp_kses_post',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_faq_subtitle', array(
		'label'             => __( 'Subtitle', 'digitalbridge' ),
		'section'           => 'digitalbridge_faq_section',
		'default'           => 'Quick answers to common inquiries about our services, technology, and collaboration models.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_faq_image', array(
		'label'             => __( 'FAQ Side Image', 'digitalbridge' ),
		'section'           => 'digitalbridge_faq_section',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	/* ============================================================
	   13. OFFICES SECTION (Contact Page)
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_offices', array(
		'title'    => __( '🏢 Offices Section', 'digitalbridge' ),
		'priority' => 37,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_offices_title', array(
		'label'             => __( 'Section Title (HTML allowed)', 'digitalbridge' ),
		'section'           => 'digitalbridge_offices',
		'default'           => 'Regional <span class="db-accent">Hubs.</span>',
		'sanitize_callback' => 'wp_kses_post',
		'control_type'      => 'textarea',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_offices_subtitle', array(
		'label'             => __( 'Subtitle', 'digitalbridge' ),
		'section'           => 'digitalbridge_offices',
		'default'           => 'Connect with our team across multiple regions.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	/* ============================================================
	   14. CONTACT SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_contact_section', array(
		'title'    => __( '📬 Contact Section', 'digitalbridge' ),
		'priority' => 38,
	) );

	$contact_fields = array(
		'digitalbridge_contact_email'    => array( 'label' => __( 'Email', 'digitalbridge' ), 'default' => 'digitalbridgepublishing@gmail.com', 'type' => 'text' ),
		'digitalbridge_contact_phone'    => array( 'label' => __( 'Phone', 'digitalbridge' ), 'default' => '+234 [Insert Number]', 'type' => 'text' ),
		'digitalbridge_contact_whatsapp' => array( 'label' => __( 'WhatsApp Number', 'digitalbridge' ), 'default' => '', 'type' => 'text' ),
		'digitalbridge_contact_address'  => array( 'label' => __( 'Studio Address', 'digitalbridge' ), 'default' => 'Ibadan Digital Academy, Oyo State', 'type' => 'text' ),
		'digitalbridge_contact_heading'  => array( 'label' => __( 'Heading', 'digitalbridge' ), 'default' => "Contact <span class=\"db-accent\">Us.</span>", 'type' => 'textarea' ),
		'digitalbridge_contact_desc'     => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'Need curriculum resources, teacher training, or e-learning solutions? Reach out to our team.', 'type' => 'textarea' ),
	);

	foreach ( $contact_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_contact_section',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   15. SOCIAL LINKS
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_social', array(
		'title'    => __( '🔗 Social Links', 'digitalbridge' ),
		'priority' => 39,
	) );

	$social_fields = array(
		'digitalbridge_social_instagram' => array( 'label' => __( 'Instagram', 'digitalbridge' ), 'default' => '#' ),
		'digitalbridge_social_twitter'   => array( 'label' => __( 'Twitter / X', 'digitalbridge' ), 'default' => '#' ),
		'digitalbridge_social_linkedin'  => array( 'label' => __( 'LinkedIn', 'digitalbridge' ), 'default' => '#' ),
		'digitalbridge_social_facebook'  => array( 'label' => __( 'Facebook', 'digitalbridge' ), 'default' => '#' ),
		'digitalbridge_social_youtube'   => array( 'label' => __( 'YouTube', 'digitalbridge' ), 'default' => '#' ),
		'digitalbridge_social_tiktok'    => array( 'label' => __( 'TikTok', 'digitalbridge' ), 'default' => '#' ),
	);

	foreach ( $social_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_social',
			'default'           => $args['default'],
			'sanitize_callback' => 'esc_url_raw',
			'control_type'      => 'text',
		) );
	}

	/* ============================================================
	   16. PARTNERSHIP SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_partnership', array(
		'title'    => __( '🤝 Partnership Section', 'digitalbridge' ),
		'priority' => 40,
	) );

	$partnership_fields = array(
		'digitalbridge_partnership_heading'      => array( 'label' => __( 'Heading', 'digitalbridge' ), 'default' => "Transform Learning <span class=\"db-accent\">in Your School.</span>", 'type' => 'textarea' ),
		'digitalbridge_partnership_desc'         => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => "Partner with DigitalBridge to implement digital and trade subjects effectively, access curriculum-aligned learning resources, equip teachers with modern teaching tools, and prepare students for real-world opportunities.", 'type' => 'textarea' ),
		'digitalbridge_partnership_cta'          => array( 'label' => __( 'CTA Button Text', 'digitalbridge' ), 'default' => 'Request Partnership', 'type' => 'text' ),
		'digitalbridge_partnership_partners'     => array( 'label' => __( 'Partner Names (one per line)', 'digitalbridge' ), 'default' => "EduBoard\nLogisticsSync\nAfrinoPay\nEduTech Africa", 'type' => 'textarea' ),
		'digitalbridge_partnership_stat_1'       => array( 'label' => __( 'Stat 1 Value', 'digitalbridge' ), 'default' => '1,200+', 'type' => 'text' ),
		'digitalbridge_partnership_stat_1_label' => array( 'label' => __( 'Stat 1 Label', 'digitalbridge' ), 'default' => 'Schools Impacted', 'type' => 'text' ),
		'digitalbridge_partnership_stat_2'       => array( 'label' => __( 'Stat 2 Value', 'digitalbridge' ), 'default' => '400+', 'type' => 'text' ),
		'digitalbridge_partnership_stat_2_label' => array( 'label' => __( 'Stat 2 Label', 'digitalbridge' ), 'default' => 'Eco-Resources', 'type' => 'text' ),
	);

	foreach ( $partnership_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_partnership',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   17. ANIMATIONS
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_animations', array(
		'title'    => __( '✨ Animations', 'digitalbridge' ),
		'priority' => 41,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_animations_enabled', array(
		'label'             => __( 'Enable Scroll Animations', 'digitalbridge' ),
		'section'           => 'digitalbridge_animations',
		'default'           => true,
		'sanitize_callback' => 'wp_validate_boolean',
		'control_type'      => 'checkbox',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_animation_speed', array(
		'label'             => __( 'Animation Speed', 'digitalbridge' ),
		'section'           => 'digitalbridge_animations',
		'default'           => '0.6',
		'description'       => __( 'Duration in seconds (e.g. 0.3 = fast, 0.6 = normal, 1.0 = slow)', 'digitalbridge' ),
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_animation_threshold', array(
		'label'             => __( 'Scroll Trigger Threshold', 'digitalbridge' ),
		'section'           => 'digitalbridge_animations',
		'default'           => '0.1',
		'description'       => __( '0.0 = trigger immediately, 0.5 = trigger at 50% visible, 1.0 = trigger when fully visible', 'digitalbridge' ),
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_animation_type', array(
		'label'             => __( 'Default Animation Type', 'digitalbridge' ),
		'section'           => 'digitalbridge_animations',
		'default'           => 'fade-in-up',
		'control_type'      => 'select',
		'choices'           => array(
			'fade-in-up'    => 'Fade In Up',
			'fade-in-down'  => 'Fade In Down',
			'fade-in-left'  => 'Fade In Left',
			'fade-in-right' => 'Fade In Right',
			'fade-in-scale' => 'Fade In Scale',
			'fade-in'       => 'Fade In Only',
		),
		'sanitize_callback' => 'sanitize_text_field',
	) );

	/* ============================================================
	   18. BRANDING
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_branding', array(
		'title'    => __( '🏷️ Branding', 'digitalbridge' ),
		'priority' => 42,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_brand_suffix', array(
		'label'             => __( 'Brand Suffix', 'digitalbridge' ),
		'section'           => 'digitalbridge_branding',
		'default'           => 'Bridge',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_favicon', array(
		'label'             => __( 'Favicon', 'digitalbridge' ),
		'section'           => 'digitalbridge_branding',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'control_type'      => 'image',
	) );

	/* ============================================================
	   19. NEWSLETTER SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_newsletter', array(
		'title'    => __( '📧 Newsletter Section', 'digitalbridge' ),
		'priority' => 43,
	) );

	$newsletter_fields = array(
		'digitalbridge_newsletter_heading'  => array( 'label' => __( 'Heading', 'digitalbridge' ), 'default' => 'Stay at the Forefront of Education', 'type' => 'textarea' ),
		'digitalbridge_newsletter_desc'     => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'Weekly insights delivered directly to your inbox. No fluff, just results of our ongoing research.', 'type' => 'textarea' ),
		'digitalbridge_newsletter_subtext'  => array( 'label' => __( 'Subtext', 'digitalbridge' ), 'default' => 'Join 12,000+ educational leaders worldwide.', 'type' => 'text' ),
	);

	foreach ( $newsletter_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_newsletter',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   20. PROJECTS / CASE STUDIES SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_projects', array(
		'title'    => __( '📁 Projects Section', 'digitalbridge' ),
		'priority' => 44,
	) );

	$projects_fields = array(
		'digitalbridge_projects_caption'  => array( 'label' => __( 'Caption/Label', 'digitalbridge' ), 'default' => 'Case Studies', 'type' => 'text' ),
		'digitalbridge_projects_heading'  => array( 'label' => __( 'Heading (HTML allowed)', 'digitalbridge' ), 'default' => 'Proven Results in <span style="color:var(--color-primary);">Publishing.</span>', 'type' => 'textarea' ),
		'digitalbridge_projects_link'     => array( 'label' => __( 'View All Button Text', 'digitalbridge' ), 'default' => 'View All Solutions', 'type' => 'text' ),
	);

	foreach ( $projects_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_projects',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   21. WHY CHOOSE US SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_why', array(
		'title'    => __( '✅ Why Choose Us Section', 'digitalbridge' ),
		'priority' => 45,
	) );

	$why_fields = array(
		'digitalbridge_why_label'     => array( 'label' => __( 'Section Label', 'digitalbridge' ), 'default' => 'Why DigitalBridge', 'type' => 'text' ),
		'digitalbridge_why_heading'   => array( 'label' => __( 'Heading (HTML allowed)', 'digitalbridge' ), 'default' => 'Not Just a Publisher—<span class="db-accent">A Curriculum Implementation Partner.</span>', 'type' => 'textarea' ),
		'digitalbridge_why_desc'      => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'We deliver learning resources that are curriculum-aligned, teacher-supported, and affordable.', 'type' => 'textarea' ),
	);

	foreach ( $why_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_why',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   22. RESOURCES CTA SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_resources_cta', array(
		'title'    => __( '📚 Resources CTA Section', 'digitalbridge' ),
		'priority' => 46,
	) );

	$resources_cta_fields = array(
		'digitalbridge_resources_cta_label'    => array( 'label' => __( 'Label', 'digitalbridge' ), 'default' => 'Knowledge Share', 'type' => 'text' ),
		'digitalbridge_resources_cta_heading'  => array( 'label' => __( 'Heading (HTML allowed)', 'digitalbridge' ), 'default' => 'Access our institutional <br />resource library.', 'type' => 'textarea' ),
		'digitalbridge_resources_cta_btn'      => array( 'label' => __( 'Button Text', 'digitalbridge' ), 'default' => 'Browse All Resources', 'type' => 'text' ),
		'digitalbridge_resources_cta_link'     => array( 'label' => __( 'Button Link', 'digitalbridge' ), 'default' => '/resources', 'type' => 'text' ),
	);

	foreach ( $resources_cta_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_resources_cta',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   23. ECOSYSTEM SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_ecosystem', array(
		'title'    => __( 'Ecosystem Section', 'digitalbridge' ),
		'priority' => 47,
	) );

	$ecosystem_fields = array(
		'digitalbridge_ecosystem_label'     => array( 'label' => __( 'Label', 'digitalbridge' ), 'default' => 'Part of Afrinoverse', 'type' => 'text' ),
		'digitalbridge_ecosystem_heading'   => array( 'label' => __( 'Heading (HTML allowed)', 'digitalbridge' ), 'default' => 'The Ecosystem of <span style="color:var(--color-primary);">Impact.</span>', 'type' => 'textarea' ),
		'digitalbridge_ecosystem_desc'      => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'DigitalBridge operates as a cornerstone of the Afrinoverse Ecosystem.', 'type' => 'textarea' ),
		'digitalbridge_ecosystem_features'  => array( 'label' => __( 'Features (one per line)', 'digitalbridge' ), 'default' => "Unified Logistics\nDigital Reach\nFintech Integration\nCultural Integrity", 'type' => 'textarea' ),
	);

	foreach ( $ecosystem_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_ecosystem',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   24. FEATURED BOOKS SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_books', array(
		'title'    => __( 'Featured Books Section', 'digitalbridge' ),
		'priority' => 48,
	) );

	$books_fields = array(
		'digitalbridge_books_caption'   => array( 'label' => __( 'Caption/Label', 'digitalbridge' ), 'default' => 'Products & Solutions', 'type' => 'text' ),
		'digitalbridge_books_heading'   => array( 'label' => __( 'Heading (HTML allowed)', 'digitalbridge' ), 'default' => 'Curriculum Resources <span class="db-accent">That Work.</span>', 'type' => 'textarea' ),
		'digitalbridge_books_link'      => array( 'label' => __( 'Browse Button Text', 'digitalbridge' ), 'default' => 'Browse All Media', 'type' => 'text' ),
	);

	foreach ( $books_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_books',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   25. BLOG PREVIEW SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_blog', array(
		'title'    => __( 'Blog Preview Section', 'digitalbridge' ),
		'priority' => 49,
	) );

	$blog_fields = array(
		'digitalbridge_blog_heading'    => array( 'label' => __( 'Heading', 'digitalbridge' ), 'default' => 'Latest Insights', 'type' => 'text' ),
		'digitalbridge_blog_desc'       => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'Exploring the intersection of technology, education, and publishing excellence.', 'type' => 'textarea' ),
		'digitalbridge_blog_link'       => array( 'label' => __( 'View All Button Text', 'digitalbridge' ), 'default' => 'View All Articles', 'type' => 'text' ),
	);

	foreach ( $blog_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_blog',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   26. PROCESS SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_process', array(
		'title'    => __( '🔄 Process Section', 'digitalbridge' ),
		'priority' => 50,
	) );

	$process_fields = array(
		'digitalbridge_process_caption'   => array( 'label' => __( 'Caption/Label', 'digitalbridge' ), 'default' => 'Our Methodology', 'type' => 'text' ),
		'digitalbridge_process_heading'   => array( 'label' => __( 'Heading (HTML allowed)', 'digitalbridge' ), 'default' => 'Precision from <br /><span class="db-accent">Research to Results.</span>', 'type' => 'textarea' ),
		'digitalbridge_process_desc'      => array( 'label' => __( 'Description', 'digitalbridge' ), 'default' => 'A systematic multi-stage workflow designed for institutional scaling and pedagogical integrity.', 'type' => 'textarea' ),
	);

	foreach ( $process_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_process',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   27. TESTIMONIALS SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_testimonials', array(
		'title'    => __( '💬 Testimonials Section', 'digitalbridge' ),
		'priority' => 51,
	) );

	$testimonials_fields = array(
		'digitalbridge_testimonials_label'     => array( 'label' => __( 'Section Label', 'digitalbridge' ), 'default' => 'Institutional Trust', 'type' => 'text' ),
		'digitalbridge_testimonials_title'     => array( 'label' => __( 'Title (HTML allowed)', 'digitalbridge' ), 'default' => 'Voices of <span class="db-accent">Innovation.</span>', 'type' => 'textarea' ),
		'digitalbridge_testimonials_subtitle'  => array( 'label' => __( 'Subtitle', 'digitalbridge' ), 'default' => 'Trusted by leading secondary and tertiary institutions to architect the digital future of literacy.', 'type' => 'textarea' ),
	);

	foreach ( $testimonials_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_testimonials',
			'default'           => $args['default'],
			'sanitize_callback' => ( strpos( $args['label'], 'HTML allowed' ) !== false ) ? 'wp_kses_post' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}

	/* ============================================================
	   28. STATS SECTION
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_stats', array(
		'title'    => __( '📊 Stats Section', 'digitalbridge' ),
		'priority' => 52,
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_stats_footer', array(
		'label'             => __( 'Footer Text (HTML allowed)', 'digitalbridge' ),
		'section'           => 'digitalbridge_stats',
		'default'           => 'Empowering individuals and institutions within the <span style="color:#fff;">Afrinoverse Ecosystem.</span>',
		'sanitize_callback' => 'wp_kses_post',
		'control_type'      => 'textarea',
	) );

	/* ============================================================
	   29. SERVICES SECTION (Additional Fields)
	   ============================================================ */
	db_customizer_field( $wp_customize, 'digitalbridge_services_caption', array(
		'label'             => __( 'Section Caption', 'digitalbridge' ),
		'section'           => 'digitalbridge_services_section',
		'default'           => 'Strategic Core',
		'sanitize_callback' => 'sanitize_text_field',
		'control_type'      => 'text',
	) );

	db_customizer_field( $wp_customize, 'digitalbridge_services_tagline', array(
		'label'             => __( 'Section Tagline', 'digitalbridge' ),
		'section'           => 'digitalbridge_services_section',
		'default'           => 'DigitalBridge infrastructure enables high-fidelity educational media distribution at scale.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'control_type'      => 'textarea',
	) );

	/* ============================================================
	   30. SEO SETTINGS
	   ============================================================ */
	$wp_customize->add_section( 'digitalbridge_seo', array(
		'title'    => __( 'SEO Settings', 'digitalbridge' ),
		'priority' => 60,
	) );

	$seo_fields = array(
		'digitalbridge_seo_homepage_title' => array(
			'label'     => __( 'Homepage SEO Title', 'digitalbridge' ),
			'default'   => 'DigitalBridge | Educational Publishing & Digital Literacy Hub in Africa',
			'type'      => 'text',
			'desc'      => __( 'Recommended: 50-60 characters', 'digitalbridge' ),
		),
		'digitalbridge_seo_homepage_desc' => array(
			'label'     => __( 'Homepage Meta Description', 'digitalbridge' ),
			'default'   => 'DigitalBridge is a specialized educational publishing hub within the Afrinoverse Ecosystem, delivering digital literacy, content innovation, and collaborative learning solutions across Africa.',
			'type'      => 'textarea',
			'desc'      => __( 'Recommended: 150-160 characters', 'digitalbridge' ),
		),
		'digitalbridge_seo_about_title' => array(
			'label'     => __( 'About Page SEO Title', 'digitalbridge' ),
			'default'   => 'About DigitalBridge | Our Mission, Team & Vision for Educational Innovation',
			'type'      => 'text',
		),
		'digitalbridge_seo_services_title' => array(
			'label'     => __( 'Services Page SEO Title', 'digitalbridge' ),
			'default'   => 'DigitalBridge Services | Digital Publishing, Curriculum & Learning Solutions',
			'type'      => 'text',
		),
		'digitalbridge_seo_resources_title' => array(
			'label'     => __( 'Resources Page SEO Title', 'digitalbridge' ),
			'default'   => 'DigitalBridge Resources | Educational Publications, Guides & Learning Materials',
			'type'      => 'text',
		),
		'digitalbridge_seo_insights_title' => array(
			'label'     => __( 'Insights Page SEO Title', 'digitalbridge' ),
			'default'   => 'DigitalBridge Insights | Education Technology Trends & Publishing Innovation',
			'type'      => 'text',
		),
		'digitalbridge_seo_contact_title' => array(
			'label'     => __( 'Contact Page SEO Title', 'digitalbridge' ),
			'default'   => 'Contact DigitalBridge | Partner With Us for Educational Innovation',
			'type'      => 'text',
		),
		'digitalbridge_og_default_image' => array(
			'label'     => __( 'Default Social Sharing Image', 'digitalbridge' ),
			'default'   => '',
			'type'      => 'text',
			'desc'      => __( 'URL for Open Graph/Twitter Card image (1200x630px recommended)', 'digitalbridge' ),
		),
		'digitalbridge_social_facebook' => array(
			'label'     => __( 'Facebook URL', 'digitalbridge' ),
			'default'   => '',
			'type'      => 'text',
		),
		'digitalbridge_social_twitter' => array(
			'label'     => __( 'Twitter/X URL', 'digitalbridge' ),
			'default'   => '',
			'type'      => 'text',
		),
		'digitalbridge_social_linkedin' => array(
			'label'     => __( 'LinkedIn URL', 'digitalbridge' ),
			'default'   => '',
			'type'      => 'text',
		),
		'digitalbridge_social_instagram' => array(
			'label'     => __( 'Instagram URL', 'digitalbridge' ),
			'default'   => '',
			'type'      => 'text',
		),
	);

	foreach ( $seo_fields as $id => $args ) {
		db_customizer_field( $wp_customize, $id, array(
			'label'             => $args['label'],
			'section'           => 'digitalbridge_seo',
			'default'           => $args['default'],
			'description'       => $args['desc'] ?? '',
			'sanitize_callback' => ( 'textarea' === $args['type'] ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
			'control_type'      => 'textarea' === $args['type'] ? 'textarea' : 'text',
		) );
	}
}
add_action( 'customize_register', 'digitalbridge_customizer_register' );
