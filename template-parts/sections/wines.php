<?php
/**
 * Sekcja: wybrane wina (karty w kolorach etykiet).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_row   = $args['row'];
$wn_index = $args['index'];
$wn_wines = array_filter( array_map( 'intval', (array) ( $wn_row['wines'] ?? array() ) ) );

if ( ! $wn_wines ) {
	return;
}

echo wn_section_open( $wn_row, $wn_index, array( 'wines' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
	<div class="container">
		<div class="wines__head">
			<?php
			get_template_part(
				'template-parts/components/section-heading',
				null,
				array(
					'overline' => $wn_row['overline'] ?? '',
					'heading'  => $wn_row['heading'] ?? '',
					'text'     => $wn_row['text'] ?? '',
					'id'       => wn_section_heading_id( $wn_index ),
					'class'    => 'section-heading--split',
				)
			);
			?>
		</div>
		<ul class="wines__grid">
			<?php foreach ( $wn_wines as $wn_wine ) : ?>
				<li><?php get_template_part( 'template-parts/components/wine-card', null, array( 'post_id' => $wn_wine ) ); ?></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( ! empty( $wn_row['button'] ) ) : ?>
			<div class="wines__more">
				<?php get_template_part( 'template-parts/components/button', null, array( 'link' => $wn_row['button'], 'variant' => 'outline', 'arrow' => true ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
