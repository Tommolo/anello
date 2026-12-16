<?php
/**
 * Archivio "News e Studi di caso": markup condiviso.
 *
 * Lo stesso elenco deve comparire in due situazioni diverse, che WordPress
 * gestisce con template diversi:
 *
 * 1. la pagina ha il template "News e Studi di caso"  -> page-notizie-pubblicazioni.php;
 * 2. la pagina è impostata come "Pagina degli articoli"
 *    (Impostazioni > Lettura)                          -> home.php.
 *
 * Nel secondo caso WordPress non esegue MAI il template di pagina: usa
 * home.php (o index.php come ripiego). Per questo il solo template di pagina
 * non bastava e i due pulsanti non comparivano. Il markup vive qui e viene
 * richiamato da entrambi i template, così l'aspetto è identico in tutti e due
 * i casi.
 *
 * @package Anello
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dati comuni all'archivio (categoria dei casi, query, conteggi).
 *
 * @return array
 */
function anello_news_archive_data() {
	$case_slug = 'studi-di-caso';
	$case_term = get_term_by( 'slug', $case_slug, 'category' );
	$case_id   = $case_term ? (int) $case_term->term_id : 0;

	$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 24,
			'paged'               => $paged,
			'ignore_sticky_posts' => true,
		)
	);

	$case_count = 0;
	if ( $case_id ) {
		$term_obj = get_term( $case_id, 'category' );
		if ( $term_obj && ! is_wp_error( $term_obj ) ) {
			$case_count = (int) $term_obj->count;
		}
	}

	return array(
		'case_slug'  => $case_slug,
		'case_id'    => $case_id,
		'paged'      => $paged,
		'query'      => $query,
		'all_count'  => (int) $query->found_posts,
		'case_count' => $case_count,
	);
}

/**
 * Titolo da mostrare nella hero.
 *
 * Quando la pagina è la "Pagina degli articoli" il loop non è quello della
 * pagina, quindi the_title() restituirebbe il titolo del primo articolo:
 * qui si legge il titolo della pagina impostata in Impostazioni > Lettura.
 *
 * @return string
 */
function anello_news_archive_title() {
	$page_id = (int) get_option( 'page_for_posts' );

	if ( $page_id ) {
		return (string) get_the_title( $page_id );
	}

	/* Nessuna pagina degli articoli impostata: home.php serve gli ultimi
	   articoli e the_title() restituirebbe il titolo del primo di essi. */
	if ( is_home() ) {
		return (string) get_bloginfo( 'name' );
	}

	return (string) get_the_title();
}

/**
 * URL di base per la paginazione.
 *
 * @return string
 */
function anello_news_archive_base_url() {
	$page_id = (int) get_option( 'page_for_posts' );

	if ( $page_id ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}

	/* Home che elenca gli ultimi articoli: get_permalink() restituirebbe
	   l'indirizzo del primo articolo, non quello dell'archivio. */
	if ( is_home() ) {
		return home_url( '/' );
	}

	$url = get_permalink();
	if ( $url ) {
		return $url;
	}

	return home_url( '/' );
}

/**
 * Stampa la hero e l'elenco con il selettore News / Studi di caso.
 *
 * @return void
 */
