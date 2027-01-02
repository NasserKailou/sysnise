/* Saisie d'une évaluation : réponses enregistrées à la volée, note en direct, analyse financière. */
(function () {
    'use strict';
    var cfg = window.EVALUATION, arbre = cfg.arbre, reponses = cfg.reponses, bilan = cfg.bilan, analyse = cfg.analyse;
    var jeton = document.querySelector('meta[name="csrf-token"]').content;
    var etat = document.getElementById('evEnreg');
    var enAttente = 0, file = Promise.resolve(), cartes = {};

    function el(tag, attrs, enfants) {
        var n = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (k) {
            var v = attrs[k];
            if (k === 'texte') n.textContent = v;
            else if (k.indexOf('on') === 0) n.addEventListener(k.slice(2), v);
            else if (v === true) n.setAttribute(k, '');
            else if (v !== false && v !== null && v !== undefined) n.setAttribute(k, v);
        });
        (enfants || []).forEach(function (e) { if (e !== null && e !== undefined) n.appendChild(typeof e === 'string' ? document.createTextNode(e) : e); });
        return n;
    }
    function nombre(v, d) { return v === null || v === undefined ? '—' : Number(v).toLocaleString('fr-FR', { maximumFractionDigits: d === undefined ? 2 : d }); }

    function requete(methode, url, corps) {
        return fetch(url, {
            method: methode, credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': jeton },
            body: JSON.stringify(corps)
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (d) {
                if (!r.ok) throw new Error(d.errors ? Object.values(d.errors)[0][0] : (d.message || 'Erreur ' + r.status));
                return d;
            });
        });
    }

    /* ---------- Réponses ---------- */
    function enregistrer(id) {
        enAttente++;
        etat.textContent = 'Enregistrement…';
        etat.className = 'ev-enreg';
        // Une file : les réponses arrivent au serveur dans l'ordre de saisie
        file = file.then(function () {
            return requete('PUT', cfg.urls.reponses + '/' + id, reponses[id]).then(function (d) {
                bilan = d.bilan;
                cartes[id].classList.remove('en-erreur');
                if (--enAttente === 0) etat.textContent = '✓ Enregistré';
                dessinerBilan();
            }).catch(function (e) {
                enAttente--;
                cartes[id].classList.add('en-erreur');
                etat.textContent = 'Non enregistré : ' + e.message;
                etat.className = 'ev-enreg erreur';
            });
        });
    }
    window.addEventListener('beforeunload', function (e) { if (enAttente > 0) { e.preventDefault(); e.returnValue = ''; } });

    function reponse(id) { return reponses[id] || (reponses[id] = { modalite_id: null, note: null, justification: null }); }

    function carte(c, numero) {
        var r = reponses[c.id] || {};
        var verrou = !cfg.droits.repondre;
        var controle;
        if (c.type_reponse === 'choix') {
            controle = el('div', { 'class': 'ev-choix', role: 'radiogroup', 'aria-label': c.intitule }, c.modalites.map(function (m) {
                var b = el('button', {
                    type: 'button', role: 'radio', 'aria-checked': r.modalite_id === m.id ? 'true' : 'false', disabled: verrou,
                    onclick: function () {
                        var rep = reponse(c.id);
                        rep.modalite_id = rep.modalite_id === m.id ? null : m.id;
                        b.parentNode.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-checked', 'false'); });
                        b.setAttribute('aria-checked', rep.modalite_id ? 'true' : 'false');
                        enregistrer(c.id);
                    }
                }, [el('span', { texte: m.libelle }), el('small', { texte: m.non_concerne ? 'hors calcul' : nombre(m.points) + ' pt' })]);
                return b;
            }));
        } else {
            var valeur = r.note === null || r.note === undefined ? '' : String(r.note).replace('.', ',');
            var champ = el('input', { type: 'text', inputmode: 'decimal', 'class': 'form-control form-control-sm', 'aria-label': 'Note sur ' + c.points_max, disabled: verrou });
            var curseur = el('input', { type: 'range', min: 0, max: c.points_max, step: c.points_max <= 5 ? 0.25 : 0.5, 'class': 'form-range', 'aria-label': 'Curseur de note', disabled: verrou });
            champ.value = valeur;
            curseur.value = r.note || 0;
            curseur.addEventListener('input', function () { champ.value = String(curseur.value).replace('.', ','); });
            var poser = function (v) { reponse(c.id).note = v === '' ? null : v; enregistrer(c.id); };
            curseur.addEventListener('change', function () { poser(champ.value); });
            champ.addEventListener('change', function () { curseur.value = champ.value.replace(',', '.') || 0; poser(champ.value.trim()); });
            controle = el('div', { 'class': 'ev-note-libre' }, [curseur, champ, el('span', { texte: '/ ' + nombre(c.points_max) })]);
        }

        var justification = el('textarea', { 'class': 'form-control form-control-sm', rows: 2, maxlength: 3000, disabled: verrou, placeholder: 'Justification, pièces consultées…', 'aria-label': 'Justification' });
        justification.value = r.justification || '';
        justification.addEventListener('change', function () { reponse(c.id).justification = justification.value; enregistrer(c.id); });
        var zoneJ = el('div', {}, [justification]);
        zoneJ.hidden = !(r.justification || c.justification_obligatoire);

        var n = el('article', { 'class': 'ev-critere', id: 'critere-' + c.id }, [
            el('div', { 'class': 'ev-critere-tete' }, [
                el('span', { 'class': 'gr-rang', texte: numero }),
                el('div', {}, [
                    el('h4', { texte: c.intitule }),
                    c.aide ? el('p', { 'class': 'ev-aide', texte: c.aide }) : null,
                    el('div', { 'class': 'gr-puces' }, [
                        c.points_max ? el('span', { 'class': 'gr-puce', texte: nombre(c.points_max) + ' point(s)' }) : el('span', { 'class': 'gr-puce', texte: 'Informatif' }),
                        c.eliminatoire ? el('span', { 'class': 'gr-puce rouge', texte: 'Éliminatoire' }) : null,
                        c.justification_obligatoire ? el('span', { 'class': 'gr-puce orange', texte: 'Justification obligatoire' }) : null,
                        el('span', { 'class': 'gr-puce ev-suggestion' })
                    ])
                ])
            ]),
            controle,
            zoneJ,
            zoneJ.hidden && !verrou ? el('button', { type: 'button', 'class': 'ev-lien', texte: '+ Justifier', onclick: function () { zoneJ.hidden = false; this.remove(); justification.focus(); } }) : null
        ]);
        cartes[c.id] = n;
        return n;
    }

    /* ---------- Grille ---------- */
    var conteneur = document.getElementById('evCriteres'), sommaire = document.getElementById('evSommaire');
    function rubrique(r, numero, niveau) {
        var bloc = el('section', { 'class': 'ev-rubrique niveau' + niveau, id: 'rubrique-' + r.id }, [
            el(niveau === 1 ? 'h2' : 'h3', {}, [el('span', { texte: numero + '. ' + r.intitule }), el('small', { 'data-rubrique': r.id })])
        ]);
        r.criteres.forEach(function (c, i) { bloc.appendChild(carte(c, numero + '.' + (i + 1))); });
        r.sous.forEach(function (s, i) { bloc.appendChild(rubrique(s, numero + '.' + (r.criteres.length + i + 1), 2)); });
        return bloc;
    }
    arbre.forEach(function (r, i) {
        conteneur.appendChild(rubrique(r, String(i + 1), 1));
        sommaire.appendChild(el('a', { href: '#rubrique-' + r.id }, [el('span', { texte: (i + 1) + '. ' + r.intitule }), el('small', { 'data-avancement': r.id })]));
    });

    var restants = document.getElementById('evRestants');
    function filtrer() {
        Object.keys(cartes).forEach(function (id) { cartes[id].hidden = restants.checked && bilan.manquants.indexOf(Number(id)) < 0; });
    }
    restants.addEventListener('change', filtrer);

    /* ---------- Bilan : jauge, radar, parts ---------- */
    var SVG = 'http://www.w3.org/2000/svg';
    function svg(tag, attrs, texte) {
        var n = document.createElementNS(SVG, tag);
        Object.keys(attrs).forEach(function (k) { n.setAttribute(k, attrs[k]); });
        if (texte !== undefined) n.textContent = texte;
        return n;
    }
    function radar() {
        var s = document.getElementById('evRadar');
        s.textContent = '';
        // Moins de trois rubriques : on descend d'un niveau pour que le profil ait un sens
        var axes = arbre.length >= 3 ? arbre : arbre.reduce(function (t, r) { return t.concat(r.sous.length ? r.sous : [r]); }, []);
        s.style.display = axes.length >= 3 ? '' : 'none';
        if (axes.length < 3) return;
        var R = 80, point = function (i, v) { var a = Math.PI * 2 * i / axes.length - Math.PI / 2; return [Math.cos(a) * R * v, Math.sin(a) * R * v]; };
        [0.25, 0.5, 0.75, 1].forEach(function (v) {
            s.appendChild(svg('polygon', { points: axes.map(function (_, i) { return point(i, v).join(','); }).join(' '), 'class': 'ev-toile' }));
        });
        var valeurs = axes.map(function (r, i) { return point(i, ((bilan.rubriques[r.id] || {}).pourcentage || 0) / 100); });
        s.appendChild(svg('polygon', { points: valeurs.map(function (p) { return p.join(','); }).join(' '), 'class': 'ev-profil' }));
        axes.forEach(function (r, i) {
            var p = point(i, 1.16), t = svg('text', { x: p[0], y: p[1] + 3, 'text-anchor': 'middle' }, String(i + 1));
            t.appendChild(svg('title', {}, r.intitule));
            s.appendChild(t);
        });
    }
    function dessinerBilan() {
        var j = document.getElementById('evJauge');
        var p = bilan.repondus ? bilan.pourcentage : null, couleur = bilan.classe ? bilan.classe.couleur : '#8c99b3';
        j.textContent = '';
        j.appendChild(el('div', { 'class': 'ev-anneau', style: '--p:' + (p || 0) + ';--c:' + couleur }, [el('span', {}, [el('b', { texte: nombre(p, 1) }), el('small', { texte: '%' })])]));
        j.appendChild(el('strong', { style: 'color:' + couleur, texte: bilan.classe ? bilan.classe.libelle : 'Pas encore noté' }));
        j.appendChild(el('small', { texte: nombre(bilan.score) + ' / ' + nombre(bilan.max) + ' points · ' + bilan.repondus + ' / ' + bilan.criteres + ' réponses' }));

        var a = document.getElementById('evAlertes');
        a.textContent = '';
        if (bilan.eliminatoires.length) a.appendChild(el('p', { 'class': 'ev-alerte', texte: bilan.eliminatoires.length + ' critère(s) éliminatoire(s) non satisfait(s).' }));
        if (bilan.sans_justification.length) a.appendChild(el('p', { 'class': 'ev-alerte orange', texte: bilan.sans_justification.length + ' justification(s) obligatoire(s) à saisir.' }));
        if (bilan.repondus < bilan.criteres) a.appendChild(el('p', { 'class': 'ev-info', texte: 'Note provisoire : les critères sans réponse comptent pour zéro.' }));

        var parts = document.getElementById('evParts');
        parts.textContent = '';
        arbre.forEach(function (r, i) {
            var b = bilan.rubriques[r.id] || {};
            parts.appendChild(el('li', {}, [
                el('div', {}, [el('span', { texte: (i + 1) + '. ' + r.intitule }), el('b', { texte: nombre(b.score) + ' / ' + nombre(b.max) })]),
                el('div', { 'class': 'ev-piste' }, [el('i', { style: 'width:' + (b.pourcentage || 0) + '%' })])
            ]));
        });
        document.querySelectorAll('[data-rubrique]').forEach(function (n) { var b = bilan.rubriques[n.dataset.rubrique] || {}; n.textContent = nombre(b.score) + ' / ' + nombre(b.max); });
        document.querySelectorAll('[data-avancement]').forEach(function (n) {
            var b = bilan.rubriques[n.dataset.avancement] || {};
            n.textContent = b.repondus + '/' + b.criteres;
            n.parentNode.classList.toggle('complet', b.repondus === b.criteres);
        });
        Object.keys(cartes).forEach(function (id) { cartes[id].classList.toggle('repondu', bilan.manquants.indexOf(Number(id)) < 0); });
        radar();
        filtrer();
    }

    function dessinerSuggestions() {
        Object.keys(cartes).forEach(function (id) {
            var s = analyse && analyse.suggestions[id], n = cartes[id].querySelector('.ev-suggestion');
            n.textContent = s ? 'Calcul : ' + (s.ok ? 'satisfait' : 'non satisfait') + ' — ' + s.texte : '';
            n.className = 'gr-puce ev-suggestion ' + (s ? (s.ok ? 'vert' : 'rouge') : '');
        });
    }

    /* ---------- Onglets ---------- */
    document.querySelectorAll('[data-onglet]').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('[data-onglet]').forEach(function (x) { x.classList.toggle('actif', x === b); });
            document.querySelectorAll('[data-panneau]').forEach(function (p) { p.hidden = p.dataset.panneau !== b.dataset.onglet; });
        });
    });

    /* ---------- Analyse financière ---------- */
    var table = document.getElementById('evFlux');
    if (table) {
        var BASE = { investissement: 'Investissement', recettes: 'Recettes', charges: 'Charges d’exploitation', valeur_residuelle: 'Valeur résiduelle', frais_financiers: 'Frais financiers', impot_benefice: 'Impôt sur le bénéfice' };
        var flux = cfg.flux.length ? cfg.flux.map(function (f) { return Object.assign({}, f); }) : [0, 1, 2, 3, 4, 5].map(function (a) { return { annee: a }; });
        var corrections = document.getElementById('evCorrections');
        corrections.checked = flux.some(function (f) { return Object.keys(cfg.corrections).some(function (k) { return Number(f[k]); }); });
        var verrou = !cfg.droits.analyser;

        var colonnes = function () { return Object.assign({}, BASE, corrections.checked ? cfg.corrections : {}); };
        var tableau = function () {
            var cols = colonnes(), cles = Object.keys(cols);
            table.textContent = '';
            table.appendChild(el('thead', {}, [el('tr', {}, [el('th', { texte: 'Année' })].concat(cles.map(function (k) { return el('th', { 'class': 'montant' + (cfg.corrections[k] ? ' eco' : ''), texte: cols[k] }); })))]));
            table.appendChild(el('tbody', {}, flux.map(function (ligne, i) {
                return el('tr', {}, [el('th', { texte: ligne.annee })].concat(cles.map(function (k, j) {
                    var c = el('input', { type: 'text', inputmode: 'decimal', 'class': 'montant', 'data-l': i, 'data-c': j, disabled: verrou, 'aria-label': cols[k] + ', année ' + ligne.annee });
                    c.value = Number(ligne[k]) ? nombre(ligne[k]) : (ligne[k] && isNaN(Number(ligne[k])) ? ligne[k] : '');
                    c.addEventListener('input', function () { ligne[k] = c.value; });
                    return el('td', {}, [c]);
                })));
            })));
        };
        // Coller un bloc venant d'un tableur
        table.addEventListener('paste', function (e) {
            var texte = (e.clipboardData || window.clipboardData).getData('text');
            if (verrou || !/[\t\n]/.test(texte.trim()) || !e.target.dataset.c) return;
            e.preventDefault();
            var cles = Object.keys(colonnes()), l0 = Number(e.target.dataset.l), c0 = Number(e.target.dataset.c);
            texte.replace(/\r/g, '').replace(/\n+$/, '').split('\n').forEach(function (ligne, i) {
                ligne.split('\t').forEach(function (v, j) {
                    if (cles[c0 + j] === undefined || l0 + i > 60) return;
                    while (flux.length <= l0 + i) flux.push({ annee: flux.length });
                    flux[l0 + i][cles[c0 + j]] = v.trim();
                });
            });
            tableau();
        });
        corrections.addEventListener('change', tableau);

        var resultats = function () {
            var z = document.getElementById('evResultats');
            z.textContent = '';
            var r = analyse && analyse.resultats;
            if (!r) return;
            var bloc = function (titre, x, rcb) {
                return el('div', { 'class': 'ev-indic ' + (x.van >= 0 ? 'ok' : 'ko') }, [
                    el('h3', { texte: titre }),
                    el('div', {}, [el('span', { texte: 'VAN' }), el('b', { texte: nombre(x.van) })]),
                    el('div', {}, [el('span', { texte: 'TRI' }), el('b', { texte: x.tri === null ? 'non calculable' : nombre(x.tri) + ' %' })]),
                    el('div', {}, [el('span', { texte: 'Récupération actualisée' }), el('b', { texte: x.delai === null ? '—' : 'année ' + x.delai })]),
                    rcb === undefined ? null : el('div', {}, [el('span', { texte: 'Ratio coût-bénéfice' }), el('b', { texte: nombre(rcb, 3) })])
                ]);
            };
            z.appendChild(el('div', { 'class': 'ev-indics' }, [
                bloc('Intrinsèque (hors frais financiers et impôt)', r.intrinseque),
                bloc('Financière', r.financier, r.rcb_financier),
                bloc('Économique', r.economique, r.rcb_economique)
            ]));
            var max = Math.max.apply(null, r.annees.map(function (a) { return Math.max(Math.abs(a.financier), Math.abs(a.economique)); })) || 1;
            z.appendChild(el('section', { 'class': 'sn-panneau' }, [
                el('h2', { texte: 'Flux nets par année' }),
                el('p', { 'class': 'sn-note', texte: 'Bleu : financier. Vert : économique. Les barres hachurées sont négatives.' }),
                el('div', { 'class': 'ev-histo' }, r.annees.map(function (a) {
                    var barre = function (v, cl) { return el('i', { 'class': cl + (v < 0 ? ' negatif' : ''), style: 'height:' + Math.abs(v) / max * 100 + '%', title: 'Année ' + a.annee + ' : ' + nombre(v) }); };
                    return el('div', {}, [el('span', {}, [barre(a.financier, 'fin'), barre(a.economique, 'eco')]), el('small', { texte: a.annee })]);
                }))
            ]));
            z.appendChild(el('section', { 'class': 'sn-panneau' }, [
                el('h2', { texte: 'Analyse de sensibilité' }),
                el('div', { 'class': 'sn-defilement' }, [el('table', { 'class': 'sn-table table' }, [
                    el('thead', {}, [el('tr', {}, [el('th', { texte: 'Scénario' }), el('th', { 'class': 'montant', texte: 'VAN financière' }), el('th', { 'class': 'montant', texte: 'VAN économique' })])]),
                    el('tbody', {}, r.sensibilite.map(function (s) {
                        return el('tr', {}, [el('td', { texte: s.nom }), el('td', { 'class': 'montant' + (s.van_financiere < 0 ? ' text-danger' : ''), texte: nombre(s.van_financiere) }), el('td', { 'class': 'montant' + (s.van_economique < 0 ? ' text-danger' : ''), texte: nombre(s.van_economique) })]);
                    }))
                ])])
            ]));
        };

        var plus = document.getElementById('evPlusAnnee');
        if (plus) {
            plus.addEventListener('click', function () { if (flux.length <= 60) { flux.push({ annee: flux.length ? Number(flux[flux.length - 1].annee) + 1 : 0 }); tableau(); } });
            document.getElementById('evMoinsAnnee').addEventListener('click', function () { flux.pop(); tableau(); });
            document.getElementById('evCalculer').addEventListener('click', function () {
                var b = this;
                b.disabled = true;
                requete('PUT', cfg.urls.analyse, { taux_financier: document.getElementById('tauxF').value, taux_economique: document.getElementById('tauxE').value, flux: flux })
                    .then(function (d) { analyse = d.analyse; resultats(); dessinerSuggestions(); etat.textContent = '✓ Analyse enregistrée'; })
                    .catch(function (e) { window.alert(e.message); })
                    .finally(function () { b.disabled = false; });
            });
        }
        tableau();
        resultats();
    }

    dessinerBilan();
    dessinerSuggestions();
})();
