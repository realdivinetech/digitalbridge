<?php
/**
 * Detailed Services Section — Imported from Services Page
 *
 * @package DigitalBridge
 */

$details = array(
	array(
		'title' => __( 'Digital Publishing Architecture', 'digitalbridge' ),
		'desc' => __( 'We don\'t just convert PDF to EPUB. We build immersive learning experiences. Our architecture supports embedded assessments, interactive diagrams, and fluid layout delivery across all mobile and web platforms.', 'digitalbridge' ),
		'features' => array( __( 'Interactive E-book Development', 'digitalbridge' ), __( 'Content Security & DRM', 'digitalbridge' ), __( 'Cross-Platform Optimization', 'digitalbridge' ), __( 'Embedded Multimedia', 'digitalbridge' ) ),
		'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=1000',
	),
	array(
		'title' => __( 'Curriculum Modernization', 'digitalbridge' ),
		'desc' => __( 'Working with leading educators, we redefine content for the digital-first student. Our curriculum resources are designed to improve retention by 40% through cognitive-load balancing and visual storytelling.', 'digitalbridge' ),
		'features' => array( __( 'Subject Matter Expert Review', 'digitalbridge' ), __( 'Pedagogical Alignment', 'digitalbridge' ), __( 'Visual Asset Creation', 'digitalbridge' ), __( 'Teacher Support Guides', 'digitalbridge' ) ),
		'image' => 'https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?auto=format&fit=crop&q=80&w=1000',
	),
);
?>
<section id="detailed-solutions" class="db-detailed-services">
	<div class="db-container">
		<div class="db-detailed-services__list">
			<?php foreach ( $details as $i => $d ) : ?>
				<div class="db-detailed-services__item <?php echo 0 === $i % 2 ? '' : 'db-detailed-services__item--reverse'; ?>">
					<div class="db-detailed-services__item-text animate-on-scroll animate-fade-in-left">
						<h2 class="db-detailed-services__item-title"><?php echo esc_html( $d['title'] ); ?></h2>
						<p class="db-detailed-services__item-desc"><?php echo esc_html( $d['desc'] ); ?></p>
						<ul class="db-detailed-services__item-features">
							<?php foreach ( $d['features'] as $f ) : ?>
								<li>
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
									<?php echo esc_html( $f ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
					<div class="db-detailed-services__item-image animate-on-scroll animate-fade-in-right">
						<img src="<?php echo esc_url( $d['image'] ); ?>" alt="<?php echo esc_attr( $d['title'] ); ?>" loading="lazy">
						<div class="db-detailed-services__item-image-tint"></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
