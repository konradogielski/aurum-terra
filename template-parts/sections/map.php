<?php
/**
 * Sekcja: mapa i dojazd. OpenStreetMap (bez klucza API) lub statyczny obraz
 * + link do Map Google. Współrzędne i link z Ustawień winnicy.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row       = $args['row'];
$wn_index     = $args['index'];
$wn_lat       = (float) str_replace( ',', '.', (string) wn_option( 'map_lat', '' ) );
$wn_lng       = (float) str_replace( ',', '.', (string) wn_option( 'map_lng', '' ) );
$wn_has_coord = $wn_lat && $wn_lng;
$wn_map_url   = (string) wn_option( 'map_url', '' );
$wn_map_image = (int) ( $wn_row['map_image'] ?? 0 );

if ( ! $wn_map_url && $wn_has_coord ) {
	$wn_map_url = sprintf( 'https://www.google.com/maps/dir/?api=1&destination=%F,%F', $wn_lat, $wn_lng );
}

$wn_street = (string) wn_option( 'address_street', '' );
$wn_city   = trim( wn_option( 'address_postcode', '' ) . ' ' . wn_option( 'address_city', '' ) );
$wn_phone  = (string) wn_option( 'phone', '' );
$wn_email  = (string) wn_option( 'email', '' );

echo wn_section_open( $wn_row, $wn_index, array( 'map' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
	<div class="container">
		<div class="row gy-5">
			<div class="col-12 col-lg-5">
				<?php
				get_template_part(
					'template-parts/components/section-heading',
					null,
					array(
						'overline' => $wn_row['overline'] ?? '',
						'heading'  => $wn_row['heading'] ?? '',
						'text'     => $wn_row['text'] ?? '',
						'id'       => wn_section_heading_id( $wn_index ),
						'class'    => 'section-heading--prose',
					)
				);
				?>
				<?php if ( ! empty( $wn_row['show_contact'] ) ) : ?>
					<ul class="contact-list map__contact" data-reveal>
						<?php if ( $wn_street || $wn_city ) : ?>
							<li>
								<?php echo wn_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( trim( $wn_street . ', ' . $wn_city, ', ' ) ); ?></span>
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
					<div class="map__hours">
						<?php get_template_part( 'template-parts/components/opening-hours' ); ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="col-12 col-lg-6 offset-lg-1" data-reveal>
				<figure class="map__figure">
					<?php if ( $wn_map_image ) : ?>
						<?php echo wn_image( $wn_map_image, 'wn-wide', array( 'class' => 'map__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php elseif ( $wn_has_coord ) : ?>
						<iframe
							class="map__frame"
							title="<?php esc_attr_e( 'Mapa dojazdu do winnicy (OpenStreetMap)', 'winnica' ); ?>"
							src="<?php echo esc_url( sprintf( 'https://www.openstreetmap.org/export/embed.html?bbox=%F,%F,%F,%F&layer=mapnik&marker=%F,%F', $wn_lng - 0.012, $wn_lat - 0.006, $wn_lng + 0.012, $wn_lat + 0.006, $wn_lat, $wn_lng ) ); ?>"
							loading="lazy"
							referrerpolicy="no-referrer"
						></iframe>
					<?php endif; ?>
					<?php if ( $wn_map_url ) : ?>
						<figcaption class="map__caption">
							<a class="button button--link" href="<?php echo esc_url( $wn_map_url ); ?>" target="_blank" rel="noopener">
								<?php esc_html_e( 'Wyznacz trasę w Mapach Google', 'winnica' ); ?>
								<?php echo wn_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span class="screen-reader-text"><?php esc_html_e( '(otwiera się w nowej karcie)', 'winnica' ); ?></span>
							</a>
						</figcaption>
					<?php endif; ?>
				</figure>
			</div>
		</div>
	</div>
</section>
