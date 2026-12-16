<?php
/**
 * Anello & Partners — funzioni del tema.
 *
 * @package Anello
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

	define( 'ANELLO_VERSION', '2.98.0' );

/* Shortcode e helper condivisi dagli articoli lunghi (box PDF, dimensioni file). */
require_once get_template_directory() . '/inc/anello-articoli-condivisi.php';
/* Archivio condiviso "News e Studi di caso" (template di pagina + home.php). */
require_once get_template_directory() . '/inc/anello-news-archive.php';
/* Articolo "Società paritetiche e stallo decisionale" (novembre 2026). */
require_once get_template_directory() . '/inc/anello-articolo-deadlock.php';
/* Articolo "Adeguati assetti ex art. 2086 c.c." (23 novembre 2026). */
require_once get_template_directory() . '/inc/anello-articolo-2086.php';
/* Articolo "Accise su GPL e gasolio nelle zone non metanizzate e insulari" (30 novembre 2026). */
require_once get_template_directory() . '/inc/anello-articolo-accise.php';
/* Studio di caso "Socio pubblico e postergazione del credito" (10 dicembre 2026). */
require_once get_template_directory() . '/inc/anello-studio-caso-postergazione.php';
/* Articolo "Contributo unificato e disservizi ministeriali" (15 dicembre 2026). */
require_once get_template_directory() . '/inc/anello-articolo-137.php';

/* -------------------------------------------------------------------------
 * 1. Configurazione del tema
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'anello_setup' ) ) {

	function anello_setup() {
		load_theme_textdomain( 'anello', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'custom-logo', array(
			'height'      => 90,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );

		add_image_size( 'anello-card', 900, 0, false );

		register_nav_menus( array(
			'primary' => __( 'Menu principale', 'anello' ),
			'footer'  => __( 'Menu footer', 'anello' ),
		) );
	}
}
add_action( 'after_setup_theme', 'anello_setup' );

/* -------------------------------------------------------------------------
 * 2. Script e stili
 * ---------------------------------------------------------------------- */

function anello_assets() {
	wp_enqueue_style( 'anello-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700&display=swap', array(), null );

	/* Cache busting automatico: la versione è la data di modifica del file,
	 * così quando un file cambia l'URL cambia e il browser lo riscarica. */
	$anello_style_ver = file_exists( get_stylesheet_directory() . '/style.css' ) ? filemtime( get_stylesheet_directory() . '/style.css' ) : ANELLO_VERSION;
	wp_enqueue_style( 'anello-style', get_stylesheet_uri(), array( 'anello-fonts' ), $anello_style_ver );

	$vendor = get_template_directory_uri() . '/assets/js/vendor/';
	wp_enqueue_script( 'anello-gsap', $vendor . 'gsap.min.js', array(), '3.12.5', true );
	wp_enqueue_script( 'anello-gsap-scrolltrigger', $vendor . 'ScrollTrigger.min.js', array( 'anello-gsap' ), '3.12.5', true );
	wp_enqueue_script( 'anello-split-type', $vendor . 'split-type.min.js', array( 'anello-gsap' ), '0.3.4', true );
	$anello_main_ver   = file_exists( get_template_directory() . '/assets/js/main.js' ) ? filemtime( get_template_directory() . '/assets/js/main.js' ) : ANELLO_VERSION;
	wp_enqueue_script( 'anello-main', get_template_directory_uri() . '/assets/js/main.js', array( 'anello-gsap', 'anello-gsap-scrolltrigger', 'anello-split-type' ), $anello_main_ver, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'anello_assets' );

/**
 * URL di un asset del tema con versione dinamica (cache busting).
 * Es. anello_asset_url( 'assets/video/loop-home.mp4' ) -> .../loop-home.mp4?v=<timestamp>
 */
function anello_asset_url( $rel ) {
	$path = get_template_directory() . '/' . ltrim( $rel, '/' );
	$ver  = file_exists( $path ) ? filemtime( $path ) : ANELLO_VERSION;
	return get_template_directory_uri() . '/' . ltrim( $rel, '/' ) . '?v=' . $ver;
}

/**
 * Indica se un plugin SEO gestisce già i meta tag social.
 *
 * In quel caso il tema non deve aggiungere i propri, per non duplicarli.
 *
 * @return bool
 */
function anello_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' )        // Yoast SEO
		|| defined( 'RANK_MATH_VERSION' )    // Rank Math
		|| defined( 'AIOSEO_VERSION' )       // All in One SEO
		|| defined( 'SEOPRESS_VERSION' )     // SEOPress
		|| class_exists( 'All_in_One_SEO_Pack' );
}

/**
 * Meta tag Open Graph e Twitter Card per la condivisione social.
 *
 * Senza questi tag LinkedIn (e gli altri social) scelgono la prima immagine
 * trovata nel corpo della pagina: negli articoli lunghi è l'avatar degli autori
 * nella firma, non la copertina. Qui l'immagine social viene forzata a quella
 * in evidenza del post, cioè la stessa mostrata nella card delle liste.
 *
 * @return void
 */
function anello_social_meta() {
	if ( is_admin() || anello_has_seo_plugin() ) {
		return;
	}

	$is_singular = is_singular();
	$post_id     = $is_singular ? (int) get_queried_object_id() : 0;
	$title       = $is_singular ? get_the_title( $post_id ) : wp_get_document_title();
	$url         = $is_singular ? get_permalink( $post_id ) : home_url( '/' );
	$description = '';

	if ( $is_singular ) {
		$excerpt = get_the_excerpt( $post_id );
		if ( ! $excerpt ) {
			$excerpt = get_post_field( 'post_content', $post_id );
		}
		$description = wp_trim_words( wp_strip_all_tags( $excerpt ), 40, '' );
	} else {
		$description = get_bloginfo( 'description' );
	}

	$image_url = '';
	$image_w   = 0;
	$image_h   = 0;

	$theme_cover = $post_id ? anello_post_theme_cover( $post_id ) : '';

	if ( $theme_cover ) {
		$cover_abs = get_template_directory() . '/' . $theme_cover;

		if ( file_exists( $cover_abs ) ) {
			$size = @getimagesize( $cover_abs ); // phpcs:ignore WordPress.PHP.NoSilencedErrors

			$image_url = get_template_directory_uri() . '/' . $theme_cover;
			$image_w   = ( $size && ! empty( $size[0] ) ) ? (int) $size[0] : 0;
			$image_h   = ( $size && ! empty( $size[1] ) ) ? (int) $size[1] : 0;
		}
	}

	if ( ! $image_url && $post_id && has_post_thumbnail( $post_id ) ) {
		$att_id = (int) get_post_thumbnail_id( $post_id );
		$src    = wp_get_attachment_image_src( $att_id, 'full' );

		if ( $src ) {
			$image_url = $src[0];
			$image_w   = (int) $src[1];
			$image_h   = (int) $src[2];
		}
	}

	if ( ! $image_url ) {
		$logo_rel = 'assets/images/brand-anello-notizie-300x80.gif';
		$logo_abs = get_template_directory() . '/' . $logo_rel;

		if ( file_exists( $logo_abs ) ) {
			$image_url = get_template_directory_uri() . '/' . $logo_rel;
		}
	}

	$tags = array(
		'og:type'        => $is_singular ? 'article' : 'website',
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:title'       => $title,
		'og:description' => $description,
		'og:url'         => $url,
	);

	if ( $image_url ) {
		$tags['og:image']        = $image_url;
		$tags['og:image:secure_url'] = $image_url;
		if ( $image_w && $image_h ) {
			$tags['og:image:width']  = (int) $image_w;
			$tags['og:image:height'] = (int) $image_h;
		}
	}

	if ( $is_singular ) {
		$tags['article:published_time'] = get_the_date( 'c', $post_id );
		$tags['article:modified_time']  = get_the_modified_date( 'c', $post_id );

		$cats = get_the_category( $post_id );
		if ( ! empty( $cats ) ) {
			$tags['article:section'] = $cats[0]->name;
		}
	}

	foreach ( $tags as $property => $content ) {
		if ( '' === (string) $content ) {
			continue;
		}
		printf(
			"\t<meta property=\"%s\" content=\"%s\">\n",
			esc_attr( $property ),
			esc_attr( $content )
		);
	}

	printf(
		"\t<meta name=\"twitter:card\" content=\"%s\">\n",
		$image_url ? 'summary_large_image' : 'summary'
	);

	if ( $image_url ) {
		printf( "\t<meta name=\"twitter:image\" content=\"%s\">\n", esc_url( $image_url ) );
	}
}
add_action( 'wp_head', 'anello_social_meta', 1 );


/* -------------------------------------------------------------------------
 * 3. Contenuti modificabili — Aree di attività e Professionisti
 *
 *    NOTA: le voci qui sotto sono facilmente modificabili. Volendo si
 *    possono trasformare in Custom Post Type senza toccare i template:
 *    ogni voce viene renderizzata con i campi 'title', 'text' e (per i
 *    professionisti) 'role' ed 'initials'.
 * ---------------------------------------------------------------------- */

function anello_practice_areas() {
	$areas = array(
		array(
			'slug'  => 'commerciale-societario',
			'title' => __( 'Diritto commerciale e societario', 'anello' ),
			'text'  => __( 'Consulenza ed assistenza nella redazione di contratti, corporate governance, contrattualistica e regime delle partecipazioni.', 'anello' ),
			'services' => array(
				__( 'Consulenza ed assistenza nella redazione di contratti', 'anello' ),
				__( 'Consulenza ed assistenza in materia societaria', 'anello' ),
				__( 'Corporate governance', 'anello' ),
				__( 'Contrattualistica', 'anello' ),
				__( 'Regime delle partecipazioni', 'anello' ),
				__( 'Patti parasociali', 'anello' ),
				__( 'Marchi, brevetti e proprietà intellettuale', 'anello' ),
				__( 'Real Estate', 'anello' ),
			),
			'detail' => __( 'Lo Studio è in grado di assistere società nazionali ed internazionali, di ogni dimensione, nella gestione di problematiche societarie. È inoltre in grado di fornire una vasta gamma di servizi relativi alla costituzione di società, enti commerciali e non commerciali, filiali e uffici di rappresentanza, italiani ed esteri, gestione, acquisizione, disposizione e vendita di partecipazioni societarie ed aziende.', 'anello' ),
		),
		array(
			'slug'  => 'tributario',
			'title' => __( 'Diritto tributario', 'anello' ),
			'text'  => __( 'Imposte dirette e indirette, fiscalità internazionale e tax planning, con un team di commercialisti e fiscalisti.', 'anello' ),
			'services' => array(
				__( 'Imposte dirette', 'anello' ),
				__( 'IVA ed altre imposte indirette', 'anello' ),
				__( 'Fiscalità internazionale', 'anello' ),
				__( 'Tax planning', 'anello' ),
			),
			'detail' => __( 'Attraverso il proprio team di commercialisti e fiscalisti lo Studio può assistere la propria clientela sia sul piano della pianificazione contabile/fiscale che del contenzioso tributario. È in grado di strutturare acquisizioni e disposizioni di trust, di consigliare sullo piano della pianificazione fiscale e di assistere nella strutturazione di strategie nelle cessioni domestiche e internazionali in conformità alle leggi applicabili. Lo Studio assiste la clientela nel proteggere, preservare ed incrementare i propri capitali, con particolare esperienza nelle strutture societarie a prevalente composizione familiare e nelle transazioni fiscalmente efficienti.', 'anello' ),
		),
		array(
			'slug'  => 'bancario-finanziario',
			'title' => __( 'Diritto bancario e finanziario', 'anello' ),
			'text'  => __( 'Diritto bancario, finanziario e dei mercati: contratti, derivati, cartolarizzazioni e finanza strutturata.', 'anello' ),
			'services' => array(
				__( 'Diritto bancario', 'anello' ),
				__( 'Diritto finanziario e delle borse valori', 'anello' ),
				__( 'Contratti finanziari e derivati', 'anello' ),
				__( 'Operazioni di cartolarizzazione', 'anello' ),
				__( 'Contratti del settore parabancario', 'anello' ),
				__( 'Scambi e transazioni finanziarie internazionali', 'anello' ),
			),
			'detail' => __( 'Con riferimento alle fattispecie che interessano il diritto bancario, finanziario e dei mercati, lo Studio presta assistenza e consulenza in diversi settori: fondi pensione, fondi comuni e sicav, emissioni di titoli azionari ed obbligazionari; aperture di credito e finanziamenti a medio e lungo termine; garanzie reali, bancarie ed autonome; cessioni di crediti (anche ai sensi della L. 52/1991); leasing; ristrutturazione e rinegoziazione di crediti in sofferenza; currency swaps e interest rate swaps. La consulenza spazia dalla progettazione legale-finanziaria alla redazione della documentazione, ai pareri e alle operazioni complesse (prestiti anche sindacati, project finance, finanza strutturata). Lo Studio vanta tra i suoi clienti banche italiane, fondazioni bancarie e altri istituti finanziari.', 'anello' ),
		),
		array(
			'slug'  => 'ingegneria-societaria',
			'title' => __( 'Ingegneria societaria e finanziaria', 'anello' ),
			'text'  => __( 'Ristrutturazioni societarie e di gruppo, Mergers &amp; Acquisitions e valutazioni di imprese.', 'anello' ),
			'services' => array(
				__( 'Ristrutturazioni societarie e di gruppo', 'anello' ),
				__( 'Mergers &amp; Acquisitions', 'anello' ),
				__( 'Valutazioni di imprese', 'anello' ),
				__( 'Due diligences', 'anello' ),
				__( 'Prestiti obbligazionari', 'anello' ),
				__( 'Creazione di società all’estero', 'anello' ),
				__( 'Fondi di investimento', 'anello' ),
				__( 'Assistenza nella quotazione', 'anello' ),
				__( 'Redazione di prospetti informativi', 'anello' ),
			),
			'detail' => __( 'L’area comprende ristrutturazioni societarie e di gruppo, Mergers &amp; Acquisitions, valutazioni di imprese, due diligence, prestiti obbligazionari, creazione di società all’estero, fondi di investimento, assistenza nella quotazione e redazione di prospetti informativi. Lo Studio segue l’operazione in ogni fase, dalla pianificazione alla esecuzione, sia per il lato acquirente sia per il lato venditore.', 'anello' ),
		),
		array(
			'slug'  => 'fondazioni-bancarie',
			'title' => __( 'Diritto delle fondazioni bancarie', 'anello' ),
			'text'  => __( 'Aspetti legali e statutari, contabilità, fiscalità e patrimonio delle fondazioni di origine bancaria.', 'anello' ),
			'services' => array(
				__( 'Aspetti legali e statutari', 'anello' ),
				__( 'Contabilità e problematiche fiscali', 'anello' ),
				__( 'Assistenza nella scelta dei gestori del patrimonio', 'anello' ),
				__( 'Contrattualistica', 'anello' ),
				__( 'Tematiche organizzative e gestione del personale', 'anello' ),
				__( 'Applicazione della L. 218/1990 e d.lgs. 356/1990', 'anello' ),
				__( 'Applicazione della L. 416/98 e d.lgs. 153/1999', 'anello' ),
			),
			'detail' => __( 'Lo Studio assiste le fondazioni di origine bancaria nella intera gestione: profili legali e statutari, contabilità e fiscalità, scelta dei gestori del patrimonio, contrattualistica, tematiche organizzative e gestione del personale, nonché l’applicazione della normativa di settore (L. 218/1990, d.lgs. 356/1990, L. 416/98 e d.lgs. 153/1999).', 'anello' ),
		),
		array(
			'slug'  => 'pubblico-economia',
			'title' => __( 'Diritto pubblico dell’economia', 'anello' ),
			'text'  => __( 'Public finance, partenariati pubblico-privati, project financing, società pubbliche e miste.', 'anello' ),
			'services' => array(
				__( 'Attività di diritto privato della pubblica amministrazione', 'anello' ),
				__( 'Public Finance', 'anello' ),
				__( 'Partenariati Pubblico Privati', 'anello' ),
				__( 'Project Financing', 'anello' ),
				__( 'Contrattualistica', 'anello' ),
				__( 'Società pubbliche e miste', 'anello' ),
				__( 'Partecipazioni societarie degli enti pubblici', 'anello' ),
				__( 'Fondazioni di partecipazione', 'anello' ),
				__( 'Energia, ambiente e fonti rinnovabili', 'anello' ),
				__( 'Servizi Pubblici Locali', 'anello' ),
			),
			'detail' => __( 'Lo Studio fornisce consulenza per gli aspetti di diritto amministrativo concernenti operazioni finanziarie promosse da soggetti pubblici o privati che utilizzano fondi pubblici, ristrutturazione del debito, finanza strutturata e innovativa del settore pubblico, trust pubblici, project financing, partenariati pubblico-privati e in house providing. È inoltre vasta l’esperienza nella consulenza sull’attività di diritto privato degli enti pubblici, con particolare riguardo alla costituzione, gestione e ristrutturazione di società di capitali pubbliche o miste, e sui servizi di interesse generale e servizi pubblici locali.', 'anello' ),
		),
		array(
			'slug'  => 'amministrativo-comunitario',
			'title' => __( 'Diritto amministrativo e pubblico comunitario', 'anello' ),
			'text'  => __( 'Gare ed evidenza pubblica, appalti, concessioni e permitting amministrativo.', 'anello' ),
			'services' => array(
				__( 'Gare e procedure ad evidenza pubblica', 'anello' ),
				__( 'Appalti pubblici di lavori, servizi, forniture', 'anello' ),
				__( 'Concessioni pubbliche', 'anello' ),
				__( 'Procedure interne ed attività degli organi della PA', 'anello' ),
				__( 'Regime degli organismi di diritto pubblico', 'anello' ),
				__( 'Adeguamenti normativi', 'anello' ),
				__( 'Permitting amministrativo', 'anello' ),
				__( 'Diritto Regolatorio e Antitrust', 'anello' ),
			),
			'detail' => __( 'I professionisti dello Studio hanno maturato una esperienza ultradecennale negli appalti di lavori, forniture e servizi, nei servizi di pubblica utilità e sanità/healthcare, nel permitting degli insediamenti produttivi e nelle procedure amministrative. Per gli operatori privati lo Studio assiste nella ideazione e realizzazione di strutture giuridiche (consorzi, RTI, joint venture, avvalimento) per la partecipazione alle gare. Per gli enti pubblici e le società partecipate svolge consulenza in materia di appalti, trasparenza e concorrenza, curando anche la predisposizione di bandi, lettere di invito, disciplinari e capitolati.', 'anello' ),
		),
		array(
			'slug'  => 'ambientale',
			'title' => __( 'Diritto ambientale', 'anello' ),
			'text'  => __( 'Autorizzazioni ambientali, bonifiche, gestione rifiuti e risk management in M&amp;A.', 'anello' ),
			'services' => array(
				__( 'Autorizzazioni ambientali (aria, acqua, rumore, rifiuti, AIA, AUA)', 'anello' ),
				__( 'Valutazioni di Impatto Ambientale e Valutazioni Ambientali Strategiche', 'anello' ),
				__( 'Gestione rifiuti, sottoprodotti ed End of Waste', 'anello' ),
				__( 'Bonifiche, messa in sicurezza e danno ambientale', 'anello' ),
				__( 'Due diligence ambientali nelle operazioni di M&amp;A', 'anello' ),
				__( 'Modelli organizzativi ex D.Lgs. 231/2001 – area ambiente', 'anello' ),
				__( 'Contenzioso penale in materia ambientale', 'anello' ),
			),
			'detail' => __( 'Il diritto dell’ambiente è un’area specialistica trasversale rispetto ai tradizionali rami dell’ordinamento giuridico. Lo Studio mette a disposizione una combinazione di professionisti specializzati per garantire ai propri clienti una consulenza e assistenza qualificate nei principali aspetti del diritto dell’ambiente: procedimenti autorizzativi, compliance, verifiche degli enti di controllo, bonifiche, risk management e contenzioso.', 'anello' ),
		),
		array(
			'slug'  => 'persone-giuridiche-private',
			'title' => __( 'Diritto delle persone giuridiche private', 'anello' ),
			'text'  => __( 'Costituzione e gestione di associazioni, consorzi, fondazioni e organizzazioni no-profit.', 'anello' ),
			'services' => array(
				__( 'Costituzione di associazioni, consorzi e fondazioni', 'anello' ),
				__( 'Organizzazioni no-profit', 'anello' ),
				__( 'Governance interna', 'anello' ),
				__( 'Gestione economico/finanziaria', 'anello' ),
				__( 'Problematiche giuridiche legate all’associazionismo', 'anello' ),
			),
			'detail' => __( 'L’area copre la costituzione e la gestione delle persone giuridiche private: associazioni, consorzi e fondazioni, organizzazioni no-profit, governance interna, gestione economico-finanziaria e le problematiche giuridiche legate all’associazionismo e al terzo settore.', 'anello' ),
		),
		array(
			'slug'  => 'commerciale-internazionale',
			'title' => __( 'Diritto commerciale internazionale', 'anello' ),
			'text'  => __( 'Contratti internazionali, venture capital, private equity, trust e fiscalità internazionale.', 'anello' ),
			'services' => array(
				__( 'Contratti internazionali', 'anello' ),
				__( 'Operazioni di venture capital', 'anello' ),
				__( 'Fiscalità internazionale e tax planning', 'anello' ),
				__( 'Fondi di private equity', 'anello' ),
				__( 'Trust', 'anello' ),
			),
			'detail' => __( 'Lo Studio assiste la clientela nelle transazioni transfrontaliere: contratti internazionali, operazioni di venture capital, fiscalità internazionale e tax planning, fondi di private equity e trust. Vengono seguite l’internazionalizzazione delle imprese, la contrattualistica internazionale e la risoluzione delle controversie anche tramite arbitrato internazionale.', 'anello' ),
		),
		array(
			'slug'  => 'contenzioso-arbitrati',
			'title' => __( 'Contenzioso e arbitrati', 'anello' ),
			'text'  => __( 'Patrocinio su tutte le giurisdizioni: civile, societario, amministrativo, tributario, contabile e concorsuale (Codice della Crisi d’Impresa e dell’Insolvenza).', 'anello' ),
			'services' => array(
				__( 'Contenzioso civile e societario', 'anello' ),
				__( 'Contenzioso amministrativo', 'anello' ),
				__( 'Contenzioso tributario', 'anello' ),
				__( 'Contenzioso contabile', 'anello' ),
				__( 'Contenzioso concorsuale (Codice della Crisi d’Impresa e dell’Insolvenza)', 'anello' ),
				__( 'Class action', 'anello' ),
				__( 'Arbitrati nazionali ed internazionali', 'anello' ),
				__( 'ADR – risoluzione alternativa delle controversie', 'anello' ),
			),
			'detail' => __( 'I professionisti dello Studio sono ammessi al patrocinio innanzi a tutte le giurisdizioni, di qualsiasi ordine e grado. Gli avvocati dello Studio gestiscono il contenzioso civile e societario, amministrativo, tributario, contabile e concorsuale (Codice della Crisi d’Impresa e dell’Insolvenza), le class action, gli arbitrati nazionali ed internazionali e le procedure di ADR.', 'anello' ),
		),
		array(
			'slug'  => 'privacy-protezione-dati',
			'title' => __( 'Diritto della privacy e protezione dei dati personali', 'anello' ),
			'text'  => __( 'Adeguamento alla normativa vigente, implementazione dei sistemi di compliance per la corretta gestione dei flussi interni di dati aziendali, analisi dei rischi ordinari e pianificazione della governance per la tutela del patrimonio informativo di società e gruppi.', 'anello' ),
			'services' => array(
				__( 'Consulenza ed assistenza negli adempimenti normativi e verifiche periodiche', 'anello' ),
				__( 'Consulenza ed assistenza nella predisposizione di nomine e lettere di incarico', 'anello' ),
				__( 'Predisposizione e aggiornamento dei registri delle attività di trattamento', 'anello' ),
				__( 'Contrattualistica per la regolazione dei flussi di dati con partner e fornitori', 'anello' ),
				__( 'Redazione di informative per clienti, fornitori e dipendenti e moduli di consenso', 'anello' ),
				__( 'Valutazione dei rischi e adozione di procedure di sicurezza interne', 'anello' ),
			),
			'detail' => __( 'Lo Studio affianca società e gruppi nell’adeguamento alla normativa in materia di protezione dei dati personali: dall’analisi dei rischi e dalla mappatura dei trattamenti alla predisposizione della documentazione di compliance, fino alla definizione di un modello di governance per la tutela del patrimonio informativo aziendale, anche nei rapporti con partner, fornitori e dipendenti.', 'anello' ),
		),
	);

	$overrides = array(
		'title'   => 'anello_areas_%s_title',
		'text'    => 'anello_areas_%s_text',
		'detail'  => 'anello_areas_%s_detail',
		'services' => 'anello_areas_%s_services',
	);
	foreach ( $areas as $i => $area ) {
		$key = 'anello_areas_' . $area['slug'];
		foreach ( $overrides as $field => $pattern ) {
			$mod = get_theme_mod( sprintf( $pattern, $area['slug'] ), '' );
			if ( '' !== $mod ) {
				if ( 'services' === $field ) {
					$areas[ $i ]['services'] = array_values( array_filter( array_map( 'trim', explode( "\n", $mod ) ) ) );
				} else {
					$areas[ $i ][ $field ] = $mod;
				}
			}
		}
	}

	/* Versione inglese: dettaglio esteso e servizi */
	if ( 'en' === anello_lang() ) {
		foreach ( $areas as $i => $area ) {
			$en_detail = anello_area_en( $area['slug'], 'detail' );
			if ( $en_detail && '' === get_theme_mod( 'anello_areas_' . $area['slug'] . '_detail', '' ) ) {
				$areas[ $i ]['detail'] = $en_detail;
			}
			$en_services = anello_area_en( $area['slug'], 'services' );
			if ( $en_services && '' === get_theme_mod( 'anello_areas_' . $area['slug'] . '_services', '' ) ) {
				$areas[ $i ]['services'] = $en_services;
			}
		}
	}
	return $areas;
}

