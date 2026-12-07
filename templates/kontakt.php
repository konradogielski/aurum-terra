<?php
/**
 * Template Name: Kontakt
 *
 * Formularz (Contact Form 7) + dane kontaktowe z Ustawień winnicy.
 * Pod spodem sekcje ACF (np. mapa i dojazd).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$wn_form    = function_exists( 'get_field' ) ? (int) get_field( 'contact_form' ) : 0;
	$wn_heading = function_exists( 'get_field' ) ? (string) get_field( 'form_heading' ) : '';
	$wn_text    = function_exists( 'get_field' ) ? (string) get_field( 'form_text' ) : '';
	$wn_street  = (string) wn_option( 'address_street', '' );
	$wn_city    = trim( wn_option( 'address_postcode', '' ) . ' ' . wn_option( 'address_city', '' ) );
	$wn_phone   = (string) wn_option( 'phone', '' );
	$wn_email   = (string) wn_option( 'email', '' );

	get_template_part( 'template-parts/components/page-header' );
	?>
	<section class="section section--contact" aria-label="<?php esc_attr_e( 'Formularz i dane kontaktowe', 'winnica' ); ?>">
		<div class="container">
			<div class="row gy-5">
				<?php if ( $wn_form && shortcode_exists( 'contact-form-7' ) ) : ?>
					<div class="col-12 col-lg-7">
						<div class="contact-form">
							<?php if ( $wn_heading ) : ?>
								<h2 class="contact-form__title h3"><?php echo esc_html( $wn_heading ); ?></h2>
							<?php endif; ?>
							<?php if ( $wn_text ) : ?>
								<p class="contact-form__text"><?php echo esc_html( $wn_text ); ?></p>
							<?php endif; ?>
							<?php echo do_shortcode( sprintf( '[contact-form-7 id="%d" html_class="form"]', $wn_form ) ); ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="col-12 <?php echo $wn_form ? 'col-lg-4 offset-lg-1' : 'col-lg-6'; ?>">
					<div class="contact-details">
						<h2 class="contact-details__title h3"><?php esc_html_e( 'Winnica Aurum Terra', 'winnica' ); ?></h2>
						<ul class="contact-list">
							<?php if ( $wn_street || $wn_city ) : ?>
								<li>
									<?php echo wn_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<address><?php echo esc_html( $wn_street ); ?><br><?php echo esc_html( $wn_city ); ?></address>
								</li>
							<?php endif; ?>
							<?php if ( $wn_phone ) : ?>
								<li>
									<?php echo wn_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<a href="<?php echo esc_attr( wn_phone_href( $wn_phone ) ); ?>"><?php echo esc_html( $wn_phone ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( $wn_email ) : ?>
								<li>
									<?php echo wn_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo wn_email_link( $wn_email ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</li>
							<?php endif; ?>
						</ul>
						<?php if ( wn_option_rows( 'opening_hours' ) || wn_option( 'hours_note' ) ) : ?>
							<h3 class="contact-details__subtitle"><?php esc_html_e( 'Godziny otwarcia', 'winnica' ); ?></h3>
							<?php get_template_part( 'template-parts/components/opening-hours' ); ?>
						<?php endif; ?>
						<?php get_template_part( 'template-parts/components/social-links', null, array( 'class' => 'contact-details__social' ) ); ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
	foreach ( wn_sections() as $wn_index => $wn_row ) {
		$wn_layout = sanitize_key( $wn_row['acf_fc_layout'] ?? '' );
		if ( 'hero' !== $wn_layout && locate_template( "template-parts/sections/{$wn_layout}.php" ) ) {
			get_template_part( "template-parts/sections/{$wn_layout}", null, array( 'row' => $wn_row, 'index' => (int) $wn_index + 1 ) );
		}
	}
endwhile;

get_footer();
