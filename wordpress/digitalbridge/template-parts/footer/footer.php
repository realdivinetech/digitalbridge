<?php
/**
 * Template part for the footer
 *
 * @package DigitalBridge
 */

$nav_items = array(
	array( 'name' => __( 'Home', 'digitalbridge' ), 'path' => home_url( '/' ) ),
	array( 'name' => __( 'Services', 'digitalbridge' ), 'path' => home_url( '/services' ) ),
	array( 'name' => __( 'About', 'digitalbridge' ), 'path' => home_url( '/about' ) ),
	array( 'name' => __( 'Resources', 'digitalbridge' ), 'path' => home_url( '/resources' ) ),
	array( 'name' => __( 'Insights', 'digitalbridge' ), 'path' => home_url( '/insights' ) ),
	array( 'name' => __( 'Contact', 'digitalbridge' ), 'path' => home_url( '/contact' ) ),
);

$solutions = array( 'Digital Literacy', 'Content Innovation', 'Knowledge Hubs', 'Skill Mastery' );

$footer_desc = get_theme_mod( 'digitalbridge_footer_description', __( 'A specialized innovation hub within the Afrinoverse Ecosystem. Bridging the gap through digital literacy, master skills, and collaborative knowledge sharing.', 'digitalbridge' ) );
$copyright = get_theme_mod( 'digitalbridge_footer_copyright', '&copy; 2026 DIGITAL BRIDGE HUB. A SUBSECTION OF AFRINOVERSE.' );
?>
<footer class="db-footer" role="contentinfo">
	<div class="db-container">
		<div class="db-footer__grid">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="db-footer__brand">
					<div class="db-footer__logo">DB</div>
					<span class="db-footer__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?> <span><?php echo esc_html( get_theme_mod( 'digitalbridge_brand_suffix', 'Bridge' ) ); ?></span></span>
				</a>
				<p class="db-footer__desc"><?php echo wp_kses_post( $footer_desc ); ?></p>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Navigation', 'digitalbridge' ); ?></h4>
				<ul class="db-footer__links">
					<?php foreach ( $nav_items as $item ) : ?>
						<li><a href="<?php echo esc_url( $item['path'] ); ?>" class="db-footer__link"><?php echo esc_html( $item['name'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Solutions', 'digitalbridge' ); ?></h4>
				<ul class="db-footer__links">
					<?php foreach ( $solutions as $solution ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="db-footer__link"><?php echo esc_html( $solution ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Newsletter', 'digitalbridge' ); ?></h4>
				<p class="db-footer__newsletter-text"><?php esc_html_e( 'Stay updated with our latest insights and publishing news.', 'digitalbridge' ); ?></p>
				<form class="db-footer__newsletter-form" action="<?php echo esc_url( admin_url('admin-post.php?action=digitalbridge_newsletter_signup') ); ?>" method="post">
					<?php wp_nonce_field( 'digitalbridge_newsletter_nonce', 'newsletter_nonce' ); ?>
					<input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your email', 'digitalbridge' ); ?>" class="db-footer__newsletter-input" required>
					<button type="submit" class="db-footer__newsletter-btn"><?php esc_html_e( 'Subscribe', 'digitalbridge' ); ?></button>
				</form>
			</div>
		</div>

		<div class="db-footer__bottom">
			<p class="db-footer__copyright"><?php echo wp_kses_post( $copyright ); ?></p>
			<div class="db-footer__legal">
				<a href="#" class="db-footer__legal-link"><?php esc_html_e( 'Privacy', 'digitalbridge' ); ?></a>
				<a href="#" class="db-footer__legal-link"><?php esc_html_e( 'Terms', 'digitalbridge' ); ?></a>
			</div>
		</div>
	</div>
</footer>
