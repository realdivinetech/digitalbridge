<?php
/**
 * Resources List Section — Imported from Resources Page
 *
 * @package DigitalBridge
 */

$default_resources = array(
	array(
		'title' => __( 'Digital Transformation Playbook 2026', 'digitalbridge' ),
		'excerpt' => __( 'A comprehensive guide to digital learning transformation.', 'digitalbridge' ),
		'type' => 'Whitepaper',
		'category' => 'Strategy',
		'filesize' => '4.2 MB',
		'image' => 'https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=400',
	),
	array(
		'title' => __( 'The Future of Pedagogy in Africa', 'digitalbridge' ),
		'excerpt' => __( 'Research report on pedagogical innovations.', 'digitalbridge' ),
		'type' => 'e-Book',
		'category' => 'Research',
		'filesize' => '8.1 MB',
		'image' => 'https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?auto=format&fit=crop&q=80&w=400',
	),
);
?>
<section id="resources" class="db-resources-list">
	<div class="db-container">
		<div class="db-resources-list__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php esc_html_e( 'Learning Library', 'digitalbridge' ); ?></span>
			<h2 class="heading-lg"><?php esc_html_e( 'Curriculum & <span class="db-accent">Tech Resources.</span>', 'digitalbridge' ); ?></h2>
		</div>

		<div class="db-resources__grid">
			<?php foreach ( $default_resources as $r ) : ?>
				<article class="db-resource-card animate-on-scroll animate-fade-in-up">
					<div class="db-resource-card__image">
						<img src="<?php echo esc_url( $r['image'] ); ?>" alt="<?php echo esc_attr( $r['title'] ); ?>">
						<div class="db-resource-card__category"><?php echo esc_html( $r['category'] ); ?></div>
					</div>
					<div class="db-resource-card__body">
						<div class="db-resource-card__meta">
							<span class="db-resource-card__type"><?php echo esc_html( $r['type'] ); ?></span>
							<span class="db-resource-card__filesize">PDF &bull; <?php echo esc_html( $r['filesize'] ); ?></span>
						</div>
						<h3 class="db-resource-card__title"><?php echo esc_html( $r['title'] ); ?></h3>
						<p class="db-resource-card__desc"><?php echo esc_html( $r['excerpt'] ); ?></p>
						<div class="db-resource-card__footer">
							<a href="#contact" class="db-resource-card__download-btn">
								<span class="db-resource-card__download-text"><?php esc_html_e( 'Download Resource', 'digitalbridge' ); ?></span>
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
							</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
