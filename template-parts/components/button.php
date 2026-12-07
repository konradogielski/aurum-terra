<?php
/**
 * Przycisk z pola „Link” ACF.
 *
 * Argumenty: link (array: url, title, target), variant (solid|outline|link), arrow (bool), class.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_link = $args['link'] ?? null;

if ( ! is_array( $wn_link ) || empty( $wn_link['url'] ) || empty( $wn_link['title'] ) ) {
	return;
}

$wn_variant = in_array( $args['variant'] ?? '', array( 'solid', 'outline', 'link' ), true ) ? $args['variant'] : 'solid';
$wn_blank   = '_blank' === ( $wn_link['target'] ?? '' );
?>
<a
	class="button button--<?php echo esc_attr( $wn_variant . ' ' . ( $args['class'] ?? '' ) ); ?>"
	href="<?php echo esc_url( $wn_link['url'] ); ?>"
	<?php if ( $wn_blank ) : ?>
		target="_blank" rel="noopener"
	<?php endif; ?>
>
	<?php echo esc_html( $wn_link['title'] ); ?>
	<?php if ( ! empty( $args['arrow'] ) ) : ?>
		<?php echo wn_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<?php if ( $wn_blank ) : ?>
		<span class="screen-reader-text"><?php esc_html_e( '(otwiera się w nowej karcie)', 'winnica' ); ?></span>
	<?php endif; ?>
</a>
