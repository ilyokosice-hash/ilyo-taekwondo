(function () {
	// mobilné menu
	var b = document.querySelector('.burger'), m = document.querySelector('header .menu');
	if (b && m) {
		b.addEventListener('click', function () { var o = m.classList.toggle('open'); b.setAttribute('aria-expanded', o); });
		m.addEventListener('click', function (e) { if (e.target.tagName === 'A') m.classList.remove('open'); });
	}
	// štítok „Nové“ v menu: karta najnovšej novinky bola aspoň sekundu na obrazovke = prečítané
	var nk = document.querySelector('[data-nove-karta]');
	if (nk && window.ilyoNovePrecitane && 'IntersectionObserver' in window) {
		var nt, no = new IntersectionObserver(function (en) {
			clearTimeout(nt);
			if (en[en.length - 1].isIntersecting) { nt = setTimeout(function () { window.ilyoNovePrecitane(); no.disconnect(); }, 1000); }
		}, { threshold: .2 });
		no.observe(nk);
	}
	// odpočet dní
	document.querySelectorAll('[data-countdown]').forEach(function (el) {
		var t = new Date(el.getAttribute('data-countdown') + 'T00:00:00');
		var d = Math.ceil((t - new Date()) / 864e5);
		el.textContent = d > 0 ? d : (d === 0 ? 'dnes' : '–');
	});
	// mapa sa načíta zo stránok Google až po kliknutí (bez súhlasu sa návštevník s Googlom nespája)
	document.querySelectorAll('[data-map]').forEach(function (m) {
		var b = m.querySelector('.map-on');
		if (!b) return;
		b.addEventListener('click', function () {
			var f = document.createElement('iframe');
			f.title = 'Mapa'; f.src = m.getAttribute('data-map'); f.setAttribute('referrerpolicy', 'no-referrer-when-downgrade');
			m.classList.remove('map-off'); m.classList.add('has-map'); m.innerHTML = ''; m.appendChild(f);
		});
	});
	// zväčšenie fotky po kliknutí (galérie s atribútom data-lb)
	document.querySelectorAll('[data-lb]').forEach(function (g) {
		var links = [].slice.call(g.querySelectorAll('a[href]'));
		links.forEach(function (a, i) {
			a.addEventListener('click', function (e) {
				if (e.metaKey || e.ctrlKey || e.shiftKey) return;
				e.preventDefault(); openLb(links, i);
			});
		});
	});
	function openLb(links, i) {
		var back = document.activeElement, n = links.length;
		var d = document.createElement('div');
		d.className = 'lb'; d.setAttribute('role', 'dialog'); d.setAttribute('aria-modal', 'true'); d.setAttribute('aria-label', 'Fotka');
		d.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure><button class="x" aria-label="Zavrieť">×</button>' +
			(n > 1 ? '<button class="pv" aria-label="Predchádzajúca fotka">‹</button><button class="nx" aria-label="Ďalšia fotka">›</button>' : '');
		var img = d.querySelector('img'), cap = d.querySelector('figcaption');
		function show(k) {
			i = (k + n) % n;
			var a = links[i], im = a.querySelector('img'), t = a.getAttribute('data-cap') || (im ? im.alt : '');
			img.src = a.href; img.alt = t || '';
			cap.textContent = t || '';
			if (n > 1) { var s = document.createElement('small'); s.textContent = (i + 1) + ' / ' + n; cap.appendChild(s); }
		}
		function close() {
			document.removeEventListener('keydown', key); document.body.classList.remove('lb-open');
			d.remove(); if (back && back.focus) back.focus();
		}
		function key(e) {
			if (e.key === 'Escape') close();
			else if (e.key === 'ArrowLeft' && n > 1) show(i - 1);
			else if (e.key === 'ArrowRight' && n > 1) show(i + 1);
			else if (e.key === 'Tab') {
				var b = [].slice.call(d.querySelectorAll('button')), f = b.indexOf(document.activeElement);
				e.preventDefault(); b[(f + (e.shiftKey ? b.length - 1 : 1)) % b.length].focus();
			}
		}
		d.addEventListener('click', function (e) {
			var c = e.target.className;
			if (c === 'pv') show(i - 1); else if (c === 'nx') show(i + 1);
			else if (c === 'x' || e.target === d || e.target.tagName === 'FIGURE') close();
		});
		var sx = null;
		d.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
		d.addEventListener('touchend', function (e) {
			if (sx === null || n < 2) return;
			var dx = e.changedTouches[0].clientX - sx; sx = null;
			if (Math.abs(dx) > 50) show(dx < 0 ? i + 1 : i - 1);
		});
		show(i);
		document.body.appendChild(d); document.body.classList.add('lb-open');
		document.addEventListener('keydown', key);
		requestAnimationFrame(function () { d.classList.add('on'); });
		d.querySelector('.x').focus();
	}
	var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	// opasky a plynulé zobrazovanie
	var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (en) {
		en.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } });
	}, { threshold: .1 }) : null;
	document.querySelectorAll('.belt').forEach(function (e) { io ? io.observe(e) : e.classList.add('in'); });
	var els = document.querySelectorAll('.sh,.tile,.k,.coach,.gal a,.kg>*,.ozn');
	els.forEach(function (e, i) {
		if (reduce || !io) return;
		e.classList.add('rv'); e.style.transitionDelay = (i % 4) * 70 + 'ms'; io.observe(e);
	});
	// paralax fragmentov
	if (reduce) return;
	var fr = [].slice.call(document.querySelectorAll('[data-p]'));
	function f() {
		var h = innerHeight;
		fr.forEach(function (e) {
			var r = e.parentNode.getBoundingClientRect();
			var d = Math.max(-50, Math.min(50, (r.top + r.height / 2 - h / 2) * parseFloat(e.dataset.p)));
			e.style.transform = 'translate3d(0,' + d.toFixed(1) + 'px,0)';
		});
	}
	if (fr.length) { addEventListener('scroll', function () { requestAnimationFrame(f); }, { passive: true }); f(); }
})();

