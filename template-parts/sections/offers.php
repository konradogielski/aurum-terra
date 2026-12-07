<?php
/**
 * Sekcja: oferta zwiedzania i degustacji (karty).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_index = $args['index'];
$wn_cards = array_filter( (array) ( $wn_row['cards'] ?? array() ), static fn( $card ) => ! empty( $card['title'] ) );

if ( ! $wn_cards ) {
	return;
}

echo wn_section_open( $wn_row, $wn_index, array( 'offers' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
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
		<ul class="offers__grid">
			<?php foreach ( $wn_cards as $wn_card ) : ?>
				<li class="offer-card<?php echo ! empty( $wn_card['featured'] ) ? ' offer-card--featured' : ''; ?>" data-reveal>
					<?php if ( ! empty( $wn_card['meta'] ) ) : ?>
						<p class="offer-card__meta"><?php echo esc_html( $wn_card['meta'] ); ?></p>
					<?php endif; ?>
					<h3 class="offer-card__title"><?php echo esc_html( $wn_card['title'] ); ?></h3>
					<?php if ( ! empty( $wn_card['description'] ) ) : ?>
						<p class="offer-card__description"><?php echo esc_html( $wn_card['description'] ); ?></p>
					<?php endif; ?>
					<?php $wn_includes = wn_lines( (string) ( $wn_card['includes'] ?? '' ) ); ?>
					<?php if ( $wn_includes ) : ?>
						<ul class="offer-card__includes">
							<?php foreach ( $wn_includes as $wn_line ) : ?>
								<li><?php echo esc_html( $wn_line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php get_template_part( 'template-parts/components/button', null, array( 'link' => $wn_card['button'] ?? null, 'variant' => ! empty( $wn_card['featured'] ) ? 'solid' : 'outline', 'class' => 'offer-card__button' ) ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
