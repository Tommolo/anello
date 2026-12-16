=== Anello & Partners Blue ===
Contributors: tommaso-pierucci
Tags: legal, business, one-column, custom-menu, custom-logo, featured-images, translation-ready
Requires at least: 5.9
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 2.98.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Tema WordPress snello per studi legali e tributari, ispirato al sito Studio Anello (anello.it).

== Description ==

Tema monosezione multipagina con tutte le sezioni della homepage:

* Hero con testo e call to action
* Sedi (Roma, Milano, Perugia, Udine) con modal di dettaglio
* Aree di attività (11 aree giuridiche/fiscali)
* Statistiche animate (contatori)
* Professionisti (4 card)
* News e Studi di caso (loop degli articoli e archivio dei casi)
* Contatti con mappa OpenStreetMap e form di invio email (senza plugin)
* Footer multi-colonna e mailto

Tutti i testi principali (hero, statistiche, contatti, sedi) sono modificabili da
Aspetto > Personalizza > "Anello — Contenuti homepage". Aree di attività e
professionisti si modificano in functions.php (funzioni anello_practice_areas() e
anello_partners()).

* Logo: il logo "brand-anello-logo-una-riga" (anello.it) è incluso nel tema e mostrato di default in header e footer (nel footer in variante bianca). Puoi comunque caricare un Logo personalizzato da Aspetto > Personalizza > Identità del sito.
* Pagina dedicata "Aree di Attività" (template "Aree di Attività"): i dettagli non sono in home; il pulsante "Leggi" di ogni area rimanda alla propria sezione su questa pagina.
* Blog/Notizie: importa `Strumenti > Importa > WordPress` → `demo-notizie.xml` per caricare 6 articoli demo riscritti (categorie Notizie/Pubblicazioni) e le pagine "Notizie & Pubblicazioni" e "Aree di Attività".
* Sezione "News e Studi di caso" in stile anello.it: elenco con categoria, data e selettore News / Studi di caso.
* Archivio "News e Studi di caso": template dedicato con selettore News / Studi di caso, conteggio per gruppo, etichetta "Studio di caso" sulle card dei casi e banner di categoria (brand-anello-notizie-300x80.gif / brand-anello-pubblicazioni-300x80.gif), come sul vecchio sito. Il file demo-notizie.xml include ora 11 articoli demo.

== Installation ==

1. Nella bacheca WordPress vai su Aspetto > Temi > Aggiungi nuovo > Carica tema.
2. Seleziona il file ZIP del tema e premi "Installa ora".
3. Attiva il tema.
4. Vai su Aspetto > Menu e crea il menu principale (setta come "Menu principale"
   nella posizione mostrata).
5. Personalizza i contenuti in Aspetto > Personalizza > "Anello — Contenuti homepage".

Nota: le sezioni della home (hero, aree, professionisti, sedi, contatti) sono già
incluse in front-page.php e non richiedono pagine. I dettagli delle aree e l'elenco
notizie vivono su pagine dedicate: importa `demo-notizie.xml` (Strumenti > Importa >
WordPress, serve il plugin "WordPress Importer") per creare automaticamente le pagine
"Aree di Attività" (con template dedicato) e "Notizie & Pubblicazioni", oltre a 6
articoli demo. In alternativa crea a mano una pagina "Aree di Attività" con slug
`aree-di-attivita` e assegna il template "Aree di Attività", e una pagina "Notizie &
Pubblicazioni" da impostare in Impostazioni > Lettura come "Pagina degli articoli".

L'archivio "News e Studi di caso" funziona in tutte e due le configurazioni: con il
template "News e Studi di caso" assegnato alla pagina, oppure con la pagina impostata
come "Pagina degli articoli" (in questo caso lo rende `home.php`). Il selettore
News / Studi di caso compare in entrambi i casi.

== Changelog ==

= 2.98.0 =
* Corretto il menu principale e del footer: le voci puntano alle pagine reali (/studio/, /aree-di-attivita/, /professionisti/, /notizie/, /lavora-con-noi/, /contatti/) invece che agli anchor della home (#sedi, #aree, #professionisti, #notizie, #contatti).
* Slug canonici brevi per le pagine del tema: /notizie/, /professionisti/, /contatti/, /studio/ (con /lavora-con-noi/ e /aree-di-attivita/). I vecchi URL (/notizie-pubblicazioni/, /i-professionisti/, /sedi-e-contatti/, /chi-siamo/, /press-news/) vengono reindirizzati con 301 agli slug canonici; i profili restano raggiungibili anche via /i-professionisti/<slug>/.
* Le pagine del tema vengono create/aggiornate automaticamente al primo caricamento dopo l'aggiornamento (oltre che in admin e all'attivazione), così le voci del menu non portano più a 404 su installazioni aggiornate via ZIP.
* Footer: rimozione di eventuali segnaposto residui "cani e gatti" dai testi configurabili (descrizione studio, copyright, titoli) e nessun paragrafo vuoto quando la descrizione non è impostata.
* Aggiornati i link interni a Contatti e Professionisti nei template e la regola di rewrite dei profili.

= 2.97.0 =
* Nuovo articolo «Contributo unificato e disservizi ministeriali: i limiti dell’automatismo preclusivo alla luce di Corte cost. n. 137/2026» (15 dicembre 2026), in categoria Notizie, con la firma di Avv. Timoteo Pierucci, Associato. Quattro sezioni: il malfunzionamento dei servizi di pagamento del Ministero della Giustizia del 14–15 dicembre 2026 e la certificazione ex art. 196 quater disp. att. c.p.c.; la sentenza della Corte costituzionale n. 137/2026 (onere tributario salvo, meccanismo del cancelliere non conforme ma questione inammissibile per riserva al legislatore, § 14.1); l’inadempimento «ingiustificato» (§ 13.1), il bonifico sostitutivo ex art. 192, comma 1-sexies, d.P.R. 115/2002 e la rimessione in termini ex art. 153, comma 2, c.p.c.; il paradosso dei 43 euro e l’urgenza dell’intervento legislativo.
* Figura di apertura: «Iustitia» di Raffaello Sanzio (Stanza della Segnatura, Musei Vaticani), in ritaglio 4:3 a tutta colonna; la copertina delle card è un ritaglio 4:3 più stretto sulla figura.
* Versione inglese dell’articolo (titolo, occhiello, abstract, indice, testi, didascalie e box allegati) in \inc/articolo-137-en.html\ e due PDF in calce (6-12-15-contributo-unificato-disservizi-ministeriali.pdf\ e versione \-en.pdf\).
* Articolo registrato nella mappa delle copertine del tema (\nello_post_theme_cover()\) e nuovo modulo \inc/anello-articolo-137.php\ (seed idempotente, pubblicazione automatica alla data editoriale, firma, figura e filtri EN).

