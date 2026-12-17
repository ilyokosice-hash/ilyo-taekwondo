/* Rebríček športovcov (ILYO Ranking) – dáta z klubovej evidencie, vkladá správca cez menu „Z evidencie“.
   D.a = športovci [{n, g}], D.t = turnaje [[dátum, názov]], D.r = výsledky [športovec, disciplína 0 zápas / 1 poomsae, 0 G a E / 1 ostatné, miesto, výhry, kategória, body, turnaj, sám v kategórii] */
(function () {
  var box = document.getElementById("ilyo-rk"), D = window.ILYO_RK;
  if (!box || !D || !D.r) return;
  var KATS = [["celkovo", "Celkovo"], ["pupils-1", "Pupils 1"], ["pupils-2", "Pupils 2"], ["children", "Children"], ["younger-cadets", "Younger Cadets"], ["cadets", "Cadets"], ["juniors", "Juniors"], ["seniors", "Seniors"], ["para", "Para"]];
  var disc = "kyorugi", kat = "celkovo";
  function esc(s) { return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; }); }
  function fp(v) { return String(Math.round(v * 10) / 10).replace(".", ","); }
  function sk(iso) { var p = String(iso).split("-"); return +p[2] + ". " + +p[1] + ". " + p[0]; }
  function rank(d, kn) { var S = {};
    D.r.forEach(function (r) { if (r[1] !== d || (kn && r[5] !== kn) || !D.a[r[0]]) return;
      var s = S[r[0]] || (S[r[0]] = { t: [[0, 0, 0], [0, 0, 0]], w: 0, st: 0, p: 0 }); s.st++; s.w += +r[4] || 0; s.p += +r[6] || 0; if (r[3] >= 1 && r[3] <= 3) s.t[r[2] ? 1 : 0][r[3] - 1]++; });
    var ids = Object.keys(S).filter(function (i) { var t = S[i].t; return S[i].p > 0 || t[0][0] + t[0][1] + t[0][2] + t[1][0] + t[1][1] + t[1][2] > 0; });
    ids.sort(function (x, y) { var a = S[x], b = S[y], i, j; if (a.p !== b.p) return b.p - a.p; for (i = 0; i < 2; i++) for (j = 0; j < 3; j++) if (a.t[i][j] !== b.t[i][j]) return b.t[i][j] - a.t[i][j]; return b.w - a.w || D.a[x].n.localeCompare(D.a[y].n, "sk"); });
    return { S: S, ids: ids }; }
  function det(i, d, kn) { var G = {};
    D.r.forEach(function (r) { if (r[0] != i || r[1] !== d || (kn && r[5] !== kn)) return;
      var g = G[r[7]] || (G[r[7]] = { m: [], w: 0, p: 0, solo: 0 }); g.w += +r[4] || 0; g.p += +r[6] || 0; if (r[3] >= 1 && r[3] <= 3) g.m.push(r[3]); else if (d === 0 && r[8] === 1) g.solo++; });
    var E = ["", "🥇", "🥈", "🥉"];
    return '<div class="rk-det">' + Object.keys(G).filter(function (k) { return D.t[k]; }).sort(function (a, b) { return D.t[a][0] < D.t[b][0] ? -1 : 1; }).map(function (k) { var g = G[k], t = D.t[k];
      return '<div class="rk-dr"><span class="rk-dd">' + esc(sk(t[0]).replace(/ \d{4}$/, "")) + '</span><span class="rk-dn">' + esc(t[1]) + '</span><span class="rk-dm">' + (g.m.sort().map(function (x) { return E[x]; }).join(" ") || (g.solo ? "1. bez súpera" : "–")) + '</span><span class="rk-dp">' + fp(g.p) + " b.</span></div>"; }).join("") + "</div>"; }
  function table(R, ids, d, kn) { var prev = null, rk = 0;
    return '<div class="rk-tw"><table class="rk-t"><thead><tr class="grp"><th colspan="3"></th><th colspan="3" class="ge">G a E turnaje</th><th colspan="3" class="sep">Ostatné turnaje</th><th colspan="2" class="sep"></th></tr><tr><th class="n">#</th><th>Športovec</th><th class="n">Body</th><th class="n ge">🥇</th><th class="n ge">🥈</th><th class="n ge">🥉</th><th class="n sep">🥇</th><th class="n">🥈</th><th class="n">🥉</th><th class="n sep">Výhry</th><th class="n">Štarty</th></tr></thead><tbody>' +
      ids.map(function (i, n) { var s = R.S[i], sig = JSON.stringify(s.t) + s.w + "|" + s.p; if (sig !== prev) rk = n + 1; prev = sig;
        return '<tr class="rk-row' + (rk <= 3 ? " t" + rk : "") + '" data-a="' + i + '"><td class="n rk"><span>' + rk + '.</span></td><td class="nm"><button type="button" aria-expanded="false">' + esc(D.a[i].n) + '</button>' + (function () { var m = [0, 1, 2].map(function (j) { return s.t[0][j] + s.t[1][j]; }), E = ["🥇", "🥈", "🥉"]; return m[0] + m[1] + m[2] ? '<small class="rk-mm">' + m.map(function (v, j) { return v ? E[j] + " " + v : ""; }).filter(Boolean).join("  ") + "</small>" : ""; })() + '</td><td class="n pts">' + fp(s.p) + "</td>" +
          s.t[0].concat(s.t[1]).map(function (v, j) { return '<td class="n' + (j < 3 ? " ge" : "") + (j === 3 ? " sep" : "") + '">' + (v || "") + "</td>"; }).join("") + '<td class="n sep">' + s.w + '</td><td class="n">' + s.st + "</td></tr>"; }).join("") + "</tbody></table></div>"; }
  function draw() {
    var d = disc === "poomsae" ? 1 : 0, K = KATS.filter(function (k) { return k[0] === kat; })[0] || KATS[0], kn = K[0] === "celkovo" ? null : K[1], R = rank(d, kn);
    var tot = R.ids.reduce(function (a, i) { var t = R.S[i].t; for (var j = 0; j < 3; j++) a[j] += t[0][j] + t[1][j]; return a; }, [0, 0, 0]);
    var adult = ["juniors", "seniors", "para"].indexOf(K[0]) >= 0, LBL = K[0] === "celkovo" ? ["Chlapci a muži", "Dievčatá a ženy"] : adult ? ["Muži", "Ženy"] : ["Chlapci", "Dievčatá"];
    var body = !R.ids.length ? '<p class="empty">V tejto kategórii zatiaľ nikto nezískal medailu.</p>' : K[0] === "celkovo" ? table(R, R.ids, d, kn) :
      [["M", LBL[0]], ["F", LBL[1]]].map(function (x) { var ids = R.ids.filter(function (i) { return D.a[i].g === x[0]; }); return ids.length ? '<h3 class="rk-gh">' + x[1] + " <small>" + ids.length + "</small></h3>" + table(R, ids, d, kn) : ""; }).join("");
    box.innerHTML = '<div class="rk-bar"><div class="rk-disc" role="tablist">' + [["kyorugi", "Zápas (kyorugi)"], ["poomsae", "Poomsae"]].map(function (o) { return '<button type="button" role="tab" data-d="' + o[0] + '" aria-selected="' + (o[0] === disc) + '" class="' + (o[0] === disc ? "on" : "") + '">' + o[1] + "</button>"; }).join("") + "</div>" +
      '<span class="rk-tot"><b>' + R.ids.length + "</b> športovcov · 🥇 " + tot[0] + " · 🥈 " + tot[1] + " · 🥉 " + tot[2] + "</span></div>" +
      '<div class="rk-chips">' + KATS.map(function (k) { var n = rank(d, k[0] === "celkovo" ? null : k[1]).ids.length; if (!n && k[0] !== "celkovo") return ""; return '<button type="button" data-k="' + k[0] + '" class="' + (k[0] === kat ? "on" : "") + '">' + esc(k[1]) + "<small>" + n + "</small></button>"; }).join("") + "</div>" + body;
  }
  box.addEventListener("click", function (e) { var t = e.target.closest("button,[data-a]"); if (!t) return;
    if (t.dataset.d) { disc = t.dataset.d; var K = KATS.filter(function (k) { return k[0] === kat; })[0]; if (kat !== "celkovo" && !rank(disc === "poomsae" ? 1 : 0, K[1]).ids.length) kat = "celkovo"; draw(); return; }
    if (t.dataset.k) { kat = t.dataset.k; draw(); return; }
    var tr = e.target.closest(".rk-row"); if (!tr) return; var nx = tr.nextElementSibling, b = tr.querySelector("button");
    if (nx && nx.classList.contains("rk-dt")) { nx.remove(); tr.classList.remove("open"); b.setAttribute("aria-expanded", "false"); return; }
    var K2 = KATS.filter(function (k) { return k[0] === kat; })[0] || KATS[0];
    tr.insertAdjacentHTML("afterend", '<tr class="rk-dt"><td colspan="' + tr.children.length + '">' + det(+tr.dataset.a, disc === "poomsae" ? 1 : 0, K2[0] === "celkovo" ? null : K2[1]) + "</td></tr>"); tr.classList.add("open"); b.setAttribute("aria-expanded", "true"); });
  draw();
})();
