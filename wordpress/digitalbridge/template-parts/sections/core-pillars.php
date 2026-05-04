<?php
/**
 * Core Pillars Section — The foundational pillars of DigitalBridge
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : __( 'Our Foundation', 'digitalbridge' );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : __( 'Built on Four <span class="db-accent">Core Pillars.</span>', 'digitalbridge' );

$pillars = array(
	array(
		'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>',
		'title' => __( 'Digital Publishing', 'digitalbridge' ),
		'desc'  => __( 'Transforming static textbooks into immersive, interactive digital learning experiences with embedded assessments.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>',
		'title' => __( 'Curriculum Innovation', 'digitalbridge' ),
		'desc'  => __( 'Modernizing educational frameworks to align with 21st-century skills and competency-based learning models.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/></svg>',
		'title' => __( 'Knowledge Systems', 'digitalbridge' ),
		'desc'  => __( 'Building scalable infrastructure for content distribution, ensuring resources reach learners everywhere.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>',
		'title' => __( 'Community Impact', 'digitalbridge' ),
		'desc'  => __( 'Partnering with institutions, educators, and governments to drive measurable educational transformation at scale.', 'digitalbridge' ),
	),
);

if ( isset( $args['pillars'] ) && is_array( $args['pillars'] ) ) {
	$pillars = $args['pillars'];
}
?>
<section id="pillars" class="db-pillars">
	<div class="db-container">
		<div class="db-pillars__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
		</div>

		<div class="db-pillars__grid">
			<?php foreach ( $pillars as $i => $pillar ) : ?>
				<div class="db-pillars__card glass-card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-pillars__card-icon">
						<?php echo $pillar['icon']; ?>
					</div>
					<h3 class="db-pillars__card-title"><?php echo esc_html( $pillar['title'] ); ?></h3>
					<p class="db-pillars__card-desc"><?php echo esc_html( $pillar['desc'] ); ?></p>
					<div class="db-pillars__card-number"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
