<?php
/**
 * Pojedyncza aktualność.
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="page-header">
			<div class="container">
				<p class="overline">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</p>
				<h1 class="page-header__title"><?php the_title(); ?></h1>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container article__media">
				<?php echo wn_image( get_post_thumbnail_id(), 'wn-wide', array( 'class' => 'article__image', 'sizes' => '(min-width: 1200px) 1140px, 100vw' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
		<div class="container section section--content">
			<div class="prose">
				<?php the_content(); ?>
			</div>
			<?php $wn_posts_page = (int) get_option( 'page_for_posts' ); ?>
			<?php if ( $wn_posts_page ) : ?>
				<p class="article__back">
					<a class="button button--link" href="<?php echo esc_url( get_permalink( $wn_posts_page ) ); ?>">
						<?php esc_html_e( 'Wszystkie aktualności', 'winnica' ); ?>
						<?php echo wn_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</p>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
