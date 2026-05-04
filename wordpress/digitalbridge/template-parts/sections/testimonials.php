<?php
/**
 * Testimonials Section
 *
 * @package DigitalBridge
 */

$section_label = (isset($args['section_label']) && $args['section_label'] !== '') ? $args['section_label'] : get_theme_mod( 'digitalbridge_testimonials_label', __( 'Testimonials', 'digitalbridge' ) );
$section_title = (isset($args['section_title']) && $args['section_title'] !== '') ? $args['section_title'] : get_theme_mod( 'digitalbridge_testimonials_title', __( 'What Educators <span class="db-accent">Are Saying.</span>', 'digitalbridge' ) );

$default_testimonials = array(
	array(
		'quote'  => __( '"DigitalBridge textbooks made teaching digital literacy so much easier. The content is clear and students actually enjoy using them."', 'digitalbridge' ),
		'author' => __( 'Mrs. Adebayo O.', 'digitalbridge' ),
		'role'   => __( 'ICT Teacher, Lagos', 'digitalbridge' ),
	),
	array(
		'quote'  => __( '"The trade subject workbooks are well-structured. Our students can follow the practical steps without confusion."', 'digitalbridge' ),
		'author' => __( 'Mr. Emmanuel K.', 'digitalbridge' ),
		'role'   => __( 'Vocational Instructor, Abuja', 'digitalbridge' ),
	),
	array(
		'quote'  => __( '"Since adopting DigitalBridge resources, our students\' performance in practical exams has improved significantly."', 'digitalbridge' ),
		'author' => __( 'Dr. Funke A.', 'digitalbridge' ),
		'role'   => __( 'School Principal, Ibadan', 'digitalbridge' ),
	),
);
?>
<section id="testimonials" class="db-testimonials">
	<div class="db-container">
		<div class="db-testimonials__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $section_label ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $section_title ); ?></h2>
		</div>

		<div class="db-testimonials__grid">
			<?php foreach ( $default_testimonials as $i => $t ) : ?>
				<div class="db-testimonials__card glass-card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-testimonials__quote-mark">"</div>
					<p class="db-testimonials__quote-text"><?php echo esc_html( $t['quote'] ); ?></p>
					<div class="db-testimonials__author">
						<div>
							<div class="db-testimonials__author-name"><?php echo esc_html( $t['author'] ); ?></div>
							<div class="db-testimonials__author-role"><?php echo esc_html( $t['role'] ); ?></div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
