/* SysNISE : comportements communs à toutes les pages. */
(function ($) {
    'use strict';

    /* ---------- Confirmation avant envoi (formulaire ou bouton portant data-confirmer) ---------- */
    document.addEventListener('submit', function (e) {
        var message = (e.submitter && e.submitter.dataset.confirmer) || e.target.dataset.confirmer;
        if (message && !window.confirm(message)) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);

    /* ---------- Nombres : séparateur des milliers pendant la saisie (champs data-nombre) ---------- */
    function grouper(champ) {
        var brut = champ.value.replace(/[\s\u00a0\u202f]/g, '');
        var m = brut.match(/^(-?)(\d*)([.,]\d*)?$/);
        if (!m) return;
        champ.value = m[1] + m[2].replace(/\B(?=(\d{3})+(?!\d))/g, '\u202f') + (m[3] || '');
    }
    document.addEventListener('focusout', function (e) {
        if (e.target.matches && e.target.matches('input[data-nombre]')) grouper(e.target);
    });
    $(function () { $('input[data-nombre]').each(function () { grouper(this); }); });

    /* ---------- Tableaux : mêmes réglages partout, en français, défilables sur petit écran ---------- */
    if ($.fn.dataTable) {
        $.extend(true, $.fn.dataTable.defaults, {
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            autoWidth: false,
            order: [],
            language: {
                search: '', searchPlaceholder: 'Rechercher…', lengthMenu: '_MENU_ par page',
                info: '_START_ à _END_ sur _TOTAL_', infoEmpty: 'Aucun élément', infoFiltered: '(filtrés sur _MAX_)',
                zeroRecords: 'Aucun résultat', emptyTable: 'Aucune donnée pour le moment',
                decimal: ',', thousands: '\u202f',
                paginate: { first: '«', previous: '‹', next: '›', last: '»' }
            }
        });
    }

    function habiller(table) {
        table.classList.add('sn-table', 'table', 'table-hover');
        table.classList.remove('table-bordered', 'table-striped');
        if (table.tHead && table.tHead.rows[0] && table.tHead.rows[0].cells.length >= 6) table.classList.add('sn-large');
        // L'en-tête suit l'alignement de sa colonne de montants
        var ligne = table.tBodies[0] && table.tBodies[0].rows[0];
        if (ligne && table.tHead) {
            var titres = table.tHead.rows[table.tHead.rows.length - 1].cells;
            Array.prototype.forEach.call(ligne.cells, function (c, i) {
                if (c.classList.contains('montant') && titres[i]) titres[i].classList.add('montant');
            });
        }
        var parent = table.parentElement;
        if (!parent.closest('.table-responsive, .sn-defilement')) {
            var cadre = document.createElement('div');
            cadre.className = 'sn-defilement';
            parent.insertBefore(cadre, table);
            cadre.appendChild(table);
        }
    }

    $(function () {
        document.querySelectorAll('.content table').forEach(habiller);
        if ($.fn.dataTable) {
            $('table.dataTable, table.sn-donnees').each(function () {
                if (!$.fn.dataTable.isDataTable(this)) $(this).DataTable();
            });
        }
        // Les tableaux construits après coup (matrice, extraction) reçoivent le même habillage
        var contenu = document.querySelector('.content');
        if (contenu && window.MutationObserver) {
            new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (n) {
                        if (n.nodeType !== 1 || n.closest('.ztree')) return;
                        if (n.matches('table')) habiller(n);
                        n.querySelectorAll('table').forEach(habiller);
                    });
                });
            }).observe(contenu, { childList: true, subtree: true });
        }

        document.querySelectorAll('[data-bs-toggle="tooltip"], .table-icons [title]').forEach(function (el) {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });
        // Seuls les messages de succès disparaissent d'eux-mêmes ; les erreurs restent lisibles
        setTimeout(function () {
            document.querySelectorAll('[data-auto-fermeture]').forEach(function (a) { a.remove(); });
        }, 5000);
        // Le menu s'ouvre sur l'entrée active
        var actif = document.querySelector('.nav-sidebar .nav-link.active');
        if (actif) actif.scrollIntoView({ block: 'nearest' });
    });

    /* ---------- Appels AJAX : un échec est toujours signalé ---------- */
    $(document).ajaxError(function (e, xhr, reglages) {
        if (xhr.statusText === 'abort' || (reglages.type || 'GET').toUpperCase() === 'GET' && xhr.status !== 403) return;
        var r = xhr.responseJSON || {};
        var detail = r.errors ? Object.values(r.errors).flat().join('\n') : (r.error || r.message);
        if (xhr.status === 419) detail = 'Votre session a expiré : rechargez la page.';
        window.alert(detail || 'L’opération a échoué.');
    });
})(jQuery);
