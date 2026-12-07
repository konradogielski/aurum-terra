<?php
/**
 * Sekcja: pytania i odpowiedzi (natywne <details>/<summary>).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_index = $args['index'];
$wn_items = array_filter( (array) ( $wn_row['items'] ?? array() ), static fn( $item ) => ! empty( $item['question'] ) );

if ( ! $wn_items ) {
	return;
}

echo wn_section_open( $wn_row, $wn_index, array( 'faq' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
	<div class="container">
		<div class="row gy-5">
			<div class="col-12 col-lg-4">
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
			</div>
			<div class="col-12 col-lg-7 offset-lg-1">
				<div class="faq__list">
					<?php foreach ( $wn_items as $wn_item ) : ?>
						<details class="faq__item" data-reveal>
							<summary class="faq__question">
								<?php echo esc_html( $wn_item['question'] ); ?>
								<?php echo wn_icon( 'chevron-down', null, 'faq__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</summary>
							<div class="faq__answer prose">
								<?php echo wp_kses_post( $wn_item['answer'] ?? '' ); ?>
							</div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