function anello_news_archive_render() {
	$data = anello_news_archive_data();

	$case_slug  = $data['case_slug'];
	$case_id    = $data['case_id'];
	$paged      = $data['paged'];
	$query      = $data['query'];
	$all_count  = $data['all_count'];
	$case_count = $data['case_count'];
	$base       = anello_news_archive_base_url();
	?>

	<section class="page-hero">
		<?php echo anello_curves( 'tl', 'gold', 'curves', 'med' ); // phpcs:ignore ?>
		<div class="container">
			<span class="eyebrow"><?php esc_html_e( 'Anello &amp; Partners', 'anello' ); ?></span>
			<h1><?php echo esc_html( anello_news_archive_title() ); ?></h1>
			<p><?php esc_html_e( 'Le novità normative, fiscali e societarie commentate dallo Studio e gli studi di caso sulle pronunce che abbiamo seguito.', 'anello' ); ?></p>
		</div>
	</section>

	<section class="section section--white">
		<div class="container">
			<div class="news-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Archivio', 'anello' ); ?></span>
					<h2 class="home-title"><?php esc_html_e( 'Tutti i contenuti', 'anello' ); ?></h2>
					<p class="news-intro"><?php esc_html_e( 'Scegli se leggere tutte le pubblicazioni oppure solo gli studi di caso.', 'anello' ); ?></p>
				</div>
			</div>

			<div class="news-notch" data-news-segmented role="tablist" aria-label="<?php esc_attr_e( 'Filtra i contenuti', 'anello' ); ?>">
				<button type="button" class="active" data-segment="all" role="tab" aria-selected="true">
					<?php esc_html_e( 'News', 'anello' ); ?>
					<span class="news-notch__count"><?php echo esc_html( (string) $all_count ); ?></span>
				</button>
				<button type="button" data-segment="<?php echo esc_attr( $case_slug ); ?>" role="tab" aria-selected="false">
					<?php esc_html_e( 'Studi di caso', 'anello' ); ?>
					<span class="news-notch__count"><?php echo esc_html( (string) $case_count ); ?></span>
				</button>
			</div>

			<?php if ( $query->have_posts() ) : ?>
				<div class="news-banner-grid" data-news-list>
					<?php $anello_n = 0; ?>
					<?php while ( $query->have_posts() ) : $query->the_post(); $anello_n++; ?>
						<?php
						$anello_item_cats = array( 'all' );
						$anello_cat_names = array();
						foreach ( get_the_category() as $anello_cat ) {
							$anello_item_cats[] = $anello_cat->slug;
							$anello_cat_names[] = $anello_cat->name;
						}
						$anello_is_case = in_array( $case_slug, $anello_item_cats, true );
						?>
						<article <?php post_class( 'news-banner-item js-filter-item' ); ?> data-cat="<?php echo esc_attr( implode( ' ', $anello_item_cats ) ); ?>" data-reveal="up" style="--rd:<?php echo esc_attr( ( $anello_n * 60 ) % 480 ); ?>ms">
							<a class="_thumb" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php anello_card_thumbnail(); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( anello_category_banner() ); ?>" alt="<?php the_title_attribute(); ?>">
								<?php endif; ?>
								<?php if ( $anello_is_case ) : ?>
									<span class="case-flag"><?php esc_html_e( 'Studio di caso', 'anello' ); ?></span>
								<?php endif; ?>
							</a>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="_meta">
								<?php
								if ( ! empty( $anello_cat_names ) ) {
									echo '<span class="cat">' . esc_html( $anello_cat_names[0] ) . '</span>';
								}
								echo esc_html( get_the_date() );
								?>
							</div>
							<a class="_more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Leggi tutto', 'anello' ); ?> &rarr;</a>
						</article>
					<?php endwhile; ?>
				</div>

				<p class="news-empty" data-news-empty hidden><?php esc_html_e( 'Nessuno studio di caso in questa pagina.', 'anello' ); ?></p>

				<?php
				$anello_links = paginate_links(
					array(
						'total'     => (int) $query->max_num_pages,
						'current'   => $paged,
						'mid_size'  => 1,
						'prev_text' => '&larr;',
						'next_text' => '&rarr;',
						'type'      => 'array',
						'format'    => '?page=%#%',
						'base'      => $base . '%_%',
					)
				);
				if ( ! empty( $anello_links ) && $query->max_num_pages > 1 ) :
					?>
					<nav class="pagination" aria-label="<?php esc_attr_e( 'Paginazione', 'anello' ); ?>">
						<?php foreach ( $anello_links as $anello_link ) : ?>
							<?php echo wp_kses_post( $anello_link ); ?>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>

				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p class="news-empty"><?php esc_html_e( 'Nessun contenuto pubblicato.', 'anello' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php
}

/**
 * Indica se la pagina corrente è l'archivio dei casi (o la pagina degli articoli).
 *
 * @return bool
 */
function anello_is_news_archive() {
	if ( is_home() ) {
		return true;
	}

	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id && is_page( $page_id ) ) {
		return true;
	}

	return is_page_template( 'page-notizie-pubblicazioni.php' );
}
