<?php
/**
 * Customizer CSS Generation
 *
 * @package DigitalBridge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate Dynamic CSS from Customizer Settings
 */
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
