/**
 * Anello & Partners — interazioni front-end.
 */

(function () {
	'use strict';

	/* Mobile menu */
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.querySelector('.main-nav');

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('click', function (e) {
			if (nav.classList.contains('open') && !nav.contains(e.target) && !toggle.contains(e.target)) {
				nav.classList.remove('open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* Modal sedi */
	var modal = document.getElementById('office-modal');

	if (modal) {
		var overlay = modal.querySelector('.modal-overlay');
		var closeBtn = modal.querySelector('.modal-close');
		var titleEl = document.getElementById('office-modal-title');
		var addrEl = modal.querySelector('.office-modal-address');
		var phoneEl = modal.querySelector('.office-modal-phone');
		var faxEl = modal.querySelector('.office-modal-fax');
		var emailEl = modal.querySelector('.office-modal-email');
		var mapWrap = document.getElementById('office-modal-map');
		var mapFrame = mapWrap ? mapWrap.querySelector('iframe') : null;
		var modalPin = document.getElementById('office-modal-pin');
		var anModalEn = document.documentElement.lang && document.documentElement.lang.toLowerCase().indexOf('en') === 0;
		var anLbl = {
			tel: anModalEn ? 'Tel. ' : 'Tel. ',
			fax: anModalEn ? 'Fax ' : 'Fax. ',
			email: anModalEn ? 'Email: ' : 'Email: '
		};

		function setModalPin(city) {
			if (!modalPin) return;
			var key = city || 'generic';
			var tpl = document.getElementById('map-pin-' + key) || document.getElementById('map-pin-generic');
			modalPin.innerHTML = tpl ? tpl.innerHTML : '';
		}

		function openModal(data) {
			titleEl.textContent = data.office || '';
			addrEl.textContent = data.address || '';
			addrEl.style.display = data.address ? '' : 'none';
			phoneEl.textContent = data.phone ? anLbl.tel + data.phone : '';
			phoneEl.style.display = data.phone ? '' : 'none';
			faxEl.textContent = data.fax ? anLbl.fax + data.fax : '';
			faxEl.style.display = data.fax ? '' : 'none';
			if (data.email) {
				emailEl.innerHTML = anLbl.email + data.email.split(',').map(function (em) {
					em = em.trim();
					return '<a href="mailto:' + em + '">' + em + '</a>';
				}).join(' · ');
			} else {
				emailEl.innerHTML = '';
			}
			emailEl.style.display = data.email ? '' : 'none';
			if (mapWrap && mapFrame) {
				if (data.map) {
					mapFrame.src = data.map;
					mapWrap.style.display = '';
				} else {
					mapFrame.src = '';
					mapWrap.style.display = 'none';
				}
			}
			setModalPin(data.city);
			modal.classList.add('show');
			modal.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';
		}

		function closeModal() {
			modal.classList.remove('show');
			modal.setAttribute('aria-hidden', 'true');
			document.body.style.overflow = '';
		}

		document.addEventListener('click', function (e) {
			var trigger = e.target.closest('.js-office-open');
			if (trigger) {
				e.preventDefault();
				openModal({
					office: trigger.dataset.office,
					address: trigger.dataset.address,
					phone: trigger.dataset.phone,
					fax: trigger.dataset.fax,
					email: trigger.dataset.email,
					city: trigger.dataset.city,
					map: trigger.dataset.map
				});
			}
		});

		if (overlay) overlay.addEventListener('click', closeModal);
		if (closeBtn) closeBtn.addEventListener('click', closeModal);
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
		});
	}

	/* Switcher Aree / Sector */
	var switcher = document.querySelector('.home-switch');
	if (switcher) {
		switcher.addEventListener('click', function (e) {
			var btn = e.target.closest('button[data-panel]');
			if (!btn) return;
			document.querySelectorAll('.home-switch button').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			document.querySelectorAll('.activity-panel').forEach(function (p) { p.classList.remove('active'); });
			var panel = document.getElementById(btn.dataset.panel);
			if (panel) panel.classList.add('active');
		});
	}

	/* Filtro Notizie / Pubblicazioni (stile anello.it) */
	var filterButtons = document.querySelectorAll('button[data-filter]');
	if (filterButtons.length) {
		filterButtons.forEach(function (btn) {
			if (btn.closest('.news-panel')) return;
			btn.addEventListener('click', function () {
				filterButtons.forEach(function (b) { b.classList.remove('active'); });
				btn.classList.add('active');
				var value = btn.getAttribute('data-filter');
				var items = document.querySelectorAll('.js-filter-item');
				items.forEach(function (item) {
					var cats = (item.getAttribute('data-cat') || '').split(' ');
					var show = value === 'all' || cats.indexOf(value) !== -1;
					item.style.display = show ? '' : 'none';
				});
			});
		});
	}

	/* Notch Notizie / Pubblicazioni */
	var newsNotch = document.querySelector('[data-news-notch]');
	if (newsNotch) {
		newsNotch.querySelectorAll('button[data-news-panel]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				newsNotch.querySelectorAll('button').forEach(function (b) { b.classList.remove('active'); });
				btn.classList.add('active');
				document.querySelectorAll('.news-panel').forEach(function (p) { p.classList.remove('active'); });
				var panel = document.getElementById(btn.getAttribute('data-news-panel'));
				if (panel) panel.classList.add('active');
			});
		});
	}

	/* Filtri All / Notizie / Pubblicazioni dentro ogni pannello */
	document.querySelectorAll('.news-panel .news-filter button[data-filter]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var scope = btn.closest('.news-panel');
			scope.querySelectorAll('.news-filter button').forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			var value = btn.getAttribute('data-filter');
			scope.querySelectorAll('.js-filter-item').forEach(function (item) {
				var cats = (item.getAttribute('data-cat') || '').split(' ');
				item.style.display = (value === 'all' || cats.indexOf(value) !== -1) ? '' : 'none';
			});
		});
	});

	/* Selettore "News" / "Studi di caso" nella pagina News e Studi di caso */
	(function () {
		var notch = document.querySelector('[data-news-segmented]');
		if (!notch) return;

		var list = document.querySelector('[data-news-list]');
		var empty = document.querySelector('[data-news-empty]');
		var buttons = notch.querySelectorAll('button[data-segment]');

		function apply(value, remember) {
			var shown = 0;
			var items = list ? list.querySelectorAll('.js-filter-item') : [];
			items.forEach(function (item) {
				var cats = (item.getAttribute('data-cat') || '').split(' ');
				var show = value === 'all' || cats.indexOf(value) !== -1;
				item.style.display = show ? '' : 'none';
				if (show) shown++;
			});
			if (empty) empty.hidden = shown !== 0 || value === 'all';
			if (list) list.hidden = shown === 0 && value !== 'all';
			if (remember && window.history && window.history.replaceState) {
				/* Ricostruisce la query togliendo l'eventuale "vista" già presente,
				   così tornare su "News" non lascia un ?vista= stantio nell'URL. */
				var qs = window.location.search.replace(/^\?/, '').split('&').filter(function (pair) {
					return pair && pair.indexOf('vista=') !== 0;
				});
				if (value !== 'all') qs.push('vista=' + value);
				var url = window.location.pathname + (qs.length ? '?' + qs.join('&') : '');
				window.history.replaceState({}, '', url);
			}
		}

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				buttons.forEach(function (b) {
					b.classList.remove('active');
					b.setAttribute('aria-selected', 'false');
				});
				btn.classList.add('active');
				btn.setAttribute('aria-selected', 'true');
				apply(btn.getAttribute('data-segment'), true);
			});
		});

		var match = window.location.search.match(/[?&]vista=([a-z0-9-]+)/);
		if (match) {
			var wanted = match[1];
			var target = notch.querySelector('button[data-segment="' + wanted + '"]');
			if (target) {
				buttons.forEach(function (b) {
					b.classList.remove('active');
					b.setAttribute('aria-selected', 'false');
				});
				target.classList.add('active');
				target.setAttribute('aria-selected', 'true');
				apply(wanted, false);
			}
		}
	}());

	/* Menu: evidenzia la voce cliccata (effetto vetro, resta attiva) */
	(function () {
		var items = document.querySelectorAll('.main-nav ul > li');
		if (!items.length) return;
		var current = document.querySelector('.main-nav .current-menu-item');
		if (current) current.classList.add('menu-active');
		items.forEach(function (li) {
			var link = li.querySelector(':scope > a');
			if (!link) return;
			link.addEventListener('click', function () {
				items.forEach(function (o) { o.classList.remove('menu-active'); });
				li.classList.add('menu-active');
			});
		});
		document.addEventListener('keydown', function (e) {
			if (e.target && e.target.matches && e.target.matches('.main-nav a')) {
				var li = e.target.closest('li');
				if (li) { items.forEach(function (o) { o.classList.remove('menu-active'); }); li.classList.add('menu-active'); }
			}
		});
	}());

	/* Reveal on scroll */
	var revealEls = document.querySelectorAll('[data-reveal]');
	if ('IntersectionObserver' in window && revealEls.length) {
		var revealObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-revealed');
					revealObserver.unobserve(entry.target);
				}
			});
		/* threshold 0: gli elementi piu' alti del viewport (es. griglie professionali
		   su mobile) non raggiungono mai threshold > 0 e resterebbero bianchi */
		}, { threshold: 0, rootMargin: '0px 0px -8% 0px' });
		revealEls.forEach(function (el) { revealObserver.observe(el); });
	} else {
		revealEls.forEach(function (el) { el.classList.add('is-revealed'); });
	}

	/* Accordion Aree di attività */
	var areaAccs = document.querySelectorAll('.area-acc');
	if (areaAccs.length) {
		function settle(acc) {
			var panel = acc.querySelector('._panel');
			var head = acc.querySelector('._head');
			if (acc.classList.contains('open')) {
				if (panel) panel.style.maxHeight = panel.scrollHeight + 'px';
				if (head) head.setAttribute('aria-expanded', 'true');
			} else {
				if (panel) panel.style.maxHeight = null;
				if (head) head.setAttribute('aria-expanded', 'false');
			}
		}

		areaAccs.forEach(function (acc) {
			var head = acc.querySelector('._head');
			if (!head) return;
			head.addEventListener('click', function () {
				var willOpen = !acc.classList.contains('open');
				document.querySelectorAll('.area-acc.open').forEach(function (o) {
					o.classList.remove('open');
					settle(o);
				});
				if (willOpen) {
					acc.classList.add('open');
					settle(acc);
					var off = acc.getBoundingClientRect().top + window.pageYOffset - 96;
					if (Math.abs(window.pageYOffset - off) > 8) {
						window.scrollTo({ top: off, behavior: 'smooth' });
					}
				}
			});
		});

		function openAreaFromHash() {
			var hash = window.location.hash;
			if (!hash || hash.indexOf('#area-') !== 0) return;
			var target = document.getElementById(hash.slice(1));
			if (target && target.classList.contains('area-acc') && !target.classList.contains('open')) {
				target.classList.add('open');
				settle(target);
			}
		}
		openAreaFromHash();
		window.addEventListener('hashchange', openAreaFromHash, false);
	}

	/* Parallasse leggero delle linee decorative in scroll */
	var plxEls = document.querySelectorAll('.curved-lines');
	var plxReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var plxMobile = window.matchMedia && window.matchMedia('(max-width: 768px)').matches;
	if (plxEls.length && !plxReduced && !plxMobile) {
		var plxTicking = false;
		function onPlxScroll() {
			if (plxTicking) return;
			plxTicking = true;
			requestAnimationFrame(function () {
				var vh = window.innerHeight;
				plxEls.forEach(function (el) {
					var r = el.getBoundingClientRect();
					var mid = r.top + r.height / 2;
					var offset = (mid - vh / 2) * -0.04;
					el.style.transform = 'translateY(' + offset.toFixed(1) + 'px)';
				});
				plxTicking = false;
			});
		}
		window.addEventListener('scroll', onPlxScroll, { passive: true });
		window.addEventListener('resize', onPlxScroll, { passive: true });
		onPlxScroll();
	}

	/* Click sulle curve: animazione più intensa (le onde rispondono solo all'hover) */
	document.querySelectorAll('.curved-lines').forEach(function (cl) {
		cl.addEventListener('click', function () {
			if (cl.classList.contains('curved-lines--waves')) return;
			cl.classList.toggle('intensify');
		});
	});

	/* Barra di avanzamento scroll */
	var progressBar = document.getElementById('scroll-progress-bar');
	if (progressBar) {
		function updateProgress() {
			var doc = document.documentElement;
			var max = doc.scrollHeight - window.innerHeight;
			progressBar.style.width = (max > 0 ? (window.pageYOffset / max) * 100 : 0) + '%';
		}
		window.addEventListener('scroll', updateProgress, { passive: true });
		window.addEventListener('resize', updateProgress, { passive: true });
		updateProgress();
	}

	/* Header che si compatta allo scroll */
	var siteHeader = document.querySelector('.site-header');
	if (siteHeader) {
		function updateShrink() { siteHeader.classList.toggle('shrunk', window.pageYOffset > 40); }
		window.addEventListener('scroll', updateShrink, { passive: true });
		updateShrink();
	}

	/* Ripple sui pulsanti */
	document.querySelectorAll('.btn').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
			var r = btn.getBoundingClientRect();
			var s = document.createElement('span');
			s.className = 'ripple';
			var size = Math.max(r.width, r.height);
			s.style.width = s.style.height = size + 'px';
			s.style.left = (e.clientX - r.left - size / 2) + 'px';
			s.style.top = (e.clientY - r.top - size / 2) + 'px';
			btn.appendChild(s);
			setTimeout(function () { s.remove(); }, 600);
		});
	});

	/* Back to top (con anello di avanzamento) */
	var toTop = document.getElementById('to-top');
	if (toTop) {
		function updateToTop() {
			var doc = document.documentElement;
			var max = doc.scrollHeight - window.innerHeight;
			var pc = max > 0 ? (window.pageYOffset / max) * 100 : 0;
			toTop.style.setProperty('--p', pc.toFixed(1) + '%');
			toTop.classList.toggle('show', window.pageYOffset > 500);
		}
		window.addEventListener('scroll', updateToTop, { passive: true });
		window.addEventListener('resize', updateToTop, { passive: true });
		toTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
		updateToTop();
	}

	/* Parallasse leggero sugli anelli dell'hero */
	var hero = document.querySelector('.home-hero');
	var anello = document.querySelector('.hero-anello');
	if (hero && anello) {
		var anelloTimer = null;
		hero.addEventListener('mousemove', function (e) {
			var r = hero.getBoundingClientRect();
			var x = (e.clientX - r.left) / r.width - 0.5;
			var y = (e.clientY - r.top) / r.height - 0.5;
			if (anelloTimer) cancelAnimationFrame(anelloTimer);
			anelloTimer = requestAnimationFrame(function () {
				anello.style.transform = 'translate(' + x * 26 + 'px,' + y * 20 + 'px)';
			});
		});
	}

	/* Contatori statistiche */
	var counters = document.querySelectorAll('[data-count]');
	if ('IntersectionObserver' in window && counters.length) {
		var countObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				var el = entry.target;
				var target = parseInt(el.getAttribute('data-count'), 10) || 0;
				var duration = 1400;
				var start = null;

				function step(ts) {
					if (!start) start = ts;
					var p = Math.min((ts - start) / duration, 1);
					var c1 = 1.70158, c3 = c1 + 1;
					var eased = 1 + c3 * Math.pow(p - 1, 3) + c1 * Math.pow(p - 1, 2);
					var val = Math.round(eased * target);
					el.textContent = (p >= 1 ? target : val).toLocaleString('it-IT');
					if (p < 1) requestAnimationFrame(step);
				}
				requestAnimationFrame(step);
				countObserver.unobserve(el);
			});
		}, { threshold: 0.4 });
		counters.forEach(function (c) { countObserver.observe(c); });
	} else {
		counters.forEach(function (c) { c.textContent = c.getAttribute('data-count'); });
	}

	/* Dropdown lingue con bandierine */
	var langDrop = document.getElementById('lang-dropdown');
	if (langDrop) {
		var langBtn = langDrop.querySelector('.lang-current');
		if (langBtn) {
			langBtn.addEventListener('click', function () { langDrop.classList.toggle('open'); });
		}
		document.addEventListener('click', function (e) { if (!langDrop.contains(e.target)) langDrop.classList.remove('open'); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') langDrop.classList.remove('open'); });
	}

	/* Reveal-type: testo che si rivela lettera per lettera durante lo scroll (stile AIXOR) */
	var revealTypes = document.querySelectorAll('.reveal-type');
	if (revealTypes.length && window.gsap && window.ScrollTrigger && window.SplitType) {
		var rtReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (!rtReduced) {
			gsap.registerPlugin(ScrollTrigger);
			revealTypes.forEach(function (el) {
				var text = new SplitType(el, { types: 'chars, words' });
				gsap.from(text.chars, {
					scrollTrigger: {
						trigger: el,
						start: 'top 80%',
						end: 'top -10%',
						scrub: true,
						marker: false
					},
					opacity: 0.2,
					stagger: 0.5
				});
			});
		}
	}

	/* =========================================================
	 * Animazioni premium — ispirazione HLC (Hogan Lovells Cadwalader)
	 * Reveal titoli a maschera, reveal immagini, parallasse, hero.
	 * Tutto disattivato con prefers-reduced-motion (scrub/parallasse
	 * solo su desktop: min-width 992px).
	 * ========================================================= */
	var anReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var anDesktop = window.matchMedia && window.matchMedia('(min-width: 992px)').matches;
	var hasGSAP = !!(window.gsap && window.ScrollTrigger);

	if (hasGSAP && !anReduced) {
		gsap.registerPlugin(ScrollTrigger);

		/* 1) Titoli editoriali: reveal per riga dentro una maschera */
		var anTitles = document.querySelectorAll(
			'.news-head .home-title:not(.reveal-type):not(.is-masked), ' +
			'.areas-intro .home-title:not(.reveal-type):not(.is-masked), ' +
			'.splits ._text .home-title:not(.reveal-type):not(.is-masked), ' +
			'.person-media + ._text .home-title:not(.is-masked), ' +
			'.page-hero h1:not(.is-masked)'
		);
		anTitles.forEach(function (el) {
			if (window.SplitType) {
				var st = new SplitType(el, { types: 'lines', lineClass: 'mask-line' });
				if (st.lines && st.lines.length) {
					el.classList.add('is-masked');
					gsap.from(st.lines, {
						yPercent: 115,
						duration: 1.15,
						ease: 'power4.out',
						stagger: 0.09,
						scrollTrigger: { trigger: el, start: 'top 88%', once: true }
					});
				}
			}
		});

		if (anDesktop) {
			/* 3) Parallasse dolce del contenuto delle immagini */
			var anParImages = document.querySelectorAll('.splits ._media:not(.person-media) img, .splits ._media:not(.person-media) ._bg');
			anParImages.forEach(function (img) {
				var scope = img.closest('.splits') || img.closest('.person-media') || img;
				gsap.fromTo(img,
					{ yPercent: -12, scale: 1.16 },
					{
						yPercent: 12,
						scale: 1.16,
						ease: 'none',
						scrollTrigger: { trigger: scope, start: 'top bottom', end: 'bottom top', scrub: 1 }
					}
				);
			});

			/* 4) Hero cinematografico: il contenuto sfuma e slitta in uscita */
			var anHeroSec = document.querySelector('.home-hero');
			var anHeroBox = anHeroSec ? anHeroSec.querySelector('.container') : null;
			if (anHeroSec && anHeroBox) {
				gsap.to(anHeroBox, {
					yPercent: -14,
					opacity: .25,
					ease: 'none',
					scrollTrigger: { trigger: anHeroSec, start: 'top top', end: 'bottom top', scrub: true }
				});
			}
		}
	}

	/* Filtro Professionisti per categoria */
	var profButtons = document.querySelectorAll('.prof-filter button[data-prof-group]');
	var profCards = document.querySelectorAll('.js-prof-card');
	var profCategories = document.querySelectorAll('[data-prof-category]');
	if (profButtons.length && profCards.length) {
		var profReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var profAnimSupport = 'animate' in Element.prototype && 'Animation' in window;

		function profFade(card, show, done) {
			if (profReduced || !profAnimSupport) {
				done();
				return;
			}
			if (card._profAnim) { card._profAnim.cancel(); card._profAnim = null; }
			var anim = card.animate(
				show
					? [{ opacity: 0, transform: 'translateY(-6px) scale(.985)' }, { opacity: 1, transform: 'none' }]
					: [{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'translateY(-6px) scale(.985)' }],
				{ duration: 300, easing: 'ease-out', fill: 'forwards' }
			);
			card._profAnim = anim;
			anim.onfinish = function () {
				card._profAnim = null;
				if (show) card.style.removeProperty('opacity');
				done();
			};
		}

		function applyProfFilter(value) {
			profButtons.forEach(function (b) {
				b.classList.toggle('active', b.getAttribute('data-prof-group') === value);
			});
			profCards.forEach(function (card) {
				var show = value === 'all' || card.getAttribute('data-group') === value;
				if (show) {
					card.classList.remove('is-hidden');
					card.classList.add('is-revealed');
					profFade(card, true, function () {});
				} else {
					profFade(card, false, function () { card.classList.add('is-hidden'); });
				}
			});
			profCategories.forEach(function (cat) {
				var show = value === 'all' || cat.getAttribute('data-prof-category') === value;
				cat.classList.toggle('is-hidden', !show);
				if (show) {
					cat.querySelectorAll('[data-reveal]').forEach(function (el) {
						el.classList.add('is-revealed');
					});
				}
			});
		}

		profButtons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				applyProfFilter(btn.getAttribute('data-prof-group'));
			});
		});
	}

	/* Riquadro pop-up "Approfondisci" (aree di attività) */
	var deepModal = document.getElementById('area-deep-modal');
	if (deepModal) {
		var deepContent = document.getElementById('area-deep-content');
		var deepBox = deepModal.querySelector('.area-deep-box');
		function openDeep(slug) {
			var item = document.querySelector('.area-deep-item[data-area-deep-item="' + slug + '"]');
			if (!item) return;
			if (deepContent) {
				deepContent.innerHTML = '';
				deepContent.appendChild(item.cloneNode(true));
			}
			deepModal.classList.add('show');
			document.body.style.overflow = 'hidden';
		}
		function closeDeep() {
			deepModal.classList.remove('show');
			document.body.style.overflow = '';
		}
		document.addEventListener('click', function (e) {
			var btn = e.target.closest('.btn-area-deep');
			if (btn) {
				e.preventDefault();
				openDeep(btn.getAttribute('data-area-deep'));
				return;
			}
			if (deepModal.classList.contains('show') && (e.target === deepModal || e.target.closest('.area-deep-close'))) {
				closeDeep();
			}
		});
		if (deepBox) {
			deepBox.addEventListener('click', function (e) {
				if (e.target.closest('.area-deep-close')) {
					closeDeep();
					return;
				}
				e.stopPropagation();
			});
		}
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && deepModal.classList.contains('show')) closeDeep();
		});
	}

	/* Cookie banner + informativa estesa */
	var cookieBanner = document.getElementById('cookie-banner');
	var cookieModal = document.getElementById('cookie-modal');
	if (cookieBanner) {
		function anelloGetCookie(name) {
			var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
			return match ? decodeURIComponent(match[1]) : null;
		}
		function anelloSetCookie(name, value, days) {
			var d = new Date();
			d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
			document.cookie = name + '=' + encodeURIComponent(value) + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
		}
		function anelloHideBanner() {
			cookieBanner.classList.remove('show');
			setTimeout(function () { cookieBanner.style.display = 'none'; }, 600);
		}
		function anelloOpenPolicy() {
			if (cookieModal) { cookieModal.classList.add('show'); document.body.style.overflow = 'hidden'; }
		}
		function anelloClosePolicy() {
			if (cookieModal) { cookieModal.classList.remove('show'); document.body.style.overflow = ''; }
		}

		if (!anelloGetCookie('anello_cookie_consent')) {
			setTimeout(function () { cookieBanner.classList.add('show'); }, 900);
		}
		document.querySelectorAll('.cookie-accept').forEach(function (btn) {
			btn.addEventListener('click', function () {
				anelloSetCookie('anello_cookie_consent', btn.getAttribute('data-choice') || 'accepted', 365);
				anelloHideBanner();
				anelloClosePolicy();
			});
		});
		document.querySelectorAll('.js-cookie-policy').forEach(function (link) {
			link.addEventListener('click', function (e) { e.preventDefault(); anelloOpenPolicy(); });
		});
		if (cookieModal) {
			cookieModal.querySelectorAll('.cookie-modal-overlay, .cookie-modal-close').forEach(function (el) {
				el.addEventListener('click', anelloClosePolicy);
			});
			document.addEventListener('keydown', function (e) { if (e.key === 'Escape') anelloClosePolicy(); });
		}
	}
})();
