<?php
/**
 * Duży, przycięty sygnet jako dekoracja tła sekcji (jak na rewersie wizytówki).
 * Rodzic potrzebuje klasy .has-sygnet-bg (position: relative; overflow: hidden).
 *
 * Argumenty: position (string: end|start|center, domyślnie end).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_position = in_array( $args['position'] ?? '', array( 'start', 'center', 'end' ), true ) ? $args['position'] : 'end';
?>
<div class="sygnet-bg sygnet-bg--<?php echo esc_attr( $wn_position ); ?>" aria-hidden="true">
	<?php echo wn_logo( 'sygnet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG z plików motywu. ?>
</div>
