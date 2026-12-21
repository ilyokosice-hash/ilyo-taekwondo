/* Ročný kalendár akcií – dáta vkladá správca v administrácii (Kalendár), prenesené z klubovej evidencie */
(function () {
  var box = document.getElementById("ilyo-kal");
  if (!box) return;
  var D = window.ILYO_KAL || {}, AK = D.akcie || [], PR = D.prazdniny || [];
  var MES = ["január", "február", "marec", "apríl", "máj", "jún", "júl", "august", "september", "október", "november", "december"];
  var DNI = ["Po", "Ut", "St", "Št", "Pi", "So", "Ne"];
  var LEG = [["k-vp", "Vrcholové (G, ME, MS)"], ["k-ms", "Majstrovstvá SR"], ["k-li", "Extraliga a liga"], ["k-rg", "Regionálne"], ["k-in", "Medzinárodné"], ["k-sk", "Skúšky"], ["k-su", "Semináre a školenia"], ["k-ta", "Tábory"], ["k-kl", "Klubové akcie"], ["k-sc", "Schôdze"], ["k-pr", "Prázdniny"]];
  function kind(w) { w = String(w || "").toUpperCase();
    return /KLUB|PLES|BESED|OSLAV|VIANO[CČ]/.test(w) ? "k-kl" : /SCH[OÔ]DZ|PORAD[AY]|ZASADN|STRETNUT/.test(w) ? "k-sc" : /SK[UÚ][SŠ]K|DAN\b/.test(w) ? "k-sk" : /T[AÁ]BOR|CAMP/.test(w) ? "k-ta" : /S[UÚ]STRED|KEMP|SEMIN|[SŠ]KOLEN/.test(w) ? "k-su" : /REGION/.test(w) ? "k-rg" : /MSR|MAJSTROVSTV[AÁ] SLOV/.test(w) ? "k-ms" : /^G(\d|\b|-)|MAJSTR|VRCHOL|^M[ES]\b|EURO|WORLD|SVET|OLYMP|UNIVERZI/.test(w) ? "k-vp" : /EXTRA|^LIGA/.test(w) ? "k-li" : "k-in"; }
  var PRIH = D.prih || "", PRIH_DO = D.prih_do || "9999";
  // Prihlásiť sa dá len na akcie do konca budúceho mesiaca; neskoršie ukážu, odkedy sa prihlasovanie otvorí (1. deň mesiaca pred akciou).
  function prihOd(e) { var y = +e.d.slice(0, 4), m = +e.d.slice(5, 7) - 1; if (m < 1) { m = 12; y--; } return "1. " + m + ". " + y; }
  function prihHtml(e) { if (!PRIH || e.d2 < today) return ""; return e.d <= PRIH_DO ? '<a class="kal-p" href="' + esc(prihUrl(e)) + '">Prihlásiť sa →</a>' : '<em class="kal-po">Prihlasovanie od ' + prihOd(e) + "</em>"; }
  function prihUrl(e) { var u = PRIH.split("#")[0]; return u + (u.indexOf("?") < 0 ? "?" : "&") + "akcia=" + encodeURIComponent(e.n) + "&d=" + e.d + "#formular"; }
  function esc(s) { return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; }); }
  function pad(n) { return (n < 10 ? "0" : "") + n; }
  function iso(dt) { return dt.getFullYear() + "-" + pad(dt.getMonth() + 1) + "-" + pad(dt.getDate()); }
  function parse(s) { var p = s.split("-"); return new Date(+p[0], +p[1] - 1, +p[2]); }
  var E = AK.filter(function (e) { return e && /^\d{4}-\d\d-\d\d$/.test(e.d); }).map(function (e) {
    return { d: e.d, d2: e.d2 && e.d2 > e.d ? e.d2 : e.d, n: e.n || "Akcia", m: e.m || "", c: kind(e.w), on: /online/i.test((e.m || "") + " " + (e.n || "")) };
  }).sort(function (a, b) { return a.d.localeCompare(b.d); });
  function prOf(s) { for (var i = 0; i < PR.length; i++) if (s >= PR[i][0] && s <= PR[i][1]) return PR[i][2]; return ""; }
  var now = new Date(), today = iso(now), Y = now.getFullYear();
  if (now.getMonth() >= 10 && E.some(function (e) { return +e.d.slice(0, 4) > Y; })) Y++;
  var ys = {}; ys[now.getFullYear()] = 1; E.forEach(function (e) { ys[+e.d.slice(0, 4)] = 1; ys[+e.d2.slice(0, 4)] = 1; });
  var YL = Object.keys(ys).map(Number).sort(), minY = YL[0], maxY = YL[YL.length - 1];
  function rng(e) { var a = parse(e.d).getDate() + ".", b = parse(e.d2); if (e.d2 > e.d) a += (e.d.slice(5, 7) === e.d2.slice(5, 7) ? "" : " " + (b.getMonth() + 1) + ".") + "–" + b.getDate() + "." + (e.d.slice(5, 7) === e.d2.slice(5, 7) ? "" : (b.getMonth() + 1) + "."); else a += (parse(e.d).getMonth() + 1) + "."; return a; }
  function draw() {
    var y = Y, YE = E.filter(function (e) { return +e.d.slice(0, 4) <= y && +e.d2.slice(0, 4) >= y; }), by = {};
    YE.forEach(function (e) { for (var dt = parse(e.d), end = parse(e.d2); dt <= end; dt.setDate(dt.getDate() + 1)) (by[iso(dt)] = by[iso(dt)] || []).push(e); });
    var next = E.filter(function (e) { return e.d2 >= today; })[0];
    var h = '<div class="kal-top"><div class="kal-y"><button type="button" data-y="-1" aria-label="Predchádzajúci rok"' + (y <= minY ? " disabled" : "") + '>‹</button><b>' + y + '</b><button type="button" data-y="1" aria-label="Ďalší rok"' + (y >= maxY ? " disabled" : "") + ">›</button></div>" +
      (next ? '<div class="kal-next"><span>Najbližšie</span><b>' + esc(next.n) + "</b><em>" + esc(rng(next)) + (next.m ? " · " + esc(next.m) : "") + "</em></div>" : "") + "</div>" +
      '<div class="kal-lg">' + LEG.map(function (l) { return '<span class="' + l[0] + '">' + l[1] + "</span>"; }).join("") + "</div>";
    h += YE.length ? "" : '<p class="empty">V roku ' + y + " zatiaľ nie sú zadané žiadne akcie.</p>";
    h += '<div class="kal-grid">' + MES.map(function (mn, mi) {
      var off = (new Date(y, mi, 1).getDay() + 6) % 7, dim = new Date(y, mi + 1, 0).getDate(), ym = y + "-" + pad(mi + 1), cells = "";
      for (var i = 0; i < off; i++) cells += "<span></span>";
      for (var d = 1; d <= dim; d++) { var s = ym + "-" + pad(d), ev = by[s], pr = prOf(s), wd = (off + d - 1) % 7, cl = "kd";
        if (ev) cl += " ev " + ev[0].c + (ev.every(function (x) { return x.on; }) ? " onl" : ""); else { if (wd > 4) cl += " we"; if (pr) cl += " k-pr"; }
        if (s === today) cl += " td"; if (s < today) cl += " pa";
        var t = (ev ? ev.map(function (x) { return x.n; }) : []).concat(pr ? [pr] : []).join(", ");
        var st = ""; if (ev) { var cs = []; ev.forEach(function (x) { if (cs.indexOf(x.c) < 0) cs.push(x.c); }); if (cs.length > 1) st = ' style="--k1:var(--' + cs[0] + ');--k2:var(--' + cs[1] + ')" data-split'; }
        cells += '<span class="' + cl + '"' + st + (t ? ' title="' + esc(t) + '"' : "") + ">" + d + "</span>"; }
      var ME = YE.filter(function (e) { return e.d.slice(0, 7) <= ym && e.d2.slice(0, 7) >= ym; });
      var past = ym < today.slice(0, 7);
      return '<div class="kal-m tile' + (past ? " pa" : "") + (ym === today.slice(0, 7) ? " now" : "") + '"><h3>' + mn + '</h3><div class="kal-d">' + DNI.map(function (x) { return "<i>" + x + "</i>"; }).join("") + cells + "</div>" +
        (ME.length ? '<ul class="kal-l">' + ME.map(function (e) { return '<li class="' + e.c + (e.on ? " onl" : "") + (e.d2 < today ? " pa" : "") + '"><span>' + esc(rng(e)) + "</span><b>" + esc(e.n) + "</b>" + (e.m ? "<small>" + esc(e.m) + "</small>" : "") + prihHtml(e) + "</li>"; }).join("") + "</ul>" : "") + "</div>";
    }).join("") + "</div>";
    box.innerHTML = h;
  }
  box.addEventListener("click", function (e) { var b = e.target.closest("[data-y]"); if (b && !b.disabled) { Y += +b.getAttribute("data-y"); draw(); } });
  draw();
})();
