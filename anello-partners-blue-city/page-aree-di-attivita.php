<?php
/**
 * Template Name: Aree di Attività
 * Descrizione: pagina dedicata con tutte le aree spiegate in dettaglio.
 *
 * @package Anello
 */

get_header();

$areas = anello_practice_areas();
?>

<section class="page-hero">
	<?php echo anello_curves( 'tr', 'gold', 'waves', 'med', 'h' ); // phpcs:ignore ?>
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Competenze', 'anello' ); ?></span>
		<h1><?php the_title(); ?></h1>
		<p><?php esc_html_e( 'Ogni area è seguita da un team dedicato di avvocati e commercialisti, in collaborazione con specialisti del settore.', 'anello' ); ?></p>
		<div class="hero-chips">
			<span class="hero-chip"><b><?php echo count( $areas ); ?></b> <?php esc_html_e( 'Aree di attività', 'anello' ); ?></span>
			<span class="hero-chip"><?php esc_html_e( 'Diritto, fiscalità e finanza', 'anello' ); ?></span>
			<span class="hero-chip"><?php esc_html_e( 'Assistenza nazionale e internazionale', 'anello' ); ?></span>
		</div>
	</div>
</section>

<section class="section section--white" style="padding:64px 0 0;">
	<div class="container">
		<div class="areas-intro" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Lo Studio', 'anello' ); ?></span>
			<h2 class="home-title"><?php esc_html_e( 'Lo studio legale e tributario Anello &amp; Partners è un’associazione professionale di avvocati e dottori commercialisti.', 'anello' ); ?></h2>
			<p><?php esc_html_e( 'L’esperienza maturata da ciascuno dei suoi membri, nell’ambito dei rispettivi settori di competenza, consente allo Studio di prestare la propria assistenza nelle principali aree del diritto d’impresa.', 'anello' ); ?></p>
			<div class="areas-stats">
				<div class="as"><b data-count="<?php echo count( anello_offices() ); ?>">0</b><span><?php esc_html_e( 'Sedi', 'anello' ); ?></span></div>
				<div class="as"><b data-count="<?php echo count( anello_practice_areas() ); ?>">0</b><span><?php esc_html_e( 'Aree di attività', 'anello' ); ?></span></div>
				<div class="as"><b data-count="<?php echo count( anello_all_people() ); ?>">0</b><span><?php esc_html_e( 'Professionisti', 'anello' ); ?></span></div>
			</div>
		</div>
	</div>
</section>

