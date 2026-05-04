<?php
/**
 * Template Functions
 *
 * @package DigitalBridge
 */

/**
 * Allowed HTML tags for inline SVG icons.
 */
function digitalbridge_kses_svg() {
	return array(
		'svg'      => array(
			'width'            => true,
			'height'           => true,
			'viewBox'          => true,
			'viewbox'          => true,
			'fill'             => true,
			'stroke'           => true,
			'stroke-width'     => true,
			'stroke-linecap'   => true,
			'stroke-linejoin'  => true,
			'xmlns'            => true,
			'aria-hidden'      => true,
			'role'             => true,
			'class'            => true,
			'style'            => true,
		),
		'path'     => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true ),
		'circle'   => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
		'rect'     => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
		'line'     => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true, 'stroke-width' => true ),
		'polyline' => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
		'polygon'  => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
	);
}

/**
 * Get service icon SVG by index
 */
function digitalbridge_get_service_icon( $index ) {
	$icons = array(
		'<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
		'<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/></svg>',
		'<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
		'<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
		'<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
		'<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>',
	);
	return isset( $icons[ $index ] ) ? $icons[ $index ] : $icons[0];
}

/**
 * Render a resource card
 */
function digitalbridge_render_resource_card( $title, $desc, $type, $category, $filesize, $image ) {
	$icon_map = array(
		'Whitepaper' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
		'e-Book' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
		'Case Study' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
		'Guide' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
	);
	$icon = isset( $icon_map[ $type ] ) ? $icon_map[ $type ] : $icon_map['Guide'];
	?>
	<article class="db-resource-card" data-search="<?php echo esc_attr( strtolower( $title . ' ' . $desc . ' ' . $type . ' ' . $category ) ); ?>">
		<div class="db-resource-card__image">
			<?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>"><?php endif; ?>
			<div class="db-resource-card__icon"><?php echo wp_kses( $icon, digitalbridge_kses_svg() ); ?></div>
			<div class="db-resource-card__category"><?php echo esc_html( $category ); ?></div>
		</div>
		<div class="db-resource-card__body">
			<div class="db-resource-card__meta">
				<span class="db-resource-card__type"><?php echo esc_html( $type ); ?></span>
				<span class="db-resource-card__filesize">PDF &bull; <?php echo esc_html( $filesize ); ?></span>
			</div>
			<h3 class="db-resource-card__title"><?php echo esc_html( $title ); ?></h3>
			<p class="db-resource-card__desc"><?php echo esc_html( wp_trim_words( $desc, 15 ) ); ?></p>
			<div class="db-resource-card__footer">
				<button class="db-resource-card__download-btn" data-title="<?php echo esc_attr( $title ); ?>">
					<span class="db-resource-card__download-text"><?php esc_html_e( 'Download Resource', 'digitalbridge' ); ?></span>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
				</button>
			</div>
		</div>
	</article>
	<?php
}

/**
 * Render a FAQ item
 */
function digitalbridge_render_faq_item( $question, $answer, $is_open = false ) {
	?>
	<div class="db-faq__item <?php echo $is_open ? 'db-faq__item--open' : ''; ?>">
		<button type="button" class="db-faq__item-question" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
			<span><?php echo esc_html( $question ); ?></span>
			<div class="db-faq__item-toggle">
				<svg class="db-faq__item-icon--plus" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
				<svg class="db-faq__item-icon--minus" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="<?php echo $is_open ? '' : 'display:none;'; ?>"><line x1="5" y1="12" x2="19" y2="12"/></svg>
			</div>
		</button>
		<div class="db-faq__item-answer" style="<?php echo $is_open ? '' : 'max-height:0;overflow:hidden;'; ?>">
			<div class="db-faq__item-answer-inner"><?php echo wp_kses_post( $answer ); ?></div>
		</div>
	</div>
	<?php
}

/**
 * Render an office card
 */
function digitalbridge_render_office_card( $city, $region, $address, $email, $image ) {
	?>
	<div class="db-office-card animate-on-scroll animate-fade-in-up">
		<div class="db-office-card__image">
			<?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $city ); ?>"><?php endif; ?>
			<div class="db-office-card__image-tint"></div>
		</div>
		<div class="db-office-card__content">
			<span class="db-office-card__region"><?php echo esc_html( $region ); ?></span>
			<h3 class="db-office-card__city"><?php echo esc_html( $city ); ?></h3>
			<p class="db-office-card__address"><?php echo esc_html( $address ); ?></p>
			<a href="mailto:<?php echo esc_attr( $email ); ?>" class="db-office-card__email"><?php echo esc_html( $email ); ?></a>
		</div>
	</div>
	<?php
}
