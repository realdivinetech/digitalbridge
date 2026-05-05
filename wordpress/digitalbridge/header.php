<?php
/**
 * The header for our theme
 *
 * @package DigitalBridge
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php echo esc_attr( get_bloginfo( 'charset' ) ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php
	$theme_options = get_option( 'dbcore_theme_options', array() );
	$enable_dark_mode = ! empty( $theme_options['enable_dark_mode'] ) ? 'true' : 'false';
	echo 'data-dark-mode-enabled="' . esc_attr( $enable_dark_mode ) . '"';
?>>
<?php wp_body_open(); ?>

<div id="page" class="site db-page-transition">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to main content', 'digitalbridge' ); ?></a>

	<?php get_template_part( 'template-parts/header/navbar' ); ?>

	<div id="content" class="site-content">
