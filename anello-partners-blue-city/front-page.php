<?php
/**
 * Homepage — sezioni in stile Orsingher.
 *
 * @package Anello
 */

get_header();

$hero_eyebrow   = get_theme_mod( 'anello_hero_eyebrow', __( 'Avvocati e Commercialisti · Anello &amp; Partners', 'anello' ) );
$hero_title     = get_theme_mod( 'anello_hero_title', __( 'Ubi ius, ibi remedium', 'anello' ) );
$hero_accent    = get_theme_mod( 'anello_hero_accent', '' );
$hero_text      = get_theme_mod( 'anello_hero_text', '' );
$hero_caption   = get_theme_mod( 'anello_hero_caption', __( 'Lo studio legale e tributario Anello &amp; Partners è un’associazione professionale costituita da avvocati e dottori commercialisti. L’esperienza maturata da ciascuno dei suoi membri, nell’ambito dei rispettivi settori di competenza, consente allo Studio di prestare la propria assistenza nelle principali aree del diritto d’impresa.', 'anello' ) );
$hero_btn       = get_theme_mod( 'anello_hero_btn_text', __( 'Scopri lo studio', 'anello' ) );
$hero_url       = get_theme_mod( 'anello_hero_btn_url', '' );
$hero_img       = get_theme_mod( 'anello_hero_image', '' );
$hero_video     = get_theme_mod( 'anello_hero_video', '' );
$hero_video_off = get_theme_mod( 'anello_hero_video_off', false );
if ( ! $hero_video_off && ! $hero_video ) {
	$hero_video = anello_asset_url( 'assets/video/loop-home.mp4' );
} elseif ( $hero_video_off ) {
	$hero_video = '';
}

$intro_title = get_theme_mod( 'anello_intro_title', __( 'Al servizio di imprese, banche e istituzioni nelle principali aree del diritto.', 'anello' ) );
$intro_text  = get_theme_mod( 'anello_intro_text', '' );

$head_areas_eyebrow = get_theme_mod( 'anello_head_areas_eyebrow', __( 'Competenze', 'anello' ) );
$head_areas_title   = get_theme_mod( 'anello_head_areas_title', __( 'Aree di Attività', 'anello' ) );
$head_areas_text    = get_theme_mod( 'anello_head_areas_text', __( 'Assistenza specialistica nelle principali aree del diritto d’impresa, della fiscalità e della finanza.', 'anello' ) );
$head_sedi_eyebrow  = get_theme_mod( 'anello_head_sedi_eyebrow', __( 'Dove siamo', 'anello' ) );
$head_sedi_title    = get_theme_mod( 'anello_head_sedi_title', __( 'Le nostre sedi', 'anello' ) );
$head_prof_eyebrow  = get_theme_mod( 'anello_head_prof_eyebrow', __( 'Il team', 'anello' ) );
$head_prof_title    = get_theme_mod( 'anello_head_prof_title', __( 'I professionisti', 'anello' ) );
$head_prof_text     = get_theme_mod( 'anello_head_prof_text', __( 'Avvocati e dottori commercialisti al servizio delle imprese. Scopri l’organico completo dello studio.', 'anello' ) );
$head_news_eyebrow  = get_theme_mod( 'anello_head_news_eyebrow', __( 'Aggiornamenti', 'anello' ) );
$head_news_title    = get_theme_mod( 'anello_head_news_title', __( 'Notizie', 'anello' ) );
$head_news_text     = get_theme_mod( 'anello_head_news_text', __( 'Le ultime lettere di informazione dello studio.', 'anello' ) );
$head_contatti_eyebrow = get_theme_mod( 'anello_head_contatti_eyebrow', __( 'Parliamo del tuo caso', 'anello' ) );
$head_contatti_title   = get_theme_mod( 'anello_head_contatti_title', __( 'Contatti', 'anello' ) );

$offices  = anello_offices();
$areas    = anello_practice_areas();
$sectors  = anello_sectors();
$partners = anello_partners();

