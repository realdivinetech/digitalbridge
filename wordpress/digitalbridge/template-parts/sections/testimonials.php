<?php
/**
 * Testimonials Section Template Part (from CPT)
 *
 * @package DigitalBridge
 */

$testimonials = digitalbridge_cached_query( 'testimonials', array(
	'post_type'              => 'db_testimonial',
	'posts_per_page'         => -1,
	'orderby'                => 'date',
	'order'                  => 'ASC',
	'post_status'            => 'publish',
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
), 2 * HOUR_IN_SECONDS );

$section_label = (isset($args['section_label']) && $args['section_label'] !== '') ? $args['section_label'] : get_theme_mod( 'digitalbridge_testimonials_label', __( 'Institutional Trust', 'digitalbridge' ) );
$section_title = (isset($args['section_title']) && $args['section_title'] !== '') ? $args['section_title'] : get_theme_mod( 'digitalbridge_testimonials_title', __( 'Voices of <span style="color:var(--color-primary);font-style:italic;">Innovation.</span>', 'digitalbridge' ) );
$section_subtitle = (isset($args['section_subtitle']) && $args['section_subtitle'] !== '') ? $args['section_subtitle'] : get_theme_mod( 'digitalbridge_testimonials_subtitle', __( 'Trusted by leading secondary and tertiary institutions to architect the digital future of literacy.', 'digitalbridge' ) );

$default_testimonials = array(
	array(
		'quote'  => __( 'DigitalBridge transformed our school\'s curriculum delivery. Their digital platforms are intuitive and highly impactful for our students.', 'digitalbridge' ),
		'author' => 'Dr. Sarah Adeyemi',
		'role'   => __( 'Principal, Premiere Academy', 'digitalbridge' ),
		'image'  => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200',
	),
	array(
		'quote'  => __( 'The editorial quality of their physical books is world-class. It\'s refreshing to see such high standards in educational publishing.', 'digitalbridge' ),
		'author' => 'James Okoro',
		'role'   => __( 'Educational Consultant', 'digitalbridge' ),
		'image'  => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200',
	),
	array(
		'quote'  => __( 'Scaling our learning resources across multiple regions was only possible through DigitalBridge\'s innovative distribution network.', 'digitalbridge' ),
		'author' => 'Funmi Williams',
		'role'   => __( 'Director of Studies, Global Schools Network', 'digitalbridge' ),
		'image'  => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=200',
	),
);
?>
<section class="db-testimonials">
	<div class="db-testimonials__bg-orb--top"></div>
	<div class="db-testimonials__bg-orb--bottom"></div>

	<div class="db-container">
		<div class="db-testimonials__grid">
			<div class="db-testimonials__sidebar animate-on-scroll animate-fade-in-left">
				<span class="caption-mono"><?php echo esc_html( $section_label ); ?></span>
				<h2 class="heading-lg"><?php echo wp_kses_post( $section_title ); ?></h2>
				<p class="text-gray dark:text-white/40 font-medium mb-10"><?php echo esc_html( $section_subtitle ); ?></p>
				<div class="db-testimonials__dots" role="tablist">
					<?php
					$count = ! empty( $testimonials ) ? count( $testimonials ) : count( $default_testimonials );
					for ( $i = 0; $i < $count; $i++ ) : ?>
						<button type="button" class="db-testimonials__dot <?php echo 0 === $i ? 'db-testimonials__dot--active' : 'db-testimonials__dot--inactive'; ?>" data-index="<?php echo esc_attr( $i ); ?>" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php printf( esc_attr__( 'Go to testimonial %d', 'digitalbridge' ), $i + 1 ); ?>"></button>
					<?php endfor; ?>
				</div>
			</div>

			<div class="db-testimonials__carousel">
				<?php
				$i = 0;
				if ( ! empty( $testimonials ) ) :
					foreach ( $testimonials as $post_data ) :
						$quote  = $post_data['meta']['_db_testimonial_quote'][0] ?? '';
						$author = ( $post_data['meta']['_db_testimonial_author'][0] ?? '' ) ?: $post_data['title'];
						$role   = $post_data['meta']['_db_testimonial_role'][0] ?? '';
						$image  = get_the_post_thumbnail_url( $post_data['ID'], 'db-thumb' ) ?: '';
						?>
						<div class="db-testimonials__slide <?php echo 0 === $i ? 'db-testimonials__slide--active' : ''; ?>">
							<div class="db-testimonials__card glass-card">
								<svg class="db-testimonials__quote-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
								<p class="db-testimonials__quote-text">"<?php echo esc_html( $quote ?: $post_data['excerpt'] ); ?>"</p>
								<div class="db-testimonials__author">
									<?php if ( $image ) : ?>
										<div class="db-testimonials__author-image"><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $author ); ?>" loading="lazy"></div>
									<?php else : ?>
										<div class="db-testimonials__author-image" style="background:var(--color-primary);"></div>
									<?php endif; ?>
									<div>
										<div class="db-testimonials__author-name"><?php echo esc_html( $author ); ?></div>
										<div class="db-testimonials__author-role"><?php echo esc_html( $role ); ?></div>
									</div>
								</div>
							</div>
						</div>
						<?php
						$i++;
					endforeach;
				else :
					foreach ( $default_testimonials as $idx => $t ) : ?>
						<div class="db-testimonials__slide <?php echo 0 === $idx ? 'db-testimonials__slide--active' : ''; ?>">
							<div class="db-testimonials__card glass-card">
								<svg class="db-testimonials__quote-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
								<p class="db-testimonials__quote-text">"<?php echo esc_html( $t['quote'] ); ?>"</p>
								<div class="db-testimonials__author">
									<div class="db-testimonials__author-image"><img src="<?php echo esc_url( $t['image'] ); ?>" alt="<?php echo esc_attr( $t['author'] ); ?>" loading="lazy"></div>
									<div>
										<div class="db-testimonials__author-name"><?php echo esc_html( $t['author'] ); ?></div>
										<div class="db-testimonials__author-role"><?php echo esc_html( $t['role'] ); ?></div>
									</div>
								</div>
							</div>
						</div>
					<?php endforeach;
				endif;
				?>
			</div>
		</div>
	</div>
</section>