= 2.96.0 =
* Corretto il motivo per cui i due pulsanti "News" / "Studi di caso" non comparivano sul sito: quando la pagina è impostata come "Pagina degli articoli" in Impostazioni > Lettura, WordPress non esegue il template di pagina e usa `home.php` (o `index.php` come ripiego), che nel tema non c'erano. Il titolo della pagina cambiava, l'elenco restava quello vecchio. Ora il markup dell'archivio vive in un unico file condiviso, `inc/anello-news-archive.php`, richiamato sia da `page-notizie-pubblicazioni.php` sia dal nuovo `home.php`: l'elenco con il selettore compare in entrambe le configurazioni, con lo stesso identico aspetto.
* Aggiunto `home.php`: senza questo file l'archivio perdeva selettore, conteggi ed etichetta "Studio di caso" ogni volta che la pagina veniva usata come pagina degli articoli.
* Il titolo della hero dell'archivio viene letto dalla pagina impostata in Impostazioni > Lettura: nel contesto della pagina degli articoli il loop non è quello della pagina e `the_title()` restituiva il titolo del primo articolo.
* Ripulito l'URL: il parametro `?vista=` viene ora rimosso quando si torna a "News", invece di restare appeso all'indirizzo.

= 2.95.0 =
* Nuova sezione "Studi di caso", distinta dalle notizie: la pagina "Notizie & Pubblicazioni" diventa "News e Studi di caso" (stesso slug e stesso URL), con due pulsanti in testa all'elenco — "News" mostra tutti i contenuti, "Studi di caso" solo i casi commentati — e il conteggio di ciascun gruppo. Il filtro non ricarica la pagina, ricorda la scelta in `?vista=studi-di-caso` e funziona anche senza JavaScript (l'elenco completo resta visibile). La separazione è affidata alla nuova categoria `studi-di-caso`, creata automaticamente dal tema; le card dei casi portano un'etichetta verde "Studio di caso" sull'immagine.
* Nuovo studio di caso "Società miste e servizi pubblici: il socio ente locale non può essere «postergato» per inerzia nella riscossione del proprio credito verso la società partecipata" (10 dicembre 2026), in categoria Studi di caso, con la firma di Marcello Macaluso e Timoteo Pierucci. Cinque sezioni: il caso e la collocazione in postergazione, il quadro dell'art. 2467 c.c., il primo argomento del Tribunale (la volontà dell'ente non si forma per fatti concludenti), il secondo argomento (artt. 42, 183 e 191 T.U.E.L.) e le implicazioni operative. Il post è pubblicato subito: la data editoriale del documento è quella odierna.
* Scheda sinottica di apertura dello studio di caso (pronuncia, procedimento, questione, esito) con la nuova classe `.case-card`, presente anche nella versione PDF.
* Figura di apertura: l'"Allegoria del Buon Governo" di Ambrogio Lorenzetti (Palazzo Pubblico, Siena, 1338-1339), a tutta colonna; la copertina delle card è un ritaglio 4:3 sulle virtù e sul Buon Governo. L'affresco lega il tema del governo pubblico alle regole scritte che ne condizionano l'azione.
* Due PDF in calce a entrambe le versioni linguistiche: lo studio di caso (`2026-12-10-socio-pubblico-postergazione.pdf`, con versione `-en.pdf` per la lingua inglese) e il decreto del Tribunale (`2026-12-10-decreto-tribunale-postergazione.pdf`), allegato in italiano anche nella pagina inglese perché è un provvedimento e non viene tradotto. Il box allegati regge ora più documenti, con spaziatura dedicata e impilamento su mobile.
* Versione inglese dello studio di caso (titolo, occhiello, scheda, abstract, indice, testi, didascalie e box allegati) servita quando il sito è in inglese: la versione italiana resta salvata nel database, quella inglese vive in `inc/studio-caso-postergazione-en.html`.
* Nuovo modulo `inc/anello-studio-caso-postergazione.php` con seed idempotente, sincronizzazione della data e del contenuto alla versione del tema, copertina in libreria, autore editoriale e rinomina una tantum della pagina in "News e Studi di caso".
* Corretto il blocco della pubblicazione programmata: se il post veniva creato in stato `future` con l'orologio del sito ancora indietro rispetto alla data editoriale, restava programmato per sempre e non compariva nel sito (è quanto era accaduto all'articolo sulle accise). Ora un controllo non legato alla versione del tema, eseguito a ogni caricamento, porta il post in pubblicazione appena la data è raggiunta. Lo stesso controllo è stato aggiunto all'articolo sulle accise, che resta così pubblicabile senza interventi manuali.

