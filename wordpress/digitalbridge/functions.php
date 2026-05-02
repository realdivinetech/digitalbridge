<?php
/**
 * DigitalBridge functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package DigitalBridge
 * @since 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIGITALBRIDGE_VERSION', '2.1.0' );
define( 'DIGITALBRIDGE_DIR', get_template_directory() );
define( 'DIGITALBRIDGE_URI', get_template_directory_uri() );

/* ============================================================
   Theme Setup
   ============================================================ */
function digitalbridge_setup() {
	load_theme_textdomain( 'digitalbridge', DIGITALBRIDGE_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'elementor' ); // Added explicit Elementor support

	/* Custom Logo */
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	/* Custom Background */
	add_theme_support( 'custom-background', array(
		'default-color' => '#F8F9FA',
	) );

	/* Block Templates */
	add_theme_support( 'block-templates' );
	add_theme_support( 'block-template-parts' );

	register_nav_menus( array(
		'primary'   => esc_html__( 'Primary Menu', 'digitalbridge' ),
		'footer'    => esc_html__( 'Footer Menu', 'digitalbridge' ),
		'solutions' => esc_html__( 'Solutions Menu', 'digitalbridge' ),
		'mobile'    => esc_html__( 'Mobile Menu', 'digitalbridge' ),
	) );

	$GLOBALS['content_width'] = apply_filters( 'digitalbridge_content_width', 1200 );
}
add_action( 'after_setup_theme', 'digitalbridge_setup' );

/* ============================================================
   Security Headers & Cache Control
   ============================================================ */
function digitalbridge_send_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );

	if ( ! is_user_logged_in() ) {
		if ( is_search() ) {
			header( 'Cache-Control: no-cache, must-revalidate' );
		} elseif ( is_singular() || is_front_page() ) {
			header( 'Cache-Control: public, max-age=3600, must-revalidate' );
		} elseif ( is_archive() || is_home() ) {
			header( 'Cache-Control: public, max-age=1800, must-revalidate' );
		} else {
			header( 'Cache-Control: no-cache, must-revalidate' );
		}
	}
}
add_action( 'send_headers', 'digitalbridge_send_headers' );

/* ============================================================
   Google Fonts Loading (Dynamic based on Customizer)
   ============================================================ */
function digitalbridge_google_fonts_url() {
	$heading_font = get_theme_mod( 'digitalbridge_font_heading', 'Space Grotesk' );
	$body_font    = get_theme_mod( 'digitalbridge_font_body', 'Inter' );
	$mono_font    = get_theme_mod( 'digitalbridge_font_mono', 'JetBrains Mono' );

	$allowed_fonts = array( 'Inter', 'Space Grotesk', 'Poppins', 'Roboto', 'Outfit', 'DM Sans', 'Plus Jakarta Sans', 'Rubik', 'Work Sans', 'Epilogue', 'Nunito', 'Lato', 'Montserrat', 'Raleway', 'Oswald', 'Fira Sans', 'Karla', 'Syne', 'Playfair Display', 'Merriweather', 'Crimson Text', 'Libre Baskerville', 'JetBrains Mono', 'Clash Display', 'Instrument Serif' );

	$fonts = array_unique( array( $heading_font, $body_font, $mono_font, 'Instrument Serif' ) );

	$font_families = array();
	foreach ( $fonts as $font ) {
		$clean_name = sanitize_text_field( trim( $font ) );
		if ( ! in_array( $clean_name, $allowed_fonts, true ) ) {
			continue;
		}
		$encoded_name = str_replace( ' ', '+', $clean_name );
		if ( in_array( $clean_name, array( 'Inter', 'Space Grotesk', 'Poppins', 'Roboto', 'Outfit', 'DM Sans', 'Plus Jakarta Sans', 'Rubik', 'Work Sans', 'Epilogue', 'Nunito', 'Lato', 'Montserrat', 'Raleway', 'Oswald', 'Fira Sans', 'Karla', 'Syne' ), true ) ) {
			$font_families[] = $encoded_name . ':wght@300;400;500;600;700;800;900';
		} else {
			$font_families[] = $encoded_name . ':ital,wght@0,400;0,700;1,400;1,700';
		}
	}

	$font_query = implode( '&family=', $font_families );

	return esc_url_raw( 'https://fonts.googleapis.com/css2?family=' . $font_query . '&display=swap' );
}

/* ============================================================
   Google Fonts Preconnect
   ============================================================ */
function digitalbridge_font_preconnect() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'digitalbridge_font_preconnect', 1 );

/* ============================================================
   Styles & Scripts
   ============================================================ */