$arrow_svg = '<svg viewBox="0 0 32 25" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><g fill="currentColor"><polygon transform="rotate(-45 19.05 11.93)" points="27.49 3.5 27.49 20.37 10.62 20.37 10.62 18.74 25.86 18.74 25.86 3.5"/><rect x="0" y="11.18" width="29.12" height="1.63"/></g></svg>';
?>

<!-- Hero -->
<?php
$hero_class = $hero_video ? 'home-hero has-video' : 'home-hero';
$hero_style = ( ! $hero_video && $hero_img ) ? 'style="background:linear-gradient(150deg, rgba(50,125,115,.94), rgba(30,74,69,.94)), url(' . esc_url( $hero_img ) . ') center/cover no-repeat;"' : '';
?>
<section class="<?php echo esc_attr( $hero_class ); ?>" <?php echo $hero_style; // phpcs:ignore ?>>
	<?php if ( $hero_video ) : ?>
		<div class="hero-video">
			<video autoplay muted loop playsinline poster="<?php echo esc_url( $hero_img ); ?>">
				<source src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4">
			</video>
		</div>
	<?php else : ?>
		<div class="hero-anello" aria-hidden="true">
			<span class="ring ring--1"></span>
			<span class="ring ring--2"></span>
			<span class="ring ring--3"></span>
		</div>
	<?php endif; ?>
	<div class="container">
		<div class="hero-main">
			<h1 class="hero-anim hero-anim--1">
				<span class="hero-latin"><?php
					$anello_title_words = preg_split( '/\s+/', trim( wp_strip_all_tags( $hero_title ) ) );
					$anello_title_first = true;
					foreach ( $anello_title_words as $anello_title_w ) {
						if ( '' === $anello_title_w ) {
							continue;
						}
						echo $anello_title_first ? '' : ' ';
						echo '<span class="word">' . esc_html( $anello_title_w ) . '</span>';
						$anello_title_first = false;
					}
				?></span>
				<?php if ( $hero_accent ) : ?>
					<em><?php
						$anello_acc_words = preg_split( '/\s+/', trim( wp_strip_all_tags( $hero_accent ) ) );
						$anello_acc_first = true;
						foreach ( $anello_acc_words as $anello_acc_w ) {
							if ( '' === $anello_acc_w ) {
								continue;
							}
							echo $anello_acc_first ? '' : ' ';
							echo '<span class="word">' . esc_html( $anello_acc_w ) . '</span>';
							$anello_acc_first = false;
						}
					?></em>
				<?php endif; ?>
			</h1>
			<div class="hero-cta hero-anim hero-anim--2">
				<?php if ( $hero_url ) : ?>
					<a class="btn btn--solid" href="<?php echo esc_url( $hero_url ); ?>"><?php echo esc_html( $hero_btn ); ?><?php echo $arrow_svg; // phpcs:ignore ?></a>
				<?php endif; ?>
				<a class="btn btn--light" href="#aree"><?php esc_html_e( 'Aree di attività', 'anello' ); ?><?php echo $arrow_svg; // phpcs:ignore ?></a>
			</div>
			<div class="hero-scroll hero-anim hero-anim--3"><a href="#sedi"><span class="mouse" aria-hidden="true"></span><?php esc_html_e( 'Scorri', 'anello' ); ?></a></div>
		</div>
	</div>

	<?php
	$ticker_query = new WP_Query( array(
		'post_type'           => 'post',
		'posts_per_page'      => 8,
		'ignore_sticky_posts' => true,
	) );
	?>
	<div class="hero-ticker">
		<span class="hero-ticker-label"><?php esc_html_e( 'News in evidenza', 'anello' ); ?></span>
		<div class="marquee">
			<div class="marquee-track">
				<?php if ( $ticker_query->have_posts() ) : ?>
					<?php for ( $tl = 0; $tl < 2; $tl++ ) : ?>
						<?php
						$ticker_query->rewind_posts();
						while ( $ticker_query->have_posts() ) :
							$ticker_query->the_post();
							?>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><span class="marquee-sep">&#9670;</span>
						<?php endwhile; ?>
					<?php endfor; ?>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- Intro / missione -->
