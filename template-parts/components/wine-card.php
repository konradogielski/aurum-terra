<?php
/**
 * Karta wina w kolorach jego pary (pola wina – krok 4: CPT „wino”).
 *
 * Argumenty: post_id (int), heading_level (h2|h3, domyślnie h3).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_id = (int) ( $args['post_id'] ?? 0 );

if ( ! $wn_id || 'publish' !== get_post_status( $wn_id ) ) {
	return;
}

$wn_level = 'h2' === ( $args['heading_level'] ?? '' ) ? 'h2' : 'h3';
$wn_field = static fn( string $name ) => function_exists( 'get_field' ) ? get_field( $name, $wn_id ) : null;
$wn_notes = array_filter( array( $wn_field( 'note_1' ), $wn_field( 'note_2' ), $wn_field( 'note_3' ) ) );
$wn_type  = wn_wine_type_label( $wn_id );
$wn_meta  = array_filter( array( $wn_field( 'vintage' ) ? sprintf( /* translators: %s: rok */ __( 'Rocznik %s', 'winnica' ), $wn_field( 'vintage' ) ) : '', $wn_field( 'volume' ) ) );
?>
<article class="wine-card" style="<?php echo esc_attr( wn_wine_colors( $wn_field( 'pair' ) ) ); ?>" data-reveal>
	<div class="wine-card__media">
		<?php echo wn_image( get_post_thumbnail_id( $wn_id ), 'wn-bottle', array( 'class' => 'wine-card__bottle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
	</div>
	<div class="wine-card__body">
		<?php if ( $wn_type ) : ?>
			<p class="wine-card__type"><?php echo esc_html( $wn_type ); ?></p>
		<?php endif; ?>
		<<?php echo esc_html( $wn_level ); ?> class="wine-card__title">
			<a class="wine-card__link" href="<?php echo esc_url( get_permalink( $wn_id ) ); ?>"><?php echo esc_html( get_the_title( $wn_id ) ); ?></a>
		</<?php echo esc_html( $wn_level ); ?>>
		<?php if ( $wn_meta ) : ?>
			<p class="wine-card__meta"><?php echo esc_html( implode( ' · ', $wn_meta ) ); ?></p>
		<?php endif; ?>
		<?php if ( $wn_notes ) : ?>
			<ul class="chips" aria-label="<?php esc_attr_e( 'W smaku', 'winnica' ); ?>">
				<?php foreach ( $wn_notes as $wn_note ) : ?>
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