= 2.94.0 =
* Nuovo articolo «Accise su GPL e gasolio nelle zone non metanizzate e insulari: i profili critici della distinzione tra riscaldamento d'ambiente e riscaldamento di processo» (30 novembre 2026), in categoria Notizie, con la firma di Marcello Macaluso e Lucio Orlando. Quattro sezioni: il dato normativo e la riserva di legge, il rapporto con il diritto dell'Unione europea, la *ratio* perequativa e le specificità territoriali, il meccanismo applicativo e la tutela del legittimo affidamento. Il post è programmato sulla data editoriale del documento e viene creato automaticamente alla prima visita.
* Figura di apertura dell'articolo: «An Iron Forge» di Joseph Wright of Derby (1772, Tate Britain), con la didascalia «Il fuoco della forgia non è mai stato acceso per scaldare la stanza: serviva a far fondere il ferro», che lega il calore del processo produttivo alla distinzione tra riscaldamento d'ambiente e riscaldamento di processo. Il dipinto è quasi quadrato e occupa l'intera colonna di testo (nuova classe `article-figure--landscape`); la copertina delle card è un ritaglio 4:3 ancorato in basso, sul ferro incandescente.
* Versione inglese dell'articolo (titolo, occhiello, abstract, indice, testi e didascalie) servita quando il sito è in inglese, con il PDF inglese nel box allegato: la versione italiana resta salvata nel database, quella inglese vive in `inc/articolo-accise-en.html`.
* PDF dell'articolo in italiano e in inglese (`assets/documenti/2026-11-30-accise-gpl-gasolio.pdf` e `-en.pdf`), composti con la carta intestata dello Studio: testatina con logo e rubrica, abstract e indice su fondo avorio, titoli di sezione in verde con numerazione dorata, piè di pagina con paginazione.
* Nuova area di attività «Diritto della privacy e protezione dei dati personali», aggiunta in fondo all'elenco delle dodici aree (testo, servizi e approfondimento in italiano e in inglese) con un'icona dedicata a forma di scudo.
* Profilo di Marco Marsella completato con il testo integrale del curriculum: il profilo si fermava a «Dottore Commercialista. Fa parte del team dello Studio Anello & Partners» (73 caratteri) mentre il CV descriveva studi, esperienza in Deloitte, ingresso in Studio nel 2022 e lingue. Il contenuto del CV è ora nel profilo, in italiano e in inglese.
* Rimossa la possibilità di scaricare i CV in PDF: la pagina personale non mostra più il pulsante «Scarica il curriculum» e i PDF non sono più inclusi nel tema. Le informazioni dei curricula vivono nel profilo di ciascun professionista.
* Fotografie del team aggiornate: otto ritratti sono stati rifotografati in Studio, scontornati e ricomposti su fondo bianco con la stessa inquadratura degli altri (testa al 16% dell'altezza, soggetto ancorato al bordo inferiore, 1200 × 1670 px).
* Camilla Gabriele non fa più parte dello Studio: rimossa dall'elenco dei professionisti, dalle biografie in inglese e dai file del tema.
* Nuovo articolo "Adeguati assetti ex art. 2086 c.c.: organizzare l'impresa per governare il rischio e prevenire la responsabilità" (23 novembre 2026), in categoria Notizie: firma degli autori, occhiello, figura di apertura con «La nave dei folli» di Hieronymus Bosch, abstract, indice navigabile con scroll-spy su quattro sezioni, box allegato con il PDF scaricabile. Il post viene creato automaticamente alla prima apertura della bacheca ed è programmato sulla data editoriale del documento: resta invisibile finché la data non arriva, poi WordPress lo pubblica da sé.
* Versione inglese dell'articolo (titolo, occhiello, abstract, indice, testi e didascalie) servita quando il sito è in inglese, con il PDF inglese nel box allegato: la versione italiana resta salvata nel database, quella inglese vive in `inc/articolo-2086-en.html`.
* Immagine di copertina dell'articolo: la tavola di Bosch è verticale (960 × 1792) e nelle card delle liste avrebbe sbilanciato la griglia, quindi la copertina è un ritaglio 4:3 sulla scena della barca (`news-anello-nave-dei-folli-bosch-copertina.jpg`), mentre nel corpo dell'articolo compare la tavola intera in larghezza ridotta (`article-figure--portrait`).
* `single.php`: l'immagine in evidenza non viene più stampata sopra il contenuto per tutti gli articoli lunghi con firma redazionale (prima il controllo era legato al solo shortcode `[anello_firma]`).
* `anello_post_theme_cover()`: la copertina "interna al tema" è ora gestita da una mappa slug → funzione, così ogni articolo in evidenza può avere la propria immagine senza toccare la funzione.
* Nuovo file `inc/anello-articoli-condivisi.php`: raccoglie gli elementi comuni agli articoli lunghi (shortcode `[anello_pdf]` e `anello_human_filesize()`). Prima vivevano nel modulo del solo articolo sul deadlock, con il rischio che la rimozione di quell'articolo rompesse il box PDF degli altri. Per gli articoli restano moduli separati (`inc/anello-articolo-deadlock.php`, `inc/anello-articolo-2086.php`), ciascuno con il proprio seed, la propria firma e la propria figura.

= 2.89.0 =
* Firma degli autori dell'articolo: le due icone sono ora incolonnate, Marcello Macaluso sopra e Timoteo Pierucci sotto, ciascuna con il nome ("Avv. ...") a fianco sulla stessa riga. Prima i nomi erano elencati a destra degli avatar, in un blocco di testo separato dalle foto.
* Ogni professionista è una riga cliccabile (foto + nome) che porta alla pagina personale: al passaggio del mouse la foto si solleva con anello dorato e il nome si sottolinea in oro. La colonna parte dal bordo sinistro, così la firma resta allineata all'occhiello e al testo.
* Firma in inglese allineata: "A cura di" diventa "By", stesso incolonnamento delle icone e prefisso "Avv." omesso (in inglese il titolo professionale non si usa davanti al nome). Anche la data diventa "updated on 2 November 2026".

= 2.88.0 =
* Hero "Notizie": ondine dorate come nelle altre sezioni e eyebrow categoria leggibile in bianco (la regola globale `a { color }` sovrascriveva il colore dello span, rendendo illeggibile "NOTIZIE" sul fondo blu). Su telefono le ondine mantengono la geometria e l'ampiezza del desktop, invece di essere rimpicciolite e riancorate in un angolo.
* Sottotitolo di apertura dell'articolo più grande e in colore teal (con filo dorato a sinistra), così si legge come un occhiello e non come un paragrafo qualsiasi.
* Firma degli autori dell'articolo in stile redazionale: avatar circolari sovrapposti con le foto dei due professionisti (Macaluso, Pierucci), etichetta "A cura di" e nomi su due righe ("Avv. Marcello Macaluso" / "Avv. Timoteo Pierucci") linkati alle pagine personali, con data di aggiornamento (shortcode `[anello_firma]`). Sostituisce la precedente riga testuale "Roma, ... · Avv. ..., Senior Partner · ...".
* Colonna "Autore" del post allineata agli indirizzi istituzionali `t.pierucci@anello.it` e `m.macaluso@anello.it` (usati se in redazione esistono gli utenti corrispondenti), invece dell'account tecnico usato per il seed.
* Copertina dell'articolo: «I giocatori di scacchi» (Les Joueurs d'échecs) di Honoré Daumier, 1867, usata come immagine in evidenza, importata una sola volta nella libreria media e mostrata nelle liste Notizie al posto del banner di categoria. Nel corpo compare una sola figura di apertura, con la citazione «Quando nessuno può prevalere sull'altro, la partita non avanza» e il credit dell'opera (shortcode `[anello_figura]`).
* Copertina dell'articolo letta direttamente dal tema: la card delle liste e i meta tag di condivisione usano il file `assets/images/news-anello-giocatori-scacchi-daumier.jpg`, senza passare per la libreria media. Se un articolo ha già una copertina importata in libreria e il file nel tema cambia, non viene più mostrata quella vecchia.
* Sostituzione automatica della copertina: se la foto nel tema cambia, alla prima apertura della bacheca il vecchio allegato viene eliminato e la nuova immagine reimportata (controllo su dimensione e data del file). Una copertina scelta a mano dalla redazione non viene mai sovrascritta.
* Card "Notizie e pubblicazioni", archivio e home: nuova misura `anello-card` (900 px di larghezza, altezza proporzionale, nessun ritaglio). La funzione `anello_card_thumbnail()` verifica che il rapporto della miniatura coincida con quello dell'originale e, se il sito genera miniature tagliate per via delle impostazioni Media, usa direttamente l'immagine originale. La copertina si vede sempre intera.
* Articolo "Società paritetiche e stallo decisionale" disponibile anche in inglese: quando il sito è impostato in inglese la pagina mostra titolo, occhiello, abstract, indice, tutte le otto sezioni e didascalie tradotti, con il PDF inglese scaricabile dal box allegato. La versione italiana resta salvata nel database; quella inglese vive in `inc/articolo-deadlock-en.html` e viene sostituita in fase di visualizzazione, così non ci sono due post da mantenere allineati.
* Shortcode `[anello_pdf]` con nuovo attributo `file_en`: in lingua inglese propone il PDF in inglese (se presente), altrimenti ricade su quello italiano.
* Firma degli autori: le due foto dei professionisti non sono più sovrapposte, ma affiancate con uno spazio regolare (12 px su desktop, 10 px su telefono). Prima il secondo avatar si sovrapponeva al primo coprendone una parte.
* Meta tag Open Graph e Twitter Card: l'immagine di condivisione è quella in evidenza del post (la copertina della card), non la prima immagine del corpo. Prima LinkedIn mostrava la foto dell'autore nella firma. Disattivati automaticamente se è attivo un plugin SEO.
* Interazioni dell'articolo: alone dorato che segue il cursore sull'abstract, voci dell'indice con cursore luminoso e voce attiva animata, filo dorato che si estende sui titoli di sezione, riflesso e icona pulsante sul pulsante PDF, zoom delle foto nella firma, comparsa morbida dei blocchi. Tutto disattivato con `prefers-reduced-motion` e sui dispositivi touch.
* Testo del box allegato semplificato: rimosso il titolo "Allegato" e la precisazione "con gli stessi contenuti della pagina".