<section class="section section--white home-intro">
	<div class="container">
		<div data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Lo studio', 'anello' ); ?></span>
			<h2 class="home-title reveal-type"><?php echo wp_kses_post( $intro_title ); ?></h2>
			<?php if ( $intro_text ) : ?>
				<p class="intro-text"><?php echo esc_html( $intro_text ); ?></p>
			<?php endif; ?>
			<?php
			$studio_url  = anello_page_url( 'studio' );
			?>
			<a class="btn btn--pill" href="<?php echo esc_url( $studio_url ); ?>"><?php esc_html_e( 'Scopri lo studio', 'anello' ); ?><?php echo $arrow_svg; // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<!-- Aree di attività -->
<section class="section section--soft" id="aree">
	<div class="container">
		<div class="news-head" data-reveal>
			<div>
				<span class="eyebrow"><?php echo esc_html( $head_areas_eyebrow ); ?></span>
				<h2 class="home-title"><?php echo esc_html( $head_areas_title ); ?></h2>
				<p style="color:var(--color-muted);margin:0;"><?php echo esc_html( $head_areas_text ); ?></p>
			</div>
		</div>

		<div class="activity-grid">
			<?php foreach ( $areas as $i => $area ) : ?>
				<a class="activity-item" data-reveal="up" style="--rd:<?php echo esc_attr( $i * 70 ); ?>ms" href="<?php echo esc_url( anello_areas_page_url() . '#area-' . $area['slug'] ); ?>">
					<div class="_icon"><?php echo anello_area_icon( ( ! empty( $area['icon'] ) ? $area['icon'] : $area['slug'] ) ); // phpcs:ignore ?></div>
					<h3><?php echo esc_html( anello_area_label( $area, 'title' ) ); ?></h3>
					<span class="_go"><?php esc_html_e( 'Leggi', 'anello' ); ?><?php echo $arrow_svg; // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Statistiche -->
<section class="section--white">
	<div class="container">
		<div class="stats" data-reveal>
			<?php $stats_fallback = array( 4, 500, 11, count( anello_all_people() ) ); ?>
			<?php for ( $s = 1; $s <= 4; $s++ ) : ?>
				<?php $label = get_theme_mod( "anello_stat_{$s}_label", '' ); ?>
				<?php $value = get_theme_mod( "anello_stat_{$s}_value", isset( $stats_fallback[ $s - 1 ] ) ? $stats_fallback[ $s - 1 ] : 0 ); ?>
				<?php if ( $label ) : ?>
					<div class="stat">
						<div class="stat-num" data-count="<?php echo esc_attr( $value ); ?>">0</div>
						<div class="stat-label"><?php echo esc_html( $label ); ?></div>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- Sedi -->
<section class="section section--soft" id="sedi">
	<div class="container">
		<div class="news-head" data-reveal>
			<div>
				<span class="eyebrow"><?php echo esc_html( $head_sedi_eyebrow ); ?></span>
				<h2 class="home-title"><?php echo esc_html( $head_sedi_title ); ?></h2>
			</div>
		</div>
		<div class="offices-grid">
			<?php foreach ( $offices as $ofindex => $office ) : ?>
				<div class="office-card js-office-open" tabindex="0" role="button"
					data-office="<?php echo esc_attr( $office['label'] ); ?>"
					data-city="<?php echo esc_attr( anello_city_key( $office['label'] ) ); ?>"
					data-address="<?php echo esc_attr( $office['address'] ); ?>"
					data-phone="<?php echo esc_attr( $office['phone'] ); ?>"
					data-fax="<?php echo esc_attr( $office['fax'] ); ?>"
					data-email="<?php echo esc_attr( implode( ', ', anello_office_emails( $office ) ) ); ?>"
					data-map="<?php echo esc_url( anello_office_map_url( $office['label'], $office['address'] ) ); ?>"
					data-reveal="up" style="--rd:<?php echo esc_attr( $ofindex * 90 ); ?>ms">
					<div class="office-avatar"><?php if ( anello_office_photo( $office['label'] ) ) : ?><img src="<?php echo esc_url( anello_office_photo( $office['label'] ) ); ?>" alt="<?php echo esc_attr( $office['label'] ); ?>" loading="lazy"><?php else : ?><span><?php echo esc_html( anello_first_char( $office['label'] ) ); ?></span><?php endif; ?></div>
					<h3><?php echo esc_html( $office['label'] ); ?></h3>
					<p><?php echo esc_html( $office['address'] ); ?></p>
					<span class="office-open"><?php esc_html_e( 'Dettagli', 'anello' ); ?> →</span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- I Professionisti (richiamo alla sezione dedicata) -->
