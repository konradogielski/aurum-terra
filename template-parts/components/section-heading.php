<?php
/**
 * Nagłówek sekcji: nadtytuł, nagłówek, wprowadzenie.
 *
 * Argumenty: overline, heading, text (HTML dozwolony – wp_kses_post),
 * level (h1–h3, domyślnie h2), id, class.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_overline = (string) ( $args['overline'] ?? '' );
$wn_heading  = (string) ( $args['heading'] ?? '' );
$wn_text     = (string) ( $args['text'] ?? '' );
$wn_level    = in_array( $args['level'] ?? '', array( 'h1', 'h2', 'h3' ), true ) ? $args['level'] : 'h2';

if ( '' === $wn_overline && '' === $wn_heading && '' === $wn_text ) {
	return;
}
?>
<div class="section-heading <?php echo esc_attr( $args['class'] ?? '' ); ?>" data-reveal>
	<?php if ( '' !== $wn_overline ) : ?>
		<p class="overline"><?php echo esc_html( $wn_overline ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $wn_heading ) : ?>
		<<?php echo esc_html( $wn_level ); ?> class="section-heading__title"<?php echo ! empty( $args['id'] ) ? ' id="' . esc_attr( $args['id'] ) . '"' : ''; ?>>
			<?php echo esc_html( $wn_heading ); ?>
		</<?php echo esc_html( $wn_level ); ?>>
	<?php endif; ?>
	<?php if ( '' !== $wn_text ) : ?>
		<div class="section-heading__text"><?php echo wp_kses_post( wpautop( $wn_text ) ); ?></div>
	<?php endif; ?>
</div>
