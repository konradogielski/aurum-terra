<?php
/**
 * Sekcja: cytat / krótka historia winnicy.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_image = (int) ( $wn_row['image'] ?? 0 );

if ( empty( $wn_row['quote'] ) ) {
	return;
}

echo wn_section_open( $wn_row, $args['index'], array( 'quote' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
wn_section_sygnet( $wn_row, 'start' );
?>
	<div class="container">
		<div class="row gy-5 align-items-center justify-content-center">
			<?php if ( $wn_image ) : ?>
				<div class="col-12 col-md-5 col-lg-4" data-reveal>
					<?php echo wn_image( $wn_image, 'wn-card', array( 'class' => 'quote__image', 'sizes' => '(min-width: 768px) 40vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
			<div class="col-12 <?php echo $wn_image ? 'col-md-7 col-lg-7 offset-lg-1' : 'col-lg-9'; ?>" data-reveal>
				<figure class="quote__figure">
					<?php if ( ! empty( $wn_row['overline'] ) ) : ?>
						<p class="overline"><?php echo esc_html( $wn_row['overline'] ); ?></p>
					<?php endif; ?>
					<blockquote class="quote__text">
						<?php echo wp_kses_post( wpautop( $wn_row['quote'] ) ); ?>
					</blockquote>
					<?php if ( ! empty( $wn_row['author'] ) ) : ?>
						<figcaption class="quote__author"><?php echo esc_html( $wn_row['author'] ); ?></figcaption>
					<?php endif; ?>
				</figure>
			</div>
		</div>
	</div>
</section>
