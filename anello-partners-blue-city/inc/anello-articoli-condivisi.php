<?php
/**
 * Elementi condivisi dagli articoli lunghi (deadlock, adeguati assetti, ...).
 *
 * Contiene:
 * - anello_human_filesize(): dimensione leggibile per il box allegato;
 * - lo shortcode [anello_pdf]: box allegato scaricabile, con la variante
 *   inglese selezionata dalla lingua attiva.
 *
 * Vive qui, e non nel modulo del singolo articolo, perché più articoli lo
 * usano: se il modulo di un articolo venisse rimosso gli altri continuerebbero
 * a funzionare.
 *
 * @package Anello
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Risolve un PDF citato con un nome non più esistente.
 *
 * I nomi dei documenti includono la data (`2026-11-23-adeguati-assetti-2086.pdf`):
 * cambiando la data il file viene rinominato, ma il contenuto già salvato nel
 * database continua a citare il vecchio nome. Qui si cerca nella stessa cartella
 * un file che, togliendo il prefisso data, coincide: così il box resta valido
 * anche senza riscrivere il post.
 *
 * @param string $rel Percorso relativo alla root del tema.
 * @return string Percorso risolto, o '' se non trovato.
 */
function anello_pdf_resolve_renamed( $rel ) {
	$rel = ltrim( (string) $rel, '/' );
	if ( '' === $rel ) {
		return '';
	}

	$dir_rel = dirname( $rel );
	$dir_abs = get_template_directory() . '/' . ( '.' === $dir_rel ? '' : $dir_rel . '/' );

	if ( ! is_dir( $dir_abs ) ) {
		return '';
	}

	$base = basename( $rel );
	/* nome "logico": quello che segue il prefisso data YYYY-MM-DD- */
	$logical = preg_replace( '/^\d{4}-\d{2}-\d{2}-/', '', $base );
	if ( $logical === $base ) {
		return ''; /* nessun prefisso data: non è un caso di rinomina */
	}

	$matches = array();
	foreach ( (array) glob( $dir_abs . '*.pdf' ) as $candidate ) {
		$cand_base = basename( (string) $candidate );
		if ( preg_replace( '/^\d{4}-\d{2}-\d{2}-/', '', $cand_base ) === $logical ) {
			$matches[] = $cand_base;
		}
	}

	if ( 1 !== count( $matches ) ) {
		return ''; /* ambiguo o assente: meglio non indovinare */
	}

	$prefix = ( '.' === $dir_rel ) ? '' : $dir_rel . '/';

	return $prefix . $matches[0];
}

/**
 * Formatta una dimensione in byte in una stringa leggibile (KB/MB).
 *
 * @param int $bytes Dimensione in byte.
 * @return string
 */
function anello_human_filesize( $bytes ) {
	$bytes = (int) $bytes;
	if ( $bytes >= 1048576 ) {
		return number_format_i18n( $bytes / 1048576, 1 ) . ' MB';
	}
	if ( $bytes >= 1024 ) {
		return number_format_i18n( round( $bytes / 1024 ) ) . ' KB';
	}
	return number_format_i18n( $bytes ) . ' B';
}

/**
 * Shortcode [anello_pdf]: box allegato scaricabile.
 *
 * Attributi:
 * - file:    percorso relativo alla root del tema (es. assets/documenti/file.pdf)
 * - file_en: percorso della versione inglese (usato quando la lingua è EN)
 * - label:   testo del pulsante
 * - title:   titolo del box (default "Allegato")
 *
 * @param array $atts Attributi dello shortcode.
 * @return string
 */
function anello_pdf_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'file'    => '',
			'file_en' => '',
			'label'   => __( 'Scarica il PDF', 'anello' ),
			'title'   => __( 'Allegato', 'anello' ),
		),
		$atts,
		'anello_pdf'
	);

	$rel = ltrim( (string) $atts['file'], '/' );

	if ( function_exists( 'anello_lang' ) && 'en' === anello_lang() ) {
		$rel_en = ltrim( (string) $atts['file_en'], '/' );
		if ( '' !== $rel_en && file_exists( get_template_directory() . '/' . $rel_en ) ) {
			$rel = $rel_en;
		}
	}

	if ( '' === $rel ) {
		return '';
	}

	$path = get_template_directory() . '/' . $rel;

	/* Rete di sicurezza: il contenuto salvato nel database può citare un PDF
	 * che è stato rinominato (per esempio perché è cambiata la data nel nome).
	 * In quel caso si cerca nel tema l'unico file con lo stesso nome "logico"
	 * ignorando il prefisso data, così il box non produce mai un 404. */
	if ( ! file_exists( $path ) ) {
		$fallback = anello_pdf_resolve_renamed( $rel );
		if ( '' !== $fallback ) {
			$rel  = $fallback;
			$path = get_template_directory() . '/' . $rel;
		}
	}

	$exists = file_exists( $path );
	$url    = anello_asset_url( $rel );
	$size   = $exists ? anello_human_filesize( filesize( $path ) ) : '';
	$name   = wp_basename( $rel );

	$out  = '<div class="pdf-download">';
	$out .= '<span class="pdf-download__icon" aria-hidden="true">&#128196;</span>';
	$out .= '<span class="pdf-download__body">';
	$out .= '<span class="pdf-download__title">' . esc_html( $atts['title'] ) . '</span>';
	$out .= '<span class="pdf-download__meta">' . esc_html( $name );
	if ( '' !== $size ) {
		$out .= ' &middot; PDF &middot; ' . esc_html( $size );
	}
	$out .= '</span>';
	$out .= '</span>';
	$out .= sprintf(
		'<a class="btn btn--pill pdf-download__link" href="%1$s" download>%2$s</a>',
		esc_url( $url ),
		esc_html( $atts['label'] )
	);
	$out .= '</div>';

	return $out;
}
add_shortcode( 'anello_pdf', 'anello_pdf_shortcode' );
