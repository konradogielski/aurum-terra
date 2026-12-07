<?php
/**
 * Sekcja: tekst + zdjęcie.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_index = $args['index'];
$wn_left  = 'left' === ( $wn_row['image_side'] ?? '' );
$wn_image = (int) ( $wn_row['image'] ?? 0 );

echo wn_section_open( $wn_row, $wn_index, array( 'text-image', $wn_left ? 'text-image--image-left' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
wn_section_sygnet( $wn_row, $wn_left ? 'end' : 'start' );
?>
	<div class="container">
		<div class="row gy-5 align-items-center">
			<div class="col-12 <?php echo esc_attr( $wn_image ? ( $wn_left ? 'col-lg-5 offset-lg-1' : 'col-lg-5' ) : 'col-lg-8' ); ?> text-image__content">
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
				get_template_part( 'template-parts/components/button', null, array( 'link' => $wn_row['button'] ?? null, 'variant' => 'link', 'arrow' => true ) );
				?>
			</div>
			<?php if ( $wn_image ) : ?>
				<div class="col-12 col-lg-6 text-image__media <?php echo esc_attr( $wn_left ? 'order-lg-first' : 'offset-lg-1' ); ?>" data-reveal>
					<?php echo wn_image( $wn_image, 'wn-wide', array( 'class' => 'text-image__image', 'sizes' => '(min-width: 992px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
