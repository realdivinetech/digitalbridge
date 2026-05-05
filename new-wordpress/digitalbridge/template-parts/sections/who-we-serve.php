<?php
/**
 * Who We Serve Section
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : __( 'Target Ecosystem', 'digitalbridge' );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : __( 'Who We <span class="db-accent">Serve.</span>', 'digitalbridge' );

$audiences = array(
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>',
		'title' => __( 'Primary & Secondary Schools', 'digitalbridge' ),
		'desc'  => __( 'Equipping schools with curriculum-aligned digital and vocational learning systems.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>',
		'title' => __( 'Teachers & Educators', 'digitalbridge' ),
		'desc'  => __( 'Empowering educators with modern teaching tools and professional capacity building.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814"/></svg>',
		'title' => __( 'Students & Learners', 'digitalbridge' ),
		'desc'  => __( 'Providing students with the skills, knowledge, and confidence to thrive in a digital economy.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
		'title' => __( 'Government & Education Partners', 'digitalbridge' ),
		'desc'  => __( 'Collaborating with stakeholders to scale high-impact educational interventions.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
		'title' => __( 'NGOs & Development Organizations', 'digitalbridge' ),
		'desc'  => __( 'Partnering with organizations focused on literacy, empowerment, and social impact.', 'digitalbridge' ),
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
		</div>

		<div class="db-audience__grid">
			<?php foreach ( $audiences as $i => $audience ) : ?>
				<div class="db-audience__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-audience__card-icon">
						<?php echo wp_kses( $audience['icon'], digitalbridge_kses_svg() ); ?>
					</div>
					<h3 class="db-audience__card-title"><?php echo esc_html( $audience['title'] ); ?></h3>
					<p class="db-audience__card-desc"><?php echo esc_html( $audience['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
