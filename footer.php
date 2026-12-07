<?php
/**
 * Stopka: marka, menu, kontakt, godziny, social media, producent, informacja o alkoholu.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_street     = (string) wn_option( 'address_street', '' );
$wn_city_line  = trim( wn_option( 'address_postcode', '' ) . ' ' . wn_option( 'address_city', '' ) );
$wn_phone      = (string) wn_option( 'phone', '' );
$wn_email      = (string) wn_option( 'email', '' );
$wn_text       = (string) wn_option( 'footer_text', '' );
$wn_disclaimer = (string) wn_option( 'footer_disclaimer', '' );
$wn_producer   = array_filter(
	array(
		(string) wn_option( 'producer_name', '' ),
		(string) wn_option( 'producer_address', '' ),
		wn_option( 'producer_tax_id', '' ) ? 'NIP ' . wn_option( 'producer_tax_id', '' ) : '',
	)
);
?>
</main>

<footer class="site-footer surface--basalt has-sygnet-bg">
	<?php get_template_part( 'template-parts/components/sygnet-bg', null, array( 'position' => 'end' ) ); ?>

	<div class="container">
		<div class="row gy-5 site-footer__top">
			<div class="col-12 col-lg-4 site-footer__brand">
				<a class="site-footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo wn_site_logo( 'logotyp-deskryptor', 'site-footer__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapowane w wn_logo()/wn_image(). ?>
				</a>
				<?php if ( $wn_text ) : ?>
					<p class="site-footer__text"><?php echo esc_html( $wn_text ); ?></p>
				<?php endif; ?>
				<?php get_template_part( 'template-parts/components/region-band' ); ?>
			</div>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="col-6 col-lg-2" aria-labelledby="footer-nav-title">
					<h2 id="footer-nav-title" class="site-footer__heading"><?php echo esc_html( wp_get_nav_menu_name( 'footer' ) ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'site-footer__menu',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<?php if ( $wn_street || $wn_city_line || $wn_phone || $wn_email ) : ?>
				<div class="col-6 col-lg-3">
					<h2 class="site-footer__heading"><?php esc_html_e( 'Kontakt', 'winnica' ); ?></h2>
					<address class="site-footer__address">
						<?php if ( $wn_street || $wn_city_line ) : ?>
							<p>
								<?php echo esc_html( $wn_street ); ?>
								<?php if ( $wn_street && $wn_city_line ) : ?>
									<br>
								<?php endif; ?>
								<?php echo esc_html( $wn_city_line ); ?>
							</p>
						<?php endif; ?>
						<?php if ( $wn_phone ) : ?>
							<p><a href="<?php echo esc_attr( wn_phone_href( $wn_phone ) ); ?>"><?php echo esc_html( $wn_phone ); ?></a></p>
						<?php endif; ?>
						<?php if ( $wn_email ) : ?>
							<p><?php echo wn_email_link( $wn_email ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapowane w wn_email_link(). ?></p>
						<?php endif; ?>
					</address>
				</div>
			<?php endif; ?>

			<div class="col-12 col-lg-3">
				<?php if ( wn_option_rows( 'opening_hours' ) || wn_option( 'hours_note' ) ) : ?>
					<h2 class="site-footer__heading"><?php esc_html_e( 'Godziny otwarcia', 'winnica' ); ?></h2>
					<?php get_template_part( 'template-parts/components/opening-hours' ); ?>
				<?php endif; ?>
				<?php get_template_part( 'template-parts/components/social-links', null, array( 'class' => 'site-footer__social' ) ); ?>
			</div>
		</div>

		<div class="site-footer__bottom">
			<?php if ( $wn_disclaimer ) : ?>
				<p class="site-footer__disclaimer"><?php echo esc_html( $wn_disclaimer ); ?></p>
			<?php endif; ?>
			<?php if ( $wn_producer ) : ?>
				<p class="site-footer__producer">
					<?php esc_html_e( 'Producent:', 'winnica' ); ?>
					<?php echo esc_html( implode( ', ', $wn_producer ) ); ?>
				</p>
			<?php endif; ?>
			<div class="site-footer__legal">
				<p class="site-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . wn_site_name() ); ?></p>
				<?php if ( has_nav_menu( 'legal' ) ) : ?>
					<nav aria-label="<?php esc_attr_e( 'Informacje prawne', 'winnica' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'legal',
								'container'      => false,
								'menu_class'     => 'site-footer__legal-menu',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
