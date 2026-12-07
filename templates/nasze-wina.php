<?php
/**
 * Template Name: Nasze wina
 *
 * Strona z listą win i filtrem koloru. Wstęp = „Wstęp” strony (zajawka),
 * pod listą można dodać sekcje ACF (np. zaproszenie).
 * Bez JS: linki ?kolor=… filtrują po stronie serwera; z JS – bez przeładowania.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_page_url = (string) get_permalink();
$wn_colors   = get_terms(
	array(
		'taxonomy'   => 'kolor-wina',
		'hide_empty' => true,
	)
);
$wn_colors   = is_array( $wn_colors ) ? $wn_colors : array();
$wn_active   = isset( $_GET['kolor'] ) ? sanitize_key( wp_unslash( $_GET['kolor'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- publiczny filtr listy.
$wn_active   = in_array( $wn_active, wp_list_pluck( $wn_colors, 'slug' ), true ) ? $wn_active : '';
$wn_wines    = get_posts(
	array(
		'post_type'      => 'wino',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'fields'         => 'ids',
	)
);

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/components/page-header' );
	?>
	<section class="section section--wine-archive" aria-label="<?php esc_attr_e( 'Lista win', 'winnica' ); ?>">
		<div class="container">
			<?php if ( count( $wn_colors ) > 1 ) : ?>
				<nav class="wine-filter" aria-label="<?php esc_attr_e( 'Filtruj wina według koloru', 'winnica' ); ?>" data-wine-filter>
					<ul class="wine-filter__list">
						<li>
							<a class="wine-filter__link" href="<?php echo esc_url( $wn_page_url ); ?>" data-filter=""<?php echo '' === $wn_active ? ' aria-current="true"' : ''; ?>>
								<?php esc_html_e( 'Wszystkie', 'winnica' ); ?>
							</a>
						</li>
						<?php foreach ( $wn_colors as $wn_color ) : ?>
							<li>
								<a class="wine-filter__link" href="<?php echo esc_url( add_query_arg( 'kolor', $wn_color->slug, $wn_page_url ) ); ?>" data-filter="<?php echo esc_attr( $wn_color->slug ); ?>"<?php echo $wn_active === $wn_color->slug ? ' aria-current="true"' : ''; ?>>
									<?php echo esc_html( $wn_color->name ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="screen-reader-text" aria-live="polite" data-wine-filter-status></p>
				</nav>
			<?php endif; ?>

			<?php if ( $wn_wines ) : ?>
				<ul class="wines__grid" data-wine-grid>
					<?php foreach ( $wn_wines as $wn_wine ) : ?>
						<?php $wn_slugs = wp_list_pluck( get_the_terms( $wn_wine, 'kolor-wina' ) ?: array(), 'slug' ); ?>
						<li data-colors="<?php echo esc_attr( implode( ' ', $wn_slugs ) ); ?>"<?php echo $wn_active && ! in_array( $wn_active, $wn_slugs, true ) ? ' hidden' : ''; ?>>
							<?php get_template_part( 'template-parts/components/wine-card', null, array( 'post_id' => $wn_wine, 'heading_level' => 'h2' ) ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p><?php esc_html_e( 'Wkrótce pokażemy tu nasze wina.', 'winnica' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	foreach ( wn_sections() as $wn_index => $wn_row ) {
		$wn_layout = sanitize_key( $wn_row['acf_fc_layout'] ?? '' );
		if ( 'hero' !== $wn_layout && locate_template( "template-parts/sections/{$wn_layout}.php" ) ) {
			get_template_part( "template-parts/sections/{$wn_layout}", null, array( 'row' => $wn_row, 'index' => (int) $wn_index + 1 ) );
		}
	}
endwhile;

get_footer();