<section class="section section--white" id="professionisti">
	<div class="container">
		<div class="news-head" data-reveal>
			<div>
				<span class="eyebrow"><?php echo esc_html( $head_prof_eyebrow ); ?></span>
				<h2 class="home-title"><?php echo esc_html( $head_prof_title ); ?></h2>
				<p style="color:var(--color-muted);margin:0;"><?php echo esc_html( $head_prof_text ); ?></p>
			</div>
			<?php
			$profs_url  = anello_page_url( 'professionisti' );
			?>
			<a class="btn btn--solid" href="<?php echo esc_url( $profs_url ); ?>"><?php esc_html_e( 'Tutti i professionisti', 'anello' ); ?><?php echo $arrow_svg; // phpcs:ignore ?></a>
		</div>
		<div class="partners-grid">
			<?php foreach ( array_slice( $partners, 0, 4 ) as $pindex => $partner ) : ?>
				<?php $partner_photo = anello_prof_photo( $partner['name'] ); ?>
				<?php $person_url    = anello_prof_url( $partner['name'] ); ?>
				<article class="partner-card" data-reveal="up" style="--rd:<?php echo esc_attr( $pindex * 80 ); ?>ms">
					<?php if ( $partner_photo ) : ?>
						<div class="partner-photo"><img src="<?php echo esc_url( $partner_photo ); ?>" alt="<?php echo esc_attr( $partner['name'] ); ?>"></div>
					<?php else : ?>
						<div class="partner-avatar"><span><?php echo esc_html( $partner['initials'] ); ?></span></div>
					<?php endif; ?>
					<div class="partner-body">
						<h3><?php echo esc_html( $partner['name'] ); ?></h3>
						<div class="partner-role"><?php echo esc_html( $partner['role'] ); ?></div>
						<p class="partner-preview"><?php echo esc_html( anello_partner_preview( $partner['name'] ) ); ?></p>
						<a class="person-more" href="<?php echo esc_url( $person_url ); ?>"><?php esc_html_e( 'Leggi di più', 'anello' ); ?> →</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Press & News (richiamo alla sezione dedicata) -->
