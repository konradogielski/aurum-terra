<?php
/**
 * Sekcja: hero (zdjęcie lub wideo tła, nagłówek, przyciski).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row      = $args['row'];
$wn_index    = $args['index'];
$wn_level    = 0 === $wn_index ? 'h1' : 'h2';
$wn_image_id = (int) ( $wn_row['image'] ?? 0 );
$wn_video    = (string) ( $wn_row['video'] ?? '' );
$wn_height   = 'medium' === ( $wn_row['height'] ?? '' ) ? 'medium' : 'full';
$wn_media    = $wn_image_id || $wn_video;

echo wn_section_open( $wn_row, $wn_index, array( 'hero', 'hero--' . $wn_height, $wn_media ? 'hero--has-media' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapowane w wn_section_open().
?>
	<?php if ( $wn_media ) : ?>
		<div class="hero__media">
			<?php if ( $wn_video ) : ?>
				<video
					class="hero__video"
					src="<?php echo esc_url( $wn_video ); ?>"
					<?php if ( $wn_image_id ) : ?>
						poster="<?php echo esc_url( (string) wp_get_attachment_image_url( $wn_image_id, 'wn-hero' ) ); ?>"
					<?php endif; ?>
					muted loop playsinline autoplay preload="metadata"
					aria-hidden="true"
					data-hero-video
				></video>
			<?php else : ?>
				<?php echo wn_image( $wn_image_id, 'wn-hero', array( 'class' => 'hero__image', 'sizes' => '100vw' ), 0 === $wn_index ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php wn_section_sygnet( $wn_row, 'end' ); ?>

	<div class="container hero__inner">
		<div class="hero__content" data-reveal>
			<?php if ( ! empty( $wn_row['overline'] ) ) : ?>
				<p class="overline hero__overline"><?php echo esc_html( $wn_row['overline'] ); ?></p>
			<?php elseif ( ! empty( $wn_row['region'] ) ) : ?>
				<?php get_template_part( 'template-parts/components/region-band', null, array( 'class' => 'hero__overline' ) ); ?>
			<?php endif; ?>

			<<?php echo esc_html( $wn_level ); ?> class="hero__title" id="<?php echo esc_attr( wn_section_heading_id( $wn_index ) ); ?>">
				<?php echo esc_html( $wn_row['heading'] ?? '' ); ?>
			</<?php echo esc_html( $wn_level ); ?>>

			<?php if ( ! empty( $wn_row['text'] ) ) : ?>
				<p class="hero__text lead"><?php echo esc_html( $wn_row['text'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $wn_row['button'] ) || ! empty( $wn_row['button_secondary'] ) ) : ?>
				<div class="button-group">
					<?php get_template_part( 'template-parts/components/button', null, array( 'link' => $wn_row['button'] ?? null, 'variant' => 'solid' ) ); ?>
					<?php get_template_part( 'template-parts/components/button', null, array( 'link' => $wn_row['button_secondary'] ?? null, 'variant' => 'outline' ) ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $wn_video ) : ?>
			<button class="hero__video-toggle" type="button" aria-pressed="false" data-hero-video-toggle
				data-label-pause="<?php esc_attr_e( 'Zatrzymaj wideo w tle', 'winnica' ); ?>"
				data-label-play="<?php esc_attr_e( 'Odtwórz wideo w tle', 'winnica' ); ?>"
				aria-label="<?php esc_attr_e( 'Zatrzymaj wideo w tle', 'winnica' ); ?>">
				<?php echo wn_icon( 'pause', null, 'hero__video-icon hero__video-icon--pause' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo wn_icon( 'play', null, 'hero__video-icon hero__video-icon--play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		<?php endif; ?>
	</div>
</section>
