<?php
/**
 * Page Header Template Part
 *
 * @param array $args {
 *     @type string $caption  Caption text
 *     @type string $title    Title (can contain HTML)
 *     @type string $subtitle Subtitle text
 * }
 * @package DigitalBridge
 */

$caption  = isset( $args['caption'] ) ? $args['caption'] : '';
$title    = isset( $args['title'] ) ? $args['title'] : '';
$subtitle = isset( $args['subtitle'] ) ? $args['subtitle'] : '';
?>
<div class="db-page-header">
	<div class="db-page-header__grid"></div>
	<div class="db-page-header__content container">
		<div class="db-page-header__inner">
			<div class="db-page-header__breadcrumbs">
				<?php digitalbridge_the_breadcrumbs(); ?>
			</div>
			<?php if ( $caption ) : ?>
				<span class="db-page-header__caption caption-mono"><?php echo wp_kses_post( $caption ); ?></span>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h1 class="db-page-header__title"><?php echo wp_kses_post( $title ); ?></h1>
			<?php endif; ?>
			<?php if ( $subtitle ) : ?>
				<p class="db-page-header__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="db-page-header__orb--top"></div>
	<div class="db-page-header__orb--bottom"></div>
</div>
