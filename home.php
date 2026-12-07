<?php
/**
 * Aktualności (strona wpisów).
 *
 * @package winnica
 */

defined( 'ABSPATH' ) || exit;

$wn_posts_page = (int) get_option( 'page_for_posts' );

get_header();
?>
<header class="page-header">
	<div class="container">
		<h1 class="page-header__title"><?php echo esc_html( $wn_posts_page ? get_the_title( $wn_posts_page ) : __( 'Aktualności', 'winnica' ) ); ?></h1>
		<?php if ( $wn_posts_page && has_excerpt( $wn_posts_page ) ) : ?>
			<p class="page-header__lead lead"><?php echo esc_html( get_the_excerpt( $wn_posts_page ) ); ?></p>
		<?php endif; ?>
	</div>
</header>

<section class="section section--list" aria-label="<?php esc_attr_e( 'Lista aktualności', 'winnica' ); ?>">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/post-card' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text'          => __( 'Nowsze', 'winnica' ),
					'next_text'          => __( 'Starsze', 'winnica' ),
					'screen_reader_text' => __( 'Kolejne strony aktualności', 'winnica' ),
				)
			);
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'Wkrótce pojawią się tu wiadomości z winnicy.', 'winnica' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
