<?php
/**
 * Godziny otwarcia / zwiedzania (z opcji).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_rows = array_filter(
	wn_option_rows( 'opening_hours' ),
	static fn( $row ): bool => ! empty( $row['days'] ) || ! empty( $row['hours'] )
);
$wn_note = (string) wn_option( 'hours_note', '' );

if ( ! $wn_rows && '' === $wn_note ) {
	return;
}
?>
<?php if ( $wn_rows ) : ?>
	<dl class="opening-hours">
		<?php foreach ( $wn_rows as $wn_row ) : ?>
			<div class="opening-hours__row">
				<dt><?php echo esc_html( $wn_row['days'] ?? '' ); ?></dt>
				<dd><?php echo esc_html( $wn_row['hours'] ?? '' ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
<?php endif; ?>
<?php if ( '' !== $wn_note ) : ?>
	<p class="opening-hours__note"><?php echo esc_html( $wn_note ); ?></p>
<?php endif; ?>
