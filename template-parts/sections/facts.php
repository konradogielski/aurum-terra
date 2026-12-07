<?php
/**
 * Sekcja: liczby / fakty (pasek pod hero).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_items = array_filter( (array) ( $wn_row['items'] ?? array() ), static fn( $item ) => ! empty( $item['value'] ) );

if ( ! $wn_items ) {
	return;
}

$wn_heading = (string) ( $wn_row['heading'] ?? '' );
$wn_row['heading'] = $wn_heading ?: __( 'W skrócie', 'winnica' );

echo wn_section_open( $wn_row, $args['index'], array( 'facts' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
	<div class="container">
		<h2 class="facts__title<?php echo '' === $wn_heading ? ' screen-reader-text' : ''; ?>" id="<?php echo esc_attr( wn_section_heading_id( $args['index'] ) ); ?>">
			<?php echo esc_html( $wn_row['heading'] ); ?>
		</h2>
		<dl class="facts__list">
			<?php foreach ( $wn_items as $wn_item ) : ?>
				<div class="facts__item" data-reveal>
					<?php if ( ! empty( $wn_item['label'] ) ) : ?>
						<dt class="facts__label"><?php echo esc_html( $wn_item['label'] ); ?></dt>
					<?php endif; ?>
					<dd class="facts__value"><?php echo esc_html( $wn_item['value'] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