function digitalbridge_enqueue_scripts() {
	/* Google Fonts */
	wp_enqueue_style( 'digitalbridge-google-fonts', digitalbridge_google_fonts_url(), array(), null );

	/* Main stylesheet */
	wp_enqueue_style( 'digitalbridge-style', DIGITALBRIDGE_URI . '/assets/css/style.css', array(), DIGITALBRIDGE_VERSION );
	wp_enqueue_style( 'digitalbridge-overrides', DIGITALBRIDGE_URI . '/assets/css/overrides.css', array( 'digitalbridge-style' ), DIGITALBRIDGE_VERSION . '-final' );

	/* Dynamic CSS from Customizer */
	wp_add_inline_style( 'digitalbridge-style', digitalbridge_generate_custom_css() );

	/* Core scripts - always loaded */
	wp_enqueue_script( 'digitalbridge-navbar', DIGITALBRIDGE_URI . '/assets/js/navbar.js', array(), DIGITALBRIDGE_VERSION, true );
	wp_enqueue_script( 'digitalbridge-theme-toggle', DIGITALBRIDGE_URI . '/assets/js/theme-toggle.js', array(), DIGITALBRIDGE_VERSION, true );
	wp_enqueue_script( 'digitalbridge-scroll', DIGITALBRIDGE_URI . '/assets/js/scroll.js', array(), DIGITALBRIDGE_VERSION, true );
	wp_enqueue_script( 'digitalbridge-animations', DIGITALBRIDGE_URI . '/assets/js/animations.js', array(), DIGITALBRIDGE_VERSION, true );

	/* Localize animations settings */
	wp_localize_script( 'digitalbridge-animations', 'dbAnimationSettings', array(
		'enabled'   => get_theme_mod( 'digitalbridge_animations_enabled', true ),
		'speed'     => get_theme_mod( 'digitalbridge_animation_speed', '0.6' ),
		'threshold' => get_theme_mod( 'digitalbridge_animation_threshold', '0.1' ),
		'type'      => get_theme_mod( 'digitalbridge_animation_type', 'fade-in-up' ),
	) );

	/* Localize navigation strings */
	wp_localize_script( 'digitalbridge-navbar', 'dbNavStrings', array(
		'menuToggle' => esc_html__( 'Toggle menu', 'digitalbridge' ),
	) );

	/* Conditional scripts - load only where needed */
	$post_id = is_singular() ? get_queried_object_id() : 0;
	$post_content = $post_id ? get_post_field( 'post_content', $post_id ) : '';

	$has_testimonials = has_shortcode( $post_content, 'digitalbridge_testimonials' )
		|| is_front_page() || is_page_template( array( 'page-about.php', 'page-services.php' ) );
	$has_stats = has_shortcode( $post_content, 'digitalbridge_stats' )
		|| is_front_page() || is_page( 'about' );
	$has_contact = has_shortcode( $post_content, 'digitalbridge_contact' )
		|| is_page_template( 'page-contact.php' );
	$has_faq = has_shortcode( $post_content, 'digitalbridge_faq' )
		|| is_page_template( 'page-contact.php' ) || is_post_type_archive( 'db_faq' );
	$has_resource_search = is_page_template( 'page-resources.php' )
		|| is_post_type_archive( 'db_resource' );
	$has_newsletter = has_shortcode( $post_content, 'digitalbridge_newsletter' )
		|| is_front_page() || is_page_template( array( 'page-insights.php', 'page-contact.php' ) );

	if ( $has_testimonials ) {
		wp_enqueue_script( 'digitalbridge-testimonials', DIGITALBRIDGE_URI . '/assets/js/testimonials.js', array(), DIGITALBRIDGE_VERSION, true );
	}
	if ( $has_stats ) {
		wp_enqueue_script( 'digitalbridge-stats-counter', DIGITALBRIDGE_URI . '/assets/js/stats-counter.js', array(), DIGITALBRIDGE_VERSION, true );
	}
	if ( $has_contact ) {
		wp_enqueue_script( 'digitalbridge-contact-form', DIGITALBRIDGE_URI . '/assets/js/contact-form.js', array(), DIGITALBRIDGE_VERSION, true );
		wp_localize_script( 'digitalbridge-contact-form', 'dbContactStrings', array(
			'success'   => esc_html__( 'Message sent successfully!', 'digitalbridge' ),
			'error'     => esc_html__( 'An error occurred. Please try again.', 'digitalbridge' ),
			'network'   => esc_html__( 'Network error. Please try again.', 'digitalbridge' ),
			'timeout'   => esc_html__( 'Request timed out. Please try again.', 'digitalbridge' ),
		) );
	}
	if ( $has_resource_search ) {
		wp_enqueue_script( 'digitalbridge-resource-search', DIGITALBRIDGE_URI . '/assets/js/resource-search.js', array(), DIGITALBRIDGE_VERSION, true );
		wp_localize_script( 'digitalbridge-resource-search', 'dbResourceStrings', array(
			'noResults' => esc_html__( 'No resources found.', 'digitalbridge' ),
			'searching' => esc_html__( 'Searching...', 'digitalbridge' ),
		) );
	}
	if ( $has_faq ) {
		wp_enqueue_script( 'digitalbridge-faq', DIGITALBRIDGE_URI . '/assets/js/faq.js', array(), DIGITALBRIDGE_VERSION, true );
	}
	if ( $has_newsletter ) {
		wp_enqueue_script( 'digitalbridge-newsletter', DIGITALBRIDGE_URI . '/assets/js/newsletter.js', array(), DIGITALBRIDGE_VERSION, true );
		wp_localize_script( 'digitalbridge-newsletter', 'dbNewsletterStrings', array(
			'success'   => esc_html__( 'Successfully subscribed!', 'digitalbridge' ),
			'error'     => esc_html__( 'An error occurred. Please try again.', 'digitalbridge' ),
			'network'   => esc_html__( 'Network error. Please try again.', 'digitalbridge' ),
			'timeout'   => esc_html__( 'Request timed out. Please try again.', 'digitalbridge' ),
		) );
	}

	/* Main JS (calls init on all components) */
	$js_deps = array(
		'digitalbridge-navbar',
		'digitalbridge-theme-toggle',
		'digitalbridge-scroll',
		'digitalbridge-animations',
	);
	if ( $has_testimonials ) $js_deps[] = 'digitalbridge-testimonials';
	if ( $has_stats ) $js_deps[] = 'digitalbridge-stats-counter';
	if ( $has_contact ) $js_deps[] = 'digitalbridge-contact-form';
	if ( $has_resource_search ) $js_deps[] = 'digitalbridge-resource-search';
	if ( $has_faq ) $js_deps[] = 'digitalbridge-faq';
	if ( $has_newsletter ) $js_deps[] = 'digitalbridge-newsletter';

	wp_enqueue_script( 'digitalbridge-main', DIGITALBRIDGE_URI . '/assets/js/main.js', $js_deps, DIGITALBRIDGE_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'digitalbridge_enqueue_scripts' );

/* ============================================================
   Generate Dynamic CSS from Customizer Settings
   ============================================================ */
function digitalbridge_generate_custom_css() {
	$css = ':root{';

	/* Colors - validate color values - use defaults if empty */
	$primary   = sanitize_hex_color( get_theme_mod( 'digitalbridge_color_primary', '#EE6C4D' ) ) ?: '#EE6C4D';
	$secondary = sanitize_hex_color( get_theme_mod( 'digitalbridge_color_secondary', '#293241' ) ) ?: '#293241';
	$dark      = sanitize_hex_color( get_theme_mod( 'digitalbridge_color_dark', '#0D0D0D' ) ) ?: '#0D0D0D';
	$light     = sanitize_hex_color( get_theme_mod( 'digitalbridge_color_light', '#F8F9FA' ) ) ?: '#F8F9FA';
	$gray      = sanitize_hex_color( get_theme_mod( 'digitalbridge_color_gray', '#B8B8B8' ) ) ?: '#B8B8B8';
	$white     = sanitize_hex_color( get_theme_mod( 'digitalbridge_color_white', '#FFFFFF' ) ) ?: '#FFFFFF';
	$dark_bg   = sanitize_hex_color( get_theme_mod( 'digitalbridge_color_dark_bg', '#0D0D0D' ) ) ?: '#0D0D0D';
	$dark_surface_raw = get_theme_mod( 'digitalbridge_color_dark_surface', 'rgba(255,255,255,0.05)' );
	$dark_surface = preg_match( '/^rgba?\([^)]+\)$|^#[0-9a-f]{3,8}$/i', $dark_surface_raw ) ? $dark_surface_raw : 'rgba(255,255,255,0.05)';

	if ( ! $primary ) $primary = '#EE6C4D';
	if ( ! $secondary ) $secondary = '#293241';
	if ( ! $dark ) $dark = '#0D0D0D';
	if ( ! $light ) $light = '#F8F9FA';
	if ( ! $gray ) $gray = '#B8B8B8';
	if ( ! $white ) $white = '#FFFFFF';
	if ( ! $dark_bg ) $dark_bg = '#0D0D0D';

	$css .= "--color-primary:{$primary};";
	$css .= "--color-secondary:{$secondary};";
	$css .= "--color-dark:{$dark};";
	$css .= "--color-light:{$light};";
	$css .= "--color-gray:{$gray};";
	$css .= "--color-white:{$white};";
	$css .= "--color-accent:{$primary};";
	$css .= "--color-text:var(--text-primary);";
	$css .= "--color-text-light:var(--text-secondary);";
	$css .= "--color-brand-terracotta:{$primary};";
	$css .= "--color-brand-charcoal:{$dark};";
	$css .= "--color-brand-off-white:{$light};";
	$css .= "--color-brand-gray:{$gray};";

	/* Fonts - sanitize */
	$heading_font = esc_attr( get_theme_mod( 'digitalbridge_font_heading', 'Space Grotesk' ) );
	$body_font    = esc_attr( get_theme_mod( 'digitalbridge_font_body', 'Inter' ) );
	$mono_font    = esc_attr( get_theme_mod( 'digitalbridge_font_mono', 'JetBrains Mono' ) );

	$css .= "--font-sans:\"{$body_font}\",ui-sans-serif,system-ui,sans-serif;";
	$css .= "--font-display:\"{$heading_font}\",sans-serif;";
	$css .= "--font-mono:\"{$mono_font}\",ui-monospace,SFMono-Regular,monospace;";
	$css .= "--font-serif:\"Instrument Serif\",Georgia,serif;";
	$css .= "--header-height:80px;";
	$css .= "--radius-sm:8px;";
	$css .= "--radius-md:16px;";
	$css .= "--radius-lg:24px;";
	$css .= "--radius-xl:32px;";
	$css .= "--radius-full:9999px;";
	$css .= "--container-max:1280px;";
	$css .= "--transition-smooth:all 0.4s cubic-bezier(0.4, 0, 0.2, 1);";

	/* Typography - validate as numeric */
	$h1_size   = absint( get_theme_mod( 'digitalbridge_typo_h1_size', '80' ) );
	$h1_weight = absint( get_theme_mod( 'digitalbridge_typo_h1_weight', '700' ) );
	$h1_height = esc_attr( get_theme_mod( 'digitalbridge_typo_h1_height', '0.85' ) );
	$h2_size   = absint( get_theme_mod( 'digitalbridge_typo_h2_size', '56' ) );
	$h2_weight = absint( get_theme_mod( 'digitalbridge_typo_h2_weight', '700' ) );
	$h2_height = esc_attr( get_theme_mod( 'digitalbridge_typo_h2_height', '0.92' ) );
	$h3_size   = absint( get_theme_mod( 'digitalbridge_typo_h3_size', '40' ) );
	$h3_weight = absint( get_theme_mod( 'digitalbridge_typo_h3_weight', '700' ) );
	$h3_height = esc_attr( get_theme_mod( 'digitalbridge_typo_h3_height', '1.05' ) );
	$h4_size   = absint( get_theme_mod( 'digitalbridge_typo_h4_size', '32' ) );
	$h4_weight = absint( get_theme_mod( 'digitalbridge_typo_h4_weight', '700' ) );
	$h4_height = esc_attr( get_theme_mod( 'digitalbridge_typo_h4_height', '1.1' ) );
	$h5_size   = absint( get_theme_mod( 'digitalbridge_typo_h5_size', '24' ) );
	$h5_weight = absint( get_theme_mod( 'digitalbridge_typo_h5_weight', '700' ) );
	$h5_height = esc_attr( get_theme_mod( 'digitalbridge_typo_h5_height', '1.2' ) );
	$h6_size   = absint( get_theme_mod( 'digitalbridge_typo_h6_size', '20' ) );
	$h6_weight = absint( get_theme_mod( 'digitalbridge_typo_h6_weight', '700' ) );
	$h6_height = esc_attr( get_theme_mod( 'digitalbridge_typo_h6_height', '1.3' ) );
	$body_size = absint( get_theme_mod( 'digitalbridge_typo_body_size', '16' ) );
	$body_weight = absint( get_theme_mod( 'digitalbridge_typo_body_weight', '400' ) );
	$body_height = esc_attr( get_theme_mod( 'digitalbridge_typo_body_height', '1.625' ) );
	$letter_spacing = esc_attr( get_theme_mod( 'digitalbridge_typo_letter_spacing', '-0.02' ) );

	$css .= "--typo-h1-size:{$h1_size}px;";
	$css .= "--typo-h1-weight:{$h1_weight};";
	$css .= "--typo-h1-height:{$h1_height};";
	$css .= "--typo-h2-size:{$h2_size}px;";
	$css .= "--typo-h2-weight:{$h2_weight};";
	$css .= "--typo-h2-height:{$h2_height};";
	$css .= "--typo-h3-size:{$h3_size}px;";
	$css .= "--typo-h3-weight:{$h3_weight};";
	$css .= "--typo-h3-height:{$h3_height};";
	$css .= "--typo-h4-size:{$h4_size}px;";
	$css .= "--typo-h4-weight:{$h4_weight};";
	$css .= "--typo-h4-height:{$h4_height};";
	$css .= "--typo-h5-size:{$h5_size}px;";
	$css .= "--typo-h5-weight:{$h5_weight};";
	$css .= "--typo-h5-height:{$h5_height};";
	$css .= "--typo-h6-size:{$h6_size}px;";
	$css .= "--typo-h6-weight:{$h6_weight};";
	$css .= "--typo-h6-height:{$h6_height};";
	$css .= "--typo-body-size:{$body_size}px;";
	$css .= "--typo-body-weight:{$body_weight};";
	$css .= "--typo-body-height:{$body_height};";
	$css .= "--typo-letter-spacing:{$letter_spacing}em;";

	/* Layout - validate as numeric */
	$container      = absint( get_theme_mod( 'digitalbridge_container_width', '80' ) );
	$container_wide = absint( get_theme_mod( 'digitalbridge_container_wide', '90' ) );
	$section_pad    = absint( get_theme_mod( 'digitalbridge_section_padding', '8' ) );
	$radius_sm      = esc_attr( get_theme_mod( 'digitalbridge_border_radius_sm', '0.5' ) );
	$radius_md      = esc_attr( get_theme_mod( 'digitalbridge_border_radius_md', '1' ) );
	$radius_lg      = esc_attr( get_theme_mod( 'digitalbridge_border_radius_lg', '2' ) );
	$radius_xl      = esc_attr( get_theme_mod( 'digitalbridge_border_radius_xl', '2' ) );
	$radius_card    = esc_attr( get_theme_mod( 'digitalbridge_border_radius_card', '3' ) );

	$css .= "--max-width:{$container}rem;";
	$css .= "--max-wide:{$container_wide}rem;";
	$css .= "--section-padding:{$section_pad}rem;";
	$css .= "--radius-sm:{$radius_sm}rem;";
	$css .= "--radius-md:{$radius_md}rem;";
	$css .= "--radius-lg:{$radius_lg}rem;";
	$css .= "--radius-xl:{$radius_xl}rem;";
	$css .= "--radius-card:{$radius_card}rem;";

	/* Shadows - sanitize hex for rgba */
	$shadow_hex = sanitize_hex_color( $primary );
	$rgb = sscanf( $shadow_hex ?: '#EE6C4D', '#%02x%02x%02x' );
	$css .= "--shadow-premium:0 10px 40px rgba(0,0,0,0.05);";
	$css .= "--shadow-glow:0 0 30px rgba({$rgb[0]},{$rgb[1]},{$rgb[2]},0.25);";

	/* Transitions */
	$anim_speed = esc_attr( get_theme_mod( 'digitalbridge_animation_speed', '0.6' ) );
	$css .= "--transition-fast:0.2s;";
	$css .= "--transition-normal:0.3s;";
	$css .= "--transition-slow:0.5s;";
	$css .= "--transition-slower:0.7s;";
	$css .= "--transition-slowest:1s;";
	$css .= "--anim-speed:{$anim_speed}s;";

	$css .= '}';

	/* Dark mode overrides */
	$css .= ':where(.dark){';
	$css .= "--bg-body:{$dark_bg};";
	$css .= "--bg-surface:{$dark_surface};";
	$css .= "--bg-surface-light:rgba(255,255,255,0.1);";
	$css .= "--text-primary:#F8F9FA;";
	$css .= "--text-secondary:rgba(255,255,255,0.5);";
	$css .= "--text-muted:rgba(255,255,255,0.3);";
	$css .= "--border-color:rgba(255,255,255,0.1);";
	$css .= '}';

	$css .= ':where(:not(.dark)){';
	$css .= "--bg-body:{$light};";
	$css .= "--bg-surface:rgba(255,255,255,0.6);";
	$css .= "--bg-surface-light:rgba(255,255,255,0.4);";
	$css .= "--text-primary:{$dark};";
	$css .= "--text-secondary:rgba(13,13,13,0.5);";
	$css .= "--text-muted:rgba(13,13,13,0.3);";
	$css .= "--border-color:rgba(0,0,0,0.05);";
	$css .= '}';

	/* Typography classes using custom properties */
	$css .= 'h1,.heading-xl{font-family:var(--font-display);font-size:clamp(2.5rem,8vw,var(--typo-h1-size));font-weight:var(--typo-h1-weight);line-height:var(--typo-h1-height);letter-spacing:var(--typo-letter-spacing);}';
	$css .= 'h2,.heading-lg{font-family:var(--font-display);font-size:clamp(2rem,6vw,var(--typo-h2-size));font-weight:var(--typo-h2-weight);line-height:var(--typo-h2-height);letter-spacing:var(--typo-letter-spacing);}';
	$css .= 'h3,.heading-md{font-family:var(--font-display);font-size:clamp(1.5rem,4vw,var(--typo-h3-size));font-weight:var(--typo-h3-weight);line-height:var(--typo-h3-height);letter-spacing:var(--typo-letter-spacing);}';
	$css .= 'h4{font-family:var(--font-display);font-size:clamp(1.25rem,3vw,var(--typo-h4-size));font-weight:var(--typo-h4-weight);line-height:var(--typo-h4-height);letter-spacing:var(--typo-letter-spacing);}';
	$css .= 'h5{font-family:var(--font-display);font-size:clamp(1.125rem,2.5vw,var(--typo-h5-size));font-weight:var(--typo-h5-weight);line-height:var(--typo-h5-height);letter-spacing:var(--typo-letter-spacing);}';
	$css .= 'h6{font-family:var(--font-display);font-size:clamp(1rem,2vw,var(--typo-h6-size));font-weight:var(--typo-h6-weight);line-height:var(--typo-h6-height);letter-spacing:var(--typo-letter-spacing);}';
	$css .= 'body,p{font-family:var(--font-sans);font-size:var(--typo-body-size);font-weight:var(--typo-body-weight);line-height:var(--typo-body-height);}';

	/* Header overrides */
	$header_sticky = (bool) get_theme_mod( 'digitalbridge_header_sticky', true );
	if ( $header_sticky ) {
		$css .= '.db-navbar{position:sticky;top:0;z-index:var(--z-navbar);}';
	}

	$header_bg = sanitize_hex_color( get_theme_mod( 'digitalbridge_header_bg_color', '#F8F9FA' ) ) ?: '#F8F9FA';
	$header_text = sanitize_hex_color( get_theme_mod( 'digitalbridge_header_text_color', '#0D0D0D' ) ) ?: '#0D0D0D';
	$header_logo_size = absint( get_theme_mod( 'digitalbridge_header_logo_size', '40' ) );
	$header_transparent = (bool) get_theme_mod( 'digitalbridge_header_transparent', true );
	
	$css .= ".db-navbar{background:transparent !important;}";
	$css .= ".db-navbar__container{background:{$header_bg} !important;}";
	$css .= ".db-navbar__title,.db-navbar__link{color:{$header_text} !important;}";
	$css .= ".db-navbar__logo{width:{$header_logo_size}px;height:{$header_logo_size}px;}";
	if ( $header_transparent ) {
		$css .= '.db-navbar:not(.scrolled){background:transparent !important;}';
		$css .= '.db-navbar:not(.scrolled) .db-navbar__container{background:rgba(255,255,255,0.7) !important;backdrop-filter:blur(12px) !important;}';
		$css .= '.dark .db-navbar:not(.scrolled) .db-navbar__container{background:rgba(2,6,23,0.8) !important;border-color:rgba(255,255,255,0.1) !important;}';
	}

	/* Footer overrides */
	$footer_bg = sanitize_hex_color( get_theme_mod( 'digitalbridge_footer_bg_color', '#0D0D0D' ) ) ?: '#0D0D0D';
	$footer_text = sanitize_hex_color( get_theme_mod( 'digitalbridge_footer_text_color', '#FFFFFF' ) ) ?: '#FFFFFF';
	$footer_columns = absint( get_theme_mod( 'digitalbridge_footer_columns', '4' ) );
	$css .= ".db-footer{background:{$footer_bg};color:{$footer_text};}";
	$css .= ".db-footer__grid{grid-template-columns:repeat({$footer_columns},1fr);}";

	/* Hero overrides */
	$hero_bg = sanitize_hex_color( get_theme_mod( 'digitalbridge_hero_bg_color', '#F8F9FA' ) ) ?: '#F8F9FA';
	$hero_overlay_raw = get_theme_mod( 'digitalbridge_hero_overlay_color', 'rgba(238,108,77,0.05)' );
	$hero_overlay = preg_match( '/^rgba?\([^)]+\)$|^#[0-9a-f]{3,8}$/i', $hero_overlay_raw ) ? $hero_overlay_raw : 'rgba(238,108,77,0.05)';
	$css .= ".db-hero{background:{$hero_bg};}";
	$css .= ".db-hero__grid::before{background:{$hero_overlay};}";

	/* Animation speed */
	$anim_speed_val = esc_attr( get_theme_mod( 'digitalbridge_animation_speed', '0.6' ) );
	$css .= ".animate-on-scroll{transition-duration:{$anim_speed_val}s !important;}";

	return $css;
}

/* ============================================================
   Custom Image Sizes
   ============================================================ */
function digitalbridge_add_image_sizes() {
	add_image_size( 'db-hero', 1920, 1080, true );
	add_image_size( 'db-card', 600, 400, true );
	add_image_size( 'db-team', 400, 533, true );
	add_image_size( 'db-featured', 1200, 675, true );
	add_image_size( 'db-thumb', 200, 200, true );
	add_image_size( 'db-square', 600, 600, true );
}
add_action( 'after_setup_theme', 'digitalbridge_add_image_sizes' );

/* ============================================================
   Widget Areas
   ============================================================ */
function digitalbridge_widgets_init() {
	$widget_areas = array(
		array( 'id' => 'header-1', 'name' => 'Header', 'desc' => 'Widgets displayed in the header area.', 'class' => 'header-widget' ),
		array( 'id' => 'sidebar-1', 'name' => 'Sidebar', 'desc' => 'Default sidebar for posts and pages.', 'class' => 'sidebar-widget' ),
		array( 'id' => 'pre-footer-1', 'name' => 'Pre-Footer', 'desc' => 'Widgets displayed above the footer.', 'class' => 'pre-footer-widget' ),
		array( 'id' => 'footer-1', 'name' => 'Footer Column 1', 'desc' => 'First footer column.', 'class' => 'footer-widget' ),
		array( 'id' => 'footer-2', 'name' => 'Footer Column 2', 'desc' => 'Second footer column.', 'class' => 'footer-widget' ),
		array( 'id' => 'footer-3', 'name' => 'Footer Column 3', 'desc' => 'Third footer column.', 'class' => 'footer-widget' ),
		array( 'id' => 'footer-4', 'name' => 'Footer Column 4', 'desc' => 'Fourth footer column.', 'class' => 'footer-widget' ),
		array( 'id' => 'footer-bottom', 'name' => 'Footer Bottom', 'desc' => 'Widgets displayed in the footer bottom bar.', 'class' => 'footer-bottom-widget' ),
		array( 'id' => 'blog-sidebar', 'name' => 'Blog Sidebar', 'desc' => 'Sidebar for blog posts and archives.', 'class' => 'blog-widget' ),
	);

	foreach ( $widget_areas as $area ) {
		register_sidebar( array(
			'name'          => $area['name'],
			'id'            => $area['id'],
			'description'   => $area['desc'],
			'before_widget' => '<div class="widget ' . esc_attr( $area['class'] ) . '">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'digitalbridge_widgets_init' );

/* ============================================================
   Include Required Files
   ============================================================ */
require DIGITALBRIDGE_DIR . '/inc/customizer.php';
require DIGITALBRIDGE_DIR . '/inc/template-functions.php';
require DIGITALBRIDGE_DIR . '/inc/template-tags.php';
require DIGITALBRIDGE_DIR . '/inc/elementor-compatibility.php';
require DIGITALBRIDGE_DIR . '/inc/block-patterns.php';
require DIGITALBRIDGE_DIR . '/inc/seo.php';

/* ============================================================
   Excerpt Length & More
   ============================================================ */
function digitalbridge_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'digitalbridge_excerpt_length', 999 );

function digitalbridge_excerpt_more( $more ) {
	return '';
}
add_filter( 'excerpt_more', 'digitalbridge_excerpt_more' );

/* ============================================================
   Disable Emoji Scripts (we use clean design)
   ============================================================ */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* ============================================================
   Custom CSS Output from Theme Options
   ============================================================ */
function digitalbridge_output_custom_css() {
	$theme_options = get_option( 'dbcore_theme_options', array() );
	$custom_css    = $theme_options['custom_css'] ?? '';

	if ( ! empty( $custom_css ) ) {
		$clean_css = wp_strip_all_tags( $custom_css );
		$clean_css = preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $clean_css );
		$clean_css = preg_replace( '/url\s*\(\s*["\']?\s*javascript:/i', 'url(disabled:', $clean_css );
		$clean_css = preg_replace( '/expression\s*\(/i', '', $clean_css );
		wp_add_inline_style( 'digitalbridge-style', $clean_css );
	}
}
add_action( 'wp_enqueue_scripts', 'digitalbridge_output_custom_css', 20 );

/* ============================================================
   Admin Custom Styles
   ============================================================ */
function digitalbridge_admin_custom_styles() {
	echo '<style>
		#customize-controls .control-section-digitalbridge_colors .accordion-section-title { background: #EE6C4D; color: #fff; }
		#customize-controls .control-section-digitalbridge_colors .accordion-section-title:hover { background: #d45a3d; }
		#customize-controls .control-section-digitalbridge_typography .accordion-section-title { background: #293241; color: #fff; }
		#customize-controls .control-section-digitalbridge_fonts .accordion-section-title { background: #293241; color: #fff; }
		#customize-controls .control-section-digitalbridge_layout .accordion-section-title { background: #293241; color: #fff; }
		#customize-controls .control-section-digitalbridge_header .accordion-section-title { background: #0D0D0D; color: #fff; }
		#customize-controls .control-section-digitalbridge_footer_settings .accordion-section-title { background: #0D0D0D; color: #fff; }
	</style>';
}
add_action( 'customize_controls_print_styles', 'digitalbridge_admin_custom_styles' );

/* ============================================================
   Cached WP_Query Helper
   Wraps section queries with transient caching for performance.
   Cache invalidates on save_post, delete_post, or switch_theme.
   ============================================================ */
function digitalbridge_cached_query( $cache_key, $query_args, $ttl = HOUR_IN_SECONDS ) {
	$cached = get_transient( 'db_query_' . $cache_key );
	if ( false !== $cached && ! is_customize_preview() ) {
		return $cached;
	}

	$query = new WP_Query( $query_args );
	$posts = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$posts[] = array(
				'ID'            => get_the_ID(),
				'title'         => get_the_title(),
				'permalink'     => get_permalink(),
				'excerpt'       => get_the_excerpt(),
				'thumbnail_url' => get_the_post_thumbnail_url( get_the_ID(), 'db-card' ),
				'thumbnail'     => has_post_thumbnail() ? get_the_post_thumbnail( get_the_ID(), 'db-card', array( 'loading' => 'lazy' ) ) : '',
				'date'          => get_the_date( 'F j, Y' ),
				'categories'    => get_the_category(),
				'meta'          => get_post_meta( get_the_ID() ),
			);
		}
		wp_reset_postdata();
	}

	set_transient( 'db_query_' . $cache_key, $posts, $ttl );
	return $posts;
}

function digitalbridge_invalidate_query_cache( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	$known_keys = array(
		'blog_preview',
		'featured_books',
		'services',
		'testimonials',
		'stats',
		'case_studies',
		'faq',
		'offices',
		'process',
		'features',
		'team',
		'roadmap',
		'resources',
	);

	foreach ( $known_keys as $key ) {
		delete_transient( 'db_query_' . $key );
	}
	delete_transient( 'dbcore_manifest_preview' );
}
add_action( 'save_post', 'digitalbridge_invalidate_query_cache' );
add_action( 'delete_post', 'digitalbridge_invalidate_query_cache' );
add_action( 'switch_theme', 'digitalbridge_invalidate_query_cache' );

/* ============================================================
   SEO Meta Tags (Open Graph, Twitter Cards)
   ============================================================ */
/* ============================================================
   Section Shortcodes
   ============================================================ */
function digitalbridge_process_shortcode() {
	ob_start();
	get_template_part( 'template-parts/sections/process' );
	return ob_get_clean();
}
add_shortcode( 'digitalbridge_process', 'digitalbridge_process_shortcode' );

function digitalbridge_impact_shortcode() {
	ob_start();
	get_template_part( 'template-parts/sections/impact' );
	return ob_get_clean();
}
add_shortcode( 'digitalbridge_impact', 'digitalbridge_impact_shortcode' );

function digitalbridge_spotlight_shortcode() {
	ob_start();
	get_template_part( 'template-parts/sections/spotlight' );
	return ob_get_clean();
}
add_shortcode( 'digitalbridge_spotlight', 'digitalbridge_spotlight_shortcode' );

function digitalbridge_output_seo_meta() {
	if ( is_admin() ) return;

	$og_type    = 'website';
	$og_title   = get_bloginfo( 'name' );
	$og_desc    = get_bloginfo( 'description' );
	$og_url     = home_url( '/' );
	$og_image   = get_theme_mod( 'digitalbridge_og_default_image', '' );
	$site_name  = get_bloginfo( 'name' );

	if ( is_singular() ) {
		global $post;
		$og_type  = 'article';
		$og_title = get_the_title( $post );
		$og_desc  = wp_trim_words( get_the_excerpt( $post ), 30 );
		$og_url   = get_permalink( $post );

		if ( has_post_thumbnail( $post ) ) {
			$og_image = get_the_post_thumbnail_url( $post, 'large' );
		}
	} elseif ( is_archive() || is_search() ) {
		$og_title = wp_get_document_title();
		$og_desc  = is_category() ? category_description() : wp_trim_words( get_the_archive_description(), 30 );
	}

	$og_image = $og_image ?: get_theme_mod( 'digitalbridge_og_default_image', '' );
	if ( ! $og_image ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$og_image = wp_get_attachment_image_url( $logo_id, 'large' );
		}
	}

	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $og_desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $og_url ) . '">' . "\n";
	if ( $og_image ) {
		echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
		echo '<meta property="og:image:width" content="1200">' . "\n";
		echo '<meta property="og:image:height" content="630">' . "\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $og_title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $og_desc ) . '">' . "\n";
	if ( $og_image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'digitalbridge_output_seo_meta', 5 );
