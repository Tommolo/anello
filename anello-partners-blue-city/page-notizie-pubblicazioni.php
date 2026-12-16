<?php
/**
 * Template Name: News e Studi di caso
 * Descrizione: archivio unico di notizie e studi di caso, con selettore
 * "News" (tutti i contenuti) e "Studi di caso" (solo i casi commentati).
 *
 * Il markup vive in inc/anello-news-archive.php, perché lo stesso elenco deve
 * comparire anche quando WordPress usa home.php: se la pagina è impostata come
 * "Pagina degli articoli" (Impostazioni > Lettura) il template di pagina non
 * viene eseguito e senza home.php i due pulsanti non comparirebbero.
 *
 * @package Anello
 */

get_header();

anello_news_archive_render();

get_footer();
