<?php
/**
 * Philosophy Section Template Part
 *
 * @package DigitalBridge
 */

$title = isset($args['title']) ? $args['title'] : __( 'Our Core Philosophy', 'digitalbridge' );
$desc = isset($args['description']) ? $args['description'] : __( 'We believe that education is the fundamental bridge to the future. In an era of rapid digital transformation, the way we consume, process, and share knowledge must evolve. Our philosophy blends the tactile permanence of physical books with the infinite reach of digital platforms.', 'digitalbridge' );
?>
<section class="db-philosophy">
	<div class="db-container">
		<div class="db-philosophy__grid">
			<div class="animate-on-scroll animate-fade-in-left">
				<h2 class="db-philosophy__title"><?php echo esc_html( $title ); ?></h2>
				<p class="db-philosophy__desc"><?php echo esc_html( $desc ); ?></p>
				<div class="db-philosophy__values">
					<?php
					$values = array(
						array( 'title' => __( 'Inclusion', 'digitalbridge' ), 'desc' => __( 'Crafting resources that reach rural and urban learners alike.', 'digitalbridge' ) ),
						array( 'title' => __( 'Innovation', 'digitalbridge' ), 'desc' => __( 'Constantly iterating on how content is delivered and absorbed.', 'digitalbridge' ) ),
						array( 'title' => __( 'Integrity', 'digitalbridge' ), 'desc' => __( 'Upholding the highest editorial and ethical standards.', 'digitalbridge' ) ),
						array( 'title' => __( 'Impact', 'digitalbridge' ), 'desc' => __( 'Measuring success by the progress of the students we serve.', 'digitalbridge' ) ),
					);
					foreach ( $values as $v ) : ?>
						<div class="db-philosophy__value">
							<h4 class="db-philosophy__value-title"><?php echo esc_html( $v['title'] ); ?></h4>
							<p class="db-philosophy__value-desc"><?php echo esc_html( $v['desc'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="db-philosophy__image animate-on-scroll animate-fade-in-scale">
				<div class="db-philosophy__image-wrapper">
					<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-2872651240105-ccb41f34d16c?auto=format&fit=crop&w=1000&q=80' ); ?>" alt="<?php esc_attr_e( 'African educators and students collaborating on educational projects', 'digitalbridge' ); ?>" loading="lazy">
				</div>
				<div class="db-philosophy__experience-badge">
					<div class="db-philosophy__experience-value">10+</div>
					<div class="db-philosophy__experience-label"><?php esc_html_e( 'Years of Experience', 'digitalbridge' ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>