/* Formuláre Novinky e-mailom a Opýtajte sa: odoslanie bez obnovenia stránky (od v1.27). */
(function () {
	document.querySelectorAll('form[data-ilyo-form]').forEach(function (f) {
		var js = f.elements.ilyo_js, out = f.querySelector('[data-out]');
		function mark() { if (js) { js.value = 'ok'; } }
		f.addEventListener('focusin', mark);
		f.addEventListener('pointerdown', mark);
		f.addEventListener('input', function (e) { if (e.target.removeAttribute) { e.target.removeAttribute('aria-invalid'); } });
		function show(ok, msg) {
			out.innerHTML = '';
			var p = document.createElement('p');
			p.className = 'fm-msg ' + (ok ? 'ok' : 'err');
			p.setAttribute('role', ok ? 'status' : 'alert');
			p.textContent = msg;
			out.appendChild(p);
		}
		f.addEventListener('submit', function (e) {
			if (!window.fetch || !window.FormData) { return; }
			e.preventDefault();
			mark();
			// kontrola v prehliadači
			var chyba = null;
			[].forEach.call(f.querySelectorAll('[required]'), function (el) {
				var zle = el.type === 'checkbox' ? !el.checked : (el.value.trim() === '' || (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(el.value.trim())));
				if (zle) { el.setAttribute('aria-invalid', 'true'); if (!chyba) { chyba = el; } }
			});
			if (chyba) {
				show(false, chyba.type === 'checkbox' ? 'Potvrďte, prosím, súhlas.' : (chyba.type === 'email' ? 'Zadajte e-mail v správnom tvare.' : 'Vyplňte, prosím, povinné polia.'));
				chyba.focus();
				return;
			}
			var b = f.querySelector('button[type=submit]'), t = b.textContent;
			b.disabled = true; b.textContent = 'Odosielam…';
			var fd = new FormData(f); fd.append('ajax', '1');
			fetch(f.action, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (d) {
					show(d.ok, d.msg || (d.ok ? 'Odoslané.' : 'Niečo sa pokazilo. Skúste to, prosím, znova.'));
					if (d.ok) { f.classList.add('sent'); f.reset(); }
					else if (d.errors) { Object.keys(d.errors).forEach(function (k) { if (f.elements[k]) { f.elements[k].setAttribute('aria-invalid', 'true'); } }); }
				})
				.catch(function () { show(false, 'Nepodarilo sa spojiť so serverom. Skúste to, prosím, znova.'); })
				.then(function () { b.disabled = false; b.textContent = t; });
		});
	});
	// Po odoslaní bez JavaScriptu (správa v adrese) posunúť stránku k formuláru.
	var m = document.querySelector('.fm-msg[data-kotva]');
	if (m) { var k = document.getElementById(m.getAttribute('data-kotva')); if (k) { k.scrollIntoView(); } }

	// Plávajúce tlačidlo „Opýtať sa“ na mobile: ukáže sa po posune stránky, skryje sa pri formulári a v päte.
	var fab = document.querySelector('.ask-fab');
	if (!fab) { return; }
	var ciel = [document.getElementById('opytat-sa'), document.querySelector('footer')].filter(Boolean), vidno = 0;
	function upd() { fab.classList.toggle('on', window.scrollY > 500 && !vidno); }
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (en) {
			en.forEach(function (x) { x.target._v = x.isIntersecting; });
			vidno = ciel.some(function (c) { return c._v; }); upd();
		});
		ciel.forEach(function (c) { io.observe(c); });
	}
	window.addEventListener('scroll', upd, { passive: true });
	upd();
})();

