<?php
/**
 * Sekcja: galeria zdjęć.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row    = $args['row'];
$wn_index  = $args['index'];
$wn_images = array_filter( array_map( 'intval', (array) ( $wn_row['images'] ?? array() ) ) );

if ( ! $wn_images ) {
	return;
}

echo wn_section_open( $wn_row, $wn_index, array( 'gallery' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
	<div class="container">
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
		<ul class="gallery__grid gallery__grid--<?php echo esc_attr( (string) min( count( $wn_images ), 6 ) ); ?>">
			<?php foreach ( $wn_images as $wn_image ) : ?>
				<li class="gallery__item" data-reveal>
					<figure>
						<?php echo wn_image( $wn_image, 'wn-wide', array( 'class' => 'gallery__image', 'sizes' => '(min-width: 992px) 33vw, (min-width: 768px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( wp_get_attachment_caption( $wn_image ) ) : ?>
							<figcaption class="gallery__caption"><?php echo esc_html( wp_get_attachment_caption( $wn_image ) ); ?></figcaption>
						<?php endif; ?>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
