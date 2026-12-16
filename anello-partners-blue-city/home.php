<?php
/**
 * Pagina degli articoli (Impostazioni > Lettura > "Pagina degli articoli").
 *
 * WordPress, quando una pagina è impostata come pagina degli articoli, NON
 * esegue il template di pagina: usa home.php e, se manca, ripiega su index.php.
 * Senza questo file l'archivio "News e Studi di caso" perdeva il selettore
 * News / Studi di caso e tornava al vecchio elenco semplice.
 *
 * Il markup è lo stesso del template di pagina: vive in
 * inc/anello-news-archive.php.
 *
 * @package Anello
 */

get_header();

anello_news_archive_render();

get_footer();
