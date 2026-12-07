<?php
/**
 * Sekcja: zaproszenie (CTA).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_index = $args['index'];
$wn_image = (int) ( $wn_row['image'] ?? 0 );

echo wn_section_open( $wn_row, $wn_index, array( 'cta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
wn_section_sygnet( $wn_row, 'end' );
?>
	<div class="container">
		<div class="row gy-5 align-items-center">
			<div class="col-12 <?php echo $wn_image ? 'col-lg-6' : 'col-lg-8'; ?>">
				<?php
				get_template_part(
					'template-parts/components/section-heading',
					null,
					array(
						'overline' => $wn_row['overline'] ?? '',
						'heading'  => $wn_row['heading'] ?? '',
						'text'     => $wn_row['text'] ?? '',
						'id'       => wn_section_heading_id( $wn_index ),
					)
				);
				?>
				<div class="button-group">
					<?php get_template_part( 'template-parts/components/button', null, array( 'link' => $wn_row['button'] ?? null, 'variant' => 'solid' ) ); ?>
					<?php get_template_part( 'template-parts/components/button', null, array( 'link' => $wn_row['button_secondary'] ?? null, 'variant' => 'link', 'arrow' => true ) ); ?>
				</div>
			</div>
			<?php if ( $wn_image ) : ?>
				<div class="col-12 col-lg-5 offset-lg-1" data-reveal>
					<?php echo wn_image( $wn_image, 'wn-card', array( 'class' => 'cta__image', 'sizes' => '(min-width: 992px) 40vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
