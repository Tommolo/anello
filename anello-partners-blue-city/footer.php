<?php
/**
 * Footer del tema (scuro) + modal sedi.
 *
 * @package Anello
 */
$anello_footer_brand       = anello_footer_text( get_theme_mod( 'anello_footer_brand', '' ) );
$anello_footer_copyright   = anello_footer_text( get_theme_mod( 'anello_footer_copyright', '' ) );
$anello_footer_description = anello_footer_text( get_bloginfo( 'description' ) );
$anello_footer_site_name   = anello_footer_text( get_bloginfo( 'name' ) );
$anello_nav_title          = anello_footer_text( get_theme_mod( 'anello_footer_nav_title', __( 'Navigazione', 'anello' ) ) );
$anello_offices_title      = anello_footer_text( get_theme_mod( 'anello_footer_offices_title', __( 'Sedi', 'anello' ) ) );
$anello_contact_title      = anello_footer_text( get_theme_mod( 'anello_footer_contact_title', __( 'Contatti', 'anello' ) ) );
?>

<footer class="site-footer">
	<div class="container">
		<div class="footer-top">
			<div class="footer-brand">
				<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php anello_logo( true ); ?>
					<span class="logo-tagline"><?php esc_html_e( 'Avvocati e Commercialisti', 'anello' ); ?></span>
				</a>
				<?php if ( $anello_footer_brand ) : ?>
					<p><?php echo wp_kses_post( $anello_footer_brand ); ?></p>
				<?php elseif ( $anello_footer_description ) : ?>
					<p><?php echo esc_html( $anello_footer_description ); ?></p>
				<?php endif; ?>
			</div>

			<div>
				<h4><?php echo esc_html( $anello_nav_title ); ?></h4>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'anello_menu_fallback',
					'depth'          => 1,
				) );
				?>
			</div>

			<div>
				<h4><?php echo esc_html( $anello_offices_title ); ?></h4>
				<ul>
					<?php foreach ( anello_offices() as $office ) : ?>
						<li>
							<a href="#" class="js-office-open" data-office="<?php echo esc_attr( $office['label'] ); ?>"
								data-city="<?php echo esc_attr( anello_city_key( $office['label'] ) ); ?>"
								data-address="<?php echo esc_attr( $office['address'] ); ?>"
								data-phone="<?php echo esc_attr( $office['phone'] ); ?>"
								data-fax="<?php echo esc_attr( $office['fax'] ); ?>"
								data-email="<?php echo esc_attr( implode( ', ', anello_office_emails( $office ) ) ); ?>"
								data-map="<?php echo esc_url( anello_office_map_url( $office['label'], $office['address'] ) ); ?>">
								<?php echo esc_html( $office['label'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4><?php echo esc_html( $anello_contact_title ); ?></h4>
				<ul>
					<?php $phone = get_theme_mod( 'anello_contact_phone', '' ); ?>
					<?php $email = get_theme_mod( 'anello_contact_email', '' ); ?>
					<?php if ( $phone ) : ?>
						<li>Tel. <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<?php endif; ?>
					<?php $linkedin = anello_linkedin_url(); ?>
					<?php if ( $linkedin ) : ?>
						<li><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" class="footer-linkedin"><?php echo anello_linkedin_icon(); // phpcs:ignore ?> LinkedIn</a></li>
					<?php endif; ?>
					<?php
					?>
					<li><a href="<?php echo esc_url( anello_page_url( 'contatti' ) ); ?>"><?php esc_html_e( 'Sedi e contatti', 'anello' ); ?></a></li>
					<li><a href="<?php echo esc_url( anello_page_url( 'lavora-con-noi' ) ); ?>"><?php esc_html_e( 'Career', 'anello' ); ?></a></li>
					<li><a href="#" class="js-cookie-policy"><?php esc_html_e( 'Privacy Policy', 'anello' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<?php if ( $anello_footer_copyright ) : ?>
				<span><?php echo wp_kses_post( $anello_footer_copyright ); ?></span>
			<?php else : ?>
				<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( $anello_footer_site_name ); ?> - <?php esc_html_e( 'Tutti i diritti riservati.', 'anello' ); ?></span>
			<?php endif; ?>
			<span><?php esc_html_e( 'Sviluppato da Tommaso Pierucci', 'anello' ); ?></span>
			<span>
				<?php esc_html_e( 'Il sito utilizza esclusivamente cookie tecnici.', 'anello' ); ?>
				<a href="#" class="js-cookie-policy" style="color:var(--color-gold-soft);"><?php esc_html_e( 'Cookie Policy', 'anello' ); ?></a>
			</span>
		</div>
	</div>
</footer>

<button class="to-top" id="to-top" aria-label="<?php esc_attr_e( 'Torna su', 'anello' ); ?>"><span>&#8593;</span></button>

<div class="cookie-banner" id="cookie-banner" role="dialog" aria-live="polite" aria-label="Cookie">
	<div class="cookie-inner">
		<p class="cookie-text">
			<strong><?php esc_html_e( 'Cookie', 'anello' ); ?></strong><br>
			<?php esc_html_e( 'Questo sito utilizza esclusivamente cookie tecnici e assimilabili, necessari per il corretto funzionamento del sito. Non utilizziamo cookie di profilazione. Potrai consultare in ogni momento l’informativa estesa tramite il pulsante Cookie Policy.', 'anello' ); ?>
		</p>
		<div class="cookie-actions">
			<button type="button" class="cookie-link js-cookie-policy"><?php esc_html_e( 'Cookie Policy', 'anello' ); ?></button>
			<button type="button" class="btn btn--pill cookie-accept" data-choice="necessary"><?php esc_html_e( 'Solo tecnici', 'anello' ); ?></button>
			<button type="button" class="btn btn--solid cookie-accept" data-choice="accept"><?php esc_html_e( 'Accetta tutti', 'anello' ); ?></button>
		</div>
	</div>
</div>

<div class="cookie-modal" id="cookie-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Informativa sui cookie', 'anello' ); ?>">
	<div class="cookie-modal-overlay"></div>
	<div class="cookie-modal-box">
		<button type="button" class="cookie-modal-close" aria-label="<?php esc_attr_e( 'Chiudi', 'anello' ); ?>">&times;</button>
		<h3><?php esc_html_e( 'Informativa sui cookie', 'anello' ); ?></h3>
		<p><?php esc_html_e( 'L’informativa di seguito riportata descrive le tipologie di cookie utilizzati dal sito, le finalità e i diritti dell’utente, in conformità al Regolamento (UE) 2016/679 (GDPR) e alla normativa nazionale in materia di protezione dei dati personali.', 'anello' ); ?></p>

		<h4><?php esc_html_e( 'Cookie tecnici (necessari)', 'anello' ); ?></h4>
		<p><?php esc_html_e( 'Sono indispensabili per il funzionamento del sito e non richiedono il consenso. Rientrano in questa categoria i cookie di sessione e le preferenze di funzionamento, incluse quelle di lingua.', 'anello' ); ?></p>
		<table class="cookie-table">
			<thead><tr><th><?php esc_html_e( 'Cookie condiviso', 'anello' ); ?></th><th><?php esc_html_e( 'Durata', 'anello' ); ?></th><th><?php esc_html_e( 'Descrizione', 'anello' ); ?></th></tr></thead>
			<tbody>
				<tr><td>anello_lang</td><td><?php esc_html_e( '30 giorni', 'anello' ); ?></td><td><?php esc_html_e( 'Preferenza lingua', 'anello' ); ?> — <?php esc_html_e( 'Ricorda la lingua scelta dall’utente.', 'anello' ); ?></td></tr>
				<tr><td>anello_cookie_consent</td><td><?php esc_html_e( '365 giorni', 'anello' ); ?></td><td><?php esc_html_e( 'Consenso cookie', 'anello' ); ?> — <?php esc_html_e( 'Registra la scelta effettuata dall’utente sul banner cookie.', 'anello' ); ?></td></tr>
			</tbody>
		</table>

		<h4><?php esc_html_e( 'Cookie di profilazione e terze parti', 'anello' ); ?></h4>
		<p><?php esc_html_e( 'Il sito NON utilizza cookie di profilazione né cookie di terze parti a fini di marketing o analytics.', 'anello' ); ?></p>

		<h4><?php esc_html_e( 'Diritti dell’utente', 'anello' ); ?></h4>
		<p><?php esc_html_e( 'Puoi modificare le impostazioni dei cookie dal browser in qualsiasi momento. Per la Privacy Policy completa contattaci all’indirizzo email indicato nella sezione Contatti.', 'anello' ); ?></p>

		<div class="cookie-modal-actions">
			<button type="button" class="btn btn--pill cookie-accept" data-choice="necessary"><?php esc_html_e( 'Solo necessari', 'anello' ); ?></button>
			<button type="button" class="btn btn--solid cookie-accept" data-choice="accept"><?php esc_html_e( 'Accetta tutti', 'anello' ); ?></button>
		</div>
	</div>
</div>

<div class="modal" id="office-modal" aria-hidden="true" role="dialog" aria-label="<?php esc_attr_e( 'Dettagli sede', 'anello' ); ?>">
	<div class="modal-overlay"></div>
	<div class="modal-box">
		<button class="modal-close" aria-label="<?php esc_attr_e( 'Chiudi', 'anello' ); ?>">&times;</button>
		<h3 id="office-modal-title"></h3>
		<p class="office-modal-address"></p>
		<p class="office-modal-phone"></p>
		<p class="office-modal-fax"></p>
		<p class="office-modal-email"></p>
		<div class="modal-map" id="office-modal-map" style="display:none;"><iframe title="<?php esc_attr_e( 'Posizione della sede', 'anello' ); ?>" src="" loading="lazy"></iframe><span class="map-pin" id="office-modal-pin" aria-hidden="true"></span></div>
	</div>
</div>

<template id="map-pin-roma"><?php echo anello_office_marker( 'Roma' ); // phpcs:ignore ?></template>
<template id="map-pin-milano"><?php echo anello_office_marker( 'Milano' ); // phpcs:ignore ?></template>
<template id="map-pin-perugia"><?php echo anello_office_marker( 'Perugia' ); // phpcs:ignore ?></template>
<template id="map-pin-udine"><?php echo anello_office_marker( 'Udine' ); // phpcs:ignore ?></template>
<template id="map-pin-generic"><?php echo anello_office_marker( '' ); // phpcs:ignore ?></template>

<?php wp_footer(); ?>
</body>
</html>
