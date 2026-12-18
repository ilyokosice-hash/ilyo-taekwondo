/* Prihláška: pole „E-mail zákonného zástupcu“ sa ukáže pri veku pod 18 rokov. */
(function () {
	var f = document.querySelector('.pf form');
	if (!f) { return; }
	var nar = f.elements.narodenie, zz = f.querySelector('[data-zz]'), em = f.elements.email;
	var req = f.querySelector('[data-email-req]'), opt = f.querySelector('[data-email-opt]');
	function vek(v) {
		var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || '');
		if (!m) { return -1; }
		var d = new Date(), y = d.getFullYear() - m[1], mm = d.getMonth() + 1, dd = d.getDate();
		if (mm < +m[2] || (mm === +m[2] && dd < +m[3])) { y--; }
		return y;
	}
	function update() {
		var v = vek(nar.value), mlady = v >= 0 && v < 18;
		zz.classList.toggle('on', mlady);
		f.elements.zz_email.required = mlady;
		em.required = !mlady;
		req.hidden = mlady;
		opt.hidden = !mlady;
	}
	nar.addEventListener('change', update);
	nar.addEventListener('input', update);
	update();
	f.addEventListener('submit', function () {
		var b = f.querySelector('button[type=submit]');
		setTimeout(function () { b.disabled = true; b.textContent = 'Odosielam…'; }, 0);
	});
})();
