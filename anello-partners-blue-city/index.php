<?php
/**
 * Template di fallback principale.
 *
 * @package Anello
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1><?php echo is_home() ? esc_html( get_bloginfo( 'name' ) ) : wp_kses_post( get_the_archive_title() ); ?></h1>
	</div>
</section>

<section class="section section--soft">
	<div class="container">
		<div class="news-grid">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'news-card' ); ?>>
						<div class="news-media"><?php anello_card_thumbnail(); ?></div>
						<div class="news-body">
							<div class="news-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<a class="news-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Leggi tutto', 'anello' ); ?> →</a>
						</div>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nessun contenuto trovato.', 'anello' ); ?></p>
			<?php endif; ?>
		</div>

		<?php
		the_posts_pagination( array(
			'mid_size'  => 2,
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
		) );
		?>
	</div>
</section>

<?php
get_footer();