/* Podporovatelia v päte: odkaz #podporovatelia ich rovno rozbalí */
(function () {
	var d = document.getElementById('podporovatelia');
	if (!d || d.tagName !== 'DETAILS') { return; }
	function chk() { if (location.hash === '#podporovatelia') { d.open = true; d.scrollIntoView(); } }
	window.addEventListener('hashchange', chk);
	chk();
})();

/* Úvod: striedanie fotiek (od v1.39). Ďalšia fotka sa načíta až po zobrazení predchádzajúcej. */
(function () {
	var uf = document.querySelector('[data-uvod-fotky]');
	if (!uf) { return; }
	var CAS = 6000, imgs = [].slice.call(uf.querySelectorAll('.uf-okno img')), taby = [].slice.call(uf.querySelectorAll('.uf-t')), pauza = uf.querySelector('.uf-p');
	var akt = 0, filter = '', stoji = !!(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches), timer = 0, ziadost = 0;
	function nacitaj(im) {
		if (im.dataset.src) {
			im.srcset = im.dataset.srcset; im.src = im.dataset.src;
			im.removeAttribute('data-src'); im.removeAttribute('data-srcset');
		}
		return im.decode ? im.decode() : Promise.resolve();
	}
	function dalsia(s) {
		for (var i = 1; i <= imgs.length; i++) {
			var n = (akt + i) % imgs.length;
			if (!s || imgs[n].dataset.s === s) { return n; }
		}
		return akt;
	}
	function planuj() {
		clearTimeout(timer);
		if (stoji || document.hidden) { return; }
		nacitaj(imgs[dalsia(filter)]).catch(function () {});
		timer = setTimeout(function () { ukaz(dalsia(filter)); }, CAS);
	}
	function ukaz(n) {
		var z = ++ziadost;
		clearTimeout(timer);
		nacitaj(imgs[n]).then(function () {
			if (z !== ziadost) { return; }
			imgs.forEach(function (im, i) { im.classList.toggle('on', i === n); im.setAttribute('aria-hidden', i === n ? 'false' : 'true'); });
			akt = n; uf.dataset.skupina = imgs[n].dataset.s;
			planuj();
		}, function () {
			if (z !== ziadost) { return; }
			// fotka sa nenačítala: vynechať ju
			if (imgs.length > 1 && n !== akt) { var a = imgs[akt]; imgs.splice(n, 1); akt = imgs.indexOf(a); }
			planuj();
		});
	}
	function stav() {
		pauza.classList.toggle('stoji', stoji);
		pauza.setAttribute('aria-label', stoji ? 'Spustiť striedanie fotiek' : 'Zastaviť striedanie fotiek');
		taby.forEach(function (t) { t.setAttribute('aria-pressed', t.dataset.s === filter ? 'true' : 'false'); });
	}
	taby.forEach(function (t) {
		t.addEventListener('click', function () {
			filter = filter === t.dataset.s ? '' : t.dataset.s;
			stav();
			if (filter && imgs[akt].dataset.s !== filter) { ukaz(dalsia(filter)); } else { planuj(); }
		});
	});
	pauza.addEventListener('click', function () { stoji = !stoji; stav(); planuj(); });
	document.addEventListener('visibilitychange', planuj);
	imgs.forEach(function (im, i) { if (i) { im.setAttribute('aria-hidden', 'true'); } });
	stav();
	if (document.readyState === 'complete') { planuj(); } else { window.addEventListener('load', planuj); }
})();
