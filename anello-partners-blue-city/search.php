<?php
/**
 * Risultati di ricerca.
 *
 * @package Anello
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1>
			<?php
			/* translators: %s: query di ricerca. */
			printf( esc_html__( 'Risultati per: %s', 'anello' ), '<em>' . esc_html( get_search_query() ) . '</em>' );
			?>
		</h1>
	</div>
</section>

<section class="section section--soft">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'news-card' ); ?>>
						<div class="news-body">
							<div class="news-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<a class="news-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Leggi tutto', 'anello' ); ?> →</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '&larr;',
				'next_text' => '&rarr;',
			) );
			?>
		<?php else : ?>
			<p style="text-align:center;color:var(--color-muted);"><?php esc_html_e( 'Nessun risultato trovato. Prova con altre parole chiave.', 'anello' ); ?></p>
			<div style="max-width:480px;margin:24px auto;">
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
