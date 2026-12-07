<?php
/**
 * Sekcja: szczepy uprawiane w winnicy (tekst o miejscu + lista szczepów).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_index = $args['index'];
$wn_items = array_filter( (array) ( $wn_row['items'] ?? array() ), static fn( $item ) => ! empty( $item['name'] ) );
$wn_types = array(
	'white' => __( 'Biały', 'winnica' ),
	'red'   => __( 'Czerwony', 'winnica' ),
);

echo wn_section_open( $wn_row, $wn_index, array( 'varieties' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
wn_section_sygnet( $wn_row, 'start' );
?>
	<div class="container">
		<div class="row gy-5">
			<div class="col-12 col-lg-6">
				<?php
				get_template_part(
					'template-parts/components/section-heading',
					null,
					array(
						'overline' => $wn_row['overline'] ?? '',
						'heading'  => $wn_row['heading'] ?? '',
						'text'     => $wn_row['text'] ?? '',
						'id'       => wn_section_heading_id( $wn_index ),
						'class'    => 'section-heading--prose',
					)
				);
				?>
			</div>
			<?php if ( $wn_items ) : ?>
				<div class="col-12 col-lg-5 offset-lg-1">
					<ul class="varieties__list">
						<?php foreach ( $wn_items as $wn_item ) : ?>
							<li class="varieties__item" data-reveal>
								<div class="varieties__head">
									<h3 class="varieties__name"><?php echo esc_html( $wn_item['name'] ); ?></h3>
									<?php if ( isset( $wn_types[ $wn_item['type'] ?? '' ] ) ) : ?>
										<span class="chip"><?php echo esc_html( $wn_types[ $wn_item['type'] ] ); ?></span>
									<?php endif; ?>
								</div>
								<?php if ( ! empty( $wn_item['description'] ) ) : ?>
									<p class="varieties__description"><?php echo esc_html( $wn_item['description'] ); ?></p>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