<section class="section section--soft" id="notizie">
	<div class="container">
		<div class="news-head" data-reveal>
			<div>
				<span class="eyebrow"><?php echo esc_html( $head_news_eyebrow ); ?></span>
				<h2 class="home-title"><?php echo esc_html( $head_news_title ); ?></h2>
				<p style="color:var(--color-muted);margin:0;"><?php echo esc_html( $head_news_text ); ?></p>
			</div>
			<?php
			$press_url  = anello_page_url( 'notizie' );
			?>
			<a class="btn btn--solid" href="<?php echo esc_url( $press_url ); ?>"><?php esc_html_e( 'Tutte le novità', 'anello' ); ?><?php echo $arrow_svg; // phpcs:ignore ?></a>
		</div>

		<?php
		$teaser_query = new WP_Query( array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
		) );
		?>

		<?php if ( $teaser_query->have_posts() ) : ?>
			<ul class="news-grid">
				<?php while ( $teaser_query->have_posts() ) : $teaser_query->the_post(); ?>
					<li class="news-item" data-reveal>
						<div class="_meta">
							<?php
							$cat = get_the_category();
							if ( ! empty( $cat ) ) {
								echo '<span class="cat">' . esc_html( $cat[0]->name ) . '</span>';
							}
							echo esc_html( get_the_date() );
							?>
						</div>
						<span class="_arrow">→</span>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p style="color:var(--color-muted);"><?php esc_html_e( 'Nessuna notizia pubblicata.', 'anello' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<!-- Contatti -->
<section class="section section--soft" id="contatti">
	<div class="container">
		<div class="news-head" data-reveal>
			<div>
				<span class="eyebrow"><?php echo esc_html( $head_contatti_eyebrow ); ?></span>
				<h2 class="home-title"><?php echo esc_html( $head_contatti_title ); ?></h2>
			</div>
		</div>

		<div class="contact-grid" data-reveal>
			<div class="contact-info">
				<h3 style="font-weight:300;color:var(--color-teal);font-size:1.3rem;"><?php esc_html_e( 'Studio Anello &amp; Partners', 'anello' ); ?></h3>

				<?php $map_query = get_theme_mod( 'anello_map_query', '' ); ?>
				<?php if ( $map_query ) : ?>
					<div class="contact-line"><span class="ic">&#128205;</span><span><?php echo esc_html( $map_query ); ?></span></div>
				<?php endif; ?>

				<?php $phone = get_theme_mod( 'anello_contact_phone', '' ); ?>
				<?php if ( $phone ) : ?>
					<div class="contact-line"><span class="ic">&#9742;</span><span><?php echo esc_html( $phone ); ?></span></div>
				<?php endif; ?>

				<?php $email = get_theme_mod( 'anello_contact_email', '' ); ?>
				<?php if ( $email ) : ?>
					<div class="contact-line"><span class="ic">&#9993;</span><span><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></span></div>
				<?php endif; ?>

				<?php $linkedin = anello_linkedin_url(); ?>
				<?php if ( $linkedin ) : ?>
					<div class="contact-line"><span class="ic"><?php echo anello_linkedin_icon(); // phpcs:ignore ?></span><span><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a></span></div>
				<?php endif; ?>

				<?php $hours = get_theme_mod( 'anello_contact_hours', '' ); ?>
				<?php if ( $hours ) : ?>
					<div class="contact-line"><span class="ic">&#9201;</span><span><?php echo esc_html( $hours ); ?></span></div>
				<?php endif; ?>

				<?php if ( $map_query ) : ?>
					<div class="contact-map">
						<iframe title="<?php esc_attr_e( 'Mappa dello studio', 'anello' ); ?>" loading="lazy"
							src="https://www.openstreetmap.org/export/embed.html?bbox=12.23,41.73,12.71,42.02&amp;layer=mapnik&amp;marker=41.8830,12.4920"></iframe>
						<span class="map-pin map-pin--contact" aria-hidden="true"><?php echo anello_office_marker( 'Roma' ); // phpcs:ignore ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php $contact_msg = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : ''; ?>
			<form class="contact-form" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php wp_nonce_field( 'anello_contact', 'anello_contact_nonce' ); ?>
				<input type="hidden" name="anello_form" value="contatti">

				<?php if ( 'ok' === $contact_msg ) : ?>
					<div class="form-msg ok"><?php esc_html_e( 'Grazie! Il messaggio è stato inviato. Ti ricontatteremo al più presto.', 'anello' ); ?></div>
				<?php elseif ( 'err' === $contact_msg ) : ?>
					<div class="form-msg err"><?php esc_html_e( 'Si è verificato un errore durante l’invio. Controlla i campi e riprova.', 'anello' ); ?></div>
				<?php endif; ?>

				<label for="anello_name"><?php esc_html_e( 'Nome', 'anello' ); ?> *</label>
				<input type="text" id="anello_name" name="anello_name" required>

				<label for="anello_email"><?php esc_html_e( 'Email', 'anello' ); ?> *</label>
				<input type="email" id="anello_email" name="anello_email" required>

				<label for="anello_message"><?php esc_html_e( 'Messaggio', 'anello' ); ?> *</label>
				<textarea id="anello_message" name="anello_message" required></textarea>

				<button type="submit" class="btn btn--solid"><?php esc_html_e( 'Invia messaggio', 'anello' ); ?></button>
			</form>
		</div>
	</div>
</section>

<?php
get_footer();
