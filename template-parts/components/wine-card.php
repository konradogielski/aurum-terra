<?php
/**
 * Karta wina w kolorach jego pary.
 *
 * Argumenty: post_id (int), heading_level (h2|h3, domyślnie h3), attrs (string – dodatkowe atrybuty <article>).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_id = (int) ( $args['post_id'] ?? 0 );

if ( ! $wn_id || 'publish' !== get_post_status( $wn_id ) ) {
	return;
}

$wn_level = 'h2' === ( $args['heading_level'] ?? '' ) ? 'h2' : 'h3';
$wn_wine  = wn_wine( $wn_id );
$wn_thumb = get_post_thumbnail_id( $wn_id );
?>
<article class="wine-card" style="<?php echo esc_attr( wn_wine_colors( $wn_wine['pair'] ) ); ?>" data-reveal>
	<div class="wine-card__media">
		<?php if ( $wn_thumb ) : ?>
			<?php echo wn_image( $wn_thumb, 'wn-bottle', array( 'class' => 'wine-card__bottle', 'sizes' => '(min-width: 992px) 22vw, (min-width: 576px) 45vw, 90vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
		<?php else : ?>
			<?php echo wn_logo( 'sygnet', null, 'wine-card__sygnet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG z plików motywu. ?>
		<?php endif; ?>
	</div>
	<div class="wine-card__body">
		<?php if ( $wn_wine['type'] ) : ?>
			<p class="wine-card__type"><?php echo esc_html( $wn_wine['type'] ); ?></p>
		<?php endif; ?>
		<<?php echo esc_html( $wn_level ); ?> class="wine-card__title">
			<a class="wine-card__link" href="<?php echo esc_url( get_permalink( $wn_id ) ); ?>"><?php echo esc_html( get_the_title( $wn_id ) ); ?></a>
		</<?php echo esc_html( $wn_level ); ?>>
		<?php if ( $wn_wine['meta'] ) : ?>
			<p class="wine-card__meta"><?php echo esc_html( implode( ' · ', array_slice( $wn_wine['meta'], 0, 2 ) ) ); ?></p>
		<?php endif; ?>
		<?php if ( $wn_wine['notes'] ) : ?>
			<ul class="chips" aria-label="<?php esc_attr_e( 'W smaku', 'winnica' ); ?>">
				<?php foreach ( $wn_wine['notes'] as $wn_note ) : ?>
					<li class="chip"><?php echo esc_html( $wn_note ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<span class="wine-card__more" aria-hidden="true">
			<?php esc_html_e( 'Poznaj wino', 'winnica' ); ?>
			<?php echo wn_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</span>
	</div>
</article>