= 2.82.0 =
* Asset grafici con nomi univoci (prefissi `team-anello-`, `sede-anello-`, `brand-anello-`, `studio-sede-anello`): foto dei professionisti, immagini delle sedi, loghi e banner di categoria non possono più essere confusi con i file caricati nella libreria media di WordPress. I file vivono in `assets/images/` del tema e sono referenziati solo da codice del tema.
* Articolo "Società paritetiche e stallo decisionale" in categoria Notizie: indice navigabile con scroll-spy, abstract in corsivo, banda metadati, titoli di sezione numerati, link "torna all'indice" per ogni sezione e box allegato PDF scaricabile (shortcode [anello_pdf]). Il post viene creato automaticamente alla prima apertura della bacheca e riallineato quando cambia il partial HTML. Il seed è auto-riparante: se il post non esiste (o è finito in stato `future`), viene ricreato; in bacheca compare un avviso con il pulsante "Crea articolo ora" quando serve un intervento manuale.

= 2.81.0 =
* Path allineati al sito ufficiale anello.it (per sostituzione 1:1 del sito): slugs delle pagine auto-creati dal tema ora sono `studio` (Lo Studio, ex `chi-siamo`), `i-professionisti` (ex `professionisti`, incluse le pagine individuali `/i-professionisti/<nome>/`), `notizie-pubblicazioni` (ex `press-news`), `sedi-e-contatti` (ex `contatti`); invariati `aree-di-attivita` e `lavora-con-noi`. Rimosso l'item "Press & News" duplicato da demo-notizie.xml (collideva con lo slug `notizie-pubblicazioni` all'import). Le pagine esistenti ricevono sempre il template corretto alla (ri)attivazione (prima solo in creazione).