<!-- Menu rapido alle aree -->
<section class="section section--soft" style="padding:48px 0;" aria-label="<?php esc_attr_e( 'Indice delle aree', 'anello' ); ?>">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Esplora le aree', 'anello' ); ?></span>
		<div class="areas-index" role="list">
			<?php foreach ( $areas as $area ) : ?>
				<a href="#area-<?php echo esc_attr( $area['slug'] ); ?>"><?php echo esc_html( anello_area_label( $area, 'title' ) ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Aree in dettaglio -->
<section class="section section--white" id="aree-dettaglio">
	<div class="container">
		<div class="news-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Approfondimenti', 'anello' ); ?></span>
				<h2 class="home-title"><?php esc_html_e( 'Le aree di competenza in dettaglio', 'anello' ); ?></h2>
			</div>
		</div>
		<div class="areas-accordion">
			<?php $area_i = 1; ?>
			<?php foreach ( $areas as $area ) : ?>
				<div class="area-acc" id="area-<?php echo esc_attr( $area['slug'] ); ?>" data-reveal="up" style="--rd:<?php echo esc_attr( ( $area_i * 60 ) % 480 ); ?>ms">
					<button class="_head" type="button" aria-expanded="false" aria-controls="panel-area-<?php echo esc_attr( $area['slug'] ); ?>">
						<span class="_ic-area"><?php echo anello_area_icon( ( ! empty( $area['icon'] ) ? $area['icon'] : $area['slug'] ) ); // phpcs:ignore ?></span>
						<h3><?php echo esc_html( anello_area_label( $area, 'title' ) ); ?></h3>
						<span class="_chev" aria-hidden="true">&#9662;</span>
					</button>
					<div class="_panel" id="panel-area-<?php echo esc_attr( $area['slug'] ); ?>">
						<div class="_inner">
							<p><?php echo esc_html( anello_area_summary( $area['slug'] ) ); ?></p>
							<?php if ( ! empty( $area['services'] ) ) : ?>
								<h4 class="area-servizi-title"><?php esc_html_e( 'Servizi', 'anello' ); ?></h4>
								<ul class="area-servizi">
									<?php foreach ( $area['services'] as $service ) : ?>
										<li><?php echo esc_html( $service ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a class="btn btn--pill" href="#contatti"><?php esc_html_e( 'Richiedi un colloquio', 'anello' ); ?></a>
							<button type="button" class="btn btn--solid btn-area-deep" data-area-deep="<?php echo esc_attr( $area['slug'] ); ?>"><?php esc_html_e( 'Approfondisci', 'anello' ); ?></button>
						</div>
					</div>
				</div>
				<?php $area_i++; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Contatti -->
<section class="section section--soft" id="contatti">
	<div class="container">
		<div class="news-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Parliamo del tuo caso', 'anello' ); ?></span>
				<h2 class="home-title"><?php esc_html_e( 'Contatti', 'anello' ); ?></h2>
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

				<?php $hours = get_theme_mod( 'anello_contact_hours', '' ); ?>
				<?php if ( $hours ) : ?>
					<div class="contact-line"><span class="ic">&#9201;</span><span><?php echo esc_html( $hours ); ?></span></div>
				<?php endif; ?>

				<p style="color:var(--color-muted);margin-top:20px;"><?php esc_html_e( 'Ogni area è seguita da un team dedicato: scrivici per richiedere un colloquio o informazioni sui nostri servizi.', 'anello' ); ?></p>

				<?php if ( $map_query ) : ?>
					<div class="contact-map" style="margin-top:24px;">
						<iframe title="<?php esc_attr_e( 'Mappa dello studio', 'anello' ); ?>" loading="lazy"
							src="https://www.openstreetmap.org/export/embed.html?bbox=12.23,41.73,12.71,42.02&amp;layer=mapnik&amp;marker=41.8830,12.4920"></iframe>
						<span class="map-pin map-pin--contact" aria-hidden="true"><?php echo anello_office_marker( 'Roma' ); // phpcs:ignore ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php $contact_msg = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : ''; ?>
			<form class="contact-form" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php wp_nonce_field( 'anello_contact', 'anello_contact_nonce' ); ?>
				<input type="hidden" name="anello_form" value="aree">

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

<!-- Riquadro pop-up "Approfondisci" (sfoca lo sfondo, centrato) -->
<div class="area-deep-modal" id="area-deep-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Approfondimento area di attività', 'anello' ); ?>">
	<div class="area-deep-overlay"></div>
	<div class="area-deep-box">
		<div class="area-deep-content" id="area-deep-content"></div>
		<div class="area-deep-footer">
			<button type="button" class="btn btn--solid area-deep-close"><?php esc_html_e( 'Chiudi', 'anello' ); ?></button>
		</div>
	</div>
</div>
<div class="area-deep-data" id="area-deep-data" hidden>
	<?php foreach ( $areas as $area ) : ?>
		<?php $deep = anello_area_approfondimento( $area['slug'] ); ?>
		<div class="area-deep-item" data-area-deep-item="<?php echo esc_attr( $area['slug'] ); ?>">
			<h3 class="area-deep-title"><?php echo esc_html( anello_area_label( $area, 'title' ) ); ?></h3>
			<p class="area-deep-lead"><?php echo esc_html( $deep['lead'] ); ?></p>
			<h4 class="area-servizi-title"><?php esc_html_e( 'Attività e servizi', 'anello' ); ?></h4>
			<ul class="area-deep-list">
				<?php foreach ( $deep['items'] as $item ) : ?>
					<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endforeach; ?>
</div>

<?php
get_footer();
