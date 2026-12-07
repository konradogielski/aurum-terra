<?php
/**
 * Strona wina – w barwach jego pary kolorów (bez cen i koszyka).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$wn_id     = get_the_ID();
	$wn_wine   = wn_wine( $wn_id );
	$wn_thumb  = get_post_thumbnail_id();
	$wn_icons  = array( 'meat', 'game', 'fish', 'cheese', 'salad', 'asian', 'mushroom', 'dessert' );
	$wn_params = array_filter(
		array(
			__( 'Szczep', 'winnica' )               => $wn_wine['grapes'],
			__( 'Rocznik', 'winnica' )              => $wn_wine['vintage'],
			__( 'Alkohol', 'winnica' )              => '' !== (string) $wn_wine['alcohol'] ? wn_number( $wn_wine['alcohol'] ) . '% obj.' : '',
			__( 'Pojemność', 'winnica' )            => $wn_wine['volume'],
			__( 'Temperatura podania', 'winnica' ) => $wn_wine['serve'],
			__( 'Numer partii', 'winnica' )         => $wn_wine['lot'],
		)
	);
	$wn_others = get_posts(
		array(
			'post_type'      => 'wino',
			'posts_per_page' => 4,
			'post__not_in'   => array( $wn_id ),
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
	?>
	<div class="wine-single" style="<?php echo esc_attr( wn_wine_colors( $wn_wine['pair'] ) ); ?>">
		<section class="wine-hero" aria-labelledby="wine-title">
			<div class="container">
				<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Okruszki', 'winnica' ); ?>">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'wino' ) ); ?>"><?php esc_html_e( 'Nasze wina', 'winnica' ); ?></a>
					<span aria-hidden="true">/</span>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>
				<div class="row gy-5 align-items-center">
					<div class="col-12 col-lg-6">
						<div class="wine-hero__media">
							<?php echo wn_logo( 'sygnet', null, 'wine-hero__sygnet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG z plików motywu. ?>
							<?php echo wn_image( $wn_thumb, 'wn-bottle', array( 'class' => 'wine-hero__bottle', 'sizes' => '(min-width: 992px) 40vw, 80vw' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>
					<div class="col-12 col-lg-5 offset-lg-1 wine-hero__content">
						<?php if ( $wn_wine['type'] ) : ?>
							<p class="overline text-wine"><?php echo esc_html( sprintf( /* translators: %s: np. białe półsłodkie */ __( 'Wino %s', 'winnica' ), mb_strtolower( $wn_wine['type'] ) ) ); ?></p>
						<?php endif; ?>
						<h1 id="wine-title" class="wine-hero__title"><?php the_title(); ?></h1>
						<?php if ( $wn_wine['meta'] ) : ?>
							<p class="wine-hero__meta"><?php echo esc_html( implode( ' · ', $wn_wine['meta'] ) ); ?></p>
						<?php endif; ?>
						<?php if ( $wn_wine['notes'] ) : ?>
							<p class="wine-hero__notes">
								<span class="screen-reader-text"><?php esc_html_e( 'W smaku:', 'winnica' ); ?></span>
								<?php echo esc_html( implode( ' · ', $wn_wine['notes'] ) ); ?>
							</p>
						<?php endif; ?>
						<?php if ( $wn_wine['description'] ) : ?>
							<div class="wine-hero__description prose"><?php echo wp_kses_post( $wn_wine['description'] ); ?></div>
						<?php endif; ?>
						<?php if ( $wn_wine['serve'] ) : ?>
							<p class="wine-hero__serve">
								<?php echo wn_icon( 'thermometer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php echo esc_html( sprintf( /* translators: %s: zakres temperatur */ __( 'Najlepiej serwować w temperaturze %s.', 'winnica' ), $wn_wine['serve'] ) ); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<?php if ( $wn_wine['pairings'] || $wn_params ) : ?>
			<section class="section surface--wine has-sygnet-bg" aria-labelledby="wine-details-title">
				<?php get_template_part( 'template-parts/components/sygnet-bg', null, array( 'position' => 'end' ) ); ?>
				<div class="container">
					<h2 id="wine-details-title" class="screen-reader-text"><?php esc_html_e( 'O winie', 'winnica' ); ?></h2>
					<div class="row gy-5">
						<?php if ( $wn_wine['pairings'] ) : ?>
							<div class="col-12 col-lg-5">
								<h3 class="wine-details__heading"><?php esc_html_e( 'Idealne do', 'winnica' ); ?></h3>
								<ul class="pairings">
									<?php foreach ( $wn_wine['pairings'] as $wn_pairing ) : ?>
										<?php if ( empty( $wn_pairing['text'] ) ) { continue; } ?>
										<li class="pairings__item">
											<?php echo wn_icon( 'food-' . ( in_array( $wn_pairing['icon'] ?? '', $wn_icons, true ) ? $wn_pairing['icon'] : 'meat' ), null, 'pairings__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $wn_pairing['text'] ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>
						<?php if ( $wn_params ) : ?>
							<div class="col-12 col-lg-6 <?php echo $wn_wine['pairings'] ? 'offset-lg-1' : ''; ?>">
								<h3 class="wine-details__heading"><?php esc_html_e( 'Parametry', 'winnica' ); ?></h3>
								<dl class="params">
									<?php foreach ( $wn_params as $wn_label => $wn_value ) : ?>
										<div class="params__row">
											<dt><?php echo esc_html( $wn_label ); ?></dt>
											<dd><?php echo esc_html( $wn_value ); ?></dd>
										</div>
									<?php endforeach; ?>
								</dl>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section id="skladniki" class="section wine-ingredients" aria-labelledby="ingredients-title">
			<div class="container">
				<div class="row gy-4">
					<div class="col-12 col-lg-4">
						<h2 id="ingredients-title" class="h3"><?php esc_html_e( 'Składniki i wartość energetyczna', 'winnica' ); ?></h2>
					</div>
					<div class="col-12 col-lg-7 offset-lg-1">
						<?php if ( $wn_wine['energy'] ) : ?>
							<p class="wine-ingredients__energy">
								<?php esc_html_e( 'Wartość energetyczna w 100 ml:', 'winnica' ); ?>
								<strong><?php echo esc_html( $wn_wine['energy'] ); ?></strong>
							</p>
						<?php endif; ?>
						<?php if ( $wn_wine['ingredients'] ) : ?>
							<div class="prose"><?php echo wp_kses_post( $wn_wine['ingredients'] ); ?></div>
						<?php elseif ( ! $wn_wine['energy'] ) : ?>
							<p><?php esc_html_e( 'Informacje o składnikach uzupełnimy wkrótce.', 'winnica' ); ?></p>
						<?php endif; ?>
						<?php if ( $wn_wine['allergens'] ) : ?>
							<p class="wine-ingredients__allergens"><?php echo esc_html( $wn_wine['allergens'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $wn_wine['ingredients_url'] ) ) : ?>
							<a class="button button--link" href="<?php echo esc_url( $wn_wine['ingredients_url'] ); ?>" target="_blank" rel="noopener">
								<?php esc_html_e( 'Pełna e-etykieta', 'winnica' ); ?>
								<?php echo wn_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span class="screen-reader-text"><?php esc_html_e( '(otwiera się w nowej karcie)', 'winnica' ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( $wn_wine['label_image'] ) : ?>
							<figure class="wine-ingredients__label">
								<?php echo wn_image( (int) $wn_wine['label_image'], 'large', array( 'alt' => sprintf( /* translators: %s: nazwa wina */ __( 'Etykieta wina %s', 'winnica' ), get_the_title() ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</figure>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	</div>

	<?php if ( $wn_others ) : ?>
		<section class="section wines wines--related" aria-labelledby="related-title">
			<div class="container">
				<div class="section-heading">
					<h2 id="related-title" class="section-heading__title"><?php esc_html_e( 'Pozostałe wina', 'winnica' ); ?></h2>
				</div>
				<ul class="wines__grid">
					<?php foreach ( $wn_others as $wn_other ) : ?>
						<li><?php get_template_part( 'template-parts/components/wine-card', null, array( 'post_id' => $wn_other ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
