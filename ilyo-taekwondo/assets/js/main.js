(function () {
	// mobilné menu
	var b = document.querySelector('.burger'), m = document.querySelector('header .menu');
	if (b && m) {
		b.addEventListener('click', function () { var o = m.classList.toggle('open'); b.setAttribute('aria-expanded', o); });
		m.addEventListener('click', function (e) { if (e.target.tagName === 'A') m.classList.remove('open'); });
	}
	// odpočet dní
	document.querySelectorAll('[data-countdown]').forEach(function (el) {
		var t = new Date(el.getAttribute('data-countdown') + 'T00:00:00');
		var d = Math.ceil((t - new Date()) / 864e5);
		el.textContent = d > 0 ? d : (d === 0 ? 'dnes' : '–');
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
