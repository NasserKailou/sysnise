/* Concepteur de grille : rubriques, critères, modalités, glisser-déposer. */
(function () {
    'use strict';
    var cfg = window.GRILLE, droits = cfg.droits, arbre = cfg.arbre;
    var zone = document.getElementById('grArbre'), editeur = document.getElementById('grEditeur'), poids = document.getElementById('grPoids');
    var plies = {}, glisse = null;
    var COULEURS = ['#0a1845', '#1463ff', '#0e8f8a', '#7a4fc4', '#a8611a', '#0a8a22', '#c0392b', '#5a6a88'];
    var PRESETS = {
        'Oui / Non': [['Oui', 1], ['Non', 0]],
        'Atteint / Partiel / Non': [['Atteint', 1], ['Partiellement atteint', 0.5], ['Non atteint', 0]],
        'Échelle à 5 degrés': [['Très satisfaisant', 1], ['Satisfaisant', 0.75], ['Moyen', 0.5], ['Faible', 0.25], ['Nul', 0]]
    };

    function el(tag, attrs, enfants) {
        var n = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (k) {
            var v = attrs[k];
            if (k === 'texte') n.textContent = v;
            else if (k.indexOf('on') === 0) n.addEventListener(k.slice(2), v);
            else if (v === true) n.setAttribute(k, '');
            else if (v !== false && v !== null && v !== undefined) n.setAttribute(k, v);
        });
        (enfants || []).forEach(function (e) { if (e) n.appendChild(typeof e === 'string' ? document.createTextNode(e) : e); });
        return n;
    }
    function bouton(icone, titre, action, classe) {
        return el('button', { type: 'button', 'class': classe || 'gr-outil', title: titre, 'aria-label': titre, onclick: function (ev) { ev.stopPropagation(); action(); } }, [el('i', { 'class': 'bi bi-' + icone })]);
    }
    function nombre(v) { return (Math.round(v * 100) / 100).toLocaleString('fr-FR'); }
    function total(r) {
        return r.criteres.reduce(function (s, c) { return s + c.points_max; }, 0) + r.sous.reduce(function (s, x) { return s + total(x); }, 0);
    }

    /* ---------- Échanges avec le serveur ---------- */
    function envoyer(methode, url, corps) {
        return fetch(url, {
            method: methode, credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: corps ? JSON.stringify(corps) : undefined
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (d) {
                if (!r.ok) {
                    var e = d.errors ? Object.values(d.errors).map(function (x) { return x[0]; }).join('\n') : (d.message || 'Erreur ' + r.status);
                    throw new Error(e);
                }
                arbre = d.arbre;
                dessiner();
                return d;
            });
        }).catch(function (e) { window.alert(e.message); throw e; });
    }

    /* ---------- Poids des rubriques ---------- */
    function dessinerPoids() {
        var somme = arbre.reduce(function (s, r) { return s + total(r); }, 0);
        poids.textContent = '';
        var barre = el('div', { 'class': 'gr-barre' });
        var legende = el('div', { 'class': 'gr-legende' }, [el('strong', { texte: 'Total : ' + nombre(somme) + ' points' })]);
        arbre.forEach(function (r, i) {
            var p = total(r), part = somme ? p / somme * 100 : 0, c = COULEURS[i % COULEURS.length];
            barre.appendChild(el('span', { style: 'width:' + part + '%;background:' + c, title: r.intitule + ' : ' + nombre(p) + ' points' }));
            legende.appendChild(el('span', {}, [el('i', { style: 'background:' + c }), r.intitule + ' · ' + nombre(part) + ' %']));
        });
        poids.appendChild(barre);
        poids.appendChild(legende);
    }

    /* ---------- Glisser-déposer ---------- */
    function deplacable(noeud, info) {
        if (!droits.deplacer) return;
        noeud.setAttribute('draggable', 'true');
        noeud.addEventListener('dragstart', function (e) { e.stopPropagation(); glisse = info; e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', info.id); });
        noeud.addEventListener('dragend', function () { glisse = null; });
    }
    function recevoir(noeud, accepte, deposer) {
        if (!droits.deplacer) return;
        noeud.addEventListener('dragover', function (e) { if (glisse && accepte(glisse)) { e.preventDefault(); e.stopPropagation(); noeud.classList.add('gr-cible'); } });
        noeud.addEventListener('dragleave', function () { noeud.classList.remove('gr-cible'); });
        noeud.addEventListener('drop', function (e) {
            noeud.classList.remove('gr-cible');
            if (glisse && accepte(glisse)) { e.preventDefault(); e.stopPropagation(); deposer(glisse); }
        });
    }
    function reordonner(type, parent, liste, id, avant) {
        var ids = liste.map(function (x) { return x.id; }).filter(function (x) { return x !== id; });
        var i = avant === null ? ids.length : ids.indexOf(avant);
        ids.splice(i < 0 ? ids.length : i, 0, id);
        envoyer('PUT', cfg.urls.ordre, { type: type, parent: parent, ids: ids });
    }

    /* ---------- Arbre ---------- */
    function ligneCritere(c, r, rang) {
        var reponses = c.type_reponse === 'note'
            ? [el('span', { 'class': 'gr-puce', texte: 'Note de 0 à ' + nombre(c.points_max) })]
            : c.modalites.map(function (m) { return el('span', { 'class': 'gr-puce', texte: m.libelle + (m.non_concerne ? ' (hors calcul)' : ' · ' + nombre(m.points)) }); });
        var n = el('div', { 'class': 'gr-critere', 'data-texte': c.intitule.toLowerCase(), tabindex: '0' }, [
            el('span', { 'class': 'gr-rang', texte: rang }),
            el('div', { 'class': 'gr-contenu' }, [
                el('div', { 'class': 'gr-nom', texte: c.intitule }),
                el('div', { 'class': 'gr-puces' }, reponses.concat([
                    c.eliminatoire ? el('span', { 'class': 'gr-puce rouge', texte: 'Éliminatoire' }) : null,
                    c.justification_obligatoire ? el('span', { 'class': 'gr-puce orange', texte: 'Justification obligatoire' }) : null,
                    c.regle_auto ? el('span', { 'class': 'gr-puce vert', texte: 'Aide au calcul' }) : null
                ]))
            ]),
            el('span', { 'class': 'gr-points', texte: c.points_max ? nombre(c.points_max) + ' pts' : 'Informatif' }),
            el('span', { 'class': 'gr-actions' }, [
                droits.cModifier ? bouton('pencil', 'Modifier le critère', function () { editerCritere(c, r); }) : null,
                droits.cAjouter ? bouton('copy', 'Dupliquer le critère', function () { envoyer('POST', cfg.urls.rubriques + '/' + r.id + '/criteres', copie(c)); }) : null,
                droits.cSupprimer ? bouton('trash', 'Supprimer le critère', function () {
                    if (window.confirm('Supprimer le critère « ' + c.intitule + ' » ?')) envoyer('DELETE', cfg.urls.criteres + '/' + c.id).then(fermer);
                }) : null
            ])
        ]);
        deplacable(n, { type: 'critere', id: c.id });
        recevoir(n, function (g) { return g.type === 'critere' && g.id !== c.id; }, function (g) { reordonner('critere', r.id, r.criteres, g.id, c.id); });
        return n;
    }

    function copie(c) {
        return Object.assign({}, c, { id: undefined, intitule: (c.intitule + ' (copie)').slice(0, 500), modalites: c.modalites.map(function (m) { return Object.assign({}, m, { id: undefined }); }) });
    }

    function blocRubrique(r, numero, niveau, parent) {
        var corps = el('div', { 'class': 'gr-dedans' });
        corps.hidden = !!plies[r.id];
        var tete = el('header', {}, [
            bouton(corps.hidden ? 'chevron-right' : 'chevron-down', 'Replier ou déplier', function () { plies[r.id] = !plies[r.id]; dessiner(); }, 'gr-pli'),
            el('span', { 'class': 'gr-numero', texte: numero }),
            el('h3', { texte: r.intitule }),
            el('span', { 'class': 'gr-points', texte: nombre(total(r)) + ' pts' }),
            el('span', { 'class': 'gr-actions' }, [
                droits.cAjouter ? bouton('plus-circle', 'Ajouter un critère', function () { editerCritere(null, r); }) : null,
                droits.rAjouter && niveau === 1 ? bouton('diagram-2', 'Ajouter une sous-rubrique', function () { editerRubrique(null, r.id); }) : null,
                droits.rModifier ? bouton('pencil', 'Modifier la rubrique', function () { editerRubrique(r, parent); }) : null,
                droits.rSupprimer ? bouton('trash', 'Supprimer la rubrique', function () {
                    if (window.confirm('Supprimer « ' + r.intitule + ' » avec tout son contenu ?')) envoyer('DELETE', cfg.urls.rubriques + '/' + r.id).then(fermer);
                }) : null
            ])
        ]);
        r.criteres.forEach(function (c, i) { corps.appendChild(ligneCritere(c, r, numero + '.' + (i + 1))); });
        r.sous.forEach(function (s, i) { corps.appendChild(blocRubrique(s, numero + '.' + (r.criteres.length + i + 1), 2, r.id)); });
        if (!r.criteres.length && !r.sous.length) corps.appendChild(el('p', { 'class': 'gr-vide', texte: 'Aucun critère. Ajoutez-en un ou glissez-en un ici.' }));

        var bloc = el('section', { 'class': 'gr-rubrique niveau' + niveau, style: '--c:' + COULEURS[(parseInt(numero, 10) - 1) % COULEURS.length] }, [tete, corps]);
        deplacable(bloc, { type: 'rubrique', id: r.id, feuille: !r.sous.length, parent: parent });
        recevoir(tete, function (g) { return g.type === 'critere' || (g.type === 'rubrique' && g.id !== r.id && (niveau === 1 || g.feuille)); }, function (g) {
            if (g.type === 'critere') return reordonner('critere', r.id, r.criteres, g.id, null);
            var freres = parent === null ? arbre : trouver(parent).sous;
            reordonner('rubrique', parent, freres, g.id, r.id);
        });
        return bloc;
    }

    function trouver(id) {
        for (var i = 0; i < arbre.length; i++) {
            if (arbre[i].id === id) return arbre[i];
            for (var j = 0; j < arbre[i].sous.length; j++) if (arbre[i].sous[j].id === id) return arbre[i].sous[j];
        }
        return null;
    }

    function dessiner() {
        zone.textContent = '';
        arbre.forEach(function (r, i) { zone.appendChild(blocRubrique(r, String(i + 1), 1, null)); });
        if (!arbre.length) zone.appendChild(el('p', { 'class': 'sn-panneau', texte: 'La grille est vide. Commencez par ajouter une rubrique.' }));
        dessinerPoids();
        filtrer();
    }

    /* ---------- Éditeur ---------- */
    function fermer() { editeur.hidden = true; editeur.textContent = ''; }
    function ouvrir(titre, champs, enregistrer) {
        editeur.textContent = '';
        var form = el('form', { onsubmit: function (e) { e.preventDefault(); enregistrer().then(fermer).catch(function () {}); } }, [el('h2', { texte: titre })].concat(champs, [
            el('div', { 'class': 'gr-boutons' }, [
                el('button', { type: 'submit', 'class': 'btn btn-sm btn-primary', texte: 'Enregistrer' }),
                el('button', { type: 'button', 'class': 'btn btn-sm btn-outline-secondary', texte: 'Fermer', onclick: fermer })
            ])
        ]));
        editeur.appendChild(form);
        editeur.hidden = false;
        form.querySelector('textarea, input').focus();
    }
    function champ(libelle, controle) { return el('label', {}, [el('span', { texte: libelle }), controle]); }
    function saisie(type, valeur, attrs) {
        var c = el(type === 'zone' ? 'textarea' : 'input', Object.assign({ 'class': 'form-control form-control-sm' }, type === 'zone' ? { rows: 2 } : { type: type }, attrs || {}));
        c.value = valeur === null || valeur === undefined ? '' : valeur;
        return c;
    }
    function coche(libelle, valeur) {
        var c = el('input', { type: 'checkbox' });
        c.checked = !!valeur;
        return { noeud: el('label', { 'class': 'ev-coche' }, [c, ' ' + libelle]), controle: c };
    }

    function editerRubrique(r, parent) {
        var nom = saisie('text', r && r.intitule, { maxlength: 255, required: true });
        var desc = saisie('zone', r && r.description, { maxlength: 3000 });
        ouvrir(r ? 'Modifier la rubrique' : (parent ? 'Nouvelle sous-rubrique' : 'Nouvelle rubrique'),
            [champ('Intitulé', nom), champ('Description', desc)],
            function () {
                var corps = { intitule: nom.value, description: desc.value, rubrique_id: parent };
                return r ? envoyer('PUT', cfg.urls.rubriques + '/' + r.id, corps) : envoyer('POST', cfg.urls.rubriques, corps);
            });
    }

    function editerCritere(c, r) {
        var nom = saisie('zone', c && c.intitule, { maxlength: 500, required: true });
        var aide = saisie('zone', c && c.aide, { maxlength: 3000 });
        var max = saisie('text', c ? c.points_max : 2, { inputmode: 'decimal', required: true });
        var type = el('select', { 'class': 'form-select form-select-sm' }, [el('option', { value: 'choix', texte: 'Choix parmi des modalités' }), el('option', { value: 'note', texte: 'Note libre entre 0 et le maximum' })]);
        type.value = c ? c.type_reponse : 'choix';
        var regle = el('select', { 'class': 'form-select form-select-sm' }, [el('option', { value: '', texte: 'Aucune' })].concat(Object.keys(cfg.regles).map(function (k) { return el('option', { value: k, texte: cfg.regles[k] }); })));
        regle.value = (c && c.regle_auto) || '';
        var elim = coche('Éliminatoire (0 point place l’évaluation dans la classe la plus basse)', c && c.eliminatoire);
        var justif = coche('Justification obligatoire', c && c.justification_obligatoire);

        var liste = el('div', { 'class': 'gr-modalites' });
        function ajouter(m) {
            var l = saisie('text', m.libelle, { maxlength: 255, required: true, placeholder: 'Libellé', 'aria-label': 'Libellé de la modalité' });
            var p = saisie('text', m.points, { inputmode: 'decimal', placeholder: 'Points', 'aria-label': 'Points de la modalité' });
            var nc = coche('hors calcul', m.non_concerne);
            p.disabled = nc.controle.checked;
            nc.controle.addEventListener('change', function () { p.disabled = nc.controle.checked; });
            var ligne = el('div', { 'class': 'gr-modalite' }, [l, p, nc.noeud, bouton('x-lg', 'Retirer', function () { ligne.remove(); })]);
            ligne.lire = function () { return { id: m.id, libelle: l.value, points: nc.controle.checked ? 0 : p.value, non_concerne: nc.controle.checked }; };
            liste.appendChild(ligne);
        }
        (c ? c.modalites : []).forEach(ajouter);
        function appliquer(nomPreset) {
            var m = parseFloat(String(max.value).replace(',', '.')) || 0;
            liste.textContent = '';
            PRESETS[nomPreset].forEach(function (x) { ajouter({ libelle: x[0], points: Math.round(x[1] * m * 100) / 100 }); });
        }
        if (!c) appliquer('Atteint / Partiel / Non');

        var bloc = el('fieldset', {}, [
            el('legend', { texte: 'Modalités de réponse' }),
            el('div', { 'class': 'gr-presets' }, Object.keys(PRESETS).map(function (k) { return el('button', { type: 'button', 'class': 'gr-puce', texte: k, onclick: function () { appliquer(k); } }); })),
            liste,
            el('button', { type: 'button', 'class': 'btn btn-sm btn-outline-primary', texte: '+ Modalité', onclick: function () { ajouter({ libelle: '', points: 0 }); } })
        ]);
        function basculer() { bloc.disabled = bloc.hidden = type.value !== 'choix'; }
        type.addEventListener('change', basculer);
        basculer();

        ouvrir(c ? 'Modifier le critère' : 'Nouveau critère — ' + r.intitule,
            [champ('Critère', nom), champ('Aide à la notation', aide), champ('Points au maximum (0 = informatif)', max), champ('Type de réponse', type), bloc, champ('Aide au calcul (analyse financière)', regle), elim.noeud, justif.noeud],
            function () {
                var corps = {
                    intitule: nom.value, aide: aide.value, points_max: max.value, type_reponse: type.value, regle_auto: regle.value || null,
                    eliminatoire: elim.controle.checked, justification_obligatoire: justif.controle.checked,
                    modalites: type.value === 'choix' ? Array.prototype.map.call(liste.children, function (l) { return l.lire(); }) : []
                };
                return c ? envoyer('PUT', cfg.urls.criteres + '/' + c.id, corps) : envoyer('POST', cfg.urls.rubriques + '/' + r.id + '/criteres', corps);
            });
    }

    /* ---------- Recherche et outils ---------- */
    var recherche = document.getElementById('grRecherche');
    function filtrer() {
        var t = recherche.value.trim().toLowerCase();
        zone.querySelectorAll('.gr-critere').forEach(function (n) { n.hidden = !!t && n.dataset.texte.indexOf(t) < 0; });
        if (t) zone.querySelectorAll('.gr-dedans').forEach(function (n) { n.hidden = false; });
    }
    recherche.addEventListener('input', function () { dessiner(); });

    document.getElementById('grPlier').addEventListener('click', function () {
        var replier = !arbre.every(function (r) { return plies[r.id]; });
        arbre.forEach(function (r) { plies[r.id] = replier; });
        this.textContent = replier ? 'Tout déplier' : 'Tout replier';
        dessiner();
    });
    var nouvelle = document.getElementById('grNouvelleRubrique');
    if (nouvelle) nouvelle.addEventListener('click', function () { editerRubrique(null, null); });

    var classes = document.getElementById('grClasses'), ajout = document.getElementById('grAjouterClasse');
    classes.addEventListener('click', function (e) {
        var b = e.target.closest('[data-retirer]');
        if (b && classes.children.length > 2) b.closest('.gr-classe').remove();
    });
    if (ajout) ajout.addEventListener('click', function () {
        var copie = classes.lastElementChild.cloneNode(true), i = Date.now() % 100000;
        copie.querySelectorAll('input').forEach(function (c) { c.name = c.name.replace(/classes\[\d+\]/, 'classes[' + i + ']'); if (c.type !== 'color') c.value = ''; });
        classes.appendChild(copie);
    });

    dessiner();
})();
