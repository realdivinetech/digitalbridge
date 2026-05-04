<?php
/**
 * Who We Serve Section — Target audience cards
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : __( 'Our Audience', 'digitalbridge' );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : __( 'Who We <span class="db-accent">Serve.</span>', 'digitalbridge' );
$description = ( isset( $args['description'] ) && $args['description'] !== '' ) ? $args['description'] : __( 'We partner with the people and institutions shaping the future of education across Africa and beyond.', 'digitalbridge' );

$audiences = array(
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>',
		'title' => __( 'Educational Institutions', 'digitalbridge' ),
		'desc'  => __( 'Schools, universities, and training centres seeking to modernize their learning resources and delivery methods.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>',
		'title' => __( 'Authors & Content Creators', 'digitalbridge' ),
		'desc'  => __( 'Writers, educators, and subject matter experts who want to publish impactful, digitally-native educational content.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21"/></svg>',
		'title' => __( 'Government & Ministries', 'digitalbridge' ),
		'desc'  => __( 'Education ministries and policy makers driving large-scale curriculum reform and digital transformation initiatives.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.893 13.393l-1.135-1.135a2.252 2.252 0 01-.421-.585l-1.08-2.16a.414.414 0 00-.663-.107.827.827 0 01-.812.21l-1.273-.363a.89.89 0 00-.738 1.595l.587.39c.59.395.674 1.23.172 1.732l-.2.2c-.212.212-.33.498-.33.796v.41c0 .409-.11.809-.32 1.158l-1.315 2.191a2.11 2.11 0 01-1.81 1.025 1.055 1.055 0 01-1.055-1.055v-1.172c0-.92-.56-1.747-1.414-2.089l-.655-.261a2.25 2.25 0 01-1.383-2.46l.007-.042a2.25 2.25 0 01.29-.787l.09-.15a2.25 2.25 0 012.37-1.048l1.178.236a1.125 1.125 0 001.302-.795l.208-.73a1.125 1.125 0 00-.578-1.315l-.665-.332-.091.091a2.25 2.25 0 01-1.591.659h-.18c-.249 0-.487.1-.662.274a.931.931 0 01-1.458-1.137l1.411-2.353a2.25 2.25 0 00.286-.76m11.928 9.869A9 9 0 008.965 3.525m11.928 9.868A9 9 0 118.965 3.525"/></svg>',
		'title' => __( 'NGOs & Development Partners', 'digitalbridge' ),
		'desc'  => __( 'Organizations funding and implementing education programmes who need scalable, measurable digital solutions.', 'digitalbridge' ),
	),
);

if ( isset( $args['audiences'] ) && is_array( $args['audiences'] ) ) {
	$audiences = $args['audiences'];
}
?>
<section id="audience" class="db-audience">
	<div class="db-container">
		<div class="db-audience__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
			<p class="db-audience__desc"><?php echo esc_html( $description ); ?></p>
		</div>

		<div class="db-audience__grid">
			<?php foreach ( $audiences as $i => $audience ) : ?>
				<div class="db-audience__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-audience__card-icon">
						<?php echo $audience['icon']; ?>
					</div>
					<h3 class="db-audience__card-title"><?php echo esc_html( $audience['title'] ); ?></h3>
					<p class="db-audience__card-desc"><?php echo esc_html( $audience['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