GO-LIVE su installazione esistente (anello.it):
1. NON importare `demo-notizie.xml`: gli articoli esistono già, l'import creerebbe duplicati.
2. Alla attivazione del tema le 6 pagine dedicate ricevono automaticamente i template del tema; verificare che gli slug corrispondano (rinominare a mano se necessario).
3. Mettere in bozza o cestinare le pagine `Blog` e `Projects` ereditate dal tema precedente (URL senza equivalente, andranno in 404 puliti insieme a /portfolio/*).

= 2.80.0 =
* RIPRISTINO "come prima": rimossi i CPT e i sistemi di seed (aree/professionisti/notizia) che causavano sezioni impostate male. Contenuti tornati gestiti da codice statico; notizie/pubblicazioni via categorie (post) e import demo-notizie.xml.


= 2.79.0 =
* Contenuti SEMINATI nel pannello WP alla (ri)attivazione: 11 Aree di Attività (con testo breve, esteso, servizi, icona), 20 Professionisti (nome, bio IT/EN, ruolo, iniziali, gruppo), e un articolo di esempio per Notizie e per Pubblicazioni (solo se le categorie sono vuote). Rimosso il post di default "Hello world!".

= 2.78.0 =
* Template modificabile da WordPress: registrati i Custom Post Type "Aree di Attività" (menu/bacheca: titolo, testo breve, testo esteso, servizi, icona) e "Professionisti" (nome, ruolo, iniziali, bio EN, gruppo, foto in evidenza). Se il CPT ha contenuti pubblicati vengono usati al posto dei dati di default (fallback automatico ai contenuti attuali finché non ne crei).

= 2.77.0 =
* Hero: la riga corsiva si illumina PAROLA PER PAROLA al passaggio (es. "nel" si accende solo "nel"); ridotto il vuoto tra Aree di Attività e "Le nostre sedi" (fascia statistiche compattata).

= 2.76.0 =
* Colore principale cambiato da teal blu a NERO (colore di sfondo del video loop2-anello): aggiornate variabili palette (navy/teal/teal-2/teal-3), gradienti, overlay e link in tutte le sezioni. Accento oro invariato.

= 2.75.0 =
* Video hero: sostituito con loop2-anello.mp4 (salvato come assets/video/loop-home.mp4, usato di default in loop).

= 2.74.0 =
* Hover "testo che diventa bianco" (ispirazione aixor): voci del menu su sfondo teal con testo bianco al passaggio; card delle aree di attività che si scuriscono (navy) con titolo/testo/Leggi che diventano bianchi; aggiunto stile .btn--gold (testo bianco, hover teal) usato da 404 e ricerca.

= 2.73.0 =
* Career/Lavora con noi: rimossa la ripetizione (il contenuto della pagina, auto-generato, veniva riprodotto sotto l'intro "Cosa cerchiamo").

= 2.72.0 =
* Ondine verticali della sezione Career: più vicine tra loro (passo 120px, 12 linee) e meno sbiadite (opacità aumentata, soprattutto le verticali).

= 2.71.0 =
* Onde (sezioni con linee a onda): al passaggio del cursore si muovono di più (animazione accelerata + leggero ingrandimento) e si illuminano (chiare/brillanti); il click non le attiva più (resta solo per le curve).

= 2.70.0 =
* Decor "misto": ogni sezione ha uno stile e un'intensità di ondulazione propri:
  - Lo Studio (Chi Siamo): curve concentriche, ondulate (wavy);
  - Aree di Attività: linee a onda orizzontali, medie;
  - I Professionisti: curve concentriche, poco ondulate (soft);
  - Contatti: linee a onda orizzontali, molto ondulate (wavy);
  - Press & News: curve concentriche, medie;
  - Lavora con noi: linee a onda verticali, poco ondulate (soft).
* `anello_curves()` estesa con $style (curves/waves) e $intensity (soft/med/wavy); aggiunti keyframes soft/wavy per curve e onde. Hover e click (luccichio/agitazione/espansione) mantenuti.

= 2.69.0 =
* Rimossa la barra menu fissa: header tornato normale (scorre con la pagina).

= 2.68.0 =
* Hero: la riga corsiva ("nel diritto d'impresa complesso") ora si illumina al passaggio del cursore (bianca + bagliore + leggero ingrandimento).

= 2.67.0 =
* Menu: header reso FISSO (position: fixed) così resta sempre in alto durante lo scroll; aggiunto padding-top al body e scroll-margin alle sezioni con ancora per compensare (incl. admin bar).

= 2.66.0 =
* Career/Lavora con noi: layout fianco a fianco (testo "Opportunità/Cosa cerchiamo" a sinistra, form candidatura a destra), non più sopra/sotto.

= 2.65.0 =
* Pagina Notizie & Pubblicazioni ridisegnata in stile "notch": selettore a pillola Notizie / Pubblicazioni in cima; sotto ogni sezione i filtri All / Notizie / Pubblicazioni che filtrano gli articoli della griglia (con banner per categoria).

= 2.64.0 =
* Career/Lavora con noi: il blocco "Opportunità / Cosa cerchiamo" è stato spostato in alto, a tutta larghezza e centrato, subito sotto l'hero; il form candidatura resta sotto, centrato.

= 2.63.0 =
* "Press & News" rinominato "Notizie & Pubblicazioni" (menu, home, traduzioni EN "News & Publications"). La pagina ha due sezioni distinte: "Notizie" e "Pubblicazioni", che raccolgono articoli dalle categorie corrispondenti includendo anche le vecchie etichette (News/Press/All/Uncategorized). Le categorie Notizie e Pubblicazioni vengono create automaticamente all'attivazione.

= 2.62.0 =
* Lingua EN: aggiunte traduzioni mancanti (Associati/Associate, Indice delle aree, Nessun articolo), valori di Chi Siamo in inglese, testo contenuto della pagina Contatti in inglese in EN.
* Hero: sostituita l'animazione della riga corsiva (niente più background-clip che rendeva la lettera illeggibile) con un bagliore pulsante; icona mappa corretta (pin).

= 2.61.0 =
* Altre animazioni: header che si compatta allo scroll (più ombra), effetto ripple sui pulsanti, back-to-top con anello di avanzamento (riempimento percentuale), contatori con leggero overshoot/balzino. Rispettano prefers-reduced-motion.

= 2.60.0 =
* Footer rivisto: colonna "Navigazione" ora mostra le voci della barra menu anche senza menu assegnato (fallback), colonna "Contatti" con link reali (Sedi e contatti, Career), Privacy Policy che apre l'informativa cookie. Traduzione EN "Offices & Contacts".

= 2.59.0 =
* Contatori animati anche nelle statistiche "Sedi / Aree di attività / Associati" della pagina Lo Studio (Chi Siamo) e Aree di Attività: partono da 0 e salgono al valore (4/11/4) quando entrano in vista.

= 2.58.0 =
* Aggiunte le linee decorative (curve) anche all'hero della pagina del singolo professionista, come nelle altre sezioni.

= 2.57.0 =
* Fix lingua: le bio dei professionisti tornano in ITALIANO quando è selezionata la lingua italiana (anello_bio_en restituisce l'inglese solo in EN).

= 2.56.0 =
* Più animazioni dinamiche: contatori con anello pulsante e default numerici (4/500/11/4) così si vedono muovere; scintillio sulla riga corsiva dell'hero; reveal "pop" con scala; icone aree che ruotano al hover; linea dorata che cresce sotto gli eyebrow; parallasse leggero a scorrimento delle linee decorative (rispetta prefers-reduced-motion).

= 2.55.0 =
* Homepage: sopra la griglia delle aree aggiunta l'intestazione "Aree di Attività" (eyebrow Competenze + titolo + sottotitolo), seguita dalle mini-card.

= 2.54.0 =
* Lingua EN: tradotte anche le biografie complete dei professionisti (Partners, Associates, Of Counsel, Paralegal) e le anteprime nelle mini-card; EN attive nella pagina /professionisti e nella pagina del singolo professionista.

= 2.53.0 =
* Homepage: rimossa la sezione/tab "Sector focus", resta solo la griglia "Aree di attività" (senza switcher).

= 2.52.0 =
* Agitazione delle curve al click resa più calma: wiggle più dolce (±1.2° rotazione, scale ±2%) e più lento (1.2–1.6s), morph rallentato.

= 2.51.0 =
* Menu: voci su una sola riga (white-space nowrap, niente "Lo / Studio" spezzati). Aggiunto segnatore della sezione attiva: la voce del menu corrente resta evidenziata da una linea dorata sotto (attribuito al menu di fallback via current-menu-item, incluse le pagine dei singoli professionisti).

= 2.50.0 =
* Curve decorative come in animated-curved-lines.html (le 9 ellissi concentriche) in tutte le sezioni: spessore PROGRESSIVO (esterna più spessa 6px → interna più fine 1px), movimento a ondina (morph+drift calmo 18-30s), luccichio al passaggio (ogni curva si illumina in sequenza) e agitazione al click (turbinio/wiggle veloce). Orientate per sezione (score dei corner).

= 2.49.0 =
* Home: sotto "Scorri" aggiunto un ticker di notizie a scorrimento (come il sottotitolo di un TG / Orsingher): etichetta "News in evidenza" + articoli che corrono in ciclo continuo, con hover e preferisce animazioni ridotte.

= 2.48.0 =
* Lingua: dropdown carino con bandierine (SVG IT/EN) al posto della scritta it/EN.
* Cookie: informativa estesa e formale — banner con "Cookie Policy" che apre una modal con tipologie di cookie, tabella (nome/durata/descrizione), assenza cookie di profilazione, diritti utente e pulsanti "Solo necessari"/"Accetta tutti".

= 2.47.0 =
* Linee di decorazione: Career con linee verticali che scendono; tutte le linee a spessore progressivo (5.5→0.7px). Ripristinato il decor a linee (rimossi gli anelli concentrici).

= 2.46.0 =
* Ritornate le curve concentriche come in animated-curved-lines.html (le 9 ellissi che si trasformano e derivano), dorate, con movimenti calmi, orientate per sezione (alto-sx Lo Studio, alto-dx Aree, basso-dx Professionisti, basso-sx Contatti, alto-sx Press & News, alto-dx Career). Al passaggio del cursore le curve si illuminano. Rimosse le linee a onde orizzontali/verticali.

= 2.45.0 =
* Linee personalizzate per sezione (posizione + orientamento): Lo Studio (verticali, alto-sx), Aree di Attività (orizzontali, alto-dx), Professionisti (verticali, basso-dx), Contatti (orizzontali, basso-sx), Press & News (verticali, alto-sx), Lavora con noi / Career (orizzontali, alto-dx). Sempre con spessore graduale (5→1.6px) e animazioni (illuminazione singola, movimento, espansione alla pressione).

= 2.44.0 =
* Ondine: al passaggio del cursore ogni linea si illumina singolarmente (in sequenza, con bagliore) continuando a muoversi; alla pressione (click/tenuta) le linee si espandono. Dimensioni già graduali (5→0.8px). Rimossa la scia su tutta la sezione.

= 2.43.0 =
* Rimossi gli anelli/curve concentriche in secondo piano: resta solo il decor delle linee ORIZZONTALI (ondine in rilievo con spessore graduale 5→0.8px).

= 2.42.0 =
* Ondine: solo ondine ORIZZONTALI in rilievo (una per linea, singola curva marcata), spessore graduale dalla prima spessa (5px) all'ultima sottile (0.8px), in tutte le sezioni con decor.

= 2.41.0 =
* Ondine: una sola ondina in rilievo per linea (niente doppia curva), spessore graduale (5→0.8px) e alternanza sezioni verticali/orizzontali: verticali su Chi Siamo, Professionisti, Press & News; orizzontali su Aree di Attività, Contatti, Lavora con noi.

= 2.40.0 =
* Ondine verticali con spessore graduale: dalla prima più spessa (5px) fino all'ultima sottile (0.8px), con degradé di grammatura lungo la sezione.

= 2.39.0 =
* Email dei form contestualizzate: l'email indica ora il sito (nome + URL), il modulo di provenienza (contatti / Aree di Attività / Lavora con noi), la data/ora di invio, i dati del mittente e la chiusa automatica "Email generata automaticamente dal sito...". Ogni form manda un campo nascosto del tipo.

= 2.38.0 =
* Rimosso l'SMTP dal tema (non più configurabile in Personalizza): i form integrati restano con destinatario pierucci.tommaso@gmail.com e inviano tramite wp_mail (per il locale servono plugin SMTP esterni es. WP Mail SMTP, come per qualsiasi form WP).

= 2.37.0 =
* Form: destinatario impostato su pierucci.tommaso@gmail.com (campo modificabile in Personalizza).

= 2.36.0 =
* Aree di Attività: rimossa la sezione ridondante (riepilogo delle aree dal contenuto della pagina) che duplicava l'accordion.

= 2.35.0 =
* Ondine verticali più ondulate (doppia onda, ampiezza maggiore, più visibili).

= 2.34.0 =
* Lingua EN: esteso il dizionario di traduzione a tutte le stringhe dei template (sottotitoli e titoli delle pagine, sezioni Professionisti/Aree/Press&News/Contatti, form candidatura con campi e placeholders, 404, posizioni mappa, messaggi form). Ora in EN si traduce l'interfaccia, le sezioni, le pagine interne (e i contenuti lunghi di Chi Siamo); restano in italiano i testi lunghi generati dai dati (biografie dei professionisti, dettagli/elenchi delle aree, articoli), come evidenziato.

= 2.33.0 =
* Ondine: rimosse le onde a tratteggio; aggiunte onde VERTICALI (linee a onda verticali, dorate, animate). Click sulle ondine/curve di una sezione: le animazioni diventano più intense.

= 2.32.0 =
* Cookie: tastino "Cookie Policy" nel footer (e nel banner) per richiamare l'informativa; banner riapribile. Lingua EN: persistenza corretta via cookie impostato su init — la lingua resta tradotta navigando di sezione in sezione; Chi Siamo mostra il testo inglese in EN.

= 2.31.0 =
* Correzioni caratteri: rimosso il BOM UTF-8 da front-page.php e riscritto il file in UTF-8 corretto (erano comparsi caratteri "leggi male" su tagli/pulsanti). Verificato su tutti i file: nessun BOM né mojibake.

= 2.30.0 =
* Curve dorate (tutte in oro) con forme per orientamento (circolari, ovale-allungate, verticali) + nuovo motivo ondulato di linee a onda con spessore variabile (6/3.5/2/1 px) dorate e animate (flusso di tratteggio) lungo il bordo delle sezioni con curve (Chi Siamo, Aree, Professionisti, Contatti, Press & News, Lavora con noi).

= 2.29.0 =
* Banner cookie: formale e poco invadente (in fondo, card), solo cookie tecnici, con animazioni JS (slide+fade), pulsante "Accetta" e link "Cookie Policy"; scelta salvata via cookie (365 gg).
* Lingua EN: migliorata la traduzione dei contenuti — titoli delle pagine interne (The Firm, Practice Areas, Professionals, Press & News, Career, Contact), testo completo di "Lo Studio" in Chi Siamo e intro Professionisti in inglese (in aggiunta a menu/hero/intro/aree/label già tradotti).

= 2.28.0 =
* Curve animate (come Lavora con noi) solo come sfondo degli hero di: I Professionisti, Aree di Attività, Chi Siamo/Lo Studio, Contatti, Press & News. Rimosse dalla homepage (sezioni tornate pulite; rimossi anche i blob dagli hero delle pagine).

= 2.27.0 =
* Curve animate più calme e leggere: morph molto sottile (±1.5° rotazione, scale quasi impercettibile), drift ridotto a pochi pixel e animazioni rallentate (18-30s) per un effetto "ondina leggera" in tutte le sezioni della home e in Lavora con noi.

= 2.26.0 =
* Curve animate diverse per ogni sezione della homepage (solo frontespizio): come in Lavora con noi, ogni sezione ha 9 ellissi concentriche in morph+drift ma con colore e angolo differenti — Lo Studio (oro, alto-sx), Aree di Attività (teal, alto-dx), Riconoscimenti (terracotta, alto-dx), Sedi (oro, basso-sx), Professionisti (terracotta, basso-dx), Press & News (teal, alto-sx), Contatti (terracotta, basso-sx). Rimosse le linee/blob dalle sezioni della home sostituite dalle curve.

= 2.25.0 =
* Lavora con noi / Career: sostituite le linee con le "curve animate" dell'html di riferimento — 9 ellissi concentriche terracotta (#A66D56) nell'angolo in basso a destra che si deformano (morph) e derivano lentamente. Solo in questa sezione.

= 2.24.0 =
* Cambio lingua IT/EN funzionante: i tasti "it"/"EN" nell'header cambiano la lingua (parametro ?lang, persistente via cookie). In EN si traduce l'interfaccia (menu, titoli, pulsanti, form, footer), l'hero/intro, le statistiche e i titoli+testi brevi delle Aree di Attività (praticamente tutte via dizionario gettext + filtri theme_mod). I contenuti lunghi (biografie, articoli) restano IT.

= 2.23.0 =
* Lavora con noi / Career: nuove linee di design multi-design animate (SVG): onde a S (oro e terracotta) che fluiscono, linee sottili curve/topografiche, diagonali tratteggiate, archi e cerchi concentrici dorati — movimento con flusso di tratteggio e deriva lenta. Restano solo qui (altre sezioni senza linee).

= 2.22.0 =
* Linee di design animate SOLO nella sezione "Career / Lavora con noi" (hero della pagina lavora-con-noi): dritte terracotta/gold che scorrono. Rimosse le linee da tutte le altre sezioni (restano solo i blob animati, come richiesto).

= 2.21.0 =
* Linee di design diverse per ogni sezione, con colori diversi ispirati all'SVG di riferimento (incluso il terracotta #A36D57): onde dorate (intro/Lo Studio), diagonali teal (Aree di Attività), griglia oro (Sedi), onde teal (Riconoscimenti), onde terracotta (Professionisti e team in Chi Siamo), puntini teal (Press & News), anelli concentrici oro (Contatti), diagonali oro (Aree in dettaglio). Anche l'hero di ogni pagina interna ha un pattern/colore dedicato.

= 2.20.0 =
* Linee di design animate dietro ogni sezione: griglia di linee sottili (oro/teal o bianco sugli hero) che scorrono lentamente (animation background-position). Applicata automaticamente a tutte le sezioni (white/soft) e a tutti gli hero delle pagine interne (Chi Siamo, Aree, Professionisti, Press & News, Lavora con noi, Contatti, singolo professionista). Rispetto di prefers-reduced-motion.

= 2.19.0 =
* Sfondi dinamici a blob organici animati (ispirati al design del sito di riferimento): blob teal/oro sfocati che si muovono e mutano forma (animation) in Aree di Attività, Professionisti, Press & News e Contatti in home; blob animati anche nell'hero di tutte le pagine interne. Rispetto di prefers-reduced-motion.

= 2.18.0 =
* Pagina /professionisti: tutte le mini card (foto/monogramma + nome + ruolo + anteprima breve + "Leggi di più") per tutti i 20 professionisti, raggruppate per Partners, Associates, Of Counsel e Paralegal. La biografia completa resta nella pagina individuale /professionisti/<nome>/.

= 2.17.0 =
* Sezione dedicata "Professionisti" all'URL /professionisti (slug dedicato, come aree-di-attivita); pagine individuali sotto /professionisti/<nome>/. Rimossi i riferimenti a /i-professionisti e all'ancora #professionisti. L'autocreazione alla (ri)attivazione genera la pagina col nuovo slug.

= 2.16.0 =
* Professionisti: ogni minicard in home mostra ora la breve descrizione (anteprima, come la sezione "Partners (anteprima)" del .md, max 3 righe) e "Leggi di più" porta alla biografia completa nella pagina dedicata /professionista/<nome>/ (come la sezione "Partners" completa del .md).

= 2.15.0 =
* Aree di attività: sostituiti i numeretti con icone SVG coerenti al tema (tratto sottile, teal/oro) specifiche per ogni area — in home e nell'accordion della pagina Aree (la card si colora al passaggio/apre). Icone: briefcase (societario), percent (tributario), euro (bancario), merge (ingegneria), colonne (fondazioni), edificio pubblico (pubblico economia), documento (amministrativo), foglia (ambientale), persone (privato), globo (internazionale), bilancia (contenzioso).

= 2.14.0 =
* Pagina dedicata per ogni professionista (/professionista/<nome>/): foto (o monogramma), ruolo e biografia completa. Le 4 mini-card in home (e le card della pagina Professionisti) ora mostrano "Leggi di più →" che rimanda alla pagina del singolo avvocato. Richiede riattivazione del tema (o salvataggio dei permalink) per attivare la regola URL.

= 2.13.0 =
* Home riorganizzata a "rimandi brevi": ogni sezione ha un richiamo sintetico che porta alla pagina dedicata (come Aree di Attività → "Leggi"). Ricomparsi in home, in forma teaser: I Professionisti (minicard nome+ruolo + "Tutti i professionisti") e Press & News (3 notizie recenti + "Tutte le novità"); aggiunto "Scopri lo studio" nella intro. I dettagli vivono nelle pagine dedicate.

= 2.12.0 =
* Contenuti allineati integralmente ad anello.it-scraped.md:
  - Professionisti: biografie COMPLETE (estratte dal .md) per i 4 Partners, 10 Associates, 5 Of Counsel e 1 Paralegal (in functions.php);
  - demo-notizie.xml rigenerato con i 21 articoli reali ("Lettere di Informazione" / articoli) tratti dalla tabella del .md, con data, categoria e link PDF, più le 6 pagine interne (Aree di Attività, Press & News, Professionisti, Lo Studio, Lavora con noi, Notizie & Pubblicazioni).

= 2.11.0 =
* Professionisti e Press & News rimossi dalla homepage: restano esclusivamente come sezioni dedicate (pagine "Professionisti" e "Press & News"), raggiungibili dal menu, come Aree di Attività. Rimosso anche il ticker "Featured articles" dall'hero. La home ora ha: hero, intro, aree di attività, riconoscimenti, statistiche, sedi, contatti.

= 2.10.0 =
* Mini-mappa della via per ogni sede: nel modal che si apre dalle card/links Sedi è mostrata una piccola mappa Google dell'indirizzo; nella pagina Contatti ogni sede ha mappa + link "Indicazioni stradali".

= 2.9.0 =
* Contenuti riscritti seguendo anello.it-scraped.md: aree di attività con testo reale ed elenchi "Servizi" (resa a fisarmonica in due colonne); pagina Professionisti ampliata con organico completo (Partners, Associates, Of Counsel, Paralegal) e intro dello studio; form "Lavora con noi" completato (data di nascita, città, telefono, università, abilitazione, lingue, GDPR) con email estesa dal gestore.

= 2.8.0 =
* Generato il documento "anello-contenuti.pdf" (in Repo_Enel) con i contenuti di tutte le sezioni di anello.it, poi applicati al tema: testo completo di "Lo Studio" nella pagina Chi Siamo; nuova pagina "Lavora con noi / Career" (slug lavora-con-noi) con contenuti reali e form candidatura (creata automaticamente all'attivazione con template dedicato).

= 2.7.2 =
* Pagina "Aree di Attività" sistemata: introdotta intro con mission dello studio e statistiche (sedi/aree/associati), indice "Esplora le aree" a pill, accordion approfondimenti.
* Sezioni riempite con i contenuti di anello.it: biografie complete dei professionisti (Pietro Anello, Maria Grazia Corvaglia, Roberto Salvati, Marcello Macaluso) e testi della mission.

= 2.7.1 =
* Professionisti: sezione dedicata automatica. Alla prima attivazione il tema crea la pagina "Professionisti" (slug i-professionisti, template dedicato con griglia e foto). In home la sezione "I professionisti" ora ha il pulsante "Tutti i professionisti" che rimanda alla pagina; voce nel menu di default già prevista.

= 2.7.0 =
* Allineamento alle sezioni e al design del sito di riferimento (Orsingher): nuove pagine dedicate e curate con template automatici per slug —
  - `chi-siamo` (Lo Studio): missione + valori + team in evidenza + CTA;
  - `aree-di-attivita`: hero con chip, indice e accordion approfondimenti;
  - `i-professionisti`: griglia professionisti con foto;
  - `contatti`: info + mappa + form e sedi dettagliate.
* Menu di default allineato: Lo Studio / Aree di Attività / Professionisti / Press & News / Career / Contatti (con fallback alle sezioni di home se le pagine non esistono ancora).

= 2.6.0 =
* Sezione dedicata "Press & News" nel menu: alla prima attivazione il tema crea automaticamente la pagina "Press & News" (slug press-news, template "Notizie & Pubblicazioni") e un articolo di esempio idempotente. Viene inoltre fornito un menu di fallback con le voci Home / Chi Siamo / Aree di Attività / Press & News / Contatti.

= 2.5.0 =
* Aree di Attività: sezione con tutte le aree cliccabili e approfondibili — card intere cliccabili in home e pagina "Aree di Attività" a fisarmonica (accordion) con apertura da ancoraggio.
* Notizie & Pubblicazioni: pagina arricchita con altri articoli demo ispirati ai contenuti del vecchio sito (Articolo corriere, D.L. 119/2018 – L. 136/2018, Legge di Bilancio 2018, Imposta sulle transazioni finanziarie) — 16 articoli demo totali nel file demo-notizie.xml.

= 2.4.0 =
* Hero: video più in evidenza (overlay più leggero ed effetto Ken Burns di zoom lento); ingresso animato di titolo/CTA e mouse indicatore di scroll.
* Più animazioni: barra di avanzamento scroll, pulsante "torna su", reveal con direzioni e stacco sequenziale (stagger) su aree/sedi/professionisti/notizie, parallasse leggero sugli anelli, sottolineatura animata nel menu, effetto shine sui pulsanti, palpitazione nei riconoscimenti. Rispetto di prefers-reduced-motion.

= 2.3.1 =
* Hero: aggiunto il video in loop (assets/video/loop-home.mp4) mostrato di default sotto il titolo "Soluzioni concrete". Opzione in Personalizza per disattivarlo e tornare all'animazione ad anello.

= 2.3.0 =
* Aggiunta l'area "Pubblicazioni" in stile anello.it: nuovo template di pagina "Notizie & Pubblicazioni" con filtro All/Notizie/Pubblicazioni e banner di categoria (gif 300x80 per Notizie e Pubblicazioni, riprese dal sito originale).
* Aggiunti al file demo-notizie.xml nuovi articoli "Pubblicazioni" riscritti (fatturazione elettronica, NPL, bail-in e previdenza, Gruppo IVA, incentivi agli investimenti).

= 2.2.0 =
* Aggiunto il logo (logo-una-riga.png) mostrato al posto di monogramma/testo in header e footer.
* Home alleggerita: i dettagli delle aree sono spostati nella pagina dedicata "Aree di Attività" (template "Aree di Attività"); il pulsante "Leggi" rimanda alla sezione specifica della pagina.
* Aggiunto file di importazione demo-notizie.xml con articoli del blog riscritti (recuperati dalla sezione Notizie & Pubblicazioni di anello.it) e le pagine interne.

= 2.1.0 =
* Hero: video di sfondo in loop (URL da Personalizza) oppure animazione ad anello decorativa.
* Professionisti: foto caricabili da Personalizza "Professionisti — foto" (monogramma come fallback).
* Nuova sezione dedicata "Le aree di competenza in dettaglio": ogni area con testo esteso, aperta dal pulsante "Leggi" (ispirata ai contenuti anello.it).

= 2.0.0 =
* Restyling completa in stile Orsingher: palette teal scuro, font Inter, hero a piena pagina con ticker "Featured articles", switcher Aree di attivita / Sector focus, Press & News, riconoscimenti, sedi, professionisti e contatti.
* Monogramma "A" come logo al posto dell'anello "O".
* Nuovi campi Personalizza: sottoriga hero, sezione intro.

= 1.0.0 =
* Prima release del tema.