function anello_sectors() {
	return array(
		array(
			'code'  => 'CR',
			'title' => __( 'Consumer e Retail', 'anello' ),
			'text'  => __( 'Assistenza a brand, catene e player del largo consumo.', 'anello' ),
		),
		array(
			'code'  => 'EN',
			'title' => __( 'Energy e Infrastructure', 'anello' ),
			'text'  => __( 'Progetti energy, rinnovabili e infrastrutture.', 'anello' ),
		),
		array(
			'code'  => 'FS',
			'title' => __( 'Fashion e Luxury', 'anello' ),
			'text'  => __( 'Tutela del marchio e contratti per il settore moda.', 'anello' ),
		),
		array(
			'code'  => 'LS',
			'title' => __( 'Life Sciences e Healthcare', 'anello' ),
			'text'  => __( 'Farmaceutico, dispositivi medici e sanità.', 'anello' ),
		),
		array(
			'code'  => 'FT',
			'title' => __( 'Fintech e Private Capital', 'anello' ),
			'text'  => __( 'Piattaforme digitali finanziarie e investimenti.', 'anello' ),
		),
		array(
			'code'  => 'RE',
			'title' => __( 'Real Estate e Hospitity', 'anello' ),
			'text'  => __( 'Operazioni immobiliari, hospitality e leisure.', 'anello' ),
		),
		array(
			'code'  => 'AI',
			'title' => __( 'Technology e AI', 'anello' ),
			'text'  => __( 'Dati, intelligenza artificiale e proprietà intellettuale.', 'anello' ),
		),
		array(
			'code'  => 'AU',
			'title' => __( 'Automotive e Mobility', 'anello' ),
			'text'  => __( 'Filiera automotive e nuova mobilità.', 'anello' ),
		),
		array(
			'code'  => 'RI',
			'title' => __( 'Restructuring e Insolvency', 'anello' ),
			'text'  => __( 'Crisi d’impresa, piani e procedure concorsuali.', 'anello' ),
		),
		array(
			'code'  => 'TC',
			'title' => __( 'Telecommunications', 'anello' ),
			'text'  => __( 'Regolazione, infrastrutture e contratti TLC.', 'anello' ),
		),
	);
}

function anello_partners() {
	$partners = array(
			array( 'name' => __( 'Pietro Anello', 'anello' ), 'initials' => 'PA', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'Nato il 5 dicembre 1956. Avvocato, iscritto all\'Albo Speciale Cassazionisti e Giurisdizioni Superiori, iscritto nel Registro dei Revisori Contabili. Socio fondatore dello Studio ANELLO & PARTNERS. Esperto nei problemi di bilancio delle banche e delle società finanziarie. È stato il responsabile per il settore legale e fiscale del "Gruppo banche e finanza" dell\'Arthur Andersen per la quale ha lavorato dal 1985 al 1994. Professore a contratto di "Legislazione bancaria e delle fondazioni bancarie" presso la Libera Università Mediterranea di Bari, docente presso le scuole di specializzazione dell\'IPSOA, INTERAUDIT, ISDA, LUISS. È stato Amministratore della società CRESO 1 s.r.l., SPV, nonché Consigliere di Amministrazione della società KREOS s.r.l. costituita ai sensi della legge 130/1999. È stato nominato perito dai tribunali di Perugia, Teramo, Chieti, Pescara, Palermo e Potenza per la determinazione del patrimonio netto iniziale delle banche s.p.a. conferite in esecuzione della L. n. 218/1990. Liquidatore della società Fincari – Finanziaria di Partecipazione Cariplo e Casse di Risparmio s.p.a. e componente del Consiglio di Amministrazione della Fondazione Enasarco. È stato nominato sindaco effettivo in Finbanche d\'Abruzzo s.p.a., Cassa di Risparmio della provincia dell\'Aquila s.p.a., Banca Popolare di Lanciano e Sulmona scarl. Curatore e co-autore del manuale "Il bilancio e il reddito delle banche", autore delle monografie "Le Trading Company" e "Plusvalenze patrimoniali nel redditi d\'impresa"; ha fornito un contributo a "La riforma del Mercato finanziario e delle società quotate". Ha collaborato e collabora con le riviste Il Fisco, Corriere Tributario, Le Società, Gazzetta Valutaria, Interscambio, Dirigenza Bancaria, Italia Oggi, MF.', 'anello' ) ),
			array( 'name' => __( 'Maria Grazia Corvaglia', 'anello' ), 'initials' => 'MG', 'role' => __( 'Dottore Commercialista', 'anello' ), 'text' => __( 'Nata il 20 dicembre 1964. Iscritta all\'Albo dei Dottori Commercialisti. Iscritta nel Registro dei Revisori Contabili. Socio fondatore dello studio Anello & Partners. Ha lavorato per lo Studio di consulenza legale e tributaria dell\'Arthur Andersen. Laurea in Economia e Commercio conseguita presso l\'Università di Bari. Master in Diritto Tributario presso l\'Università "LUISS" di Roma. Docente presso la scuola di specializzazione dell\'Università "LUISS" di Roma. Collabora alle riviste "Dirigenza Bancaria", "Il Corriere Tributario". Lingue: italiano, inglese e francese.', 'anello' ) ),
			array( 'name' => __( 'Roberto Salvati', 'anello' ), 'initials' => 'RS', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'Nato il 4 maggio 1970. Avvocato. Socio ordinario dello Studio. Studi: Laurea in giurisprudenza conseguita presso l\'Università "Federico II" di Napoli; Master in Diritto Tributario presso l\'Università "LUISS" di Roma; Corso di specializzazione in Diritto Tributario presso la "Tax Consulting Firm". Ha collaborato e collabora con le riviste "Le Società", "Corriere Tributario" e "Le Società on line". Ha collaborato all\'aggiornamento della sezione "Operazioni Straordinarie" del "Manuale pratico dell\'impresa e delle società" IPSOA. Lingue: italiano e inglese.', 'anello' ) ),
			array( 'name' => __( 'Marcello Macaluso', 'anello' ), 'initials' => 'MM', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'Nato il 31 agosto 1976; Avvocato, iscritto all\'Albo Speciale Cassazionisti e Giurisdizioni Superiori. Socio ordinario dello Studio. Si è laureato in Giurisprudenza presso l\'Università di Palermo e ha conseguito un Master in "Consulente legale d\'impresa", presso l\'Università Luiss Guido Carli di Roma. Ha lavorato presso l\'Ufficio legale del Banco di Sicilia in Palermo e presso primari studi legali in Roma, nel settore del diritto amministrativo e commerciale. Ha svolto una collaborazione presso la "Italian Chamber of Commerce and Industry in Australia", Sydney (NSW). Ha svolto docenze presso l\'Istituto "G. Tagliacarne" di Roma, in materia di diritto societario e società miste pubblico-private. È entrato a far parte dello Studio Anello & Partners nel 2006. Presta assistenza nei confronti di enti e società in materia di partenariati pubblico-privati, public finance, appalti pubblici, sanità, energia settore oil & gas, commercio nelle grandi strutture di vendita. Ha collaborato alla redazione del "Rapporto sullo stato del decentramento legislativo in Italia", 2005, ed. Unioncamere, Roma. Lingue: italiano e inglese.', 'anello' ) ),
	);

	foreach ( $partners as $i => $partner ) {
		$n = $i + 1;
		$name = get_theme_mod( "anello_partner_{$n}_name", $partner['name'] );
		$role = get_theme_mod( "anello_partner_{$n}_role", $partner['role'] );
		$text = get_theme_mod( "anello_partner_{$n}_text", $partner['text'] );
		$partners[ $i ]['name']    = ( '' !== $name ) ? $name : $partner['name'];
		$partners[ $i ]['role']    = ( '' !== $role ) ? $role : $partner['role'];
		$partners[ $i ]['text']    = ( '' !== $text ) ? $text : $partner['text'];
		$initials                   = anello_initials( $partners[ $i ]['name'] );
		$partners[ $i ]['initials'] = $initials ? $initials : $partner['initials'];
	}
	return $partners;
}

function anello_area_icon( $slug ) {
	// Icone tematiche, coerenti con l'area di attività: line-art monocromatico,
	// tratto sottile, flat, senza anelli decorativi. Dimensioni invariati.
	$icons = array(
		'commerciale-societario'   => '<path d="M16 27h32v18a4 4 0 0 1-4 4H20a4 4 0 0 1-4-4z"/><path d="M25 27v-6a7 7 0 0 1 14 0v6"/><path d="M32 27v22"/>',
		'tributario'               => '<circle cx="24" cy="25" r="7"/><circle cx="40" cy="39" r="7"/><path d="M17 15.5 47 48.5"/>',
		'bancario-finanziario'     => '<circle cx="32" cy="32" r="24"/><circle cx="32" cy="32" r="18"/><path d="M24 25.5a9 9 0 0 0 0 13"/><path d="M24 28.5h11M24 35.5h11"/>',
		'ingegneria-societaria'    => '<circle cx="32" cy="16" r="5"/><circle cx="17" cy="48" r="5"/><circle cx="47" cy="48" r="5"/><path d="M32 21 21 43M32 21 43 43"/>',
		'fondazioni-bancarie'      => '<path d="M18 27 32 14l14 13"/><path d="M15 27h34"/><path d="M22.5 27v21M32 27v21M41.5 27v21"/><path d="M18 48h28"/>',
		'pubblico-economia'        => '<path d="M20 27 32 15l12 12"/><path d="M16 27h32"/><path d="M18.5 27v16M27.5 27v16M36.5 27v16M45.5 27v16"/><path d="M15 43h34"/><path d="M28.5 43v-6.5a3.5 3.5 0 0 1 7 0V43"/><path d="M20 47h24M23 50h18M26 53h12"/>',
		'amministrativo-comunitario' => '<path d="M18 11h20l8 8v34H18z"/><path d="M38 11v8h8"/><path d="M24 30h16M24 36h16M24 42h10"/>',
		'ambientale'               => '<path d="M32 8c14 10 14 32 0 45C18 40 18 18 32 8z"/><path d="M32 8v45M32 21l-8-5.5M32 21l8-5.5M32 33l-9-6M32 33l9-6"/>',
		'persone-giuridiche-private' => '<circle cx="24" cy="23" r="5.5"/><circle cx="40" cy="23" r="5.5"/><path d="M30 46c-2-9-4-13-6-13s-4 4-6 13M34 46c2-9 4-13 6-13s4 4 6 13"/><path d="M18 46h28"/>',
		'commerciale-internazionale' => '<circle cx="32" cy="32" r="24"/><path d="M32 8v48M8 32h48"/><path d="M13.5 15.5a23 23 0 0 0 0 33M50.5 15.5a23 23 0 0 1 0 33"/><circle cx="32" cy="32" r="2"/>',
		'contenzioso-arbitrati'    => '<path d="M32 10v22M32 14l-6 6h12z"/><path d="M14 20h36"/><path d="M20 20v8M44 20v8"/><path d="M12 30a8 3.4 0 0 0 16 0M36 30a8 3.4 0 0 0 16 0"/>',
		'privacy-protezione-dati'  => '<path d="M32 9 16 15v14c0 12 7 20 16 26 9-6 16-14 16-26V15z"/><path d="M32 22v10"/><circle cx="32" cy="38" r="1.6"/>',
	);
	$body = isset( $icons[ $slug ] ) ? $icons[ $slug ] : $icons['amministrativo-comunitario'];
	return '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

function anello_section_blobs( $tone = 'teal' ) {
	$tones = array(
		'teal'  => array(
			array( 'rgba(50,125,115,.20)', '-12%', '-8%', '380px', '0s', '16s' ),
			array( 'rgba(201,162,39,.16)', 'auto', 'auto', '460px', '3s', '20s' ),
			array( 'rgba(37,96,90,.14)', '55%', '-6%', '340px', '6s', '24s' ),
		),
		'gold'  => array(
			array( 'rgba(201,162,39,.18)', '-10%', 'auto', '420px', '1s', '18s' ),
			array( 'rgba(50,125,115,.14)', 'auto', '-8%', '380px', '4s', '22s' ),
			array( 'rgba(230,207,138,.16)', '45%', 'auto', '300px', '7s', '26s' ),
		),
	);
	$set = isset( $tones[ $tone ] ) ? $tones[ $tone ] : $tones['teal'];

	$html = '<div class="section-bg" aria-hidden="true">';
	foreach ( $set as $b ) {
		list( $color, $top, $right, $size, $delay, $dur ) = $b;
		$style = 'background:' . $color . ';width:' . $size . ';height:' . $size . ';';
		if ( 'auto' !== $top ) {
			$style .= 'top:' . $top . ';';
		} else {
			$style .= 'bottom:-14%;';
		}
		if ( 'auto' !== $right ) {
			$style .= 'right:' . $right . ';';
		} else {
			$style .= 'left:-10%;';
		}
		$style   .= 'animation-delay:' . $delay . ';animation-duration:' . $dur . ';';
		$html    .= '<span class="blob" style="' . $style . '"></span>';
	}
	$html .= '</div>';
	return $html;
}

function anello_design_lines() {
	return '<div class="dl" aria-hidden="true">
		<svg viewBox="0 0 1440 400" preserveAspectRatio="none" role="presentation">
			<g class="dl-g1">
				<path class="dl-path dl-dash dl-gold" d="M0 120 C 240 40, 480 200, 720 120 S 1200 40, 1440 120" />
				<path class="dl-path dl-dash dl-terra" d="M0 280 C 240 360, 480 200, 720 280 S 1200 360, 1440 280" />
			</g>
			<g class="dl-g2">
				<path class="dl-path dl-thin" d="M0 200 C 360 160, 720 240, 1440 200" />
				<path class="dl-path dl-thin" d="M0 66 Q 360 96 720 66 T 1440 66" />
				<path class="dl-path dl-thin" d="M0 330 Q 360 360 720 330 T 1440 330" />
			</g>
			<path class="dl-path dl-dash dl-white2" d="M1440 360 C 1380 310, 1290 330, 1220 360" />
			<path class="dl-path dl-dash dl-white1" d="M-40 420 L 460 0" />
			<circle class="dl-arc dl-dash dl-gold" cx="1280" cy="120" r="70" />
			<circle class="dl-arc dl-dash dl-terra" cx="1280" cy="120" r="96" />
		</svg>
	</div>';
}

function anello_curves( $orientation = 'br', $color = 'gold', $style = 'curves', $intensity = 'med', $waves_dir = 'h' ) {
	$html = '<div class="curved-lines curved-lines--' . esc_attr( $orientation ) . ' curved-lines--' . esc_attr( $color ) . ' curved-lines--' . esc_attr( $style ) . ' curved-lines--' . esc_attr( $intensity ) . '" aria-hidden="true">';

	if ( 'waves' === $style ) {
		$amps   = array( 'soft' => 40, 'med' => 70, 'wavy' => 95 );
		$amp    = isset( $amps[ $intensity ] ) ? $amps[ $intensity ] : 70;
		$widths = array( 5.5, 4.8, 4.2, 3.6, 3.1, 2.6, 2.2, 1.8, 1.5, 1.2, 1, 0.8 );
		$html  .= '<svg class="waves" viewBox="0 0 1440 340" preserveAspectRatio="none" role="presentation">';
		if ( 'v' === $waves_dir ) {
			$wi = 0;
			for ( $wx = 30; $wx <= 1410; $wx += 120 ) {
				$ww    = isset( $widths[ $wi ] ) ? $widths[ $wi ] : 1;
				$delay = ( ( $wx / 12 ) % 10 ) * 0.7;
				$html .= '<path class="wave v" style="animation-delay:' . esc_attr( (string) $delay ) . 's;stroke-width:' . esc_attr( (string) $ww ) . ';" d="M' . $wx . ' 0 C ' . ( $wx + $amp ) . ' 170, ' . ( $wx - $amp ) . ' 170, ' . $wx . ' 340" />';
				$wi++;
			}
		} else {
			$ys = array( 25, 65, 105, 145, 185, 225, 265, 305, 335 );
			foreach ( $ys as $wi => $y ) {
				$ww    = isset( $widths[ $wi ] ) ? $widths[ $wi ] : 1;
				$delay = ( $wi % 8 ) * 0.8;
				$html .= '<path class="wave h" style="animation-delay:' . esc_attr( (string) $delay ) . 's;stroke-width:' . esc_attr( (string) $ww ) . ';" d="M0 ' . $y . ' C 720 ' . ( $y - $amp ) . ', 720 ' . ( $y + $amp ) . ', 1440 ' . $y . '" />';
			}
		}
		$html .= '</svg>';
	} else {
		for ( $i = 1; $i <= 9; $i++ ) {
			$html .= '<span class="curve"></span>';
		}
	}

	$html .= '</div>';
	return $html;
}

function anello_team() {
	return array(
		'partners' => anello_partners(),
		'associates' => array(
			array( 'name' => __( 'Lucia Adelfio', 'anello' ), 'initials' => 'LA', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'Nata l\'8 gennaio 1961. Avvocato. Ha lavorato per primari studi legali di Milano specializzati in diritto bancario, leasing e factoring. Studi: Laurea in giurisprudenza conseguita presso l\'Università "La Sapienza" di Roma. Corso di specializzazione presso l\'Università "LUISS" di Roma in Diritto delle Assicurazioni; Borsa di studio presso l\'ISVAP (Istituto di Vigilanza delle Assicurazioni). Lingue: italiano e inglese.', 'anello' ) ),
			array( 'name' => __( 'Maria Giuseppina Valente', 'anello' ), 'initials' => 'MG', 'role' => __( 'Dottore Commercialista', 'anello' ), 'text' => __( 'Nata il 5 dicembre 1968; Senior associate; iscritta all\'Albo dei Dottori Commercialisti; iscritta nel Registro dei Revisori Contabili. Studi: Laurea in Economia e Commercio conseguita presso l\'Università "La Sapienza" di Roma; Corso di Perfezionamento in Diritto Tributario Internazionale dell\'Impresa presso l\'Università "Tor Vergata" di Roma. Master in Diritto Tributario presso l\'Università "LUISS" di Roma. Collabora con la rivista "Diritto e Pratica Tributaria". Lingue: italiano, inglese e francese.', 'anello' ) ),
			array( 'name' => __( 'Rosanna Zuccato', 'anello' ), 'initials' => 'RZ', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'Nata il 1° novembre 1972. Senior associate; Avvocato, iscritta all\'Albo Speciale Cassazionisti e Giurisdizioni Superiori. Studi: laurea in Giurisprudenza conseguita presso l\'Università di Trieste. Collabora con la rivista giuridica "Le Società". Coautrice del testo "La disciplina normativa degli organi delle Fondazioni Bancarie". Lingue: italiano, inglese, tedesco.', 'anello' ) ),
			array( 'name' => __( 'Giulio Agrò', 'anello' ), 'initials' => 'GA', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'Nato il 16 ottobre 1973. Senior associate; Avvocato, iscritto all\'Albo Speciale Cassazionisti e Giurisdizioni Superiori. Studi: Laurea in Giurisprudenza conseguita presso l\'Università degli Studi "La Sapienza" di Roma. Esperto di contenzioso civile, fallimentare e di contrattualistica. È entrato a far parte dello Studio Anello & Partners nel 2004. Lingue: italiano e inglese.', 'anello' ) ),
			array( 'name' => __( 'Anna Catanea', 'anello' ), 'initials' => 'AC', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( "Nata il 27 luglio 1975. Avvocato. Laurea in Giurisprudenza (La Sapienza Roma); Master di specializzazione in Diritto Tributario presso la 'Tax Consulting Firm' di Roma. Esperta in diritto della Privacy. Lingue: italiano, inglese e francese.", 'anello' ) ),
			array( 'name' => __( 'Francesca De Santis', 'anello' ), 'initials' => 'FD', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'Nata il 20 novembre 1984. Avvocato. Studi: Laurea in Giurisprudenza conseguita presso l\'Università degli Studi "La Sapienza" di Roma. All\'interno dello studio svolge la sua attività prevalentemente nel settore del diritto societario, amministrativo e del contenzioso civile. Lingue: italiano e inglese.', 'anello' ) ),
			array( 'name' => __( 'Andrea Bovenzi', 'anello' ), 'initials' => 'AB', 'role' => __( 'Dottore Commercialista', 'anello' ), 'text' => __( 'Nato il 18 agosto 1991. Studi: laurea Triennale in Economia delle Imprese Finanziarie conseguita presso l\'Università Federico II di Napoli, laurea magistrale in Economia Aziendale conseguita con lode e menzione alla carriera presso l\'università Federico II di Napoli, master di secondo livello in Diritto tributario, contabilità e pianificazione fiscale conseguito alla Luiss Business School. Iscritto al registro dei praticanti commercialisti e dei revisori legali. All\'interno dello Studio svolge la sua attività nel settore del diritto tributario, commerciale, bilanci e contabilità.', 'anello' ) ),
			array( 'name' => __( 'Marco Marsella', 'anello' ), 'initials' => 'MM', 'role' => __( 'Dottore Commercialista', 'anello' ), 'text' => __( 'Nato il 19 aprile 1992. Iscritto all\'Albo dei Dottori Commercialisti. Studi: Laurea Triennale in Amministrazione, Finanza e Controllo d\'Impresa e Laurea Magistrale in Revisione Aziendale e Consulenza Professionale presso l\'Università LUISS Guido Carli di Roma. Ha maturato competenze nel campo dell\'auditing e della consulenza direzionale: dopo una prima esperienza formativa incentrata sull\'analisi dei rischi e sulla normativa ex D.Lgs. 231/01 presso Deloitte Enterprise Risk Services, ha prestato la propria attività in qualità di Junior Staff presso la società di revisione Deloitte dal 2019 al 2021. Collabora con lo Studio Anello & Partners dal 2022, ricoprendo inizialmente il ruolo di tirocinante e operando, dal 2025, in qualità di professionista abilitato. All\'interno dello Studio svolge la sua attività nel settore del diritto tributario, commerciale, bilanci e contabilità. Lingue: italiano, francese e inglese.', 'anello' ) ),
			array( 'name' => __( 'Andrea Maccaroni', 'anello' ), 'initials' => 'AM', 'role' => __( 'Dottore Commercialista', 'anello' ), 'text' => __( 'Nato il 25 maggio 1995, ha conseguito la Laurea in Economia Aziendale presso l\'Università Pegaso. Dopo aver maturato una solida esperienza collaborando con diversi studi professionali, nel 2024 è entrato a far parte del team Anello & Partners. All\'interno dello studio si occupa principalmente di consulenza societaria e fiscale, nonché di tutte le attività di supporto inerenti alla gestione corrente e agli eventi straordinari che interessano le società di capitali.', 'anello' ) ),
			array( 'name' => __( 'Margherita Zerbini', 'anello' ), 'initials' => 'MZ', 'role' => __( 'Dottore Commercialista', 'anello' ), 'text' => __( 'Nata il 18 luglio 2000. Studi: Laurea Triennale in Economia Aziendale conseguita con lode presso l\'Università degli Studi di Perugia e Laurea Magistrale in Direzione e Consulenza Aziendale conseguita con lode presso l\'Università Cattolica del Sacro Cuore. Iscritta al registro dei praticanti dottori commercialisti. Ha lavorato per la società di consulenza Bernoni Grant Thornton. All\'interno dello Studio svolge la sua attività nel settore del diritto tributario, commerciale, bilancio e contabilità. Lingue: italiano e inglese.', 'anello' ) ),
			array( 'name' => __( 'Timoteo Pierucci', 'anello' ), 'initials' => 'TP', 'role' => __( 'Avvocato', 'anello' ), 'text' => __( 'L\'Avv. Timoteo Pierucci, iscritto al Foro di Roma, si è laureato in Giurisprudenza con 110/110 e lode presso la Pontificia Università Lateranense. Ha successivamente conseguito un Master universitario di II livello in Diritto della crisi delle imprese presso l\'Università "La Sapienza" di Roma, con votazione 110/110. Nel corso della propria attività professionale ha maturato una significativa esperienza nel diritto civile, commerciale e societario. Si occupa di contrattualistica d\'impresa, corporate governance, operazioni societarie, patti parasociali, accordi di investimento, franchising e responsabilità degli amministratori. Ha sviluppato una specifica competenza nella responsabilità civile e nel risarcimento del danno, assistendo privati, professionisti e imprese in controversie risarcitorie. Particolare attenzione è dedicata alla responsabilità RC Auto (macro-lesioni), alla malpractice medica, nonché al danno alla persona e alla responsabilità professionale. Opera inoltre nel diritto assicurativo, con esperienza in materia di RCA, macro-lesioni, rapporti con compagnie e liquidatori e contenzioso antifrode. Affianca stabilmente imprese e professionisti nella gestione del contenzioso e nella consulenza legale continuativa. Ottima conoscenza della lingua inglese.', 'anello' ) ),
		),
		'of_counsel' => array(
			array( 'name' => __( 'Valentina Veneroso', 'anello' ), 'initials' => 'VV', 'role' => __( 'Avvocato · Diritto dell\'ambiente', 'anello' ), 'text' => __( "Nata l'11 agosto 1977, Avvocato. Laurea in Giurisprudenza (Trieste); Master di II livello in Diritto dell'Ambiente (La Sapienza, Roma). Già associate allo Studio dal 2005, ha consolidato l'esperienza nel diritto dell'ambiente per primari studi legali italiani (2012-2015) e come consulente esterna presso il Ministero dell'Ambiente; nel semestre italiano di Presidenza UE (2014) ha supportato il Ministero nelle Conferenze del Protocollo di Nagoya e sulla Diversità Biologica. Presta assistenza su: autorizzazioni ambientali, VIA, VAS, rifiuti, bonifiche, danno ambientale, due diligence ambientali nelle operazioni di M&A, edilizia e paesaggio. È autrice di pubblicazioni, relatrice e docente. Lingue: italiano e inglese.", 'anello' ) ),
			array( 'name' => __( 'Lucio Orlando', 'anello' ), 'initials' => 'LO', 'role' => __( 'Avvocato tributarista', 'anello' ), 'text' => __( 'Avvocato tributarista, abilitato nel 2008. Studi: laurea in Giurisprudenza presso l\'Università di Roma Tor Vergata; Master Tributario IPSOA, Milano (2006-2007). Collabora stabilmente con lo Studio, dove opera come Of Counsel. Assiste imprese, gruppi industriali, enti non profit, fondazioni e persone fisiche nel contenzioso tributario, dalla fase precontenziosa e stragiudiziale ai giudizi dinanzi alle Corti di giustizia tributaria. Presta consulenza fiscale ordinaria e straordinaria su adempimenti contabili e fiscali, pianificazione tributaria, rapporti infragruppo, IVA e imposte indirette. Ha ricoperto il ruolo di responsabile fiscale di una primaria organizzazione datoriale. Come Commissario Liquidatore di alcuni enti locali e Liquidatore di società di capitali e consorzi, ha seguito il realizzo dell\'attivo, la ristrutturazione dei debiti e la definizione di pendenze fiscali. Assiste inoltre enti locali e unioni di comuni in materia di evidenza pubblica e valorizzazione delle aree produttive. È autore di approfondimenti e note a sentenza sulla fiscalità degli enti non profit, le agevolazioni alle imprese e le imposte dirette e indirette, pubblicati su Corriere Tributario, Eutekne, Enti non Profit e La gestione straordinaria delle imprese.', 'anello' ) ),
			array( 'name' => __( 'Nicola Madia', 'anello' ), 'initials' => 'NM', 'role' => __( 'Avvocato', 'anello' ), 'text' => '' ),
		),
		'paralegal' => array(
			array( 'name' => __( 'Francesca Santini', 'anello' ), 'initials' => 'FS', 'role' => __( 'Paralegal', 'anello' ), 'text' => __( 'Nata il 23 dicembre 1975; diplomata all\'Istituto tecnico commerciale Matteucci di Roma nel 1995; ragioniera programmatrice, lavora presso lo Studio Anello & Partners dal 1996.', 'anello' ) ),
			array( 'name' => __( 'Chiara Verrico', 'anello' ), 'initials' => 'CV', 'role' => __( 'Paralegal', 'anello' ), 'text' => __( 'Nata il 4 novembre 2003. Diplomata presso il Liceo Classico Bertrand Russell di Roma nel 2022, iscritta al corso di laurea in Gestione d\'Impresa presso l\'Università Mercatorum. All\'interno dello studio si occupa della segreteria e della contabilità.', 'anello' ) ),
		),
	);
}

