<?php
/**
 * Template Name: Contatti
 * Descrizione: pagina contatti in stile Orsingher: sedi, mappa e form.
 *
 * @package Anello
 */

get_header();

$offices = anello_offices();
$phone   = get_theme_mod( 'anello_contact_phone', '' );
$email   = get_theme_mod( 'anello_contact_email', '' );
$hours   = get_theme_mod( 'anello_contact_hours', '' );
$map_q   = get_theme_mod( 'anello_map_query', '' );
$linkedin = anello_linkedin_url();
?>

<section class="page-hero">
	<?php echo anello_curves( 'bl', 'gold', 'waves', 'wavy', 'h' ); // phpcs:ignore ?>
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Contatti', 'anello' ); ?></span>
		<h1><?php the_title(); ?></h1>
		<p><?php esc_html_e( 'Parliamo del tuo caso: contattaci per un colloquio o per richiedere informazioni.', 'anello' ); ?></p>
	</div>
</section>

<section class="section section--white">
	<div class="container">
		<div class="splits" data-reveal>
			<div class="_text">
				<span class="eyebrow"><?php esc_html_e( 'Informazioni', 'anello' ); ?></span>
				<h2 class="home-title" style="margin-bottom:22px;"><?php esc_html_e( 'Siamo a tua disposizione', 'anello' ); ?></h2>

				<?php if ( $map_q ) : ?>
					<div class="contact-line"><span class="ic">&#128205;</span><span><?php echo esc_html( $map_q ); ?></span></div>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<div class="contact-line"><span class="ic">&#9742;</span><span><?php echo esc_html( $phone ); ?></span></div>
				<?php endif; ?>
				<?php if ( $email ) : ?>
					<div class="contact-line"><span class="ic">&#9993;</span><span><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></span></div>
				<?php endif; ?>
				<?php if ( $hours ) : ?>
					<div class="contact-line"><span class="ic">&#9201;</span><span><?php echo esc_html( $hours ); ?></span></div>
				<?php endif; ?>
				<?php if ( $linkedin ) : ?>
					<div class="contact-line"><span class="ic"><?php echo anello_linkedin_icon(); // phpcs:ignore ?></span><span><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a></span></div>
				<?php endif; ?>

				<?php
				$content = trim( get_the_content() );
				if ( 'en' === anello_lang() ) {
					echo '<div style="margin-top:24px;"><p>' . esc_html__( 'To request advice or further information, please contact us using the details below.', 'anello' ) . '</p></div>';
				} elseif ( $content ) {
					echo '<div style="margin-top:24px;">' . wp_kses_post( wpautop( $content ) ) . '</div>';
				}
				?>

				<?php if ( $map_q ) : ?>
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

<!-- Sedi -->
<section class="section section--soft" id="sedi">
	<div class="container">
		<div class="news-head" data-reveal>
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Le nostre sedi', 'anello' ); ?></span>
				<h2 class="home-title"><?php esc_html_e( 'Dove trovarci', 'anello' ); ?></h2>
			</div>
		</div>
		<div class="office-detail">
			<?php foreach ( $offices as $ofindex => $office ) : ?>
				<div class="office-fullcard" data-reveal="up" style="--rd:<?php echo esc_attr( $ofindex * 90 ); ?>ms">
					<div class="_top">
						<div class="office-avatar"><?php if ( anello_office_photo( $office['label'] ) ) : ?><img src="<?php echo esc_url( anello_office_photo( $office['label'] ) ); ?>" alt="<?php echo esc_attr( $office['label'] ); ?>" loading="lazy"><?php else : ?><span><?php echo esc_html( anello_first_char( $office['label'] ) ); ?></span><?php endif; ?></div>
						<h3><?php echo esc_html( $office['label'] ); ?></h3>
					</div>
					<ul>
						<li><?php echo esc_html( $office['address'] ); ?></li>
						<?php if ( $office['phone'] ) : ?>
							<li><strong><?php esc_html_e( 'Tel.', 'anello' ); ?></strong> <?php echo esc_html( $office['phone'] ); ?></li>
						<?php endif; ?>
						<?php if ( $office['fax'] ) : ?>
							<li><strong><?php esc_html_e( 'Fax', 'anello' ); ?></strong> <?php echo esc_html( $office['fax'] ); ?></li>
						<?php endif; ?>
						<?php if ( $office['email'] ) : ?>
							<?php foreach ( anello_office_emails( $office ) as $anello_office_email ) : ?>
								<li><a href="mailto:<?php echo esc_attr( $anello_office_email ); ?>"><?php echo esc_html( $anello_office_email ); ?></a></li>
							<?php endforeach; ?>
						<?php endif; ?>
					</ul>
					<?php if ( $office['address'] ) : ?>
						<div class="office-map">
							<iframe title="<?php printf( esc_attr__( 'Posizione — %s', 'anello' ), esc_attr( $office['label'] ) ); ?>" src="<?php echo esc_url( anello_office_map_url( $office['label'], $office['address'] ) ); ?>" loading="lazy"></iframe>
							<span class="map-pin" aria-hidden="true"><?php echo anello_office_marker( $office['label'] ); // phpcs:ignore ?></span>
						</div>
						<a class="office-directions" href="<?php echo esc_url( 'https://www.google.com/maps/dir//' . rawurlencode( $office['label'] . ', ' . $office['address'] ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Indicazioni stradali', 'anello' ); ?> →</a>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
