<?php
/**
 * Template part for the navbar
 *
 * @package DigitalBridge
 */

global $wp;
$menu_locations = get_nav_menu_locations();
$has_primary_menu = isset( $menu_locations['primary'] ) && ! empty( wp_get_nav_menu_items( $menu_locations['primary'] ) );
$current_path = isset( $wp->request ) ? trailingslashit( home_url( $wp->request ) ) : trailingslashit( home_url() );
?>
<nav class="db-navbar" aria-label="<?php echo esc_attr__( 'Main navigation', 'digitalbridge' ); ?>">
	<div class="db-navbar__inner">
		<div class="db-navbar__container">
			<?php
			$fallback_nav_items = array(
				array( 'name' => __( 'Home', 'digitalbridge' ), 'url' => is_front_page() ? '#hero' : home_url( '/#hero' ) ),
				array( 'name' => __( 'Solutions', 'digitalbridge' ), 'url' => is_front_page() ? '#solutions' : home_url( '/#solutions' ) ),
				array( 'name' => __( 'Products', 'digitalbridge' ), 'url' => is_front_page() ? '#products' : home_url( '/#products' ) ),
				array( 'name' => __( 'Partnership', 'digitalbridge' ), 'url' => is_front_page() ? '#partnership' : home_url( '/#partnership' ) ),
				array( 'name' => __( 'About', 'digitalbridge' ), 'url' => is_front_page() ? '#about' : home_url( '/#about' ) ),
				array( 'name' => __( 'Contact', 'digitalbridge' ), 'url' => is_front_page() ? '#contact' : home_url( '/#contact' ) ),
			);
			?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="db-navbar__brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) : ?>
					<div class="db-navbar__logo-img"><?php the_custom_logo(); ?></div>
				<?php else : ?>
					<div class="db-navbar__logo"><?php echo esc_html( substr( get_bloginfo( 'name' ) ?: 'D', 0, 1 ) ); ?></div>
				<?php endif; ?>
				<span class="db-navbar__title"><?php bloginfo( 'name' ); ?></span>
			</a>

			<div class="db-navbar__desktop">
				<?php if ( $has_primary_menu ) : ?>
					<div class="db-navbar__links">
						<?php
						wp_nav_menu( array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => '',
							'menu_id'        => '',
							'fallback_cb'    => false,
							'link_before'    => '',
							'link_after'     => '',
							'items_wrap'     => '%3$s',
							'depth'          => 1,
						) );
						?>
					</div>
				<?php else : ?>
					<div class="db-navbar__links">
						<?php
						foreach ( $fallback_nav_items as $item ) :
							$is_active = ( $current_path === trailingslashit( $item['url'] ) ) || ( trailingslashit( home_url( '/' ) ) === trailingslashit( $item['url'] ) && is_front_page() );
							?>
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="db-navbar__link<?php echo $is_active ? ' active' : ''; ?>">
								<?php echo esc_html( $item['name'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<div class="db-navbar__divider"></div>
				<div class="db-navbar__actions">
					<button type="button" class="db-navbar__theme-btn" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'digitalbridge' ); ?>">
						<svg class="theme-icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
						<svg class="theme-icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
					</button>
					<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="db-navbar__cta"><?php esc_html_e( 'Get Started', 'digitalbridge' ); ?></a>
				</div>
			</div>

			<div class="db-navbar__mobile-toggle">
				<button type="button" class="db-navbar__theme-btn--mobile" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'digitalbridge' ); ?>">
					<svg class="theme-icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
					<svg class="theme-icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
				</button>
				<button type="button" class="db-navbar__hamburger" aria-label="<?php esc_attr_e( 'Toggle menu', 'digitalbridge' ); ?>" aria-controls="mobile-menu" aria-expanded="false">
					<svg class="menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
					<svg class="menu-icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
				</button>
			</div>
		</div>
	</div>

	<div class="db-navbar__mobile-menu" id="mobile-menu">
		<div class="glass-card">
			<?php if ( $has_primary_menu ) : ?>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => '',
					'menu_id'        => '',
					'fallback_cb'    => false,
					'depth'          => 1,
				) );
				?>
			<?php else : ?>
				<?php
				foreach ( $fallback_nav_items as $item ) :
					$is_active = ( $current_path === trailingslashit( $item['url'] ) ) || ( trailingslashit( home_url( '/' ) ) === trailingslashit( $item['url'] ) && is_front_page() );
					?>
					<a href="<?php echo esc_url( $item['url'] ); ?>" class="db-navbar__mobile-link<?php echo $is_active ? ' active' : ''; ?>">
						<?php echo esc_html( $item['name'] ); ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
			<div class="db-navbar__mobile-cta">
				<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="pill-button"><?php esc_html_e( 'Partner', 'digitalbridge' ); ?></a>
			</div>
		</div>
	</div>
</nav>
