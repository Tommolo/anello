/**
 * Navigazione degli articoli lunghi: indice attivo durante lo scorrimento e
 * scroll morbido con offset per l'header fisso.
 *
 * - Indice cliccabile con scroll morbido e offset per l'header fisso.
 * - Scroll-spy: evidenzia la sezione visibile nell'indice.
 *
 * Lo script non fa nulla se la pagina non contiene l'indice dell'articolo:
 * vale per tutti gli articoli con indice (deadlock, adeguati assetti ex
 * art. 2086 c.c. e quelli che verranno).
 */
(function () {
	'use strict';

	var index = document.querySelector('.article-index');
	if (!index) {
		return;
	}

	var links = Array.prototype.slice.call(index.querySelectorAll('a[href^="#"]'));
	if (!links.length) {
		return;
	}

	var map = {};
	var targets = [];

	links.forEach(function (link) {
		var id = link.getAttribute('href').slice(1);
		var section = document.getElementById(id);
		if (!section) {
			return;
		}
		map[id] = link;
		targets.push(section);
	});

	if (!targets.length) {
		return;
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Offset = altezza reale dell'header fisso, con un margine di respiro. */
	function headerOffset() {
		var header = document.querySelector('.site-header');
		var h = header ? header.getBoundingClientRect().height : 0;
		return h + 24;
	}

	/* Scroll morbido con compensazione dell'header (ed equilibrio per i link
	 * dell'indice: non si affida solo a scroll-margin, che non copre Safari). */
	index.addEventListener('click', function (event) {
		var link = event.target.closest ? event.target.closest('a[href^="#"]') : null;
		if (!link) {
			return;
		}

		var id = link.getAttribute('href').slice(1);
		var section = document.getElementById(id);
		if (!section) {
			return;
		}

		event.preventDefault();

		var top = section.getBoundingClientRect().top + window.pageYOffset - headerOffset();
		window.scrollTo({
			top: Math.max(0, top),
			behavior: reduced ? 'auto' : 'smooth'
		});

		if (history.replaceState) {
			history.replaceState(null, '', '#' + id);
		}

		/* Il focus va alla sezione per l'accessibilità da tastiera. */
		if (!section.hasAttribute('tabindex')) {
			section.setAttribute('tabindex', '-1');
		}
		section.focus({ preventScroll: true });
	});

	function setActive(id) {
		links.forEach(function (link) {
			link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
		});
	}

	/* Scroll-spy: la sezione attiva è l'ultima il cui inizio è sopra la linea
	 * di lettura (1/3 del viewport). Più affidabile di IntersectionObserver
	 * con sezioni di lunghezza molto diversa. */
	var ticking = false;

	function update() {
		ticking = false;

		var line = window.pageYOffset + headerOffset() + (window.innerHeight * 0.25);
		var current = targets[0];

		for (var i = 0; i < targets.length; i++) {
			if (targets[i].getBoundingClientRect().top + window.pageYOffset <= line) {
				current = targets[i];
			} else {
				break;
			}
		}

		if (current && current.id) {
			setActive(current.id);
		}
	}

	function onScroll() {
		if (ticking) {
			return;
		}
		ticking = true;
		window.requestAnimationFrame(update);
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll, { passive: true });
	update();

	/* ---------------------------------------------------------------
	 * Interazioni: alone dorato che segue il cursore sull'abstract e
	 * lieve inclinazione del titolo di sezione sotto il puntatore.
	 * Tutto disattivato se l'utente chiede meno animazioni o su touch.
	 * --------------------------------------------------------------- */
	var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	if (!reduced && finePointer) {
		var abstract = document.querySelector('.entry-content .article-abstract');

		if (abstract) {
			var rafId = null;
			var nextX = 0;
			var nextY = 0;

			abstract.addEventListener('pointermove', function (event) {
				var box = abstract.getBoundingClientRect();
				nextX = ((event.clientX - box.left) / box.width) * 100;
				nextY = ((event.clientY - box.top) / box.height) * 100;

				if (rafId) {
					return;
				}
				rafId = window.requestAnimationFrame(function () {
					rafId = null;
					abstract.style.setProperty('--mx', nextX.toFixed(2) + '%');
					abstract.style.setProperty('--my', nextY.toFixed(2) + '%');
				});
			});

			abstract.addEventListener('pointerleave', function () {
				abstract.style.setProperty('--mx', '50%');
				abstract.style.setProperty('--my', '50%');
			});
		}

		/* Evidenzia la voce d'indice corrispondente al titolo sotto il cursore. */
		Array.prototype.forEach.call(
			document.querySelectorAll('.entry-content h2[id^="sezione-"]'),
			function (heading) {
				heading.addEventListener('mouseenter', function () {
					var link = map[heading.id];
					if (!link) {
						return;
					}
					link.classList.add('is-hover');
				});
				heading.addEventListener('mouseleave', function () {
					var link = map[heading.id];
					if (link) {
						link.classList.remove('is-hover');
					}
				});
			}
		);
	}
}());
