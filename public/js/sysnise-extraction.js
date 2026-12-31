/* Extraction de données : critères à cocher, résumé de la sélection, tableau exportable. */
(function ($) {
    'use strict';

    var cfg = window.EXTRACTION;
    if (!cfg) return;

    var dims = cfg.dimensions.map(function (d) {
        return $.extend({ choix: new Set(), plies: new Set(), filtre: '' }, d);
    });
    var courant = dims[0], table = null, resultat = '';
    var par = function (id) { return document.getElementById(id); };

    function el(balise, classe, texte) {
        var e = document.createElement(balise);
        if (classe) e.className = classe;
        if (texte !== undefined && texte !== null) e.textContent = texte;
        return e;
    }
    var normal = function (t) { return String(t || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase(); };
    var nombre = function (n) { return Number(n).toLocaleString('fr-FR', { maximumFractionDigits: 4 }); };

    /* ---------- Hiérarchies (zones, résultats du cadre) ---------- */
    function enfants(liste, id) { return liste.filter(function (x) { return x.parent === id; }); }
    function descendants(liste, id, vus) {
        vus = vus || new Set([id]);
        return enfants(liste, id).reduce(function (t, e) {
            if (vus.has(e.id)) return t;
            vus.add(e.id);
            return t.concat(e, descendants(liste, e.id, vus));
        }, []);
    }
    /* Liste à plat dans l'ordre de l'arbre, avec la profondeur de chaque élément. */
    function ordonner(liste, ignorerPlis) {
        var ids = new Set(liste.map(function (x) { return x.id; })), sortie = [];
        (function visiter(noeuds, prof) {
            noeuds.forEach(function (n) {
                if (prof > 30) return;
                var fils = enfants(liste, n.id);
                sortie.push({ x: n, prof: prof, fils: fils.length });
                if (!ignorerPlis || !ignorerPlis.has(n.id)) visiter(fils, prof + 1);
            });
        })(liste.filter(function (x) { return !x.parent || !ids.has(x.parent); }), 0);
        return sortie;
    }

    /* Indicateurs rattachés à un résultat du cadre ou à ses sous-résultats. */
    function indicateursDe(resultat) {
        var ids = new Set([resultat].concat(descendants(cfg.resultats, resultat).map(function (r) { return r.id; })));
        return new Set(cfg.liens.filter(function (l) { return ids.has(l[0]); }).map(function (l) { return l[1]; }));
    }

    function visibles() {
        var q = normal(courant.filtre), permis = null;
        if (courant === dims[0] && resultat) permis = indicateursDe(resultat);

        return ordonner(courant.elements, q ? null : courant.plies).filter(function (l) {
            return (!permis || permis.has(l.x.id)) && (!q || normal((l.x.code || '') + ' ' + l.x.nom).indexOf(q) !== -1);
        });
    }

    /* ---------- Dessin ---------- */
    function onglets() {
        var zone = par('exOnglets');
        zone.textContent = '';
        dims.forEach(function (d) {
            var b = el('button'), texte = el('span', '', d.nom);
            b.type = 'button';
            b.setAttribute('role', 'tab');
            b.setAttribute('aria-selected', String(d === courant));
            texte.appendChild(el('small', '', d.choix.size ? nombre(d.choix.size) + ' choisi(s)' : (d.obligatoire ? 'à choisir' : 'tout')));
            b.appendChild(el('i', 'bi ' + d.icone));
            b.appendChild(texte);
            b.addEventListener('click', function () { courant = d; par('exRecherche').value = d.filtre; dessiner(); });
            zone.appendChild(b);
        });
    }

    function liste() {
        var ul = par('exListe'), lignes = visibles(), arborescent = courant.elements.some(function (x) { return x.parent; });
        ul.textContent = '';
        lignes.forEach(function (l) {
            var x = l.x, li = el('li', courant.choix.has(x.id) ? 'coche' : ''), lab = el('label'), c = el('input', 'form-check-input');
            if (arborescent) {
                li.style.paddingLeft = (6 + l.prof * 20) + 'px';
                var pli = el('button', 'ex-pli');
                pli.type = 'button';
                pli.disabled = !l.fils;
                pli.setAttribute('aria-label', 'Déplier ou replier ' + x.nom);
                pli.appendChild(el('i', 'bi ' + (courant.plies.has(x.id) ? 'bi-chevron-right' : 'bi-chevron-down')));
                pli.addEventListener('click', function () {
                    if (courant.plies.has(x.id)) courant.plies.delete(x.id); else courant.plies.add(x.id);
                    liste();
                });
                li.appendChild(pli);
            }
            c.type = 'checkbox';
            c.checked = courant.choix.has(x.id);
            c.addEventListener('change', function () {
                /* La case ne concerne que l'élément coché, jamais ses enfants. */
                if (c.checked) courant.choix.add(x.id); else courant.choix.delete(x.id);
                dessiner();
            });
            lab.appendChild(c);
            if (x.code) lab.appendChild(el('span', 'ex-code', x.code));
            lab.appendChild(el('span', '', x.nom));
            li.appendChild(lab);
            if (l.fils) li.appendChild(boutonGroupe(x));
            ul.appendChild(li);
        });
        if (!lignes.length) ul.appendChild(el('li', 'ex-vide', 'Aucun élément à afficher.'));
    }

    /* Cocher (ou décocher) volontairement tout ce qu'un élément contient. */
    function boutonGroupe(x) {
        var d = courant, sous = descendants(d.elements, x.id);
        var tous = sous.every(function (e) { return d.choix.has(e.id); });
        var b = el('button', 'ex-groupe', (tous ? '− ' : '+ ') + 'sous-zones (' + nombre(sous.length) + ')');
        b.type = 'button';
        b.title = (tous ? 'Décocher' : 'Cocher') + ' les zones contenues dans ' + x.nom;
        b.addEventListener('click', function () {
            sous.forEach(function (e) { if (tous) d.choix.delete(e.id); else d.choix.add(e.id); });
            dessiner();
        });
        return b;
    }

    /* ---------- Filtre par résultat du cadre ---------- */
    function ouvrirFiltre(ouvert) {
        par('exFiltrePanneau').hidden = !ouvert;
        par('exFiltreBouton').setAttribute('aria-expanded', String(ouvert));
    }

    function listeFiltre() {
        var ul = par('exFiltreListe'), q = normal(par('exFiltreRecherche').value);
        var lignes = [{ x: { id: '', nom: 'Tous les résultats du cadre' }, prof: 0 }].concat(ordonner(cfg.resultats));
        ul.textContent = '';
        lignes.forEach(function (l) {
            if (q && normal(l.x.nom).indexOf(q) === -1) return;
            var li = el('li'), b = el('button', '', l.x.nom);
            b.type = 'button';
            b.style.setProperty('--prof', Math.min(l.prof, 6));
            b.setAttribute('aria-current', String(l.x.id === resultat));
            b.addEventListener('click', function () {
                resultat = l.x.id;
                par('exFiltreBouton').textContent = l.x.nom;
                ouvrirFiltre(false);
                liste();
            });
            li.appendChild(b);
            ul.appendChild(li);
        });
    }

    function resume() {
        var zone = par('exResume');
        zone.textContent = '';
        dims.forEach(function (d) {
            var puces = el('div', 'ex-puces'), choisis = d.elements.filter(function (x) { return d.choix.has(x.id); });
            zone.appendChild(el('h3', '', d.nom));
            choisis.slice(0, 5).forEach(function (x) {
                var b = el('button', '', x.nom + ' ×');
                b.type = 'button';
                b.title = 'Retirer ' + x.nom;
                b.addEventListener('click', function () { d.choix.delete(x.id); dessiner(); });
                puces.appendChild(b);
            });
            if (choisis.length > 5) puces.appendChild(el('span', '', '+ ' + nombre(choisis.length - 5) + ' autre(s)'));
            if (!choisis.length) puces.appendChild(el('span', '', d.obligatoire ? 'Aucun pour le moment' : 'Tout est inclus'));
            zone.appendChild(puces);
        });
        var pret = dims[0].choix.size > 0;
        par('exExtraire').disabled = !pret;
        par('exAide').textContent = pret ? 'Un critère laissé vide inclut tout.' : 'Cochez au moins un indicateur.';
    }

    function dessiner() {
        var position = par('exListe').scrollTop;
        par('exFiltre').hidden = courant !== dims[0];
        onglets();
        liste();
        resume();
        par('exListe').scrollTop = position;
    }

    /* ---------- Résultats ---------- */
    function colonne(champ) {
        return { data: champ, defaultContent: '—', render: $.fn.dataTable.render.text() };
    }

    function afficher(donnees) {
        par('exResultats').hidden = false;
        par('exNombre').textContent = nombre(donnees.length);
        par('exMessage').hidden = donnees.length > 0;
        par('exMessage').textContent = 'Aucune donnée ne correspond à ces critères.';
        par('exTableau').hidden = donnees.length === 0;
        if (!donnees.length) return;

        donnees.forEach(function (l) { if (!l.desagregations) l.desagregations = '—'; });
        if (table) {
            table.clear().rows.add(donnees).draw();
        } else {
            var exporter = { orthogonal: 'export' };
            table = $('#exTable').DataTable({
                data: donnees,
                scrollX: true,
                responsive: false,
                layout: {
                    topStart: { buttons: [
                        { extend: 'excelHtml5', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm', title: 'Extraction SysNISE', exportOptions: exporter },
                        { extend: 'csvHtml5', text: '<i class="bi bi-filetype-csv"></i> CSV', className: 'btn btn-sm', title: 'Extraction SysNISE', bom: true, fieldSeparator: ';', exportOptions: exporter }
                    ] },
                    topEnd: ['pageLength', 'search']
                },
                columns: [
                    colonne('indicateur_intitule'), colonne('zone_intitule'), colonne('periode_intitule'), colonne('nature_donnee_intitule'),
                    { data: 'valeur', className: 'montant', render: function (v, type) { return type === 'display' && v !== null ? nombre(v) : v; } },
                    colonne('unite_indicateur_intitule'), colonne('desagregations'), colonne('source_indicateur_intitule'), colonne('commentaire_intitule')
                ]
            });
        }
        table.columns.adjust();
        par('exResultats').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /* ---------- Démarrage ---------- */
    par('exFiltreBouton').addEventListener('click', function () {
        var ouvrir = par('exFiltrePanneau').hidden;
        if (ouvrir) { par('exFiltreRecherche').value = ''; listeFiltre(); }
        ouvrirFiltre(ouvrir);
    });
    par('exFiltreRecherche').addEventListener('input', listeFiltre);
    document.addEventListener('click', function (e) {
        if (!par('exFiltre').contains(e.target)) ouvrirFiltre(false);
    });
    par('exFiltre').addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { ouvrirFiltre(false); par('exFiltreBouton').focus(); }
    });
    par('exRecherche').addEventListener('input', function () { courant.filtre = this.value; liste(); });
    par('exTout').addEventListener('click', function () { visibles().forEach(function (l) { courant.choix.add(l.x.id); }); dessiner(); });
    par('exRien').addEventListener('click', function () {
        visibles().forEach(function (l) { courant.choix.delete(l.x.id); });
        dessiner();
    });
    par('exReinitialiser').addEventListener('click', function () {
        dims.forEach(function (d) { d.choix.clear(); d.plies.clear(); d.filtre = ''; });
        courant = dims[0];
        par('exRecherche').value = '';
        resultat = '';
        par('exFiltreBouton').textContent = 'Tous les résultats du cadre';
        ouvrirFiltre(false);
        par('exResultats').hidden = true;
        dessiner();
    });
    par('exExtraire').addEventListener('click', function () {
        var bouton = this, envoi = {};
        dims.forEach(function (d) { envoi[d.cle] = Array.from(d.choix); });
        bouton.disabled = true;
        $.post(cfg.url, envoi).done(afficher).always(function () { bouton.disabled = dims[0].choix.size === 0; });
    });
    document.querySelectorAll('[data-cmr]').forEach(function (b) {
        b.addEventListener('click', function () {
            window.location.href = par('exCadre').selectedOptions[0].dataset[b.dataset.cmr];
        });
    });

    dessiner();
})(jQuery);
