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
	var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	// opasky a plynulé zobrazovanie
	var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (en) {
		en.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } });
	}, { threshold: .1 }) : null;
	document.querySelectorAll('.belt').forEach(function (e) { io ? io.observe(e) : e.classList.add('in'); });
	var els = document.querySelectorAll('.sh,.tile,.k,.coach,.gal a,.ozn');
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
