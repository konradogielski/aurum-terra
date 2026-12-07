<?php
/**
 * Pas regionu: „Sudety · Góry Złote · Złoty Stok” (tekst z opcji).
 *
 * Argumenty: class (string).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_text  = (string) wn_option( 'region_band', 'Sudety · Góry Złote · Złoty Stok' );
$wn_parts = array_values( array_filter( array_map( 'trim', explode( '·', $wn_text ) ) ) );

if ( ! $wn_parts ) {
	return;
}
?>
<p class="region-band <?php echo esc_attr( $args['class'] ?? '' ); ?>">
	<?php foreach ( $wn_parts as $wn_part ) : ?>
		<span class="region-band__item"><?php echo esc_html( $wn_part ); ?></span>
	<?php endforeach; ?>
</p>
