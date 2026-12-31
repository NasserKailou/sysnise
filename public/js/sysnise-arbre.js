/* Cadre de résultats : arbre et carte mentale, sans dépendance autre que jQuery et Bootstrap. */
(function ($) {
    'use strict';

    var cfg = window.CADRE_RESULTATS;
    if (!cfg) return;

    var droits = cfg.droits, noeuds = new Map(), choisi = null, deplace = null;
    var arbre = document.getElementById('crArbre'), scene = document.getElementById('crScene'),
        toile = document.getElementById('crToile'), liens = document.getElementById('crLiens');

    cfg.noeuds.forEach(function (n) { noeuds.set(n.id, { id: n.id, parent: n.parent, nom: n.nom, indicateurs: n.indicateurs, ouvert: true }); });

    var enfants = function (id) { return Array.from(noeuds.values()).filter(function (n) { return n.parent === id; }); };
    var racines = function () { return Array.from(noeuds.values()).filter(function (n) { return n.parent === null || !noeuds.has(n.parent); }); };
    var niveau = function (n) { var p = 1; while (n.parent !== null && noeuds.has(n.parent) && p < 50) { n = noeuds.get(n.parent); p++; } return p; };
    var descendants = function (id) { return enfants(id).reduce(function (t, e) { return t.concat(e, descendants(e.id)); }, []); };

    function el(balise, classe, texte) {
        var e = document.createElement(balise);
        if (classe) e.className = classe;
        if (texte !== undefined) e.textContent = texte;
        return e;
    }
    function bouton(icone, titre, action) {
        var b = el('button');
        b.type = 'button'; b.title = titre; b.setAttribute('aria-label', titre);
        b.appendChild(el('i', 'bi ' + icone));
        b.addEventListener('click', function (e) { e.stopPropagation(); action(); });
        return b;
    }
    function api(methode, url, donnees) {
        return $.ajax({ url: url, type: methode, data: donnees === undefined ? undefined : JSON.stringify(donnees), contentType: 'application/json' });
    }

    /* ---------- Dessin ---------- */
    function branche(n) {
        var li = el('li'), fils = enfants(n.id), prof = niveau(n);
        li.dataset.id = n.id;
        li.dataset.niveau = ((prof - 1) % 6) + 1;
        li.setAttribute('role', 'treeitem');
        li.setAttribute('aria-expanded', String(n.ouvert));
        if (choisi === n.id) li.classList.add('choisi');

        var ligne = el('div', 'cr-noeud');
        var pli = bouton('bi-chevron-right', 'Déplier ou replier', function () { n.ouvert = !n.ouvert; li.setAttribute('aria-expanded', String(n.ouvert)); tracer(); });
        pli.className = 'cr-pli';
        pli.disabled = fils.length === 0;

        var carte = el('div', 'cr-carte');
        carte.tabIndex = 0;
        var haut = el('div', 'cr-haut');
        haut.appendChild(el('span', 'cr-etiquette', 'Niveau ' + prof));
        haut.appendChild(el('span', 'cr-puce' + (n.indicateurs ? '' : ' zero'), n.indicateurs + ' indicateur' + (n.indicateurs > 1 ? 's' : '')));
        if (fils.length) haut.appendChild(el('span', 'cr-puce', fils.length + ' sous-résultat' + (fils.length > 1 ? 's' : '')));
        var boutons = el('span', 'cr-boutons');
        if (droits.ajouter) boutons.appendChild(bouton('bi-plus-lg', 'Ajouter un sous-résultat', function () { ajouter(n.id); }));
        if (droits.modifier) boutons.appendChild(bouton('bi-pencil', 'Renommer', function () { renommer(n); }));
        if (droits.supprimer) boutons.appendChild(bouton('bi-trash', 'Supprimer', function () { supprimer(n); }));
        haut.appendChild(boutons);
        carte.appendChild(haut);
        carte.appendChild(el('div', 'cr-nom', n.nom));
        carte.addEventListener('click', function () { choisir(n.id); });
        carte.addEventListener('keydown', function (e) { if (e.key === 'Enter' && e.target === carte) choisir(n.id); });

        if (droits.deplacer) {
            carte.draggable = true;
            carte.addEventListener('dragstart', function (e) { deplace = n.id; e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', n.id); });
            carte.addEventListener('dragover', function (e) { if (peutDeplacer(deplace, n.id)) { e.preventDefault(); li.classList.add('cible'); } });
            carte.addEventListener('dragleave', function () { li.classList.remove('cible'); });
            carte.addEventListener('drop', function (e) { e.preventDefault(); li.classList.remove('cible'); deplacer(deplace, n.id); });
        }

        ligne.appendChild(pli);
        ligne.appendChild(carte);
        li.appendChild(ligne);
        if (fils.length) {
            var ul = el('ul');
            ul.setAttribute('role', 'group');
            fils.forEach(function (f) { ul.appendChild(branche(f)); });
            li.appendChild(ul);
        }
        return li;
    }

    function dessiner() {
        arbre.replaceChildren.apply(arbre, racines().map(branche));
        if (!noeuds.size) arbre.appendChild(el('li', 'cr-vide', 'Ce cadre est vide : ajoutez un résultat de premier niveau ou importez le cadre.'));

        var tous = Array.from(noeuds.values()), max = tous.reduce(function (m, n) { return Math.max(m, niveau(n)); }, 1);
        var chiffres = document.getElementById('crChiffres');
        chiffres.replaceChildren();
        [[tous.length, 'résultats'], [max, 'niveaux'], [tous.reduce(function (s, n) { return s + n.indicateurs; }, 0), 'indicateurs rattachés'],
         [tous.filter(function (n) { return !n.indicateurs && !enfants(n.id).length; }).length, 'résultats terminaux sans indicateur']].forEach(function (c) {
            var s = el('span'); s.appendChild(el('b', '', c[0].toLocaleString('fr-FR'))); s.appendChild(document.createTextNode(' ' + c[1])); chiffres.appendChild(s);
        });
        var choix = document.getElementById('crNiveau');
        choix.replaceChildren();
        for (var i = 1; i <= max; i++) choix.appendChild(new Option(String(i), String(i)));
        choix.value = String(max);
        filtrer();
    }

    /* Courbes de la vue « Carte » */
    function tracer() {
        liens.replaceChildren();
        if (scene.dataset.vue !== 'carte') return;
        var base = toile.getBoundingClientRect();
        liens.setAttribute('width', toile.scrollWidth);
        liens.setAttribute('height', toile.scrollHeight);
        arbre.querySelectorAll('li[aria-expanded="true"] > ul > li:not(.masque)').forEach(function (li) {
            var parent = li.parentElement.parentElement.querySelector(':scope > .cr-noeud').getBoundingClientRect();
            var carte = li.querySelector(':scope > .cr-noeud .cr-carte').getBoundingClientRect();
            var x1 = parent.right - base.left, y1 = parent.top + parent.height / 2 - base.top;
            var x2 = carte.left - base.left, y2 = carte.top + carte.height / 2 - base.top, m = (x1 + x2) / 2;
            var trait = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            trait.setAttribute('d', 'M' + x1 + ',' + y1 + ' C' + m + ',' + y1 + ' ' + m + ',' + y2 + ' ' + x2 + ',' + y2);
            trait.setAttribute('fill', 'none');
            trait.setAttribute('stroke', getComputedStyle(li).getPropertyValue('--c') || '#7fb0ff');
            trait.setAttribute('stroke-width', '2');
            trait.setAttribute('opacity', '.55');
            liens.appendChild(trait);
        });
    }

    function filtrer() {
        var q = document.getElementById('crRecherche').value.trim().toLocaleLowerCase('fr');
        var visibles = new Set(), trouves = new Set();
        if (q) {
            noeuds.forEach(function (n) {
                if (n.nom.toLocaleLowerCase('fr').indexOf(q) === -1) return;
                trouves.add(n.id);
                for (var p = n; p; p = noeuds.get(p.parent)) visibles.add(p.id);
            });
        }
        arbre.querySelectorAll('li[data-id]').forEach(function (li) {
            var id = Number(li.dataset.id);
            li.classList.toggle('masque', !!q && !visibles.has(id));
            li.classList.toggle('trouve', trouves.has(id));
            li.setAttribute('aria-expanded', String(q ? visibles.has(id) : noeuds.get(id).ouvert));
        });
        tracer();
    }

    /* ---------- Modifications ---------- */
    function saisir(conteneur, valeur, valider) {
        var champ = el('input', 'cr-saisie'), fini = false;
        champ.value = valeur; champ.maxLength = 255; champ.setAttribute('aria-label', 'Intitulé');
        conteneur.replaceChildren(champ);
        champ.focus(); champ.select();
        function fin(ok) {
            if (fini) return; fini = true;
            var t = champ.value.trim();
            if (ok && t && t !== valeur) valider(t).fail(dessiner); else dessiner();
        }
        champ.addEventListener('click', function (e) { e.stopPropagation(); });
        champ.addEventListener('keydown', function (e) { e.stopPropagation(); if (e.key === 'Enter') fin(true); if (e.key === 'Escape') fin(false); });
        champ.addEventListener('blur', function () { fin(true); });
    }

    function renommer(n) {
        var zone = arbre.querySelector('li[data-id="' + n.id + '"] > .cr-noeud .cr-nom');
        zone.closest('.cr-carte').draggable = false;
        saisir(zone, n.nom, function (nom) {
            return api('PUT', '/api/cadre_logiques/' + n.id, { intitule: nom }).done(function () { n.nom = nom; dessiner(); if (choisi === n.id) choisir(n.id); });
        });
    }

    function ajouter(parent) {
        var nom = window.prompt(parent === null ? 'Intitulé du résultat de premier niveau :' : 'Intitulé du sous-résultat :');
        if (!nom || !nom.trim()) return;
        nom = nom.trim();
        var prof = parent === null ? 1 : niveau(noeuds.get(parent)) + 1;
        api('POST', '/api/cadre_logiques', parent === null
            ? { intitule: nom, niveau: prof, cadre_developpement_id: cfg.cadre.id }
            : { intitule: nom, niveau: prof, cadre_logique_id: parent }
        ).done(function (id) {
            id = Number(id);
            noeuds.set(id, { id: id, parent: parent, nom: nom, indicateurs: 0, ouvert: true });
            if (parent !== null) noeuds.get(parent).ouvert = true;
            dessiner(); choisir(id);
        });
    }

    function supprimer(n) {
        var sous = descendants(n.id);
        var message = 'Supprimer « ' + n.nom + ' »' + (sous.length ? ' et ses ' + sous.length + ' sous-résultat(s)' : '') + ' ?';
        if (!window.confirm(message)) return;
        api('DELETE', '/api/cadre_logiques/' + n.id).done(function () {
            sous.concat(n).forEach(function (x) { noeuds.delete(x.id); if (choisi === x.id) fermerFiche(); });
            dessiner();
        });
    }

    function peutDeplacer(source, cible) {
        if (source === null || source === cible || !noeuds.has(source)) return false;
        if (noeuds.get(source).parent === cible) return false;
        return cible === null || !descendants(source).some(function (d) { return d.id === cible; });
    }

    function deplacer(source, cible) {
        if (!peutDeplacer(source, cible)) return;
        var n = noeuds.get(source);
        if (!window.confirm('Déplacer « ' + n.nom + ' » sous « ' + (cible === null ? cfg.cadre.nom : noeuds.get(cible).nom) + ' » ?')) return;
        api('PUT', '/api/cadre_mesure_resultats/' + source + '/update-parent', { parent_id: cible, cadre_developpement_id: cfg.cadre.id })
            .done(function () { n.parent = cible; if (cible !== null) noeuds.get(cible).ouvert = true; dessiner(); if (choisi === source) choisir(source); });
    }

    /* ---------- Fiche du résultat ---------- */
    function fermerFiche() {
        choisi = null;
        document.getElementById('crDetail').hidden = true;
        document.getElementById('crVide').hidden = false;
    }

    function choisir(id) {
        choisi = id;
        arbre.querySelectorAll('li.choisi').forEach(function (li) { li.classList.remove('choisi'); });
        var li = arbre.querySelector('li[data-id="' + id + '"]');
        if (li) li.classList.add('choisi');

        var n = noeuds.get(id), chemin = [];
        for (var p = noeuds.get(n.parent); p; p = noeuds.get(p.parent)) chemin.unshift(p.nom);
        document.getElementById('crVide').hidden = true;
        document.getElementById('crDetail').hidden = false;
        document.getElementById('crChemin').textContent = chemin.join(' › ') || 'Premier niveau';
        document.getElementById('crNom').textContent = n.nom;
        document.querySelectorAll('[data-lien]').forEach(function (a) { a.href = '/cadre_logiques/' + id + '/' + a.dataset.lien; });
        charger(id);
        if (window.matchMedia('(max-width: 1199px)').matches) document.getElementById('crFiche').scrollIntoView({ behavior: 'smooth' });
    }

    function charger(id) {
        api('GET', '/api/cadre_mesure_resultats/' + id + '/indicateurs').done(function (data) {
            if (choisi !== id) return;
            var n = noeuds.get(id);
            if (n.indicateurs !== data.selected.length) { n.indicateurs = data.selected.length; dessiner(); }
            document.getElementById('crNbAssocies').textContent = data.selected.length;

            var associes = document.getElementById('crAssocies');
            associes.replaceChildren.apply(associes, data.selected.map(function (i) {
                var li = el('li');
                li.appendChild(el('span', 'texte', i.intitule));
                if (droits.dissocier) li.appendChild(bouton('bi-x-lg', 'Retirer de ce résultat', function () {
                    api('POST', '/api/cadre_mesure_resultats/deleteBatch', { associations: [{ cadre_logique_id: id, indicateur_id: i.id }] }).done(function () { charger(id); });
                }));
                return li;
            }));
            if (!data.selected.length) associes.appendChild(el('li', '', 'Aucun indicateur pour ce résultat.'));

            var dispo = document.getElementById('crDisponibles');
            if (!dispo) return;
            dispo.replaceChildren.apply(dispo, data.notSelected.map(function (i) {
                var li = el('li'), case_ = el('input'), lab = el('label');
                case_.type = 'checkbox'; case_.value = i.id; case_.id = 'ind' + i.id; case_.className = 'form-check-input';
                lab.htmlFor = case_.id; lab.textContent = i.intitule;
                li.appendChild(case_); li.appendChild(lab);
                if (droits.modifierIndicateur) li.appendChild(bouton('bi-pencil', 'Renommer l’indicateur', function () {
                    var nom = window.prompt('Nouvel intitulé :', i.intitule);
                    if (nom && nom.trim()) api('PUT', '/api/indicateurs/' + i.id, { intitule: nom.trim() }).done(function () { charger(id); });
                }));
                if (droits.supprimerIndicateur) li.appendChild(bouton('bi-trash', 'Supprimer l’indicateur', function () {
                    if (window.confirm('Supprimer l’indicateur « ' + i.intitule + ' » ?')) api('DELETE', '/api/indicateurs/' + i.id).done(function () { charger(id); });
                }));
                return li;
            }));
            filtrerIndicateurs();
        });
    }

    function filtrerIndicateurs() {
        var champ = document.getElementById('crRechercheInd');
        if (!champ) return;
        var q = champ.value.trim().toLocaleLowerCase('fr');
        document.querySelectorAll('#crDisponibles li').forEach(function (li) {
            li.style.display = !q || li.textContent.toLocaleLowerCase('fr').indexOf(q) !== -1 ? '' : 'none';
        });
        var b = document.getElementById('crAssocier');
        if (b) b.disabled = !document.querySelector('#crDisponibles input:checked');
    }

    /* ---------- Commandes ---------- */
    document.getElementById('crRecherche').addEventListener('input', filtrer);
    document.getElementById('crNiveau').addEventListener('change', function () {
        var max = Number(this.value);
        noeuds.forEach(function (n) { n.ouvert = niveau(n) < max; });
        var valeur = this.value;
        dessiner();
        this.value = valeur;
    });
    document.querySelectorAll('.cr-vues button').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('.cr-vues button').forEach(function (x) { x.classList.toggle('actif', x === b); });
            scene.dataset.vue = b.dataset.vue;
            scene.scrollTo(0, 0);
            try { localStorage.setItem('sysnise.cadre.vue', b.dataset.vue); } catch (e) { /* stockage indisponible */ }
            tracer();
        });
    });
    var racine = document.getElementById('crAjouterRacine');
    if (racine) racine.addEventListener('click', function () { ajouter(null); });
    var rechercheInd = document.getElementById('crRechercheInd');
    if (rechercheInd) rechercheInd.addEventListener('input', filtrerIndicateurs);
    var dispo = document.getElementById('crDisponibles');
    if (dispo) dispo.addEventListener('change', filtrerIndicateurs);
    var associer = document.getElementById('crAssocier');
    if (associer) associer.addEventListener('click', function () {
        var id = choisi, lot = Array.from(document.querySelectorAll('#crDisponibles input:checked')).map(function (c) { return { cadre_logique_id: id, indicateur_id: Number(c.value) }; });
        if (lot.length) api('POST', '/api/cadre_mesure_resultats/storeBatch', { associations: lot }).done(function () { associer.disabled = true; charger(id); });
    });
    var nouvel = document.getElementById('crNouvelInd');
    if (nouvel) nouvel.addEventListener('click', function () {
        var nom = window.prompt('Intitulé du nouvel indicateur (il sera associé à ce résultat) :');
        if (!nom || !nom.trim()) return;
        var id = choisi;
        api('POST', '/api/indicateurs', { intitule: nom.trim(), type_indicateur_id: 1 }).done(function (ind) {
            api('POST', '/api/cadre_mesure_resultats/storeBatch', { associations: [{ cadre_logique_id: id, indicateur_id: Number(ind) }] }).done(function () { charger(id); });
        });
    });
    document.querySelectorAll('[data-fenetre]').forEach(function (b) {
        b.addEventListener('click', function () {
            $.get(b.dataset.fenetre, function (html) {
                $('#popup').html(html);
                new bootstrap.Modal(document.getElementById('myModal')).show();
            });
        });
    });
    window.addEventListener('resize', tracer);

    try {
        var vue = localStorage.getItem('sysnise.cadre.vue');
        if (vue === 'carte') document.querySelector('.cr-vues button[data-vue="carte"]').click();
    } catch (e) { /* stockage indisponible */ }
    // Au premier affichage d'un grand cadre, on montre les trois premiers niveaux
    if (noeuds.size > 40) noeuds.forEach(function (n) { n.ouvert = niveau(n) < 3; });
    dessiner();
})(jQuery);
