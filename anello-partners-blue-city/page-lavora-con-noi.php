<?php
/**
 * Template Name: Lavora con noi
 * Descrizione: pagina "Career / Lavora con noi" con contenuti di anello.it e form candidatura.
 *
 * @package Anello
 */

get_header();
?>

<section class="page-hero">
	<?php echo anello_curves( 'br', 'gold', 'waves', 'soft', 'v' ); // phpcs:ignore ?>
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Career', 'anello' ); ?></span>
		<h1><?php the_title(); ?></h1>
		<p><?php esc_html_e( 'Stage e inserimenti professionali: unisciti al nostro team.', 'anello' ); ?></p>
	</div>
</section>

<section class="section section--white">
	<div class="container">
		<div class="splits" data-reveal>
			<div class="_text">
				<span class="eyebrow"><?php esc_html_e( 'Opportunità', 'anello' ); ?></span>
				<h2 class="home-title" style="margin-bottom:22px;"><?php esc_html_e( 'Cosa cerchiamo', 'anello' ); ?></h2>
				<p><?php esc_html_e( 'Lo Studio ricerca periodicamente, per finalità di stage o di inserimento continuativo, laureati in Giurisprudenza o Economia e Commercio di età non superiore ai 28 anni, che abbiano svolto almeno un anno di attività presso uno studio legale modernamente strutturato oppure abbiano conseguito un master o un corso di specializzazione nelle seguenti materie:', 'anello' ); ?></p>
				<ul style="margin:0 0 20px;padding-left:20px;">
					<li><?php esc_html_e( 'diritto tributario;', 'anello' ); ?></li>
					<li><?php esc_html_e( 'diritto commerciale;', 'anello' ); ?></li>
					<li><?php esc_html_e( 'diritto bancario e finanziario;', 'anello' ); ?></li>
					<li><?php esc_html_e( 'diritto amministrativo e pubblico dell’economia.', 'anello' ); ?></li>
				</ul>
				<p><?php esc_html_e( 'È richiesta una ottima conoscenza della lingua inglese, una spiccata capacità di lavorare in team e una elevata elasticità nell’affrontare differenti tematiche in settori specialistici.', 'anello' ); ?></p>
			</div>

			<?php $contact_msg = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : ''; ?>
			<form class="contact-form" id="form" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<h3 style="font-weight:300;color:var(--color-teal);margin-bottom:18px;"><?php esc_html_e( 'Invia la tua candidatura', 'anello' ); ?></h3>
				<?php wp_nonce_field( 'anello_contact', 'anello_contact_nonce' ); ?>
				<input type="hidden" name="anello_form" value="career">

				<?php if ( 'ok' === $contact_msg ) : ?>
					<div class="form-msg ok"><?php esc_html_e( 'Grazie! La candidatura è stata inviata. Ti ricontatteremo al più presto.', 'anello' ); ?></div>
				<?php elseif ( 'err' === $contact_msg ) : ?>
					<div class="form-msg err"><?php esc_html_e( 'Si è verificato un errore durante l’invio. Controlla i campi e riprova.', 'anello' ); ?></div>
				<?php endif; ?>

				<label for="anello_name"><?php esc_html_e( 'Nome e cognome', 'anello' ); ?> *</label>
				<input type="text" id="anello_name" name="anello_name" required>

				<label for="anello_email"><?php esc_html_e( 'Email', 'anello' ); ?> *</label>
				<input type="email" id="anello_email" name="anello_email" required>

				<div style="display:grid;grid-template-columns:1fr 1fr;gap:0 18px;">
					<div>
						<label for="anello_birth"><?php esc_html_e( 'Data di nascita', 'anello' ); ?></label>
						<input type="text" id="anello_birth" name="anello_birth" placeholder="<?php echo esc_attr( 'en' === anello_lang() ? 'dd/mm/yyyy' : 'gg/mm/aaaa' ); ?>">
					</div>
					<div>
						<label for="anello_city"><?php esc_html_e( 'Città', 'anello' ); ?></label>
						<input type="text" id="anello_city" name="anello_city">
					</div>
				</div>

				<label for="anello_phone"><?php esc_html_e( 'Telefono', 'anello' ); ?></label>
				<input type="text" id="anello_phone" name="anello_phone">

				<label for="anello_university"><?php esc_html_e( 'Università e titolo di studio', 'anello' ); ?></label>
				<input type="text" id="anello_university" name="anello_university" placeholder="<?php esc_attr_e( 'es. Giurisprudenza – Università degli Studi di Roma “La Sapienza”', 'anello' ); ?>">

				<label for="anello_qualifica"><?php esc_html_e( 'Abilitazione professionale', 'anello' ); ?></label>
				<input type="text" id="anello_qualifica" name="anello_qualifica" placeholder="<?php esc_attr_e( 'Avvocato / Dottore commercialista / pratica', 'anello' ); ?>">

				<label for="anello_languages"><?php esc_html_e( 'Lingue straniere conosciute', 'anello' ); ?></label>
				<input type="text" id="anello_languages" name="anello_languages" placeholder="<?php esc_attr_e( 'es. inglese, francese, tedesco', 'anello' ); ?>">

				<label for="anello_message"><?php esc_html_e( 'Messaggio (corsi, stage, master, esperienze, votazione di laurea)', 'anello' ); ?> *</label>
				<textarea id="anello_message" name="anello_message" required></textarea>

				<label style="display:flex;gap:10px;align-items:flex-start;font-weight:400;font-size:.86rem;">
					<input type="checkbox" name="anello_gdpr" value="1" required style="margin-top:3px;">
					<span><?php esc_html_e( 'Acconsento al trattamento dei dati personali ai sensi del Regolamento UE 2016/679 (GDPR) per finalità di valutazione della candidatura.', 'anello' ); ?> *</span>
				</label>

				<button type="submit" class="btn btn--solid" style="margin-top:8px;"><?php esc_html_e( 'Invia candidatura', 'anello' ); ?></button>
			</form>
		</div>
	</div>
	</div>
</section>

<section class="section section--soft">
	<div class="container" data-reveal>
		<div class="cta-band">
			<div>
				<h2><?php esc_html_e( 'Vuoi parlare direttamente con lo studio?', 'anello' ); ?></h2>
				<p><?php esc_html_e( 'Visita la pagina Sedi e Contatti per trovare la sede più vicina.', 'anello' ); ?></p>
			</div>
			<a class="btn btn--light" href="<?php echo esc_url( anello_page_url( 'contatti' ) ); ?>"><?php esc_html_e( 'Contattaci', 'anello' ); ?> →</a>
		</div>
	</div>
</section>

<?php
get_footer();
