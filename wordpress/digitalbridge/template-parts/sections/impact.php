<?php
/**
 * Impact Vision Section — Our vision for skills education
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : __( 'Impact Vision', 'digitalbridge' );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : __( 'Our Vision for <span class="db-accent">Skills Education.</span>', 'digitalbridge' );

$vision_items = array(
	array(
		'value' => '5M+',
		'label' => __( 'Students to Reach by 2027', 'digitalbridge' ),
	),
	array(
		'value' => '30K+',
		'label' => __( 'Teachers to Train', 'digitalbridge' ),
	),
	array(
		'value' => '500+',
		'label' => __( 'Schools to Partner With', 'digitalbridge' ),
	),
	array(
		'value' => '36',
		'label' => __( 'States + FCT Coverage', 'digitalbridge' ),
	),
);
?>
<section id="impact" class="db-impact">
	<div class="db-container">
		<div class="db-impact__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
		</div>

		<div class="db-impact__grid">
			<?php foreach ( $vision_items as $i => $item ) : ?>
				<div class="db-impact__stat animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-impact__value"><?php echo esc_html( $item['value'] ); ?></div>
					<div class="db-impact__label"><?php echo esc_html( $item['label'] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="db-impact__closing animate-on-scroll animate-fade-in-up animate-delay-500">
			<p class="db-impact__closing-text"><?php esc_html_e( 'Every student deserves access to quality skills education that leads to real opportunities.', 'digitalbridge' ); ?></p>
		</div>
	</div>
</section>
