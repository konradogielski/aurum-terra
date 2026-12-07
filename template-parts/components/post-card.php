<?php
/**
 * Karta aktualności (wpisu).
 *
 * Argumenty: heading_level (h2|h3, domyślnie h2).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_level = 'h3' === ( $args['heading_level'] ?? '' ) ? 'h3' : 'h2';
?>
<article <?php post_class( 'post-card' ); ?> data-reveal>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-card__media">
			<?php echo wn_image( get_post_thumbnail_id(), 'wn-card', array( 'class' => 'post-card__image', 'sizes' => '(min-width: 992px) 33vw, (min-width: 768px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php endif; ?>
	<div class="post-card__body">
		<p class="post-card__date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<<?php echo esc_html( $wn_level ); ?> class="post-card__title">
			<a class="post-card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $wn_level ); ?>>
		<?php if ( has_excerpt() || get_the_content() ) : ?>
			<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
		<?php endif; ?>
	</div>
</article>
