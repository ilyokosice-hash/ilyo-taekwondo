/* Týždenný rozvrh tréningov – okno (modal) bez mien trénerov.
   Dáta: JSON v elemente #ilyo-rozvrh-data {"title":"…","rows":[["Po","13:30","14:20","Para TKD",""],…]} */
(function () {
	var el = document.getElementById('ilyo-rozvrh-data');
	if (!el) return;
	var D; try { D = JSON.parse(el.textContent); } catch (e) { return; }
	var DAYS = [['Po', 'Pondelok'], ['Ut', 'Utorok'], ['St', 'Streda'], ['Št', 'Štvrtok'], ['Pi', 'Piatok'], ['So', 'Sobota'], ['Ne', 'Nedeľa']];
	function cat(n) {
		n = n.toLowerCase();
		if (n.indexOf('para') > -1) return ['#7b4fd8', '#eae3f9'];
		if (n.indexOf('zápas') > -1 || n.indexOf('zapas') > -1) return ['#a50e16', '#f1d8da'];
		if (n.indexOf('fitness') > -1) return ['#2a2f3a', '#dddedf'];
		if (n.indexOf('kadet') > -1) return ['#1d4ed8', '#dbe3f9'];
		if (n.indexOf('2') > -1 && n.indexOf('prípravka') > -1) return ['#35a466', '#dff0e7'];
		if (n.indexOf('prípravka') > -1) return ['#f2b335', '#fdf3df'];
		if (n.indexOf('žiac') > -1 || n.indexOf('ziac') > -1) return ['#2b8fd6', '#ddedf8'];
		if (n.indexOf('junior') > -1 || n.indexOf('senior') > -1 || n.indexOf('jun') > -1) return ['#e0121b', '#fad9db'];
		return ['#2a2f3a', '#e3e6ea'];
	}
	function m(t) { var p = t.split(':'); return +p[0] * 60 + +p[1]; }
	function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
	var rows = (D.rows || []).filter(function (r) { return r.length >= 4 && /^\d{1,2}:\d{2}$/.test(r[1]) && /^\d{1,2}:\d{2}$/.test(r[2]); });
	if (!rows.length) return;
	var lo = Math.min.apply(0, rows.map(function (r) { return m(r[1]); })), hi = Math.max.apply(0, rows.map(function (r) { return m(r[2]); }));
	lo = Math.floor(lo / 30) * 30; hi = Math.ceil(hi / 30) * 30; var span = hi - lo;
	function pct(t) { return ((m(t) - lo) / span * 100).toFixed(3) + '%'; }
	var hours = ''; for (var t = lo; t < hi; t += 30) { hours += '<span style="left:' + ((t - lo) / span * 100) + '%">' + Math.floor(t / 60) + ':' + ('0' + t % 60).slice(-2) + '</span>'; }
	var body = '', list = '';
	DAYS.forEach(function (d) {
		var ev = rows.filter(function (r) { return r[0] === d[0]; }).sort(function (a, b) { return m(a[1]) - m(b[1]); });
		var lanes = [];
		ev.forEach(function (r) { for (var i = 0; ; i++) { if (!lanes[i] || lanes[i] <= m(r[1])) { lanes[i] = m(r[2]); r.lane = i; break; } } });
		var n = Math.max(1, lanes.length);
		var blocks = ev.map(function (r) {
			var c = cat(r[3]);
			return '<div class="rz-ev" style="left:' + pct(r[1]) + ';width:calc(' + ((m(r[2]) - m(r[1])) / span * 100).toFixed(3) + '% - 4px);top:calc(' + (r.lane * 100 / n) + '% + 4px);height:calc(' + (100 / n) + '% - 8px);--h:' + c[0] + ';--b:' + c[1] + '"><b>' + esc(r[3]) + '</b><span>' + r[1].replace(':', ',') + ' – ' + r[2].replace(':', ',') + '</span>' + (r[4] ? '<i>' + esc(r[4]) + '</i>' : '') + '</div>';
		}).join('');
		body += '<div class="rz-row' + (ev.length ? '' : ' rz-off') + '" style="--n:' + n + '"><div class="rz-day"><b>' + d[1] + '</b></div><div class="rz-lane">' + (ev.length ? blocks : '<em>bez tréningov</em>') + '</div></div>';
		list += '<div class="rz-ld"><h4>' + d[1] + '</h4>' + (ev.length ? ev.map(function (r) { var c = cat(r[3]); return '<div class="rz-li" style="--h:' + c[0] + ';--b:' + c[1] + '"><time>' + r[1] + ' – ' + r[2] + '</time><b>' + esc(r[3]) + '</b>' + (r[4] ? '<i>' + esc(r[4]) + '</i>' : '') + '</div>'; }).join('') : '<p class="rz-none">bez tréningov</p>') + '</div>';
	});
	var seen = {}, legend = '';
	rows.forEach(function (r) { var k = r[3]; if (seen[k]) return; seen[k] = 1; var c = cat(k); legend += '<span style="--h:' + c[0] + ';--b:' + c[1] + '">' + esc(k) + '</span>'; });
	var dlg = document.createElement('div');
	dlg.className = 'rz-modal'; dlg.id = 'rozvrh'; dlg.setAttribute('role', 'dialog'); dlg.setAttribute('aria-modal', 'true'); dlg.setAttribute('aria-label', 'Týždenný rozvrh tréningov'); dlg.hidden = true;
	dlg.innerHTML = '<div class="rz-box"><div class="rz-head"><div><h3>Rozvrh tréningov</h3>' + (D.title ? '<p>' + esc(D.title) + '</p>' : '') + '</div><div class="rz-act"><button type="button" class="rz-print">Vytlačiť</button><button type="button" class="rz-x" aria-label="Zavrieť">✕</button></div></div>' +
		'<div class="rz-grid" style="--cols:' + (span / 30) + '"><div class="rz-hours"><div></div><div class="rz-hl">' + hours + '</div></div>' + body + '</div><div class="rz-list">' + list + '</div><div class="rz-leg">' + legend + '</div>' + (D.note ? '<p class="rz-note">' + esc(D.note) + '</p>' : '') + '</div>';
	document.body.appendChild(dlg);
	// Para taekwondo: klik na tréning Para v rozvrhu otvorí stránku Para taekwondo
	if (D.para && /^https?:\/\//.test(D.para)) Array.prototype.forEach.call(dlg.querySelectorAll('.rz-ev,.rz-li'), function (x) { if (/para/i.test(x.textContent)) { x.style.cursor = 'pointer'; x.title = 'Para taekwondo'; x.addEventListener('click', function () { location.href = D.para; }); } });
	// Ostatné skupiny: klik na tréning v rozvrhu otvorí stránku danej skupiny
	var LN = (D.links || []).filter(function (l) { return l[1] && /^https?:\/\//.test(l[1]) && !/para/i.test(l[0]); });
	if (LN.length) Array.prototype.forEach.call(dlg.querySelectorAll('.rz-ev,.rz-li'), function (x) {
		var b = x.querySelector('b'); if (!b || /para/i.test(b.textContent)) return;
		var n = b.textContent.trim().toLowerCase(), hit = null;
		LN.forEach(function (l) { var t = l[0].trim().toLowerCase(); if (!hit && (t === n)) hit = l; });
		LN.forEach(function (l) { var t = l[0].trim().toLowerCase(); if (!hit && (t.indexOf(n) === 0 || n.indexOf(t) === 0)) hit = l; });
		if (/zápas/.test(n)) LN.forEach(function (l) { if (!hit && /zápas/.test(l[0].toLowerCase())) hit = l; });
		if (hit) { x.style.cursor = 'pointer'; x.title = hit[0]; x.addEventListener('click', function () { location.href = hit[1]; }); }
	});
	var last;
	function open(e) { if (e) e.preventDefault(); last = document.activeElement; dlg.hidden = false; document.documentElement.classList.add('rz-open'); dlg.querySelector('.rz-x').focus(); }
	function close() { dlg.hidden = true; document.documentElement.classList.remove('rz-open'); if (last) last.focus(); }
	document.addEventListener('click', function (e) { var a = e.target.closest && e.target.closest('[data-rozvrh],a[href="#rozvrh"]'); if (a) open(e); });
	dlg.addEventListener('click', function (e) { if (e.target === dlg || e.target.closest('.rz-x')) close(); if (e.target.closest('.rz-print')) window.print(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !dlg.hidden) close(); });
	if (location.hash === '#rozvrh') open();
})();