function anello_office_defaults() {
	return array(
		'roma'    => array( 'Roma', 'Via Po, n. 102 – 00198 Roma', '(0039) 06 84242582', '(0039) 06 8549033', 'info@anello.it, staff@anello.it' ),
		'milano'  => array( 'Milano', 'Corso Venezia, n. 24 – 20121 Milano', '(0039) 02 46512127', '', 'staffmilano@anello.it' ),
		'perugia' => array( 'Perugia', 'Corso Vannucci, n. 10 – 06121 Perugia', '', '', 'anello.perugia@tiscali.it' ),
		'udine'   => array( 'Udine', 'Vicolo Brovedan, n. 7 – 33100 Udine', '(0039) 0432 509270', '(0039) 06 8549033', 'info@anello.it' ),
	);
}

function anello_customize_register( $wp_customize ) {

	$wp_customize->add_panel( 'anello_home', array(
		'title'    => __( 'Anello — Contenuti homepage', 'anello' ),
		'priority' => 10,
	) );

	/* --- Hero --- */
	$wp_customize->add_section( 'anello_hero', array(
		'title' => __( 'Hero', 'anello' ),
		'panel' => 'anello_home',
	) );

	$defaults = array(
		'anello_hero_eyebrow'   => __( 'Avvocati e Commercialisti · Anello &amp; Partners', 'anello' ),
		'anello_hero_title'     => __( 'Ubi ius, ibi remedium', 'anello' ),
		'anello_hero_accent'    => '',
		'anello_hero_text'      => __( 'Un’associazione professionale che affianca imprese, banche e istituzioni nelle principali aree del diritto d’impresa, della fiscalità e della finanza.', 'anello' ),
		'anello_hero_btn_text'  => __( 'Scopri lo studio', 'anello' ),
		'anello_hero_btn_url'   => home_url( '/studio/' ),
		'anello_hero_image'     => '',
	);

	foreach ( $defaults as $key => $def ) {
		$sanitize = 'sanitize_text_field';
		if ( 'anello_hero_text' === $key ) {
			$sanitize = 'wp_kses_post';
		} elseif ( 'anello_hero_image' === $key ) {
			$sanitize = 'esc_url_raw';
		}
		$wp_customize->add_setting( $key, array( 'default' => $def, 'sanitize_callback' => function ( $value ) use ( $sanitize ) { return $sanitize( $value ); } ) );
	}

	$wp_customize->add_control( 'anello_hero_eyebrow', array( 'label' => __( 'Sopratitolo', 'anello' ), 'section' => 'anello_hero', 'type' => 'text' ) );
	$wp_customize->add_control( 'anello_hero_title', array( 'label' => __( 'Titolo (riga grande)', 'anello' ), 'section' => 'anello_hero', 'type' => 'text' ) );
	$wp_customize->add_control( 'anello_hero_accent', array( 'label' => __( 'Sottoriga in corsivo', 'anello' ), 'section' => 'anello_hero', 'type' => 'text' ) );
	$wp_customize->add_control( 'anello_hero_text', array( 'label' => __( 'Testo', 'anello' ), 'section' => 'anello_hero', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'anello_hero_btn_text', array( 'label' => __( 'Testo pulsante', 'anello' ), 'section' => 'anello_hero', 'type' => 'text' ) );
	$wp_customize->add_control( 'anello_hero_btn_url', array( 'label' => __( 'URL pulsante', 'anello' ), 'section' => 'anello_hero', 'type' => 'url' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'anello_hero_image', array(
		'label'   => __( 'Immagine di sfondo (opzionale)', 'anello' ),
		'section' => 'anello_hero',
	) ) );

	$wp_customize->add_setting( 'anello_hero_video', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'anello_hero_video', array( 'label' => __( 'Video di sfondo (in loop)', 'anello' ), 'description' => __( 'URL di un file .mp4/.webm. Se lasciato vuoto viene usato il video incluso nel tema (assets/video/loop-home.mp4) in modalità loop.', 'anello' ), 'section' => 'anello_hero', 'type' => 'url' ) );

	$wp_customize->add_setting( 'anello_hero_video_off', array( 'default' => false, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control( 'anello_hero_video_off', array( 'label' => __( 'Disattiva il video: usa l’animazione ad anello', 'anello' ), 'section' => 'anello_hero', 'type' => 'checkbox' ) );

	/* --- Intro / missione --- */
	$wp_customize->add_section( 'anello_intro', array(
		'title' => __( 'Sezione intro', 'anello' ),
		'panel' => 'anello_home',
	) );

	$wp_customize->add_setting( 'anello_intro_title', array(
		'default'           => __( 'Al servizio di imprese, banche e istituzioni nelle principali aree del diritto.', 'anello' ),
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_setting( 'anello_intro_text', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'anello_intro_title', array( 'label' => __( 'Titolo', 'anello' ), 'section' => 'anello_intro', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'anello_intro_text', array( 'label' => __( 'Testo', 'anello' ), 'section' => 'anello_intro', 'type' => 'textarea' ) );

	/* --- Statistiche --- */
	$wp_customize->add_section( 'anello_stats', array(
		'title' => __( 'Statistiche', 'anello' ),
		'panel' => 'anello_home',
	) );

	$stats_defaults = array(
		'anello_stat_1' => array( __( 'Sedi', 'anello' ), 4 ),
		'anello_stat_2' => array( __( 'Clienti', 'anello' ), 500 ),
		'anello_stat_3' => array( __( 'Aree di attività', 'anello' ), 11 ),
		'anello_stat_4' => array( __( 'Professionisti', 'anello' ), count( anello_all_people() ) ),
	);
	foreach ( $stats_defaults as $key => $data ) {
		$wp_customize->add_setting( $key . '_label', array( 'default' => $data[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_setting( $key . '_value', array( 'default' => $data[1], 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( $key . '_label', array( 'label' => __( 'Etichetta', 'anello' ), 'section' => 'anello_stats', 'type' => 'text' ) );
		$wp_customize->add_control( $key . '_value', array( 'label' => __( 'Valore numerico', 'anello' ), 'section' => 'anello_stats', 'type' => 'number' ) );
	}

	/* --- Contatti generali --- */
	$wp_customize->add_section( 'anello_contact', array(
		'title' => __( 'Contatti generali', 'anello' ),
		'panel' => 'anello_home',
	) );

	$contact_defaults = array(
		'anello_contact_phone' => '(0039) 06 84242582',
		'anello_contact_email' => 'info@anello.it',
		'anello_contact_hours' => __( 'Lun–Ven 9:00–18:00', 'anello' ),
		'anello_map_query'     => __( 'Via Po 102, Roma', 'anello' ),
	);
	foreach ( $contact_defaults as $key => $def ) {
		$wp_customize->add_setting( $key, array( 'default' => $def, 'sanitize_callback' => 'sanitize_text_field' ) );
	}
	$wp_customize->add_control( 'anello_contact_phone', array( 'label' => __( 'Telefono', 'anello' ), 'section' => 'anello_contact', 'type' => 'text' ) );
	$wp_customize->add_control( 'anello_contact_email', array( 'label' => __( 'Email', 'anello' ), 'section' => 'anello_contact', 'type' => 'email' ) );
	$wp_customize->add_control( 'anello_contact_hours', array( 'label' => __( 'Orari', 'anello' ), 'section' => 'anello_contact', 'type' => 'text' ) );
	$wp_customize->add_control( 'anello_map_query', array( 'label' => __( 'Indirizzo per la mappa', 'anello' ), 'description' => __( 'Usato per la mappa OpenStreetMap della sezione contatti.', 'anello' ), 'section' => 'anello_contact', 'type' => 'text' ) );

	$wp_customize->add_setting( 'anello_social_linkedin', array(
		'default'           => 'https://www.linkedin.com/company/anello-e-partners/',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'anello_social_linkedin', array(
		'label'       => __( 'URL LinkedIn', 'anello' ),
		'description' => __( 'Link alla pagina LinkedIn dello studio (footer e sezione contatti).', 'anello' ),
		'section'     => 'anello_contact',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'anello_contact_form_to', array(
		'default'           => 'info@anello.it, staff@anello.it',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'anello_contact_form_to', array(
		'label'       => __( 'Email di destinazione form', 'anello' ),
		'description' => __( 'Indirizzo/i a cui vengono inviate le email dei form (più email separate da virgola; se vuoto si usa l’email di amministrazione).', 'anello' ),
		'section'     => 'anello_contact',
		'type'        => 'text',
	) );

	/* --- Professionisti: foto --- */
	$wp_customize->add_section( 'anello_partners_photos', array(
		'title' => __( 'Professionisti — foto', 'anello' ),
		'panel' => 'anello_home',
	) );

	$partner_names = array( 'Pietro Anello', 'Maria Grazia Corvaglia', 'Roberto Salvati', 'Marcello Macaluso' );
	foreach ( $partner_names as $i => $name ) {
		$key = 'anello_partner_' . ( $i + 1 ) . '_photo';
		$wp_customize->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, array(
			'label'   => sprintf( __( 'Foto — %s', 'anello' ), $name ),
			'description' => __( 'Se non impostata viene mostrato il monogramma.', 'anello' ),
			'section' => 'anello_partners_photos',
		) ) );
	}

	/* --- Sedi --- */
	$wp_customize->add_section( 'anello_offices', array(
		'title' => __( 'Sedi', 'anello' ),
		'panel' => 'anello_home',
	) );

	foreach ( anello_office_defaults() as $slug => $data ) {
		$label = $data[0];
		$prefix = 'anello_office_' . $slug . '_';
		$fields = array(
			'label'   => array( __( 'Città', 'anello' ), 'sanitize_text_field' ),
			'address' => array( __( 'Indirizzo', 'anello' ), 'sanitize_text_field' ),
			'phone'   => array( __( 'Telefono', 'anello' ), 'sanitize_text_field' ),
			'fax'     => array( __( 'Fax', 'anello' ), 'sanitize_text_field' ),
			'email'   => array( __( 'Email', 'anello' ), 'sanitize_text_field' ),
		);
		foreach ( $fields as $field => $info ) {
			$i = array_search( $field, array_keys( $fields ), true );
			$wp_customize->add_setting( $prefix . $field, array( 'default' => $data[ $i ], 'sanitize_callback' => $info[1] ) );
			$wp_customize->add_control( $prefix . $field, array( 'label' => $info[0] . ' — ' . $label, 'section' => 'anello_offices', 'type' => 'text' ) );
		}
	}

	/* --- Intestazioni sezioni homepage --- */
	$wp_customize->add_section( 'anello_headers', array(
		'title' => __( 'Intestazioni sezioni', 'anello' ),
		'panel' => 'anello_home',
	) );

	$headers = array(
		'anello_head_areas_eyebrow'   => array( 'Competenze', 'sanitize_text_field', 'text' ),
		'anello_head_areas_title'     => array( 'Aree di Attività', 'sanitize_text_field', 'text' ),
		'anello_head_areas_text'      => array( 'Assistenza specialistica nelle principali aree del diritto d’impresa, della fiscalità e della finanza.', 'wp_kses_post', 'textarea' ),
		'anello_head_sedi_eyebrow'    => array( 'Dove siamo', 'sanitize_text_field', 'text' ),
		'anello_head_sedi_title'      => array( 'Le nostre sedi', 'sanitize_text_field', 'text' ),
		'anello_head_prof_eyebrow'    => array( 'Il team', 'sanitize_text_field', 'text' ),
		'anello_head_prof_title'      => array( 'I professionisti', 'sanitize_text_field', 'text' ),
		'anello_head_prof_text'       => array( 'Avvocati e dottori commercialisti al servizio delle imprese. Scopri l’organico completo dello studio.', 'wp_kses_post', 'textarea' ),
		'anello_head_news_eyebrow'    => array( 'Aggiornamenti', 'sanitize_text_field', 'text' ),
		'anello_head_news_title'      => array( 'Notizie', 'sanitize_text_field', 'text' ),
		'anello_head_news_text'       => array( 'Le ultime lettere di informazione dello studio.', 'wp_kses_post', 'textarea' ),
		'anello_head_contatti_eyebrow' => array( 'Parliamo del tuo caso', 'sanitize_text_field', 'text' ),
		'anello_head_contatti_title'  => array( 'Contatti', 'sanitize_text_field', 'text' ),
	);
	foreach ( $headers as $key => $cfg ) {
		$wp_customize->add_setting( $key, array( 'default' => $cfg[0], 'sanitize_callback' => $cfg[1] ) );
		$labels = array(
			'_eyebrow' => __( 'Sopratitolo', 'anello' ),
			'_title'   => __( 'Titolo', 'anello' ),
			'_text'    => __( 'Testo', 'anello' ),
		);
		$suffix = '';
		foreach ( $labels as $s => $lbl ) {
			if ( false !== strpos( $key, $s ) ) { $suffix = $lbl; break; }
		}
		$wp_customize->add_control( $key, array( 'label' => $suffix, 'section' => 'anello_headers', 'type' => $cfg[2] ) );
	}

	/* --- Aree di attività: contenuti --- */
	$wp_customize->add_section( 'anello_areas_content', array(
		'title' => __( 'Aree di attività — contenuti', 'anello' ),
		'panel' => 'anello_home',
	) );

	$area_fields = array(
		'title'   => array( __( 'Titolo', 'anello' ), 'sanitize_text_field' ),
		'text'    => array( __( 'Testo (card)', 'anello' ), 'sanitize_text_field' ),
		'detail'  => array( __( 'Descrizione estesa', 'anello' ), 'wp_kses_post' ),
		'services' => array( __( 'Servizi (uno per riga)', 'anello' ), 'sanitize_textarea_field' ),
	);
	foreach ( anello_practice_areas() as $area ) {
		$prefix = 'anello_areas_' . $area['slug'] . '_';
		$title  = $area['title'];
		foreach ( $area_fields as $field => $finfo ) {
			$default = isset( $area[ $field ] ) && ! is_array( $area[ $field ] ) ? $area[ $field ] : '';
			$wp_customize->add_setting( $prefix . $field, array(
				'default'           => $default,
				'sanitize_callback' => $finfo[1],
			) );
			$wp_customize->add_control( $prefix . $field, array(
				'label'   => $finfo[0] . ' — ' . $title,
				'section' => 'anello_areas_content',
				'type'    => ( 'services' === $field ) ? 'textarea' : ( ( 'detail' === $field ) ? 'textarea' : 'text' ),
			) );
		}
	}

	/* --- Professionisti: dati --- */
	$wp_customize->add_section( 'anello_partners_data', array(
		'title' => __( 'Professionisti — dati', 'anello' ),
		'panel' => 'anello_home',
	) );

	$partner_names = array( 'Pietro Anello', 'Maria Grazia Corvaglia', 'Roberto Salvati', 'Marcello Macaluso' );
	foreach ( array_slice( anello_partners(), 0, 4 ) as $i => $partner ) {
		$n = $i + 1;
		$label = isset( $partner_names[ $i ] ) ? $partner_names[ $i ] : ( $n );
		$wp_customize->add_setting( "anello_partner_{$n}_name", array( 'default' => $partner['name'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "anello_partner_{$n}_name", array( 'label' => $label . ' — ' . __( 'Nome', 'anello' ), 'section' => 'anello_partners_data', 'type' => 'text' ) );
		$wp_customize->add_setting( "anello_partner_{$n}_role", array( 'default' => $partner['role'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "anello_partner_{$n}_role", array( 'label' => $label . ' — ' . __( 'Ruolo', 'anello' ), 'section' => 'anello_partners_data', 'type' => 'text' ) );
		$wp_customize->add_setting( "anello_partner_{$n}_text", array( 'default' => $partner['text'], 'sanitize_callback' => 'wp_kses_post' ) );
		$wp_customize->add_control( "anello_partner_{$n}_text", array( 'label' => $label . ' — ' . __( 'Biografia', 'anello' ), 'section' => 'anello_partners_data', 'type' => 'textarea' ) );
	}

	/* --- Footer --- */
	$wp_customize->add_section( 'anello_footer', array(
		'title' => __( 'Footer', 'anello' ),
		'panel' => 'anello_home',
	) );

	$footer_fields = array(
		'anello_footer_brand'       => array( __( 'Descrizione studio', 'anello' ), 'wp_kses_post', 'textarea' ),
		'anello_footer_copyright'   => array( __( 'Testo copyright', 'anello' ), 'wp_kses_post', 'textarea' ),
		'anello_footer_nav_title'   => array( 'Navigazione', 'sanitize_text_field', 'text' ),
		'anello_footer_offices_title' => array( 'Sedi', 'sanitize_text_field', 'text' ),
		'anello_footer_contact_title' => array( 'Contatti', 'sanitize_text_field', 'text' ),
	);
	foreach ( $footer_fields as $key => $cfg ) {
		$wp_customize->add_setting( $key, array( 'default' => $cfg[0], 'sanitize_callback' => $cfg[1] ) );
		$wp_customize->add_control( $key, array( 'label' => $cfg[0], 'section' => 'anello_footer', 'type' => $cfg[2] ) );
	}
}
add_action( 'customize_register', 'anello_customize_register' );

/* --- Helper per leggere i contenuti Personalizzata --- */

function anello_office( $slug ) {
	$defaults = anello_office_defaults();
	$data     = isset( $defaults[ $slug ] ) ? $defaults[ $slug ] : array( '', '', '', '', '' );
	$prefix   = 'anello_office_' . $slug . '_';
	$keys     = array( 'label', 'address', 'phone', 'fax', 'email' );
	$out      = array();
	foreach ( $keys as $i => $key ) {
		$out[ $key ] = get_theme_mod( $prefix . $key, $data[ $i ] );
	}
	return $out;
}

function anello_offices() {
	$slugs = array_keys( anello_office_defaults() );
	$offices = array();
	foreach ( $slugs as $slug ) {
		$offices[] = anello_office( $slug );
	}
	return $offices;
}

/**
 * Restituisce le email di una sede come array (supporta più email separate da virgola).
 */
function anello_office_emails( $office ) {
	$raw    = isset( $office['email'] ) ? (string) $office['email'] : '';
	$emails = array_filter( array_map( 'trim', explode( ',', $raw ) ) );
	return array_values( $emails );
}

function anello_office_map_url( $label, $address ) {
	$query = trim( ( $label ? $label . ', ' : '' ) . $address );
	return 'https://maps.google.com/maps?' . http_build_query( array(
		'q'      => $query,
		'output' => 'embed',
		'z'      => 15,
	) );
}


/**
 * Riconosce la città di una sede a partire dall'etichetta.
 */
function anello_city_key( $label ) {
	$l = trim( (string) $label );
	if ( function_exists( 'mb_strtolower' ) ) {
		$l = mb_strtolower( $l, 'UTF-8' );
	} else {
		$l = strtolower( $l );
	}
	if ( false !== strpos( $l, 'roma' ) ) {
		return 'roma';
	}
	if ( false !== strpos( $l, 'milan' ) ) {
		return 'milano';
	}
	if ( false !== strpos( $l, 'perug' ) ) {
		return 'perugia';
	}
	if ( false !== strpos( $l, 'udin' ) ) {
		return 'udine';
	}
	return 'generic';
}

/**
 * Fotografia della sede (tondino) inclusa nel tema, associata alla città.
 */
function anello_office_photo( $label ) {
	$city  = anello_city_key( $label );
	$files = array(
		'roma'    => 'sede-anello-roma.jpg',
		'milano'  => 'sede-anello-milano.jpg',
		'perugia' => 'sede-anello-perugia.jpg',
		'udine'   => 'sede-anello-udine.jpg',
	);
	if ( isset( $files[ $city ] ) ) {
		return get_template_directory_uri() . '/assets/images/sedi/' . $files[ $city ];
	}
	return '';
}

/**
 * Marker della sede: pin a goccia con glifo della città, coerenza con le icone
 * delle aree di attività (line-art sottile, monocromo, flat). Viene sovrapposto
 * all'embed di Google Maps (che centra la sede) coprendo il pin standard.
 * Colori tramite CSS (variabili del tema).
 */
function anello_office_marker( $label ) {
	$photo = anello_office_photo( $label );
	if ( $photo ) {
		return '<span class="map-pin-media"><img src="' . esc_url( $photo ) . '" alt="' . esc_attr( $label ) . '" loading="lazy"></span>';
	}
	return '<span class="map-pin-media"><span class="map-pin-fallback">' . esc_html( anello_first_char( $label ) ) . '</span></span>';
}

/* -------------------------------------------------------------------------
 * 5. Form di contatto (invia una mail all’amministratore senza plugin)
 * ---------------------------------------------------------------------- */

function anello_handle_contact_form() {
	if ( ! isset( $_POST['anello_contact_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( $_POST['anello_contact_nonce'] ), 'anello_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'err', wp_get_referer() ) );
		exit;
	}

	$name    = isset( $_POST['anello_name'] ) ? sanitize_text_field( wp_unslash( $_POST['anello_name'] ) ) : '';
	$email   = isset( $_POST['anello_email'] ) ? sanitize_email( wp_unslash( $_POST['anello_email'] ) ) : '';
	$message = isset( $_POST['anello_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['anello_message'] ) ) : '';

	if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'err', wp_get_referer() ) );
		exit;
	}

	$to = get_theme_mod( 'anello_contact_form_to', 'info@anello.it, staff@anello.it' );
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}
	$to = array_values( array_filter( array_map( 'trim', explode( ',', (string) $to ) ) ) );

	$form_key = isset( $_POST['anello_form'] ) ? sanitize_key( $_POST['anello_form'] ) : 'contatti';
	$form_labels = array(
		'contatti' => 'Modulo contatti',
		'aree'     => 'Modulo Aree di Attività',
		'career'   => 'Modulo Lavora con noi / candidatura',
	);
	$form_label = isset( $form_labels[ $form_key ] ) ? $form_labels[ $form_key ] : 'Modulo contatti';

	$site_name = get_bloginfo( 'name' );
	$subject   = sprintf( '[%s] %s — %s', $site_name, $form_label, $name );

	$body  = "Questa email è stata inviata dal sito: " . $site_name . " (" . home_url( '/' ) . ")\n";
	$body .= "Modulo: " . $form_label . "\n";
	$body .= "Inviato il: " . date_i18n( 'd/m/Y H:i' ) . "\n";
	$body .= "------------------------------------\n";
	$body .= "Nome: " . $name . "\n";
	$body .= "Email: " . $email . "\n";

	$extra_fields = array(
		'anello_phone'      => __( 'Telefono', 'anello' ),
		'anello_city'       => __( 'Città', 'anello' ),
		'anello_birth'      => __( 'Data di nascita', 'anello' ),
		'anello_university' => __( 'Università', 'anello' ),
		'anello_qualifica'  => __( 'Abilitazione', 'anello' ),
		'anello_languages'  => __( 'Lingue', 'anello' ),
	);
	foreach ( $extra_fields as $key => $label ) {
		if ( isset( $_POST[ $key ] ) && '' !== trim( (string) $_POST[ $key ] ) ) {
			$body .= sprintf( "%s: %s\n", $label, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}

	$body .= "\nMessaggio:\n" . $message . "\n";
	$body .= "\nGDPR: " . ( ! empty( $_POST['anello_gdpr'] ) ? 'consenso prestato' : 'non indicato' );
	$body .= "\n\n------------------------------------\n";
	$body .= "Email generata automaticamente dal sito " . $site_name . " tramite il " . $form_label . ".";

	if ( wp_mail( $to, $subject, $body ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'ok', wp_get_referer() ) );
	} else {
		wp_safe_redirect( add_query_arg( 'contact', 'err', wp_get_referer() ) );
	}
	exit;
}
add_action( 'template_redirect', 'anello_handle_contact_form' );

/* -------------------------------------------------------------------------
 * 6. Varie
 * ---------------------------------------------------------------------- */

function anello_excerpt_length( $length ) {
	return 22;
}
add_filter( 'excerpt_length', 'anello_excerpt_length' );

function anello_first_char( $text ) {
	return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, 1 ) : substr( $text, 0, 1 );
}

function anello_initials( $name ) {
	$clean = trim( (string) $name );
	if ( '' === $clean ) {
		return '';
	}
	$words = preg_split( '/\s+/', $clean );
	$initials = '';
	foreach ( array_slice( $words, 0, 2 ) as $word ) {
		$initials .= anello_first_char( $word );
	}
	return strtoupper( $initials );
}

function anello_areas_page_url() {
	if ( function_exists( 'anello_page_url' ) ) {
		return trailingslashit( anello_page_url( 'aree-di-attivita' ) );
	}
	$page = get_page_by_path( 'aree-di-attivita' );
	if ( $page ) {
		return trailingslashit( get_permalink( $page ) );
	}
	return home_url( '/aree-di-attivita/' );
}

function anello_logo( $light = false ) {
	if ( has_custom_logo() && ! $light ) {
		the_custom_logo();
		return;
	}

	$src = anello_asset_url( 'assets/images/brand-anello-logo-una-riga.png' );
	printf(
		'<img src="%1$s" alt="%2$s" class="logo-img%3$s" loading="eager">',
		esc_url( $src ),
		esc_attr( get_bloginfo( 'name' ) ),
		$light ? ' logo--light' : ''
	);
}

/**
 * Copertina "interna al tema" di un articolo, se ne esiste una.
 *
 * Alcuni articoli hanno la copertina come file del tema (non caricato in
 * libreria). In quel caso il file è la fonte di verità: la card e i meta tag
 * social lo leggono direttamente, così non mostrano una vecchia immagine
 * rimasta in libreria dopo un cambio di copertina.
 *
 * @param int $post_id ID del post.
 * @return string Percorso relativo al tema, o stringa vuota.
 */
function anello_post_theme_cover( $post_id ) {
	$post_id = (int) $post_id;

	if ( ! $post_id ) {
		return '';
	}

	$slug = (string) get_post_field( 'post_name', $post_id );

	if ( ! $slug ) {
		return '';
	}

	/* Ogni articolo "in evidenza" ha la propria copertina come file del tema. */
	$map = array(
		'societa-paritetiche-stallo-decisionale-deadlock'   => 'anello_deadlock_cover_rel',
		'adeguati-assetti-art-2086-cc-governo-del-rischio' => 'anello_2086_card_rel',
		'accise-gpl-gasolio-zone-non-metanizzate-riscaldamento-processo' => 'anello_accise_card_rel',
		'socio-pubblico-postergazione-credito-societa-partecipata'      => 'anello_caso_card_rel',
		'contributo-unificato-disservizi-ministeriali-corte-cost-137-2026' => 'anello_137_card_rel',
	);

	if ( ! isset( $map[ $slug ] ) ) {
		return '';
	}

	$resolver = $map[ $slug ];

	if ( ! function_exists( $resolver ) ) {
		return '';
	}

	return (string) call_user_func( $resolver );
}

/**
 * Immagine di copertina per le card delle liste (Notizie, archivio, home).
 *
 * Usa la misura `anello-card` (larghezza 900 px, altezza proporzionale: non
 * ritaglia). Se WordPress non ha ancora generato quella misura — o le
 * impostazioni Media del sito producono file tagliati — ricade sull'originale,
 * così la copertina non viene mai mostrata tagliata.
 *
 * @param int $post_id ID del post (opzionale).
 * @param string $class Classe CSS aggiuntiva.
 * @return void
 */
function anello_card_thumbnail( $post_id = null, $class = '' ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return;
	}

	$alt = get_the_title( $post_id );
	$rel = anello_post_theme_cover( $post_id );

	if ( $rel ) {
		$abs = get_template_directory() . '/' . $rel;

		if ( file_exists( $abs ) ) {
			$size = @getimagesize( $abs ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			$w    = ( $size && ! empty( $size[0] ) ) ? (int) $size[0] : 0;
			$h    = ( $size && ! empty( $size[1] ) ) ? (int) $size[1] : 0;

			printf(
				'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" class="%5$s" loading="lazy" decoding="async">',
				esc_url( anello_asset_url( $rel ) ),
				esc_attr( $alt ),
				$w,
				$h,
				esc_attr( trim( 'anello-card-img ' . $class ) )
			);
			return;
		}
	}

	if ( ! has_post_thumbnail( $post_id ) ) {
		return;
	}

	$att_id = (int) get_post_thumbnail_id( $post_id );
	$card   = wp_get_attachment_image_src( $att_id, 'anello-card' );
	$full   = wp_get_attachment_image_src( $att_id, 'full' );
	$att_alt = (string) get_post_meta( $att_id, '_wp_attachment_image_alt', true );

	if ( $att_alt ) {
		$alt = $att_alt;
	}

	$pick = $card;

	if ( $card && $full ) {
		$card_ratio = $card[2] ? $card[1] / $card[2] : 0;
		$full_ratio = $full[2] ? $full[1] / $full[2] : 0;

		if ( $full_ratio && abs( $card_ratio - $full_ratio ) > 0.01 ) {
			$pick = $full;
		}
	}

	if ( ! $pick ) {
		$pick = $full;
	}

	if ( ! $pick ) {
		return;
	}

	printf(
		'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" class="%5$s" loading="lazy" decoding="async">',
		esc_url( $pick[0] ),
		esc_attr( $alt ),
		(int) $pick[1],
		(int) $pick[2],
		esc_attr( trim( 'anello-card-img ' . $class ) )
	);
}

function anello_category_banner( $post_id = null ) {
	$post_id     = $post_id ? $post_id : get_the_ID();
	$is_pub      = has_term( 'pubblicazioni', 'category', $post_id );
	$is_notizia  = has_term( 'notizie', 'category', $post_id );

	if ( $is_pub ) {
		return get_template_directory_uri() . '/assets/images/brand-anello-pubblicazioni-300x80.gif';
	}
	if ( $is_notizia ) {
		return get_template_directory_uri() . '/assets/images/brand-anello-notizie-300x80.gif';
	}
	return get_template_directory_uri() . '/assets/images/brand-anello-notizie-300x80.gif';
}

function anello_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'anello_excerpt_more' );

function anello_linkedin_url() {
	return get_theme_mod( 'anello_social_linkedin', 'https://www.linkedin.com/company/anello-e-partners/' );
}

function anello_linkedin_icon() {
	return '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.24 8.31h4.52V24H.24V8.31zm7.56 0h4.33v2.14h.06c.6-1.14 2.07-2.34 4.27-2.34 4.57 0 5.41 3.01 5.41 6.92V24h-4.51v-7.19c0-1.71-.03-3.91-2.38-3.91-2.39 0-2.75 1.86-2.75 3.78V24H7.8V8.31z"/></svg>';
}

function anello_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'with-sidebar-less';
	}
	return $classes;
}
add_filter( 'body_class', 'anello_body_classes' );

/* -------------------------------------------------------------------------
 * 7. Menu di default con sezione Press & News + contenuti di esempio
 * ---------------------------------------------------------------------- */

function anello_person_slug( $name ) {
	return sanitize_title( $name );
}

function anello_prof_url( $name ) {
	return home_url( '/professionisti/' . anello_person_slug( $name ) . '/' );
}

function anello_all_people() {
	$out = array();
	foreach ( anello_team() as $group => $members ) {
		foreach ( $members as $member ) {
			$member['group'] = $group;
			$member['slug']  = anello_person_slug( $member['name'] );
			$out[] = $member;
		}
	}
	return $out;
}

function anello_find_person( $slug ) {
	foreach ( anello_all_people() as $person ) {
		if ( $person['slug'] === $slug ) {
			return $person;
		}
	}
	return false;
}

function anello_person_photo( $name ) {
	foreach ( anello_partners() as $i => $partner ) {
		if ( $partner['name'] === $name ) {
			return get_theme_mod( 'anello_partner_' . ( $i + 1 ) . '_photo', '' );
		}
	}
	return '';
}

/**
 * Fotografia di un professionista (per tutti i gruppi).
 * Priorità: 1) foto dei partner caricata in Personalizzazione; 2) fotografia inclusa nel tema.
 */
function anello_prof_photo( $name ) {
	$custom = anello_person_photo( $name );
	if ( $custom ) {
		return $custom;
	}
	$files = array(
		'Pietro Anello'              => 'team-anello-pietro-anello.jpg',
		'Maria Grazia Corvaglia'     => 'team-anello-maria-grazia-corvaglia.jpg',
		'Roberto Salvati'            => 'team-anello-roberto-salvati.jpg',
		'Marcello Macaluso'          => 'team-anello-marcello-macaluso.jpg',
		'Maria Giuseppina Valente'   => 'team-anello-maria-giuseppina-valente.jpg',
		'Rosanna Zuccato'            => 'team-anello-rosanna-zuccato.jpg',
		'Francesca De Santis'        => 'team-anello-francesca-de-santis.jpg',
		'Giulio Agrò'                => 'team-anello-giulio-agro.jpg',
		'Andrea Bovenzi'             => 'team-anello-andrea-bovenzi.jpg',
		'Anna Catanea'               => 'team-anello-anna-catanea.jpg',
		'Marco Marsella'             => 'team-anello-marco-marsella.jpg',
		'Francesca Santini'          => 'team-anello-francesca-santini.jpg',
		'Andrea Maccaroni'           => 'team-anello-andrea-maccaroni.jpg',
		'Margherita Zerbini'         => 'team-anello-margherita-zerbini.jpg',
		'Timoteo Pierucci'           => 'team-anello-timoteo-pierucci.jpg',
		'Michele Marsella'           => 'team-anello-michele-marsella.jpg',
		'Chiara Verrico'             => 'team-anello-chiara-verrico.jpg',
	);
	if ( isset( $files[ $name ] ) ) {
		return get_template_directory_uri() . '/assets/images/professionisti/' . $files[ $name ] . '?v=' . ANELLO_VERSION;
	}
	return '';
}

function anello_bio_en_map() {
	return array(
		'Pietro Anello' => 'Born on 5 December 1956. Lawyer, admitted to the Special Roll of Court of Cassation lawyers and superior jurisdictions, and registered with the Register of Statutory Auditors. Founding partner of Anello & Partners. Expert in the financial statement issues of banks and financial companies. He was head of the legal and tax department of the banks and finance group of Arthur Andersen, where he worked from 1985 to 1994. Adjunct professor of “Banking and banking foundation legislation” at the Libera Università Mediterranea of Bari; lecturer at the IPSOA, INTERAUDIT, ISDA and LUISS specialisation schools. Director of CRESO 1 s.r.l. (SPV) and Board member of KREOS s.r.l. (Law 130/1999); appointed court expert by several Italian courts; liquidator of Fincari and member of the Board of Directors of Fondazione Enasarco. Author and co-author of leading bank accounting works. Collaborates with Il Fisco, Corriere Tributario, Le Società, Gazzetta Valutaria, Dirigenza Bancaria, Italia Oggi and MF.',
		'Maria Grazia Corvaglia' => 'Born on 20 December 1964. Registered with the Register of Chartered Accountants and the Register of Statutory Auditors. Founding partner of Anello & Partners. Worked for the legal and tax consultancy office of Arthur Andersen. Degree in Economics and Commerce (University of Bari); Master in Tax Law (LUISS Rome); lecturer at the LUISS specialisation school. Collaborates with “Dirigenza Bancaria” and “Il Corriere Tributario”. Languages: Italian, English and French.',
		'Roberto Salvati' => 'Born on 4 May 1970. Lawyer, ordinary partner of the firm. Law degree from the “Federico II” University of Naples; Master in Tax Law (LUISS Rome) and specialisation course in Tax Law at the “Tax Consulting Firm”. Collaborates with “Le Società”, “Corriere Tributario” and “Le Società on line” and contributed to the “Operazioni Straordinarie” section of the IPSOA practical handbook. Languages: Italian and English.',
		'Marcello Macaluso' => 'Born on 31 August 1976. Lawyer, admitted to the Special Roll of Court of Cassation lawyers. Ordinary partner. Law degree (University of Palermo) and Master in “Legal business consultant” (Luiss Guido Carli, Rome). Worked at the legal office of Banco di Sicilia in Palermo and at leading law firms in Rome (administrative and commercial law); collaborated with the Italian Chamber of Commerce and Industry in Australia, Sydney. Joined Anello & Partners in 2006; assists entities and companies on public-private partnerships, public finance, public procurement, healthcare, energy and large retail. Languages: Italian and English.',
		'Lucia Adelfio' => 'Born on 8 January 1961. Lawyer. Worked for leading Milanese law firms specialising in banking law, leasing and factoring. Law degree (La Sapienza, Rome); LUISS specialisation course in Insurance Law; ISVAP scholarship. Languages: Italian and English.',
		'Maria Giuseppina Valente' => 'Born on 5 December 1968. Senior associate, Chartered Accountant and Statutory Auditor. Degree in Economics and Commerce (La Sapienza, Rome); specialisation in International Tax Law (Tor Vergata, Rome); Master in Tax Law (LUISS Rome). Collaborates with “Diritto e Pratica Tributaria”. Languages: Italian, English and French.',
		'Rosanna Zuccato' => 'Born on 1 November 1972. Senior associate, lawyer admitted to the Special Roll of the Court of Cassation. Law degree (University of Trieste). Collaborates with “Le Società”; co-author of “La disciplina normativa degli organi delle Fondazioni Bancarie”. Languages: Italian, English and German.',
		'Giulio Agrò' => 'Born on 16 October 1973. Senior associate, lawyer admitted to the Special Roll of the Court of Cassation. Law degree (La Sapienza, Rome). Expert in civil, insolvency and contract litigation. Joined Anello & Partners in 2004. Languages: Italian and English.',
		'Francesca De Santis' => 'Born on 20 November 1984. Lawyer. Law degree (La Sapienza, Rome). Main focus on company, administrative and civil litigation. Languages: Italian and English.',
		'Andrea Bovenzi' => 'Born on 18 August 1991. Bachelor’s degree in Financial Company Economics and Master’s in Business Administration (Federico II, Naples); second-level Master in Tax Law, accounting and tax planning (Luiss Business School). Registered as a trainee accountant and statutory auditor. Focus on tax, commercial law, financial statements and accounting.',
		'Marco Marsella' => 'Born on 19 April 1992. Registered with the Register of Chartered Accountants. Bachelor’s degree in Business Administration, Finance and Corporate Control and Master’s degree in Corporate Auditing and Professional Consulting (LUISS Guido Carli University of Rome). He gained expertise in auditing and management consulting: after an initial training experience focused on risk analysis and Legislative Decree 231/01, he worked as Junior Staff at Deloitte Italia from 2019 to 2021. He has been collaborating with Anello & Partners since 2022, initially as a trainee and, since 2025, as a qualified professional. Within the Firm he works in tax law, commercial law, financial statements and accounting. Languages: Italian, French and English.',
		'Andrea Maccaroni' => 'Born on 25 May 1995. Degree in Business Administration (Università Pegaso). After solid experience working with several professional firms, he joined the Anello & Partners team in 2024. Within the firm he mainly deals with corporate and tax consultancy, as well as all support activities relating to the day-to-day management and extraordinary transactions involving limited companies.',
		'Margherita Zerbini' => 'Born on 18 July 2000. Bachelor’s degree in Business Administration with honours (University of Perugia) and Master’s degree in Business Management and Consulting with honours (Catholic University of the Sacred Heart). Registered as a trainee chartered accountant. Worked for the consulting firm Bernoni Grant Thornton. Within the Firm she works in tax law, commercial law, financial statements and accounting. Languages: Italian and English.',
		'Timoteo Pierucci' => 'Lawyer admitted to the Rome Bar Association. Law degree with honours (110/110 cum laude) from the Pontifical Lateran University, followed by a second-level university Master’s degree in Business Crisis Law (110/110) from “La Sapienza” University of Rome. Significant professional experience in civil, commercial and corporate law, with a focus on business contracts, corporate governance, corporate transactions, shareholders’ agreements, investment agreements, franchising and directors’ liability. Developed specific expertise in civil liability and damages, assisting private clients, professionals and companies, with particular attention to motor liability (RC Auto, serious injuries), medical malpractice, personal injury and professional liability. Also works in insurance law (motor insurance, relations with insurers and adjusters, anti-fraud litigation) and regularly assists companies and professionals in litigation management and ongoing legal advice. Excellent knowledge of English.',
		'Lucio Orlando' => 'Tax lawyer, admitted to the Bar in 2008. Studies: degree in Law at the University of Rome Tor Vergata; IPSOA Tax Master, Milan (2006-2007). He collaborates on a regular basis with the Firm, where he works as Of Counsel. He assists companies, industrial groups, non-profit entities, foundations and individuals in tax litigation, from the pre-contentious and out-of-court phase to proceedings before the Tax Courts. He provides ordinary and extraordinary tax consultancy on accounting and tax requirements, tax planning, intercompany relations, VAT and indirect taxes. He served as tax manager of a leading employers\' organisation. As Court-appointed Liquidator of several local authorities and Liquidator of companies and consortia, he handled the realisation of assets, debt restructuring and the settlement of tax liabilities. He also assists local authorities and unions of municipalities in public procurement and the enhancement of productive areas. He is the author of in-depth analyses and case notes on non-profit taxation, business incentives and direct and indirect taxes, published in Corriere Tributario, Eutekne, Enti non Profit and La gestione straordinaria delle imprese.',
		'Michele Marsella' => 'Chartered Accountant. Expert in strategic consultancy.',
		'Anna Catanea' => 'Born on 27 July 1975. Lawyer. Law degree (La Sapienza, Rome); Master in Tax Law (Tax Consulting Firm, Rome). Expert in Privacy law. Languages: Italian, English and French.',
		'Valentina Veneroso' => 'Born on 11 August 1977. Lawyer. Law degree (University of Trieste); second-level Master in Environmental Law (La Sapienza, Rome). Formerly associate of Anello & Partners since 2005, she consolidated experience in environmental law at leading Italian law firms (2012-2015) and as an external consultant to the Ministry of the Environment, incl. support during the Italian EU Presidency (2014). Assists on environmental permits, EIA/SEA, waste, remediation, environmental damage and environmental due diligence in M&A. Author, speaker and lecturer. Languages: Italian and English.',
				'Francesca Santini' => 'Born on 23 December 1975. Graduate of the Matteucci technical-commercial institute in Rome (1995); accountant programmer, working at Anello & Partners since 1996.',
		'Chiara Verrico' => 'Born on 4 November 2003. Graduate of the Bertrand Russell Classical High School in Rome (2022); enrolled in the Business Management degree course at Mercatorum University. Within the Firm she handles the secretariat and accounting.',
	);
}

function anello_bio_en( $name ) {
	if ( 'en' !== anello_lang() ) {
		return '';
	}
	$prof_posts = get_posts( array( 'post_type' => 'professionista', 'post_status' => 'publish', 'name' => sanitize_title( $name ), 'numberposts' => 1 ) );
	if ( ! empty( $prof_posts ) ) {
		$bio_en_prof = get_post_meta( $prof_posts[0]->ID, '_prof_bio_en', true );
		if ( $bio_en_prof ) { return $bio_en_prof; }
	}
	$map = anello_bio_en_map();
	return isset( $map[ $name ] ) ? $map[ $name ] : '';
}

/**
 * Estrae l'inizio di una biografia completa (usata nelle minicard):
 * troncamento deterministico a ~max caratteri (taglio all'ultimo spazio +
 * puntini) cosi' ogni anteprima riempie le 3 righe dello slot della card.
 */
function anello_bio_preview( $text ) {
	$text = wp_strip_all_tags( trim( (string) $text ) );
	if ( '' === $text ) {
		return '';
	}

	$max = 200;
	$len  = function_exists( 'mb_strlen' ) ? mb_strlen( $text ) : strlen( $text );
	if ( $len <= $max ) {
		return $text;
	}

	$cut = ( function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $max ) : substr( $text, 0, $max ) );
	$sp  = ( function_exists( 'mb_strrpos' ) ? mb_strrpos( $cut, ' ' ) : strrpos( $cut, ' ' ) );
	if ( false !== $sp && $sp > ( $max * 0.6 ) ) {
		$cut = ( function_exists( 'mb_substr' ) ? mb_substr( $cut, 0, $sp ) : substr( $cut, 0, $sp ) );
	}
	return $cut . ' …';
}

/**
 * Anteprima per le minicard dei partner: inizio della biografia completa
 * (stesso testo che appare nella pagina "Leggi di più").
 */
function anello_partner_preview( $name ) {
	$text = '';
	if ( 'en' === anello_lang() ) {
		$en = anello_bio_en( $name );
		if ( $en ) {
			$text = $en;
		}
	}
	if ( '' === $text ) {
		foreach ( anello_partners() as $partner ) {
			if ( $partner['name'] === $name ) {
				$text = $partner['text'];
				break;
			}
		}
	}
	return anello_bio_preview( $text );
}

function anello_rewrite_rule() {
	add_rewrite_rule( '^professionisti/([^/]+)/?$', 'index.php?anello_prof=$matches[1]', 'top' );
	/* Compatibilità con i vecchi URL dei profili: /i-professionisti/<slug>/ */
	add_rewrite_rule( '^i-professionisti/([^/]+)/?$', 'index.php?anello_prof=$matches[1]', 'top' );
}
add_action( 'init', 'anello_rewrite_rule' );

function anello_query_vars( $vars ) {
	$vars[] = 'anello_prof';
	return $vars;
}
add_filter( 'query_vars', 'anello_query_vars' );

function anello_template_include( $template ) {
	if ( get_query_var( 'anello_prof' ) ) {
		$found = locate_template( 'professionista.php', false );
		if ( $found ) {
			global $wp_query;
			$wp_query->is_404     = false;
			$wp_query->is_single  = true;
			status_header( 200 );
			return $found;
		}
	}
	return $template;
}
add_filter( 'template_include', 'anello_template_include' );

function anello_maybe_flush_rules() {
	$version = get_option( 'anello_rewrite_rules_version', '' );
	if ( $version !== ANELLO_VERSION ) {
		/* Su installazioni fresche (permalink di default /?p=123) attiva /studio/ ecc. */
		if ( get_option( 'permalink_structure', '' ) === '' ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}
		flush_rewrite_rules();
		update_option( 'anello_rewrite_rules_version', ANELLO_VERSION );
	}
}
add_action( 'init', 'anello_maybe_flush_rules', 99 );

/**
 * Mappa delle pagine garantite del tema.
 *
 * Gli slug canonici sono quelli brevi usati nel menu e richiesti dagli utenti
 * (/studio/, /professionisti/, /notizie/, /contatti/). Gli slug più lunghi
 * delle versioni precedenti restano come alias: le pagine esistenti vengono
 * rinominate e i vecchi URL reindirizzati con 301.
 *
 * @return array
 */
function anello_pages_map() {
	return array(
		'studio'           => array(
			'title'    => 'Lo Studio',
			'template' => 'page-chi-siamo.php',
			'content'  => '<p>Un team di avvocati e commercialisti al servizio delle imprese, banche e istituzioni.</p>',
			'legacy'   => array( 'chi-siamo' ),
		),
		'aree-di-attivita' => array(
			'title'    => 'Aree di Attività',
			'template' => 'page-aree-di-attivita.php',
			'content'  => '<p>Assistenza specialistica nelle principali aree del diritto d’impresa, della fiscalità e della finanza.</p>',
			'legacy'   => array(),
		),
		'professionisti'   => array(
			'title'    => 'Professionisti',
			'template' => 'page-i-professionisti.php',
			'content'  => '<p>Avvocati e dottori commercialisti con una solida esperienza nei rispettivi settori di competenza.</p>',
			'legacy'   => array( 'i-professionisti' ),
		),
		'notizie'          => array(
			'title'    => 'News e Studi di caso',
			'template' => 'page-notizie-pubblicazioni.php',
			'content'  => '<p>Le novità normative, fiscali e societarie commentate dallo Studio e gli studi di caso sulle pronunce che abbiamo seguito.</p>',
			'legacy'   => array( 'notizie-pubblicazioni', 'press-news' ),
		),
		'lavora-con-noi'   => array(
			'title'    => 'Lavora con noi',
			'template' => 'page-lavora-con-noi.php',
			'content'  => '<p>Lo Studio ricerca periodicamente, per finalità di stage o di inserimento continuativo, laureati in Giurisprudenza o Economia e Commercio.</p>',
			'legacy'   => array(),
		),
		'contatti'         => array(
			'title'    => 'Sedi e contatti',
			'template' => 'page-contatti.php',
			'content'  => '<p>Parliamo del tuo caso: contattaci per un colloquio o per richiedere informazioni.</p>',
			'legacy'   => array( 'sedi-e-contatti' ),
		),
	);
}

/**
 * Restituisce la pagina pubblicata per uno slug canonico, cercando anche
 * negli alias storici.
 *
 * @param string $slug Slug canonico.
 * @return WP_Post|null
 */
function anello_get_page( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'page' === $page->post_type ) {
		return $page;
	}
	$map = anello_pages_map();
	if ( isset( $map[ $slug ]['legacy'] ) ) {
		foreach ( $map[ $slug ]['legacy'] as $old ) {
			$old_page = get_page_by_path( $old );
			if ( $old_page && 'page' === $old_page->post_type ) {
				return $old_page;
			}
		}
	}
	return null;
}

/**
 * URL di una pagina del tema: usa il permalink della pagina se esiste,
 * altrimenti l'URL canonico /slug/. Non restituisce mai anchor #.
 *
 * @param string $slug Slug canonico.
 * @return string
 */
function anello_page_url( $slug ) {
	$page = anello_get_page( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Pulisce i testi del footer da eventuali segnaposto residui ("cani e gatti").
 *
 * @param string $text Testo originale.
 * @return string
 */
function anello_footer_text( $text ) {
	$text  = (string) $text;
	$clean = preg_replace( '/\b(?:cani\s+e\s+gatti|cani\s*&\s*gatti)\b/iu', '', $text );
	if ( null === $clean ) {
		/* Fallback senza modificatore /u per stringhe non in UTF-8 valido. */
		$clean = preg_replace( '/\b(?:cani\s+e\s+gatti|cani\s*&\s*gatti)\b/i', '', $text );
	}
	$clean = preg_replace( '/\s{2,}/', ' ', (string) $clean );
	return trim( (string) $clean );
}

function anello_menu_fallback() {
	$items = array(
		__( 'Lo Studio', 'anello' )        => 'studio',
		__( 'Aree di Attività', 'anello' ) => 'aree-di-attivita',
		__( 'Professionisti', 'anello' )   => 'professionisti',
		__( 'Notizie', 'anello' )          => 'notizie',
		__( 'Career', 'anello' )           => 'lavora-con-noi',
		__( 'Contatti', 'anello' )         => 'contatti',
	);
	echo '<ul class="menu">';
	foreach ( $items as $label => $slug ) {
		$page = anello_get_page( $slug );
		if ( $page ) {
			$url     = get_permalink( $page );
			$current = is_page( $page->ID );
		} else {
			$url     = home_url( '/' . $slug . '/' );
			$current = false;
		}
		if ( 'professionisti' === $slug && get_query_var( 'anello_prof' ) ) {
			$current = true;
		}
		printf(
			'<li class="%s"><a href="%s">%s</a></li>',
			$current ? 'current-menu-item' : '',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Crea (o aggiorna) una pagina garantita del tema.
 *
 * Se la pagina esiste già (es. installazioni preesistenti) ne aggiorna lo slug
 * se diverge da quello atteso e riassegna sempre il template di pagina. Se lo
 * slug canonico non esiste ma è presente una pagina con uno degli alias
 * storici, la pagina viene rinominata invece di crearne una copia.
 *
 * @param string $slug     Slug atteso della pagina.
 * @param string $title    Titolo della pagina.
 * @param string $template Nome file del template (es. 'page-studio.php').
 * @param string $content  Contenuto usato solo in fase di creazione.
 * @param array  $legacy   Slug storici da rinominare verso quello canonico.
 * @return int|null ID della pagina, null in caso di errore.
 */
function anello_ensure_page( $slug, $title, $template, $content, $legacy = array() ) {
	$page = get_page_by_path( $slug );

	if ( ! $page && ! empty( $legacy ) ) {
		foreach ( (array) $legacy as $old ) {
			$old_page = get_page_by_path( $old );
			if ( $old_page && 'page' === $old_page->post_type ) {
				$page = $old_page;
				break;
			}
		}
	}

	$page_id = null;

	if ( $page && 'page' === $page->post_type && 'publish' !== $page->post_status && 'draft' !== $page->post_status ) {
		wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
	}

	if ( ! $page ) {
		$page_id = wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => $content,
		) );
		if ( ! $page_id || is_wp_error( $page_id ) ) {
			return null;
		}
	} else {
		$page_id = $page->ID;
		if ( $page->post_name !== $slug ) {
			wp_update_post(
				array(
					'ID'         => $page_id,
					'post_name'  => $slug,
					'post_title' => $title,
				)
			);
		}
	}

	update_post_meta( $page_id, '_wp_page_template', $template );
	return $page_id;
}

function anello_ensure_content() {
	foreach ( anello_pages_map() as $slug => $spec ) {
		anello_ensure_page(
			$slug,
			$spec['title'],
			$spec['template'],
			$spec['content'],
			isset( $spec['legacy'] ) ? $spec['legacy'] : array()
		);
	}
}

add_action( 'after_switch_theme', 'anello_ensure_content' );
add_action( 'admin_init', 'anello_ensure_content' );

/**
 * Garantisce le pagine del tema anche sul front-end: al primo caricamento
 * dopo un aggiornamento del tema crea le pagine mancanti (es. installazioni
 * aggiornate via ZIP senza accesso all'area di amministrazione).
 *
 * @return void
 */
function anello_ensure_content_once() {
	if ( get_option( 'anello_content_version', '' ) === ANELLO_VERSION ) {
		return;
	}
	anello_ensure_content();
	update_option( 'anello_content_version', ANELLO_VERSION );
}
add_action( 'init', 'anello_ensure_content_once', 20 );

/**
 * Migra le pagine create con i vecchi slug alla nomenclatura attuale.
 * chi-siamo -> studio, i-professionisti -> professionisti,
 * notizie-pubblicazioni/press-news -> notizie, sedi-e-contatti -> contatti.
 */
function anello_migrate_old_slugs() {
	$map = array(
		'chi-siamo'             => array( 'studio', 'Lo Studio', 'page-chi-siamo.php' ),
		'i-professionisti'      => array( 'professionisti', 'Professionisti', 'page-i-professionisti.php' ),
		'press-news'            => array( 'notizie', 'News e Studi di caso', 'page-notizie-pubblicazioni.php' ),
		'notizie-pubblicazioni' => array( 'notizie', 'News e Studi di caso', 'page-notizie-pubblicazioni.php' ),
		'sedi-e-contatti'       => array( 'contatti', 'Sedi e contatti', 'page-contatti.php' ),
	);
	foreach ( $map as $old => $spec ) {
		list( $new, $title, $template ) = $spec;
		$page = get_page_by_path( $new );
		if ( $page && 'page' === $page->post_type ) {
			continue;
		}
		$old_page = get_page_by_path( $old );
		if ( $old_page && 'page' === $old_page->post_type ) {
			wp_update_post( array(
				'ID'         => $old_page->ID,
				'post_name'  => $new,
				'post_title' => $title,
			) );
			update_post_meta( $old_page->ID, '_wp_page_template', $template );
		}
	}
}

function anello_migrate_once() {
	if ( ! get_option( 'anello_slugs_migrated', '' ) ) {
		anello_migrate_old_slugs();
		anello_ensure_content();
		update_option( 'anello_slugs_migrated', ANELLO_VERSION );
	}
}
add_action( 'admin_init', 'anello_migrate_once' );

/**
 * Reindirizza con 301 i vecchi URL delle pagine agli slug canonici.
 *
 * @return void
 */
function anello_redirect_legacy_slugs() {
	if ( is_admin() || wp_doing_ajax() || is_feed() ) {
		return;
	}
	$request   = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$path      = trim( (string) wp_parse_url( $request, PHP_URL_PATH ), '/' );
	$home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home_path && 0 === strpos( $path, $home_path . '/' ) ) {
		$path = ltrim( substr( $path, strlen( $home_path ) ), '/' );
	}
	$legacy = array(
		'chi-siamo'             => 'studio',
		'press-news'            => 'notizie',
		'notizie-pubblicazioni' => 'notizie',
		'sedi-e-contatti'       => 'contatti',
		'i-professionisti'      => 'professionisti',
	);
	if ( ! isset( $legacy[ $path ] ) ) {
		return;
	}
	$page = get_page_by_path( $legacy[ $path ] );
	if ( ! $page || 'page' !== $page->post_type || 'publish' !== $page->post_status ) {
		return;
	}
	$current     = (string) wp_parse_url( $request, PHP_URL_PATH );
	$target      = get_permalink( $page );
	$target_path = (string) wp_parse_url( $target, PHP_URL_PATH );
	if ( $target_path && rtrim( $target_path, '/' ) === rtrim( $current, '/' ) ) {
		return;
	}
	$query = isset( $_SERVER['QUERY_STRING'] ) ? $_SERVER['QUERY_STRING'] : '';
	if ( $query ) {
		$target .= ( false === strpos( $target, '?' ) ? '?' : '&' ) . $query;
	}
	wp_safe_redirect( $target, 301 );
	exit;
}
add_action( 'template_redirect', 'anello_redirect_legacy_slugs', 1 );

function anello_remove_demo_posts() {
	$slugs = array( 'hello-world', 'esempio-di-notizia-press-news' );
	$titles = array( 'Press & News: il nuovo spazio di aggiornamento dello studio' );
	foreach ( $slugs as $slug ) {
		$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'name' => $slug, 'numberposts' => -1 ) );
		foreach ( $posts as $p ) {
			wp_delete_post( $p->ID, true );
		}
	}
	foreach ( $titles as $title ) {
		$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 's' => $title, 'numberposts' => -1 ) );
		foreach ( $posts as $p ) {
			if ( false !== strpos( $p->post_title, 'Press & News' ) ) {
				wp_delete_post( $p->ID, true );
			}
		}
	}
}
function anello_remove_demo_posts_once() {
	if ( ! get_option( 'anello_demo_posts_cleaned' ) ) {
		anello_remove_demo_posts();
		update_option( 'anello_demo_posts_cleaned', 1 );
	}
}
add_action( 'after_switch_theme', 'anello_remove_demo_posts' );
add_action( 'admin_init', 'anello_remove_demo_posts_once' );
add_action( 'init', 'anello_remove_demo_posts_once' );


function anello_ensure_news_categories() {
	$terms = array(
		'notizie'       => 'Notizie',
		'pubblicazioni' => 'Pubblicazioni',
		'studi-di-caso' => 'Studi di caso',
	);
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'category' ) ) {
			wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
		}
	}
}
add_action( 'after_switch_theme', 'anello_ensure_news_categories' );

/* -------------------------------------------------------------------------
 * 8. Cambio lingua IT / EN
 * ---------------------------------------------------------------------- */

function anello_lang_boot() {
	if ( isset( $_GET['lang'] ) ) {
		$lang = ( 'en' === $_GET['lang'] ) ? 'en' : 'it';
		if ( ! headers_sent() ) {
			setcookie( 'anello_lang', $lang, time() + 30 * DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/' );
		}
		$GLOBALS['anello_lang_pre'] = $lang;
	}
}
add_action( 'init', 'anello_lang_boot' );

function anello_lang() {
	if ( isset( $GLOBALS['anello_lang_pre'] ) && $GLOBALS['anello_lang_pre'] ) {
		return $GLOBALS['anello_lang_pre'];
	}
	if ( isset( $_GET['lang'] ) ) {
		return ( 'en' === $_GET['lang'] ) ? 'en' : 'it';
	}
	if ( isset( $_COOKIE['anello_lang'] ) && 'en' === $_COOKIE['anello_lang'] ) {
		return 'en';
	}
	return 'it';
}

function anello_lang_url( $target ) {
	return add_query_arg( 'lang', $target, remove_query_arg( 'lang' ) );
}

/**
 * Mantiene la lingua attiva durante la navigazione: se la lingua è EN,
 * i link di navigazione (menu) includono "?lang=en" così non si torna a IT.
 */
function anello_nav_link_lang( $atts, $item, $args ) {
	$lang = anello_lang();
	if ( 'en' === $lang && ! empty( $atts['href'] ) ) {
		$url = $atts['href'];
		// Aggiunge lang solo a link interni (non a mailto/tel/#/esterni).
		if ( false === strpos( $url, 'mailto:' )
			&& false === strpos( $url, 'tel:' )
			&& '#' !== substr( $url, 0, 1 )
			&& false === strpos( $url, 'http' ) ) {
			$atts['href'] = add_query_arg( 'lang', 'en', $url );
		} elseif ( false !== strpos( $url, home_url( '/' ) ) ) {
			$atts['href'] = add_query_arg( 'lang', 'en', $url );
		}
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'anello_nav_link_lang', 10, 3 );

function anello_flag( $code ) {
	$flags = array(
		'it' => '<svg viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="10" height="20" fill="#009246"/><rect x="10" width="10" height="20" fill="#F5F5F5"/><rect x="20" width="10" height="20" fill="#CE2B37"/></svg>',
		'en' => '<svg viewBox="0 0 30 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="30" height="20" fill="#012169"/><path d="M0 0 L30 20 M30 0 L0 20" stroke="#FFFFFF" stroke-width="6"/><path d="M0 0 L30 20 M30 0 L0 20" stroke="#C8102E" stroke-width="2"/><path d="M15 0 V20 M0 10 H30" stroke="#FFFFFF" stroke-width="6"/><path d="M15 0 V20 M0 10 H30" stroke="#C8102E" stroke-width="2"/></svg>',
	);
	return isset( $flags[ $code ] ) ? $flags[ $code ] : '';
}

function anello_en_dict() {
	return array(
		'Home'                        => 'Home',
		'Lo Studio'                   => 'The Firm',
		'Aree di Attività'            => 'Practice Areas',
		'Professionisti'              => 'Professionals',
		'Press &amp; News'             => 'Press &amp; News',
		'Career'                      => 'Career',
		'Contatti'                    => 'Contact',
		'Competenze'                  => 'Expertise',
		'Dove siamo'                  => 'Where we are',
		'Le nostre sedi'              => 'Our offices',
		'Il team'                     => 'The team',
		'Aggiornamenti'               => 'Updates',
		'Riconoscimenti'              => 'Recognition',
		'Parliamo del tuo caso'       => 'Let’s talk about your case',
		'Lo studio'                   => 'The firm',
		'Esplora le aree'             => 'Explore the areas',
		'Servizi'                     => 'Services',
		'Approfondimenti'             => 'Insights',
		'Le aree di competenza in dettaglio' => 'Practice areas in detail',
		'Richiedi un colloquio'       => 'Request a meeting',
		'Scopri lo studio'            => 'Discover the firm',
		'Tutti i professionisti'      => 'All professionals',
		'Tutte le novità'             => 'All news',
		'Leggi'                       => 'Read More',
		'Leggi di più'                => 'Read More',
		'Leggi tutto'                 => 'Read more',
		'Dettagli'                    => 'Details',
		'Scorri'                      => 'Scroll',
		'Vedi tutti'                  => 'View all',
		'Elenco completo'             => 'Full list',
		'Indicazioni stradali'        => 'Directions',
		'Posizione —'                 => 'Location —',
		'Posizione della sede'        => 'Office location',
		'Navigazione'                 => 'Navigation',
		'Sedi'                        => 'Offices',
		'Tutti i diritti riservati.'  => 'All rights reserved.',
		'Sviluppato da Tommaso Pierucci' => 'Developed by Tommaso Pierucci',
		'Powered by'                  => 'Powered by',
		'Mappa dello studio'          => 'Firm map',
		'Nome'                        => 'Name',
		'Email'                       => 'Email',
		'Messaggio'                   => 'Message',
		'Telefono'                    => 'Phone',
		'Data di nascita'             => 'Date of birth',
		'Città'                       => 'City',
		'Universita'                  => 'University',
		'Invia messaggio'             => 'Send message',
		'Invia candidatura'           => 'Send application',
		'Cerca'                       => 'Search',
		'Cerca nel sito'              => 'Search the site',
		'Parole chiave…'              => 'Keywords…',
		'Torna alla home'             => 'Back to home',
		'Errore 404'                  => 'Error 404',
		'Risultati per:'              => 'Results for:',
		'Lo Stud'                     => 'The Firm',
		'Il sito utilizza esclusivamente cookie tecnici.' => 'This site uses only technical cookies.',
		'Opportunità'                 => 'Opportunities',
		'Cosa cerchiamo'              => 'What we look for',
		'Vuoi entrare nel team?'      => 'Want to join the team?',
		'Vuoi parlare direttamente con lo studio?' => 'Want to talk directly with the firm?',
		'La nostra missione'          => 'Our mission',
		'Cookie'                     => 'Cookies',
		'Accetta'                    => 'Accept',
		'Cookie Policy'              => 'Cookie Policy',
		'Utilizziamo solo cookie tecnici per garantire il corretto funzionamento del sito. Continuando a navigare accetti il loro utilizzo.' => 'We only use technical cookies to ensure the proper functioning of this website. By continuing to browse, you accept their use.',
		'Aree di attività' => 'Practice areas',
		'Sector focus' => 'Sector focus',
		'All' => 'All',
		'Tutti' => 'All',
		'Categoria' => 'Category',
		'Filtra i professionisti per categoria' => 'Filter professionals by category',
		'Nessun articolo in "%s".' => 'No articles in "%s".',
		'Avvocato' => 'Lawyer',
		'Avvocato tributarista' => 'Tax Lawyer',
				'Dottore Commercialista' => 'Chartered Accountant',
		'Professionista' => 'Trainee',
		'Avvocato · Diritto dell’ambiente' => 'Lawyer · Environmental Law',
		'Professionisti con esperienza in Italia e all’estero.' => 'Professionals with experience in Italy and abroad.',
		'Una comprovata preparazione accademica e professionale al servizio delle imprese.' => 'A proven academic and professional background at the service of businesses.',
		'Avvocati e dottori commercialisti al servizio delle imprese. Scopri l’organico completo dello studio.' => 'Lawyers and chartered accountants at the service of businesses. Discover the firm’s complete team.',
		'Un team di avvocati e commercialisti al servizio delle imprese, banche e istituzioni.' => 'A team of lawyers and chartered accountants at the service of companies, banks and institutions.',
		'Le ultime novità normative, fiscali e societarie commentate dal nostro studio.' => 'The latest tax, regulatory and corporate updates, commented by our firm.',
		'Le ultime lettere di informazione dello studio.' => 'The firm’s latest information letters.',
		'Stage e inserimenti professionali: unisciti al nostro team.' => 'Internships and professional roles: join our team.',
		'Parliamo del tuo caso: contattaci per un colloquio o per richiedere informazioni.' => 'Let’s talk about your case: contact us for a meeting or further information.',
		'Siamo a tua disposizione' => 'We are at your disposal',
		'Informazioni' => 'Information',
		'Dove trovarci' => 'Where to find us',
		'I professionisti' => 'The professionals',
		'I Professionisti' => 'The Professionals',
		'Avvocati e Commercialisti' => 'Lawyers and Accountants',
		'Associates' => 'Associates',
		'Of Counsel' => 'Of Counsel',
		'Paralegal' => 'Paralegal',
		'Partners' => 'Partners',
		'Partner' => 'Partner',
		'Notizie &amp; Pubblicazioni' => 'News',
		'Nessuna notizia pubblicata.' => 'No news published.',
		'Nessun articolo pubblicato. Importa demo-notizie.xml per caricare gli articoli demo.' => 'No articles published. Import demo-notizie.xml to load the demo articles.',
		'Nessun articolo pubblicato in questa sezione.' => 'No articles published in this section.',
		'Nessun contenuto trovato.' => 'No content found.',
		'Nessun risultato trovato. Prova con altre parole chiave.' => 'No results found. Try different keywords.',
		'La pagina che cerchi non esiste o è stata spostata. Torna alla home o usa la ricerca.' => 'The page you are looking for does not exist or has been moved. Go back home or use search.',
		'Pagina non trovata' => 'Page not found',
		'Professionista non trovato' => 'Professional not found',
		'Il profilo cercato non esiste o è stato spostato.' => 'The requested profile does not exist or has been moved.',
		'Torna ai professionisti' => 'Back to the professionals',
		'Contattaci' => 'Contact us',
		'Posizione — %s' => 'Location — %s',
		'Risultati per: %s' => 'Results for: %s',
		'Tel.' => 'Tel.',
		'Fax' => 'Fax',
		'Nome e cognome' => 'Full name',
		'Abilitazione' => 'Qualification',
		'Abilitazione professionale' => 'Professional qualification',
		'Lingue' => 'Languages',
		'Lingue straniere conosciute' => 'Foreign languages known',
		'Università' => 'University',
		'Università e titolo di studio' => 'University and degree',
		'Messaggio (corsi, stage, master, esperienze, votazione di laurea)' => 'Message (courses, internships, master’s, experience, degree grade)',
		'Invia la tua candidatura' => 'Send your application',
		'Avvocato / Dottore commercialista / pratica' => 'Lawyer / Chartered Accountant / trainee',
		'es. Giurisprudenza – Università degli Studi di Roma “La Sapienza”' => 'e.g. Law – University of Rome “La Sapienza”',
		'es. inglese, francese, tedesco' => 'e.g. English, French, German',
		'Acconsento al trattamento dei dati personali ai sensi del Regolamento UE 2016/679 (GDPR) per finalità di valutazione della candidatura.' => 'I consent to the processing of personal data under EU Regulation 2016/679 (GDPR) for the purpose of evaluating my application.',
		'Affrontiamo insieme le questioni legali e fiscali più complesse.' => 'We tackle the most complex legal and tax matters together.',
		'Scrivici per candidature, collaborazioni e opportunità professionali.' => 'Write to us for applications, collaborations and professional opportunities.',
		'Visita la pagina Sedi e Contatti per trovare la sede più vicina.' => 'Visit the Offices and Contacts page to find the closest office.',
		'Qualità riconosciuta dalla community legale internazionale.' => 'Quality recognised by the international legal community.',
		'Ogni area è seguita da un team dedicato di avvocati e commercialisti, in collaborazione con specialisti del settore.' => 'Each practice area is handled by a dedicated team of lawyers and chartered accountants, together with sector specialists.',
		'Diritto, fiscalità e finanza' => 'Law, tax and finance',
		'Assistenza nazionale e internazionale' => 'National and international assistance',
		'Lo Studio ricerca periodicamente, per finalità di stage o di inserimento continuativo, laureati in Giurisprudenza o Economia e Commercio di età non superiore ai 28 anni, che abbiano svolto almeno un anno di attività presso uno studio legale modernamente strutturato oppure abbiano conseguito un master o un corso di specializzazione nelle seguenti materie:' => 'The firm periodically seeks, for internships or long-term placements, graduates in Law or Economics and Commerce aged no more than 28, who have completed at least one year of work in a modernly structured law firm or have obtained a master’s degree or specialisation course in the following areas:',
		'diritto tributario;' => 'tax law;',
		'diritto commerciale;' => 'company law;',
		'diritto bancario e finanziario;' => 'banking and finance law;',
		'diritto amministrativo e pubblico dell’economia.' => 'administrative and public economic law.',
		'È richiesta una ottima conoscenza della lingua inglese, una spiccata capacità di lavorare in team e una elevata elasticità nell’affrontare differenti tematiche in settori specialistici.' => 'Excellent knowledge of English, strong teamwork skills and great flexibility in handling different specialist matters are required.',
		'Cookie banner' => 'Cookie banner',
		'Chiudi' => 'Close',
		'Approfondisci' => 'Find out more',
		'Approfondimento area di attività' => 'Practice area details',
		'Attività e servizi' => 'Activities and services',
		'Approfondimenti' => 'Insights',
		'Esplora le aree' => 'Explore the practice areas',
		'Apri menu' => 'Open menu',
		'Navigazione principale' => 'Primary navigation',
		'Menu principale' => 'Primary menu',
		'Menu footer' => 'Footer menu',
		'Privacy Policy' => 'Privacy Policy',
		'Torna su' => 'Back to top',
		'Dettagli sede' => 'Office details',
		'Grazie! La candidatura è stata inviata. Ti ricontatteremo al più presto.' => 'Thank you! Your application has been sent. We will get back to you soon.',
		'Grazie! Il messaggio è stato inviato. Ti ricontatteremo al più presto.' => 'Thank you! Your message has been sent. We will get back to you soon.',
		'Si è verificato un errore durante l’invio. Controlla i campi e riprova.' => 'An error occurred while sending. Check the fields and try again.',
		'Studio Anello &amp; Partners' => 'Anello &amp; Partners',
		'Ogni area è seguita da un team dedicato: scrivici per richiedere un colloquio o informazioni sui nostri servizi.' => 'Each practice area is handled by a dedicated team: write to us to request a meeting or information about our services.',
		'Solo tecnici' => 'Technical only',
		'Solo necessari' => 'Necessary only',
		'Accetta tutti' => 'Accept all',
		'Informativa sui cookie' => 'Cookie information',
		'Cookie tecnici (necessari)' => 'Technical cookies (necessary)',
		'Cookie di profilazione e terze parti' => 'Profiling and third-party cookies',
		'Diritti dell’utente' => 'User’s rights',
		'Questo sito utilizza esclusivamente cookie tecnici e assimilabili, necessari per il corretto funzionamento del sito. Non utilizziamo cookie di profilazione. Potrai consultare in ogni momento l’informativa estesa tramite il pulsante Cookie Policy.' => 'This site uses only technical and similar cookies, necessary for the proper functioning of the site. We do not use profiling cookies. You can consult the extended policy at any time via the Cookie Policy button.',
		'L’informativa di seguito riportata descrive le tipologie di cookie utilizzati dal sito, le finalità e i diritti dell’utente, in conformità al Regolamento (UE) 2016/679 (GDPR) e alla normativa nazionale in materia di protezione dei dati personali.' => 'The following information describes the types of cookies used by the site, their purposes and the user’s rights, pursuant to Regulation (EU) 2016/679 (GDPR) and national legislation on personal data protection.',
		'Sono indispensabili per il funzionamento del sito e non richiedono il consenso. Rientrano in questa categoria i cookie di sessione e le preferenze di funzionamento, incluse quelle di lingua.' => 'They are essential for the functioning of the site and do not require consent. This category includes session cookies and operating preferences, including language.',
		'Il sito NON utilizza cookie di profilazione né cookie di terze parti a fini di marketing o analytics.' => 'The site does NOT use profiling cookies nor third-party cookies for marketing or analytics purposes.',
		'Puoi modificare le impostazioni dei cookie dal browser in qualsiasi momento. Per la Privacy Policy completa contattaci all’indirizzo email indicato nella sezione Contatti.' => 'You can change your cookie settings from your browser at any time. For the full Privacy Policy, contact us at the email address shown in the Contact section.',
		'Cookie condiviso' => 'Cookie name',
		'Durata' => 'Duration',
		'Descrizione' => 'Description',
		'Preferenza lingua' => 'Language preference',
		'Consenso cookie' => 'Cookie consent',
		'Ricorda la lingua scelta dall’utente.' => 'Remembers the language chosen by the user.',
		'Registra la scelta effettuata dall’utente sul banner cookie.' => 'Records the choice made by the user on the cookie banner.',
		'30 giorni' => '30 days',
		'365 giorni' => '365 days',
		'News in evidenza' => 'Featured news',
		'Assistenza specialistica nelle principali aree del diritto d’impresa, della fiscalità e della finanza.' => 'Specialist assistance in the main areas of corporate law, tax and finance.',
		'Sedi e contatti' => 'Offices & Contacts',
		'Associati' => 'Professionals',
		'Team' => 'Professionals',
		'Associate' => 'Associate',
		'Indice delle aree' => 'Areas index',
		'Nessun articolo pubblicato.' => 'No articles published.',
		'Nessun articolo pubblicato' => 'No articles published',
		'Notizie' => 'News',
		'Notizie & Pubblicazioni' => 'News & Publications',
		'Notizie &amp; Pubblicazioni' => 'News &amp; Publications',
		'News e Studi di caso' => 'News and Case Studies',
		'Studi di caso' => 'Case studies',
		'Studi di Caso' => 'Case Studies',
		'Studio di caso' => 'Case study',
		'Archivio' => 'Archive',
		'Tutti i contenuti' => 'All content',
		'Scegli se leggere tutte le pubblicazioni oppure solo gli studi di caso.' => 'Choose whether to read all publications or only the case studies.',
		'Filtra i contenuti' => 'Filter content',
		'Nessuno studio di caso pubblicato finora.' => 'No case studies published yet.',
		'Nessuno studio di caso in questa pagina.' => 'No case studies on this page.',
		'Nessun contenuto pubblicato.' => 'No content published.',
		'Paginazione' => 'Pagination',
		'Le novità normative, fiscali e societarie commentate dallo Studio e gli studi di caso sulle pronunce che abbiamo seguito.' => 'Statutory, tax and corporate developments commented by the Firm, together with case studies on the decisions we have followed.',
		'A cura di' => 'By',
		'Indice' => 'Contents',
		'Allegato' => 'Attachment',
		'Scarica il PDF' => 'Download the PDF',
		'Leggi tutto' => 'Read more',
		'Dare soluzioni concrete, anche nelle questioni più complesse.' => 'Providing concrete solutions, even for the most complex matters.',
		'Lo studio legale e tributario Anello &amp; Partners è un’associazione professionale di avvocati e dottori commercialisti.' => 'Anello &amp; Partners is a legal and tax firm formed as a professional association of lawyers and chartered accountants.',
		'L’esperienza maturata da ciascuno dei suoi membri, nell’ambito dei rispettivi settori di competenza, consente allo Studio di prestare la propria assistenza nelle principali aree del diritto d’impresa.' => 'The experience gained by each of its members in their respective fields of expertise enables the Firm to provide assistance in the main areas of corporate law.',
		'Nata il 23 dicembre 1975; diplomata all\'Istituto tecnico commerciale Matteucci di Roma nel 1995; ragioniera programmatrice, lavora presso lo Studio Anello & Partners dal 1996.' => 'Born on 23 December 1975; graduated from the Matteucci technical-commercial institute in Rome in 1995; accountant-programmer, working at Anello & Partners since 1996.',
	);
}

function anello_gettext( $translated, $text, $domain ) {
	if ( 'en' === anello_lang() && 'anello' === $domain && isset( anello_en_dict()[ $text ] ) ) {
		return anello_en_dict()[ $text ];
	}
	return $translated;
}
add_filter( 'gettext', 'anello_gettext', 10, 3 );

function anello_en_theme_mod( $key ) {
	if ( 'en' !== anello_lang() ) {
		return null;
	}
	$map = array(
		'anello_hero_eyebrow'   => 'Lawyers and Accountants · Anello &amp; Partners',
		'anello_hero_title'     => 'Ubi ius, ibi remedium',
		'anello_hero_accent'    => '',
		'anello_hero_text'      => 'A professional association supporting businesses, banks and institutions across the main areas of corporate law, tax and finance.',
		'anello_hero_btn_text'  => 'Discover the firm',
		'anello_intro_title'    => 'Serving companies, banks and institutions across the main areas of law.',
		'anello_intro_text'     => '',
		'anello_map_query'      => 'Via Po 102, Rome',
		'anello_head_areas_eyebrow' => 'Expertise',
		'anello_head_areas_title'   => 'Practice Areas',
		'anello_head_areas_text'    => 'Specialist assistance in the main areas of corporate law, tax and finance.',
		'anello_head_sedi_eyebrow'  => 'Where we are',
		'anello_head_sedi_title'    => 'Our offices',
		'anello_head_prof_eyebrow'  => 'The team',
		'anello_head_prof_title'    => 'The professionals',
		'anello_head_prof_text'     => 'Lawyers and chartered accountants at the service of businesses. Discover the firm’s complete team.',
		'anello_head_news_eyebrow'  => 'Updates',
		'anello_head_news_title'    => 'News &amp; Publications',
		'anello_head_news_text'     => 'The firm’s latest information letters.',
		'anello_head_contatti_eyebrow' => 'Let’s talk about your case',
		'anello_head_contatti_title'   => 'Contact',
		'anello_footer_nav_title'      => 'Navigation',
		'anello_footer_offices_title'  => 'Offices',
		'anello_footer_contact_title'  => 'Contacts',
		'anello_contact_hours'         => 'Mon–Fri 9:00–18:00',
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : null;
}

foreach ( array( 'anello_hero_eyebrow', 'anello_hero_title', 'anello_hero_accent', 'anello_hero_text', 'anello_hero_btn_text', 'anello_intro_title', 'anello_intro_text', 'anello_map_query', 'anello_head_areas_eyebrow', 'anello_head_areas_title', 'anello_head_areas_text', 'anello_head_sedi_eyebrow', 'anello_head_sedi_title', 'anello_head_prof_eyebrow', 'anello_head_prof_title', 'anello_head_prof_text', 'anello_head_news_eyebrow', 'anello_head_news_title', 'anello_head_news_text', 'anello_head_contatti_eyebrow', 'anello_head_contatti_title', 'anello_footer_nav_title', 'anello_footer_offices_title', 'anello_footer_contact_title', 'anello_contact_hours' ) as $anello_k ) {
	add_filter( "theme_mod_{$anello_k}", function ( $value ) use ( $anello_k ) {
		$en = anello_en_theme_mod( $anello_k );
		return ( null !== $en ) ? $en : $value;
	} );
}

foreach ( array( 'anello_stat_1_label', 'anello_stat_2_label', 'anello_stat_3_label', 'anello_stat_4_label' ) as $anello_s ) {
	add_filter( "theme_mod_{$anello_s}", function ( $value ) use ( $anello_s ) {
		if ( 'en' !== anello_lang() ) {
			return $value;
		}
		$en = array( 'Offices', 'Clients', 'Practice areas', 'Professionals' );
		$i  = (int) substr( $anello_s, -1 ) - 1;
		return isset( $en[ $i ] ) ? $en[ $i ] : $value;
	} );
}

function anello_area_en( $slug, $field ) {
	if ( 'en' !== anello_lang() ) {
		return null;
	}
	$titles = array(
		'commerciale-societario'    => 'Corporate and Company Law',
		'tributario'                => 'Tax Law',
		'bancario-finanziario'      => 'Banking and Finance Law',
		'ingegneria-societaria'     => 'Corporate and Financial Engineering',
		'fondazioni-bancarie'       => 'Banking Foundation Law',
		'pubblico-economia'         => 'Public Economic Law',
		'amministrativo-comunitario'=> 'Administrative and EU Law',
		'ambientale'                => 'Environmental Law',
		'persone-giuridiche-private'=> 'Private Legal Entities Law',
		'commerciale-internazionale'=> 'International Commercial Law',
		'contenzioso-arbitrati'     => 'Litigation and Arbitration',
		'privacy-protezione-dati'   => 'Data Protection and Privacy Law',
	);
	$texts = array(
		'commerciale-societario'    => 'Assistance to companies in the drafting of contracts, corporate governance, shareholding matters and M&A deals.',
		'tributario'                => 'Direct and indirect taxes, international taxation and tax planning with a dedicated team.',
		'bancario-finanziario'      => 'Banking, finance and capital markets: contracts, derivatives, securitisations and structured finance.',
		'ingegneria-societaria'     => 'Corporate group restructuring, Mergers &amp; Acquisitions and business valuations.',
		'fondazioni-bancarie'       => 'Legal and statutory matters, accounting, tax and the assets of banking foundations.',
		'pubblico-economia'         => 'Public finance, public-private partnerships, project financing and state-owned companies.',
		'amministrativo-comunitario'=> 'Public tenders, procurement, concessions and administrative permitting.',
		'ambientale'                => 'Environmental permits, remediation, waste management and risk management in M&amp;A.',
		'persone-giuridiche-private'=> 'Incorporation and management of associations, consortia, foundations and non-profits.',
		'commerciale-internazionale'=> 'International contracts, venture capital, private equity, trusts and international taxation.',
		'contenzioso-arbitrati'     => 'Representation before all courts: civil, commercial, administrative, tax and insolvency litigation.',
		'privacy-protezione-dati'   => 'Compliance with current legislation, implementation of compliance systems for the proper management of internal corporate data flows, analysis of ordinary risks and governance planning for the protection of the information assets of companies and groups.',
	);
	if ( 'title' === $field && isset( $titles[ $slug ] ) ) {
		return $titles[ $slug ];
	}
	if ( 'text' === $field && isset( $texts[ $slug ] ) ) {
		return $texts[ $slug ];
	}
	$details = array(
		'commerciale-societario'    => 'The Firm assists national and international companies of any size in managing corporate matters. It provides a broad range of services relating to the incorporation of companies, commercial and non-commercial entities, Italian and foreign branches and representative offices, and the management, acquisition, disposal and sale of corporate shareholdings and businesses.',
		'tributario'                => 'Through its team of chartered accountants and tax specialists, the Firm assists clients both in accounting/tax planning and in tax litigation. It structures acquisitions and disposals of trusts, advises on tax planning and assists in structuring domestic and cross-border transactions in compliance with applicable laws. The Firm helps clients protect, preserve and grow their assets, with particular experience in family-controlled corporate structures and tax-efficient transactions.',
		'bancario-finanziario'      => 'With regard to banking, finance and capital markets matters, the Firm provides assistance and advice in several areas: pension funds, mutual funds and SICAVs, equity and bond issues; credit facilities and medium- and long-term loans; real, banking and autonomous guarantees; assignments of receivables (also under Law 52/1991); leasing; restructuring and renegotiation of non-performing loans; currency and interest rate swaps. Advice ranges from legal-financial planning, to drafting documentation and opinions, to complex transactions (including syndicated loans, project finance and structured finance). The Firm counts Italian banks, banking foundations and other financial institutions among its clients.',
		'ingegneria-societaria'     => 'This practice area covers corporate and group restructurings, Mergers &amp; Acquisitions, business valuations, due diligence, bond issues, incorporation of foreign companies, investment funds, assistance with listings and the drafting of prospectuses. The Firm manages the transaction at every stage, from planning to execution, on behalf of both buyers and sellers.',
		'fondazioni-bancarie'       => 'The Firm assists banking foundations across their entire operations: legal and statutory profiles, accounting and taxation, the selection of asset managers, contractual matters, organisational issues and personnel management, as well as the application of sector legislation (Law 218/1990, Legislative Decree 356/1990, Law 416/98 and Legislative Decree 153/1999).',
		'pubblico-economia'         => 'The Firm advises on the administrative aspects of financial transactions promoted by public or private entities using public funds, debt restructuring, structured and innovative public finance, public trusts, project finance, public-private partnerships and in-house providing. It also has extensive experience in advising on the private-law activities of public entities, particularly the incorporation, management and restructuring of public or mixed capital companies, and on services of general interest and local public services.',
		'amministrativo-comunitario'=> 'The Firm’s professionals have more than ten years of experience in public procurement of works, supplies and services, public utility and healthcare services, environmental permitting of production facilities and administrative procedures. For private operators, the Firm assists in the design and implementation of legal structures (consortia, temporary groupings — RTI, joint ventures, avvalimento) to participate in tenders. For public bodies and state-owned companies it provides advice on procurement, transparency and competition, also drafting tender notices, invitation letters, tender specifications and contract documents.',
		'ambientale'                => 'Environmental law is a specialist practice that cuts across traditional areas of the legal system. The Firm offers a combination of specialised professionals to provide qualified advice and assistance in the main aspects of environmental law: authorisation procedures, compliance, inspections by supervisory authorities, remediation, risk management and litigation.',
		'persone-giuridiche-private'=> 'This practice area covers the incorporation and management of private legal entities: associations, consortia and foundations, non-profit organisations, internal governance, economic-financial management and the legal issues related to associations and the third sector.',
		'commerciale-internazionale'=> 'The Firm assists clients in cross-border transactions: international contracts, venture capital operations, international taxation and tax planning, private equity funds and trusts. It supports the internationalisation of businesses, international contractual matters and dispute resolution, including through international arbitration.',
		'contenzioso-arbitrati'     => 'The Firm’s lawyers are admitted to practise before all courts, of every order and degree. The lawyers handle civil and corporate, administrative, tax, accounting and insolvency (Business Crisis and Insolvency Code) litigation, class action, national and international arbitrations and ADR procedures.',
		'privacy-protezione-dati'   => 'The Firm supports companies and groups in complying with data protection legislation: from risk analysis and the mapping of processing activities to the preparation of compliance documentation, through to the definition of a governance model for the protection of the corporate information assets, including in relations with partners, suppliers and employees.',
	);
	$services = array(
		'commerciale-societario'    => array( 'Advice and assistance in drafting contracts', 'Advice and assistance on corporate matters', 'Corporate governance', 'Contract law', 'Shareholding structures', 'Shareholders’ agreements', 'Trademarks, patents and intellectual property', 'Real Estate' ),
		'tributario'                => array( 'Direct taxes', 'VAT and other indirect taxes', 'International taxation', 'Tax planning' ),
		'bancario-finanziario'      => array( 'Banking law', 'Financial and securities regulation', 'Financial contracts and derivatives', 'Securitisation transactions', 'Non-bank financial contracts', 'International financial transactions and exchanges' ),
		'ingegneria-societaria'     => array( 'Corporate and group restructurings', 'Mergers &amp; Acquisitions', 'Business valuations', 'Due diligence', 'Bond issues', 'Incorporation of foreign companies', 'Investment funds', 'Assistance with listings', 'Drafting of prospectuses' ),
		'fondazioni-bancarie'       => array( 'Legal and statutory matters', 'Accounting and tax issues', 'Assistance in selecting asset managers', 'Contractual matters', 'Organisational issues and personnel management', 'Application of Law 218/1990 and Legislative Decree 356/1990', 'Application of Law 416/98 and Legislative Decree 153/1999' ),
		'pubblico-economia'         => array( 'Private-law activities of public administration', 'Public Finance', 'Public-Private Partnerships', 'Project Financing', 'Contractual matters', 'Public and mixed companies', 'Corporate shareholdings of public entities', 'Participating foundations', 'Energy, environment and renewables', 'Local Public Services' ),
		'amministrativo-comunitario'=> array( 'Tenders and public procurement procedures', 'Public works, services and supply contracts', 'Public concessions', 'Internal procedures and activities of public bodies', 'Regime of public-law entities', 'Regulatory compliance', 'Administrative permitting', 'Regulatory Law and Antitrust' ),
		'ambientale'                => array( 'Environmental permits (air, water, noise, waste, EIA, single environmental authorisation)', 'Environmental Impact Assessments and Strategic Environmental Assessments', 'Waste management, by-products and End of Waste', 'Remediation, safety measures and environmental damage', 'Environmental due diligence in M&amp;A transactions', 'Compliance programmes under Legislative Decree 231/2001 – environment', 'Environmental criminal litigation' ),
		'persone-giuridiche-private'=> array( 'Incorporation of associations, consortia and foundations', 'Non-profit organisations', 'Internal governance', 'Economic-financial management', 'Legal issues related to associations' ),
		'commerciale-internazionale'=> array( 'International contracts', 'Venture capital transactions', 'International taxation and tax planning', 'Private equity funds', 'Trusts' ),
		'contenzioso-arbitrati'     => array( 'Civil and corporate litigation', 'Administrative litigation', 'Tax litigation', 'Accounting litigation', 'Insolvency litigation (Business Crisis and Insolvency Code)', 'Class action', 'National and international arbitrations', 'ADR – alternative dispute resolution' ),
		'privacy-protezione-dati'   => array( 'Advice and assistance on regulatory compliance and periodic audits', 'Advice and assistance in preparing appointments and engagement letters', 'Preparation and updating of records of processing activities', 'Contracts governing data flows with partners and suppliers', 'Drafting of privacy notices for clients, suppliers and employees and consent forms', 'Risk assessment and adoption of internal security procedures' ),
	);
	if ( 'detail' === $field && isset( $details[ $slug ] ) ) {
		return $details[ $slug ];
	}
	if ( 'services' === $field && isset( $services[ $slug ] ) ) {
		return $services[ $slug ];
	}

	$deep_titles = array(
		'bancario-finanziario'     => 'Financial Law',
		'commerciale-societario'   => 'Corporate and Commercial Law',
		'amministrativo-comunitario' => 'Administrative Law',
		'tributario'               => 'Tax Law',
		'pubblico-economia'        => 'Public Economic Law',
		'ambientale'               => 'Environmental Law',
		'commerciale-internazionale' => 'International Commercial Law',
		'ingegneria-societaria'    => 'Corporate and Financial Engineering',
		'fondazioni-bancarie'      => 'Banking Foundation Law',
		'persone-giuridiche-private' => 'Private Legal Entities Law',
		'contenzioso-arbitrati'    => 'Litigation and Arbitration',
		'privacy-protezione-dati'  => 'Data Protection and Privacy Law',
	);
	$deep_summaries = array(
		'bancario-finanziario'     => 'Assistance to banks and credit institutions and the development of innovative financial products: banking regulation, structured transactions, securitisations, structured and subsidised finance.',
		'commerciale-societario'   => 'Assistance to national and international companies of any size: corporate law, corporate governance, commercial and international contracts, extraordinary transactions and tax planning for companies and groups.',
		'amministrativo-comunitario' => 'Over ten years of experience in public procurement of works, supplies and services, public utility and healthcare services, administrative permitting and litigation before the Regional Administrative Courts and the Council of State.',
		'tributario'               => 'A team of chartered accountants and tax lawyers assisting clients in both accounting and tax planning and litigation, including M&A transactions, international taxation and EU resources.',
		'pubblico-economia'        => 'Advisory services for financial transactions involving public funds, structured and subsidised finance, public-private partnerships, public and mixed companies and local public services.',
		'ambientale'               => 'A cross-cutting specialist practice: environmental permits (EIA, single environmental authorisation), EIA and SEA, waste management, remediation and environmental damage, and environmental due diligence in M&A transactions.',
		'commerciale-internazionale' => 'Assistance in cross-border transactions and business internationalisation: international contracts, venture capital, private equity, trusts and international arbitration.',
		'ingegneria-societaria'    => 'Corporate and group restructurings, Mergers &amp; Acquisitions, business valuations and due diligence, bond issues and listing assistance, on behalf of both buyers and sellers.',
		'fondazioni-bancarie'      => 'Full assistance to banking foundations: legal and statutory profiles, accounting and taxation, selection of asset managers and application of sector legislation.',
		'persone-giuridiche-private' => 'Incorporation and management of associations, consortia and foundations, non-profit and third-sector organisations: internal governance, economic-financial management and associational legal issues.',
		'contenzioso-arbitrati'    => 'Representation before all courts: civil and corporate, administrative, tax, accounting and insolvency (Business Crisis and Insolvency Code) litigation, class action, national and international arbitrations and ADR.',
		'privacy-protezione-dati'  => 'Compliance with current data protection legislation, implementation of compliance systems for internal corporate data flows, risk analysis and governance planning to protect the information assets of companies and groups.',
	);
	$deep_leads = array(
		'bancario-finanziario'     => 'The Firm is always at the forefront of the development of innovative financial products requiring interdisciplinary skills. Among its clients it counts leading Italian banks and other credit institutions, which it advises on banking regulation, corporate structures and the performance of civil, commercial and administrative acts.',
		'commerciale-societario'   => 'The Firm assists national and international companies of any size in managing corporate matters, providing a broad range of services.',
		'amministrativo-comunitario' => 'The Firm’s professionals have more than ten years of experience in public procurement of works, supplies and services, public utility and healthcare services, and permitting activities related to administrative authorisations and procedures.',
		'tributario'               => 'Through its team of in-house chartered accountants and tax lawyers, the Firm assists clients in both accounting and tax planning and litigation.',
		'pubblico-economia'        => 'The Firm advises on the administrative aspects of financial transactions promoted by public or private entities using public funds.',
		'ambientale'               => 'Environmental law is a specialist practice that cuts across traditional areas of the legal system. The Firm offers a combination of specialised professionals to provide qualified advice and assistance in the main aspects of environmental law.',
		'commerciale-internazionale' => 'The Firm assists clients in cross-border transactions and business internationalisation, with a broad range of services for national and international companies of any size.',
		'ingegneria-societaria'    => 'This practice area covers corporate and group restructurings, Mergers &amp; Acquisitions, business valuations, due diligence, bond issues, incorporation of foreign companies, investment funds, listing assistance and the drafting of prospectuses. The Firm manages the transaction at every stage, from planning to execution, on behalf of both buyers and sellers.',
		'fondazioni-bancarie'      => 'The Firm assists banking foundations across their entire operations: legal and statutory profiles, accounting and taxation, selection of asset managers, contractual matters, organisational issues and personnel management, as well as the application of sector legislation (Law 218/1990, Legislative Decree 356/1990, Law 416/98 and Legislative Decree 153/1999).',
		'persone-giuridiche-private' => 'This practice area covers the incorporation and management of private legal entities: associations, consortia and foundations, non-profit organisations, internal governance, economic-financial management and the legal issues related to associations and the third sector.',
		'contenzioso-arbitrati'    => 'The Firm’s lawyers are admitted to practise before all courts, of every order and degree. The lawyers handle civil and corporate, administrative, tax, accounting and insolvency (Business Crisis and Insolvency Code) litigation, class action, national and international arbitrations and ADR procedures.',
		'privacy-protezione-dati'  => 'The Firm assists companies and groups in adapting to data protection legislation: from the analysis of ordinary risks and the mapping of processing activities to the preparation of compliance documentation and the definition of governance rules for the protection of the corporate information assets.',
	);
	$deep_items = array(
		'bancario-finanziario'     => array( 'Pension funds, open- and closed-end mutual funds and SICAVs; equity and bond issues', 'Credit facilities and medium- and long-term loans; real, banking and autonomous guarantees', 'Assignment of receivables as security or by way of payment; finance lease agreements', 'Restructuring and renegotiation of non-performing loans', 'Currency and interest rate hedging (currency and interest rate swaps); tender and exchange offers', 'Structured financial instruments: ABS and MBS, securitisation transactions', 'Syndicated loans, credit guarantees, project finance, structured and subsidised finance' ),
		'commerciale-societario'   => array( 'Drafting and review of by-laws, corporate regulations and voting and lock-up agreements, shareholders’ agreements, option and pre-emption rights', 'Assistance on corporate governance of limited companies, cooperatives, consortia, foundations, entities and associations', 'Commercial and international contract law', 'Negotiation of sales, acquisitions and mergers of companies', 'Contributions, mergers, demergers or transformations of companies', 'Reorganisations of shareholdings and/or corporate groups', 'Structures for proper tax planning of national and/or international companies and groups', 'Resolution of conflicts among shareholders or between them and the management bodies' ),
		'amministrativo-comunitario' => array( 'Design and implementation of legal structures (consortia, stable consortia, temporary groupings — RTI, joint ventures) to participate in public tenders and public-private partnerships', 'Advice on the administrative aspects of financial transactions with public funds, debt restructuring, structured and innovative finance, project financing', 'Services of general interest, public utilities, public and private healthcare, permitting', 'Assistance to state and local authorities: territorial planning, public-sector employment, EU policies, regulatory and administrative acts', 'Procurement and contracts for public administrations and state-owned companies (transparency, competition, public procedures, tenders and specifications)', 'Litigation throughout the national territory, before the Regional Administrative Courts and the Council of State, on procurement, state concessions and remediation' ),
		'tributario'               => array( 'Tax advice in the planning of mergers, acquisitions, spin-offs, restructurings and international investments', 'Tax planning and assistance in structuring strategies for domestic and international M&A transactions', 'Assistance in protecting, preserving and growing clients’ assets and capital', 'Assistance in drafting public administration accounts and correctly booking expenditure commitments', 'Support in managing and monitoring projects financed in whole or in part with EU resources (POR, PON, ERDF, ESF)', 'Management of public grants and subsidised finance operations' ),
		'pubblico-economia'        => array( 'Debt restructuring, structured and innovative public finance, subsidised finance', 'Asset segregation structures and project financing', 'Public-private partnerships and in-house providing', 'Incorporation, management and restructuring of public or mixed capital companies', 'Services of general interest and local public services' ),
		'ambientale'               => array( 'Environmental authorisation procedures: air, water, noise, waste, EIA and single environmental authorisation; EIAs and SEAs', 'Compliance with environmental permits and inspections by supervisory authorities and the judicial police', 'Waste management: permits, recovery, recycling, disposal, landfills, by-products and End of Waste', 'Water and soil pollution: remediation, safety measures, environmental damage', 'Environmental due diligence in M&A transactions in the energy, real estate, agri-food and biotech sectors', 'Contractual management of environmental risk and compliance programmes under Legislative Decree 231/2001 (environment)', 'Assistance in criminal proceedings for environmental offences' ),
		'commerciale-internazionale' => array( 'International contracts and cross-border contractual matters', 'Venture capital transactions and private equity funds', 'International taxation and tax planning', 'Trust structures', 'Resolution of international disputes, including through arbitration' ),
		'ingegneria-societaria'    => array( 'Corporate and group restructurings', 'Mergers &amp; Acquisitions, mergers and acquisitions', 'Business valuations and due diligence', 'Bond issues and incorporation of foreign companies', 'Investment funds, listing assistance and drafting of prospectuses' ),
		'fondazioni-bancarie'      => array( 'Legal and statutory profiles', 'Accounting and taxation issues', 'Assistance in selecting asset managers', 'Contractual and organisational matters', 'Application of sector legislation (Law 218/1990, Legislative Decree 356/1990, Law 416/98, Legislative Decree 153/1999)' ),
		'persone-giuridiche-private' => array( 'Incorporation of associations, consortia and foundations', 'Non-profit and third-sector organisations', 'Internal governance', 'Economic-financial management', 'Legal issues related to associations' ),
		'contenzioso-arbitrati'    => array( 'Civil and corporate litigation', 'Administrative, tax, accounting and insolvency (Business Crisis and Insolvency Code) litigation', 'Class action', 'National and international arbitrations', 'ADR – alternative dispute resolution' ),
		'privacy-protezione-dati'  => array( 'Advice and assistance on regulatory compliance and periodic audits', 'Advice and assistance in preparing appointments and engagement letters', 'Preparation and updating of records of processing activities', 'Contracts governing data flows with partners and suppliers', 'Drafting of privacy notices for clients, suppliers and employees and consent forms', 'Risk assessment and adoption of internal security procedures' ),
	);

	if ( 'deep_title' === $field && isset( $deep_titles[ $slug ] ) ) {
		return $deep_titles[ $slug ];
	}
	if ( 'deep_summary' === $field && isset( $deep_summaries[ $slug ] ) ) {
		return $deep_summaries[ $slug ];
	}
	if ( 'deep_lead' === $field && isset( $deep_leads[ $slug ] ) ) {
		return $deep_leads[ $slug ];
	}
	if ( 'deep_items' === $field && isset( $deep_items[ $slug ] ) ) {
		return $deep_items[ $slug ];
	}
	return null;
}

function anello_area_label( $area, $field ) {
	$en = anello_area_en( $area['slug'], $field );
	return ( null !== $en ) ? $en : $area[ $field ];
}

/**
 * Contenuto "Approfondisci" per ciascuna area di attività.
 * Testi tratti dalla presentazione ufficiale dello Studio ("aree-di-attività.pdf").
 */
function anello_area_approfondimento( $slug ) {
	$mapping = array(
		'bancario-finanziario' => array(
			'title' => __( 'Diritto finanziario', 'anello' ),
			'summary' => __( 'Assistenza a banche e istituti di credito e sviluppo di prodotti finanziari innovativi: regolamentazione dell’attività bancaria, operazioni strutturate, cartolarizzazioni, finanza strutturata ed agevolata.', 'anello' ),
			'lead'  => __( 'Lo Studio è sempre impegnato in prima linea nello sviluppo di prodotti finanziari innovativi che richiedono competenze interdisciplinari. Vanta tra i suoi clienti primarie banche italiane ed altri istituti di credito, cui fornisce consulenza circa la regolamentazione dell’attività bancaria, le strutture societarie e l’adempimento di atti di natura civile, commerciale e amministrativa.', 'anello' ),
			'items' => array(
				__( 'Fondi pensione, fondi comuni aperti e chiusi, Sicav; emissioni di titoli azionari ed obbligazionari', 'anello' ),
				__( 'Aperture di credito e finanziamenti a medio e lungo termine; concessione di garanzie reali, bancarie ed autonome', 'anello' ),
				__( 'Cessione di crediti in garanzia o a scopo di adempimento; contratti di locazione finanziaria', 'anello' ),
				__( 'Ristrutturazione e rinegoziazione di crediti in sofferenza', 'anello' ),
				__( 'Operazioni di copertura del rischio di cambio e dei tassi di interesse (currency swaps e interest rate swaps); OPA e OPV', 'anello' ),
				__( 'Strumenti finanziari strutturati: ABS e MBS, operazioni di cartolarizzazione', 'anello' ),
				__( 'Prestiti anche sindacati, garanzie del credito, project finance, finanza strutturata e finanza agevolata', 'anello' ),
			),
		),
		'commerciale-societario' => array(
			'title' => __( 'Diritto societario e commerciale', 'anello' ),
			'summary' => __( 'Assistenza a società nazionali e internazionali di ogni dimensione: diritto societario, corporate governance, contrattualistica commerciale e internazionale, operazioni straordinarie e pianificazione fiscale di società e gruppi.', 'anello' ),
			'lead'  => __( 'Lo Studio è in grado di assistere società nazionali ed internazionali, di ogni dimensione, nella gestione di problematiche societarie, fornendo una vasta gamma di servizi.', 'anello' ),
			'items' => array(
				__( 'Predisposizione e revisione di statuti, regolamenti societari e documenti istitutivi di patti di sindacato (di voto, di blocco), patti parasociali, diritti di opzione e prelazione', 'anello' ),
				__( 'Assistenza in materia di corporate governance di società di capitali, società cooperative, consorzi, fondazioni, enti e associazioni', 'anello' ),
				__( 'Contrattualistica commerciale e internazionale', 'anello' ),
				__( 'Gestione di trattative di cessione, acquisizione e fusione di società', 'anello' ),
				__( 'Operazioni di conferimento, fusione, scissione o trasformazione di società', 'anello' ),
				__( 'Riorganizzazioni di partecipazioni e/o di gruppi societari', 'anello' ),
				__( 'Strutture per una corretta pianificazione fiscale di società e gruppi nazionali e internazionali', 'anello' ),
				__( 'Soluzione di conflittualità tra soci o tra questi e gli organi amministrativi', 'anello' ),
			),
		),
		'amministrativo-comunitario' => array(
			'title' => __( 'Diritto amministrativo', 'anello' ),
			'summary' => __( 'Consolidata e riconosciuta esperienza nel settore degli appalti di lavori, forniture e servizi, servizi di pubblica utilità e sanità, permitting amministrativo e assistenza giudiziale innanzi a TAR e Consiglio di Stato, per operatori privati ed enti pubblici.', 'anello' ),
			'lead'  => __( 'I professionisti dello Studio hanno maturato una ultradecennale esperienza nelle tematiche del settore degli appalti di lavori, forniture e servizi, dei servizi di pubblica utilità, della sanità e delle attività di permitting legate ad autorizzazioni e procedure amministrative.', 'anello' ),
			'items' => array(
				__( 'Ideazione e realizzazione di strutture giuridiche (consorzi, consorzi stabili, RTI, joint-venture) per la partecipazione ad appalti pubblici e partenariati pubblico-privati', 'anello' ),
				__( 'Consulenza per aspetti di diritto amministrativo di operazioni finanziarie con fondi pubblici, ristrutturazione del debito, finanza strutturata e innovativa, project financing', 'anello' ),
				__( 'Servizi di interesse generale, pubblica utilità, sanità pubblica e privata, permitting', 'anello' ),
				__( 'Diritto Regolatorio e Antitrust', 'anello' ),
				__( 'Assistenza a Enti statali e locali: governo del territorio, rapporti di lavoro nelle p.a., politiche comunitarie, atti normativi e regolamentari', 'anello' ),
				__( 'Appalti e contratti per pubbliche amministrazioni e società partecipate (trasparenza, concorrenza, evidenza pubblica, bandi, capitolati)', 'anello' ),
				__( 'Assistenza giudiziale su tutto il territorio nazionale, presso TAR e Consiglio di Stato, in materia di appalti, concessioni demaniali, bonifiche', 'anello' ),
			),
		),
		'tributario' => array(
			'title' => __( 'Diritto tributario', 'anello' ),
			'summary' => __( 'Team di commercialisti e avvocati tributaristi al servizio della clientela sia nella pianificazione contabile e fiscale sia nel contenzioso, incluse operazioni di M&A, fiscalità internazionale e risorse comunitarie.', 'anello' ),
			'lead'  => __( 'Attraverso il proprio team di commercialisti interni e di avvocati tributaristi lo Studio può assistere la propria clientela sia sul piano della pianificazione contabile/fiscale che del contenzioso.', 'anello' ),
			'items' => array(
				__( 'Consulenza fiscale nel processo di pianificazione di fusioni, acquisizioni, spin-off, ristrutturazioni e investimenti internazionali', 'anello' ),
				__( 'Pianificazione fiscale e assistenza nella strutturazione di strategie in operazioni di M&A, domestiche e internazionali', 'anello' ),
				__( 'Assistenza nel proteggere, preservare ed incrementare asset patrimoniali e capitali della clientela', 'anello' ),
				__( 'Assistenza nella redazione di bilanci delle Pubbliche Amministrazioni e corretta appostazione degli impegni di spesa', 'anello' ),
				__( 'Supporto alla gestione e monitoraggio di progetti finanziati con risorse comunitarie (POR, PON, FESR, FSE)', 'anello' ),
				__( 'Gestione di contributi pubblici e operazioni di finanza agevolata', 'anello' ),
			),
		),
		'pubblico-economia' => array(
			'title' => __( 'Diritto pubblico dell’economia', 'anello' ),
			'summary' => __( 'Consulenza per operazioni finanziarie con fondi pubblici, finanza strutturata ed agevolata, partenariati pubblico-privati, società pubbliche e miste, servizi pubblici locali.', 'anello' ),
			'lead'  => __( 'Lo Studio fornisce consulenza per gli aspetti di diritto amministrativo concernenti operazioni finanziarie promosse da soggetti pubblici o privati che utilizzano fondi pubblici.', 'anello' ),
			'items' => array(
				__( 'Ristrutturazione del debito, finanza strutturata e innovativa del settore pubblico, finanza agevolata', 'anello' ),
				__( 'Strumenti di segregazione patrimoniale e project financing', 'anello' ),
				__( 'Partenariati pubblico-privati e in house providing', 'anello' ),
				__( 'Costituzione, gestione e ristrutturazione di società di capitali pubbliche o miste', 'anello' ),
				__( 'Servizi di interesse generale e servizi pubblici locali', 'anello' ),
			),
		),
		'ambientale' => array(
			'title' => __( 'Diritto ambientale', 'anello' ),
			'summary' => __( 'Area specialistica trasversale: autorizzazioni ambientali (AIA, AUA), VIA e VAS, gestione rifiuti, bonifiche e danno ambientale, due diligence ambientali nelle operazioni di M&A.', 'anello' ),
			'lead'  => __( 'Il diritto dell’ambiente è un’area specialistica trasversale rispetto ai tradizionali rami dell’ordinamento giuridico. Lo Studio mette a disposizione una combinazione di professionisti specializzati per garantire consulenza e assistenza qualificate nei principali aspetti del diritto dell’ambiente.', 'anello' ),
			'items' => array(
				__( 'Procedimenti di rilascio di autorizzazioni ambientali: aria, acqua, rumore, rifiuti, AIA e AUA; VIA e VAS', 'anello' ),
				__( 'Compliance alle autorizzazioni ambientali e verifica da parte degli Enti di controllo e della Polizia giudiziaria', 'anello' ),
				__( 'Gestione rifiuti: autorizzazioni, recupero, riciclo, smaltimento, discariche, sottoprodotti ed End of Waste', 'anello' ),
				__( 'Inquinamento di acque e suolo: bonifiche, messa in sicurezza, danno ambientale', 'anello' ),
				__( 'Due diligence ambientali in operazioni di M&A nei settori energetico, real estate, agroalimentare e biotecnologico', 'anello' ),
				__( 'Gestione del rischio ambientale a livello contrattuale e modelli organizzativi ex D.Lgs. 231/2001 (area ambiente)', 'anello' ),
				__( 'Assistenza nei procedimenti penali per i reati in materia ambientale', 'anello' ),
			),
		),
		'commerciale-internazionale' => array(
			'title' => __( 'Diritto commerciale internazionale', 'anello' ),
			'summary' => __( 'Assistenza nelle transazioni transfrontaliere e nell’internazionalizzazione delle imprese: contratti internazionali, venture capital, private equity, trust e arbitrato internazionale.', 'anello' ),
			'lead'  => __( 'Lo Studio assiste la clientela nelle transazioni transfrontaliere e nell’internazionalizzazione delle imprese, con una vasta gamma di servizi a società nazionali e internazionali di ogni dimensione.', 'anello' ),
			'items' => array(
				__( 'Contratti internazionali e contrattualistica transfrontaliera', 'anello' ),
				__( 'Operazioni di venture capital e fondi di private equity', 'anello' ),
				__( 'Fiscalità internazionale e tax planning', 'anello' ),
				__( 'Strutture di trust', 'anello' ),
				__( 'Risoluzione delle controversie internazionali, anche tramite arbitrato', 'anello' ),
			),
		),
		'ingegneria-societaria' => array(
			'title' => __( 'Ingegneria societaria e finanziaria', 'anello' ),
			'summary' => __( 'Ristrutturazioni societarie e di gruppo, Mergers &amp; Acquisitions, valutazioni d’impresa e due diligence, prestiti obbligazionari e assistenza nella quotazione, dall’acquirente al venditore.', 'anello' ),
			'lead'  => __( 'L’area comprende ristrutturazioni societarie e di gruppo, Mergers &amp; Acquisitions, valutazioni di imprese, due diligence, prestiti obbligazionari, creazione di società all’estero, fondi di investimento, assistenza nella quotazione e redazione di prospetti informativi. Lo Studio segue l’operazione in ogni fase, dalla pianificazione alla esecuzione, sia per il lato acquirente sia per il lato venditore.', 'anello' ),
			'items' => array(
				__( 'Ristrutturazioni societarie e di gruppo', 'anello' ),
				__( 'Mergers &amp; Acquisitions, fusioni e acquisizioni', 'anello' ),
				__( 'Valutazioni di imprese e due diligence', 'anello' ),
				__( 'Prestiti obbligazionari e creazione di società all’estero', 'anello' ),
				__( 'Fondi di investimento, assistenza nella quotazione e redazione di prospetti informativi', 'anello' ),
			),
		),
		'fondazioni-bancarie' => array(
			'title' => __( 'Diritto delle fondazioni bancarie', 'anello' ),
			'summary' => __( 'Assistenza completa alle fondazioni di origine bancaria: profili legali e statutari, contabilità e fiscalità, scelta dei gestori del patrimonio e applicazione della normativa di settore.', 'anello' ),
			'lead'  => __( 'Lo Studio assiste le fondazioni di origine bancaria nella intera gestione: profili legali e statutari, contabilità e fiscalità, scelta dei gestori del patrimonio, contrattualistica, tematiche organizzative e gestione del personale, nonché l’applicazione della normativa di settore (L. 218/1990, d.lgs. 356/1990, L. 416/98 e d.lgs. 153/1999).', 'anello' ),
			'items' => array(
				__( 'Profili legali e statutari', 'anello' ),
				__( 'Contabilità e problematiche fiscali', 'anello' ),
				__( 'Assistenza nella scelta dei gestori del patrimonio', 'anello' ),
				__( 'Contrattualistica e tematiche organizzative', 'anello' ),
				__( 'Applicazione della normativa di settore (L. 218/1990, d.lgs. 356/1990, L. 416/98, d.lgs. 153/1999)', 'anello' ),
			),
		),
		'persone-giuridiche-private' => array(
			'title' => __( 'Diritto delle persone giuridiche private', 'anello' ),
			'summary' => __( 'Costituzione e gestione di associazioni, consorzi e fondazioni, organizzazioni no-profit e terzo settore: governance interna, gestione economico-finanziaria e problematiche dell’associazionismo.', 'anello' ),
			'lead'  => __( 'L’area copre la costituzione e la gestione delle persone giuridiche private: associazioni, consorzi e fondazioni, organizzazioni no-profit, governance interna, gestione economico-finanziaria e le problematiche giuridiche legate all’associazionismo e al terzo settore.', 'anello' ),
			'items' => array(
				__( 'Costituzione di associazioni, consorzi e fondazioni', 'anello' ),
				__( 'Organizzazioni no-profit e terzo settore', 'anello' ),
				__( 'Governance interna', 'anello' ),
				__( 'Gestione economico-finanziaria', 'anello' ),
				__( 'Problematiche giuridiche legate all’associazionismo', 'anello' ),
			),
		),
		'contenzioso-arbitrati' => array(
			'title' => __( 'Contenzioso e arbitrati', 'anello' ),
			'summary' => __( 'Patrocinio innanzi a tutte le giurisdizioni: contenzioso civile e societario, amministrativo, tributario, contabile e concorsuale (Codice della Crisi d’Impresa e dell’Insolvenza), class action, arbitrati nazionali e internazionali e ADR.', 'anello' ),
			'lead'  => __( 'I professionisti dello Studio sono ammessi al patrocinio innanzi a tutte le giurisdizioni, di qualsiasi ordine e grado. Gli avvocati dello Studio gestiscono il contenzioso civile e societario, amministrativo, tributario, contabile e concorsuale (Codice della Crisi d’Impresa e dell’Insolvenza), le class action, gli arbitrati nazionali ed internazionali e le procedure di ADR.', 'anello' ),
			'items' => array(
				__( 'Contenzioso civile e societario', 'anello' ),
				__( 'Contenzioso amministrativo, tributario, contabile e concorsuale (Codice della Crisi d’Impresa e dell’Insolvenza)', 'anello' ),
				__( 'Class action', 'anello' ),
				__( 'Arbitrati nazionali ed internazionali', 'anello' ),
				__( 'ADR – risoluzione alternativa delle controversie', 'anello' ),
			),
		),
		'privacy-protezione-dati' => array(
			'title' => __( 'Diritto della privacy e protezione dei dati personali', 'anello' ),
			'summary' => __( 'Adeguamento alla normativa vigente, implementazione dei sistemi di compliance per la corretta gestione dei flussi interni di dati aziendali, analisi dei rischi ordinari e pianificazione della governance per la tutela del patrimonio informativo di società e gruppi.', 'anello' ),
			'lead'  => __( 'Lo Studio affianca società e gruppi nell’adeguamento alla normativa in materia di protezione dei dati personali: dall’analisi dei rischi e dalla mappatura dei trattamenti alla predisposizione della documentazione di compliance, fino alla definizione di un modello di governance per la tutela del patrimonio informativo aziendale, anche nei rapporti con partner, fornitori e dipendenti.', 'anello' ),
			'items' => array(
				__( 'Consulenza ed assistenza negli adempimenti normativi e verifiche periodiche', 'anello' ),
				__( 'Consulenza ed assistenza nella predisposizione di nomine e lettere di incarico', 'anello' ),
				__( 'Predisposizione e aggiornamento dei registri delle attività di trattamento', 'anello' ),
				__( 'Contrattualistica per la regolazione dei flussi di dati con partner e fornitori', 'anello' ),
				__( 'Redazione di informative per clienti, fornitori e dipendenti e moduli di consenso', 'anello' ),
				__( 'Valutazione dei rischi e adozione di procedure di sicurezza interne', 'anello' ),
			),
		),
	);

	$default = array(
		'title' => __( 'Lo Studio', 'anello' ),
		'summary' => __( 'Un’associazione professionale di avvocati e dottori commercialisti al servizio di imprese, banche e istituzioni nelle principali aree del diritto d’impresa, della fiscalità e della finanza.', 'anello' ),
		'lead'  => __( 'Lo Studio Legale e Tributario Anello & Partners è un’associazione professionale costituita da avvocati e dottori commercialisti. L’esperienza maturata da ciascuno dei suoi membri, nell’ambito dei rispettivi settori di competenza, consente allo Studio di prestare la propria assistenza nelle principali aree del diritto d’impresa.', 'anello' ),
		'items' => array(
			__( 'Consulenza in tutte le principali aree del diritto d’impresa, della fiscalità e della finanza', 'anello' ),
			__( 'Team di avvocati e commercialisti con esperienza anche internazionale', 'anello' ),
			__( 'Sedi in Roma, Milano, Perugia e Udine, con una rete di corrispondenti in ambito europeo e internazionale', 'anello' ),
			__( 'Attività scientifica e collaborazione con le principali riviste giuridiche italiane', 'anello' ),
		),
	);

	$result = isset( $mapping[ $slug ] ) ? $mapping[ $slug ] : $default;

	/* Versione inglese del contenuto "Approfondisci". */
	if ( 'en' === anello_lang() ) {
		if ( null !== ( $en = anello_area_en( $slug, 'deep_title' ) ) ) {
			$result['title'] = $en;
		}
		if ( null !== ( $en = anello_area_en( $slug, 'deep_summary' ) ) ) {
			$result['summary'] = $en;
		}
		if ( null !== ( $en = anello_area_en( $slug, 'deep_lead' ) ) ) {
			$result['lead'] = $en;
		}
		if ( null !== ( $en = anello_area_en( $slug, 'deep_items' ) ) ) {
			$result['items'] = $en;
		}
	}

	return $result;
}

/**
 * Testo riassuntivo di un'area di attività (usato nell'accordion della pagina Aree).
 */
function anello_area_summary( $slug ) {
	$deep = anello_area_approfondimento( $slug );
	return isset( $deep['summary'] ) ? $deep['summary'] : ( isset( $deep['lead'] ) ? $deep['lead'] : '' );
}

function anello_en_page_title( $title, $id ) {
	if ( 'en' !== anello_lang() ) {
		return $title;
	}
	$map = array(
		'studio'                 => 'The Firm',
		'chi-siamo'              => 'The Firm',
		'aree-di-attivita'       => 'Practice Areas',
		'i-professionisti'       => 'Professionals',
		'professionisti'         => 'Professionals',
		'notizie'                => 'News and Case Studies',
		'notizie-pubblicazioni'  => 'News and Case Studies',
		'press-news'             => 'News',
		'lavora-con-noi'         => 'Career',
		'sedi-e-contatti'        => 'Contact',
		'contatti'               => 'Contact',
	);
	$post = get_post( $id );
	if ( $post && isset( $map[ $post->post_name ] ) ) {
		return $map[ $post->post_name ];
	}
	return $title;
}
add_filter( 'the_title', 'anello_en_page_title', 10, 2 );
