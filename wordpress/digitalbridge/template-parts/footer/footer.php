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

$footer_desc = get_theme_mod( 'digitalbridge_footer_description', __( 'A specialized publishing studio within the Afrinoverse Ecosystem. Bridging the gap through digital literacy, master skills, and collaborative knowledge sharing.', 'digitalbridge' ) );
$copyright = get_theme_mod( 'digitalbridge_footer_copyright', '&copy; ' . date('Y') . ' DIGITAL BRIDGE PUBLISHING STUDIO. A SUBSECTION OF AFRINOVERSE.' );
?>
<footer class="db-footer" role="contentinfo">
	<div class="db-container">
		<div class="db-footer__grid">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="db-footer__brand">
					<?php if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) : ?>
						<div class="db-footer__logo-img"><?php the_custom_logo(); ?></div>
					<?php else : ?>
						<div class="db-footer__logo"><?php echo esc_html( substr( get_bloginfo( 'name' ) ?: 'D', 0, 1 ) ); ?></div>
					<?php endif; ?>
					<span class="db-footer__name"><?php bloginfo( 'name' ); ?></span>
				</a>
				<p class="db-footer__desc"><?php echo wp_kses_post( $footer_desc ); ?></p>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Navigation', 'digitalbridge' ); ?></h4>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'menu_class'     => 'db-footer__links',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
					'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				) );
				?>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Solutions', 'digitalbridge' ); ?></h4>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'solutions',
					'menu_class'     => 'db-footer__links',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
					'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				) );
				?>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Newsletter', 'digitalbridge' ); ?></h4>
				<p class="db-footer__newsletter-text"><?php esc_html_e( 'Stay updated with our latest insights and publishing news.', 'digitalbridge' ); ?></p>
				<form id="newsletter-form" class="db-footer__newsletter-form" action="<?php echo esc_url( admin_url('admin-ajax.php?action=digitalbridge_newsletter_signup') ); ?>" method="post">
					<?php wp_nonce_field( 'digitalbridge_newsletter_nonce', 'newsletter_nonce' ); ?>
					<input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your email', 'digitalbridge' ); ?>" class="db-footer__newsletter-input" required>
					<button type="submit" class="db-footer__newsletter-btn"><?php esc_html_e( 'Subscribe', 'digitalbridge' ); ?></button>
				</form>
			</div>
		</div>

		<div class="db-footer__bottom">
			<div class="db-footer__bottom-left">
				<p class="db-footer__copyright"><?php echo wp_kses_post( $copyright ); ?></p>
				<div class="db-footer__social">
					<a href="#" class="db-footer__social-link"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
					<a href="#" class="db-footer__social-link"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
					<a href="#" class="db-footer__social-link"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg></a>
				</div>
			</div>
			<div class="db-footer__legal">
				<a href="<?php echo esc_url( home_url( '/privacy' ) ); ?>" class="db-footer__legal-link"><?php esc_html_e( 'Privacy', 'digitalbridge' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>" class="db-footer__legal-link"><?php esc_html_e( 'Terms', 'digitalbridge' ); ?></a>
			</div>
		</div>
	</div>
</footer>
