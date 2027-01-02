<?php

namespace App\Support\Export;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Toutes les données d'un ou plusieurs projets : une feuille « Projets » (une ligne par projet),
 * puis une feuille par type de détail. Chaque ligne de détail rappelle son projet.
 */
final class ExportProjets extends Source
{
    private const CLE = ['ID projet:int', 'Sigle', 'Projet'];

    /** @param  Collection<int,object>  $lignes  lignes de TableauBordService::projets(), périmètre déjà appliqué */
    public function classeur(Collection $lignes): Classeur
    {
        $ids = $lignes->pluck('id')->map(fn ($i) => (int) $i)->all();
        $projets = $this->table('projets')->whereIn('id', $ids)->get()->keyBy('id');
        $cle = fn ($id) => [[$id, $projets[$id]->sigle, $projets[$id]->intitule]];
        $classeur = new Classeur;

        $plans = $this->table('projet_plan_financements', 'f')->leftJoin('composantes as c', 'c.id', '=', 'f.composante_id')
            ->whereIn('f.projet_id', $ids)->orderBy('f.projet_id')->orderBy('f.id')->get(['f.*', 'c.intitule as composante']);
        $budgets = $this->table('projet_budget_annuels')->whereIn('plan_financement_id', $plans->pluck('id'))->orderBy('annee')->get();
        $depenses = $budgets->where('statut_budget_id', 2)->groupBy('plan_financement_id')->map->sum('montant');

        $liste = fn (string $pivot, string $cible, string $cleCible) => $this->table($pivot, 'l')->join("$cible as r", 'r.id', '=', "l.$cleCible")
            ->whereNull('r.deleted_on')->whereIn('l.projet_id', $ids)->orderBy('r.intitule')->get(['l.projet_id', 'r.*'])->groupBy('projet_id');
        $secteurs = $liste('projet_secteur', 'secteurs', 'secteur_id');
        $bailleurs = $liste('projet_bailleur', 'bailleurs', 'bailleur_id');
        $zones = $liste('projet_zone', 'zones', 'zone_id');
        $composantes = $this->table('composantes')->whereIn('projet_id', $ids)->orderBy('projet_id')->orderBy('id')->get();

        // Cadres de résultats propres aux projets
        $cadreDe = $projets->pluck('cadre_developpement_id', 'id')->filter();
        $noeuds = $this->arbres($cadreDe->unique()->values()->all());
        $projetsDuCadre = fn ($cd) => $cadreDe->filter(fn ($x) => (int) $x === (int) $cd)->keys()->flatMap(fn ($id) => $cle($id))->all();

        $evaluations = $this->avecEvaluations
            ? $this->table('evaluations', 'e')->join('evaluation_grilles as g', 'g.id', '=', 'e.grille_id')->leftJoin('evaluation_classes as c', 'c.id', '=', 'e.classe_id')
                ->whereIn('e.projet_id', $ids)->where('e.statut', 'validee')->where('g.phase', 'ex_ante')
                ->orderByDesc('e.date_evaluation')->orderByDesc('e.id')->get(['e.projet_id', 'e.pourcentage', 'c.libelle'])->unique('projet_id')->keyBy('projet_id')
            : collect();

        $this->feuilleProjets($classeur, $lignes, $projets, $secteurs, $bailleurs, $zones, $composantes, $evaluations);

        $ligneDe = fn (Collection $donnees, callable $f) => $donnees->map(fn ($d) => [...$cle($d->projet_id)[0], ...$f($d)]);

        $classeur->ajouter('Zones d’intervention', [...self::CLE, 'Zone', 'Code', 'Niveau:int'],
            $ligneDe($zones->flatten(1), fn ($d) => [$d->intitule, $d->code, $d->niveau]));

        $parComposante = $plans->groupBy('composante_id');
        $produits = $this->table('composante_produits', 'cp')->join('cadre_logiques as n', 'n.id', '=', 'cp.produit_id')->whereNull('n.deleted_on')
            ->whereIn('cp.composante_id', $composantes->pluck('id'))->get(['cp.composante_id', 'n.intitule'])->groupBy('composante_id');
        $classeur->ajouter('Composantes', [...self::CLE, 'Composante', 'Composante parente', 'Niveau:int', 'Produits rattachés', 'Montant prévu:montant', 'Montant dépensé:montant'],
            $ligneDe($composantes, fn ($d) => [$d->intitule, $composantes->firstWhere('id', $d->composante_id)?->intitule, $d->niveau,
                ($produits[$d->id] ?? collect())->pluck('intitule')->implode(' ; '), ($parComposante[$d->id] ?? collect())->sum('montant'),
                ($parComposante[$d->id] ?? collect())->sum(fn ($p) => $depenses[$p->id] ?? 0)]));

        $origine = fn ($d) => [$this->libelle('source_financements', $d->source_financement_id), $this->libelle('bailleurs', $d->bailleur_id),
            $this->libelle('statut_financements', $d->statut_financement_id), $this->libelle('nature_financements', $d->nature_financement_id)];
        $classeur->ajouter('Plan de financement', [...self::CLE, 'Composante', 'Source', 'Bailleur', 'Statut', 'Nature', 'Catégorie de dépense', 'Montant:montant', 'Dépensé:montant'],
            $ligneDe($plans, fn ($d) => [$d->composante, ...$origine($d), $this->libelle('categorie_depenses', $d->categorie_depense_id), $d->montant, $depenses[$d->id] ?? 0]));

        $plan = $plans->keyBy('id');
        $classeur->ajouter('Budgets annuels', [...self::CLE, 'Composante', 'Source', 'Bailleur', 'Statut du financement', 'Nature', 'Année:int', 'Statut budgétaire', 'Montant:montant'],
            $budgets->map(fn ($b) => [...$cle($plan[$b->plan_financement_id]->projet_id)[0], $plan[$b->plan_financement_id]->composante, ...$origine($plan[$b->plan_financement_id]),
                $b->annee, $this->libelle('statut_budgets', $b->statut_budget_id), $b->montant])->sortBy([0, 8])->values());

        $par = fn (string $table) => $this->table($table)->whereIn('projet_id', $ids)->orderBy('projet_id')->orderBy('id')->get();

        $classeur->ajouter('Recherche de financement', [...self::CLE, 'Source', 'Bailleur', 'Statut', 'Nature', 'Montant:montant'],
            $ligneDe($par('recherche_financements'), fn ($d) => [...$origine($d), $d->montant]));
        $classeur->ajouter('Financements additionnels', [...self::CLE, 'Coût:montant', 'Coût en devise:montant', 'Devise'],
            $ligneDe($par('projet_financement_additionnels'), fn ($d) => [$d->cout, $d->cout_devise, $this->libelle('devises', $d->devise_id)]));
        $classeur->ajouter('Populations cibles', [...self::CLE, 'Population', 'Effectif:montant'],
            $ligneDe($par('projet_population_cible'), fn ($d) => [$this->libelle('population_cibles', $d->population_cible_id), $d->effectif]));
        $classeur->ajouter('Études', [...self::CLE, 'Situation', 'Étude', 'Source de financement envisagée'],
            $ligneDe($par('projet_etude_disponible'), fn ($d) => ['Disponible', $this->libelle('etudes', $d->etude_id), null])
                ->concat($ligneDe($par('projet_etude_envisagee'), fn ($d) => ['Envisagée', $this->libelle('etudes', $d->etude_id), $this->libelle('source_financements', $d->source_financement_id)])));
        $classeur->ajouter('Prorogations', [...self::CLE, 'Date de prorogation:date'], $ligneDe($par('projet_prorogations'), fn ($d) => [$d->date_prorogation]));
        $classeur->ajouter('Clôture', [...self::CLE, 'Coût effectif:montant', 'Début effectif:date', 'Fin effective:date', 'Durée effective:int', 'Rapport d’achèvement', 'Conclusion',
            'Date:date', 'Rapport de clôture', 'Conclusion', 'Date:date', 'Fermeture des comptes:date', 'Référence du document'],
            $ligneDe($par('cloture_projets'), fn ($d) => [$d->cout_effectif, $d->date_debut_effectif, $d->date_fin_effectif, $d->duree_effectif,
                $d->rapport_achevement ? basename($d->rapport_achevement) : null, $d->conclusion_rapport_achevement, $d->date_rapport_achevement,
                $d->rapport_cloture ? basename($d->rapport_cloture) : null, $d->conclusion_rapport_cloture, $d->date_rapport_cloture, $d->date_fermeture_comptes, $d->reference_document_fermeture_comptes]));

        $alignements = $this->table('projet_cadre_logique')->whereIn('projet_id', $ids)->orderBy('projet_id')->get();
        $chemins = \App\Models\CadreLogique::cheminsCompletsMap($alignements->pluck('cadre_logique_id'));
        $classeur->ajouter('Alignement stratégique', [...self::CLE, 'Élément du cadre stratégique'],
            $ligneDe($alignements, fn ($d) => [$chemins[$d->cadre_logique_id] ?? null]));

        $classeur->ajouter('Cadre de résultats', [...self::CLE, 'Niveau:int', 'Élément', 'Chemin complet'],
            $noeuds->values()->flatMap(fn ($n) => array_map(fn ($p) => [...$p, count($n->niveaux), $n->intitule, $n->chemin], $projetsDuCadre($n->cd))));
        $this->feuillesDuCadre($classeur, $noeuds, self::CLE, $projetsDuCadre, fn ($cd) => $cd);

        if ($this->interne()) {
            $this->gouvernance($classeur, $par, $ligneDe, $cle);
        }

        $classeur->ajouter('Documents', [...self::CLE, 'Intitulé', 'Fichier'],
            $ligneDe($par('piece_jointe_projets'), fn ($d) => [$d->intitule, $d->fichier ? basename($d->fichier) : null]));

        $this->feuillesDesEvaluations($classeur, 'projet_id', $ids, self::CLE, $cle);

        return $classeur;
    }

    private function feuilleProjets(Classeur $classeur, Collection $lignes, Collection $projets, Collection $secteurs, Collection $bailleurs,
        Collection $zones, Collection $composantes, Collection $evaluations): void
    {
        $noms = fn (Collection $c, int $id) => ($c[$id] ?? collect())->pluck('intitule')->implode(', ');
        $cadres = DB::table('cadre_developpements')->whereIn('id', $projets->pluck('cadre_developpement_id')->filter())->pluck('intitule', 'id');
        $nb = $composantes->countBy('projet_id');

        $colonnes = [...self::CLE, 'Statut', 'Priorité', 'Institution de tutelle', 'Secteurs', 'Bailleurs', 'Zones', 'Contact', 'Année de démarrage:int',
            'Début prévu:date', 'Fin prévue:date', 'Approbation:date', 'Signature:date', 'Mise en vigueur:date', 'Début effectif:date', 'Fin effective:date',
            'Durée:int', 'Prorogation jusqu’au:date', 'Durée de prorogation:int', 'Coût total:montant', 'Coût en devise:montant', 'Devise',
            'Plan de financement:montant', 'Reste à rechercher:montant', 'Budgétisé:montant', 'Dépensé:montant', 'Décaissement (%):nombre',
            'Exécution du budget (%):nombre', 'Temps consommé (%):nombre', 'Complétude de la fiche (%):nombre', 'Nombre de composantes:int', 'Cadre de résultats'];
        if ($this->interne()) {
            $colonnes = [...$colonnes, 'Alerte', 'Organe de pilotage', 'Audit régulier', 'Problèmes rencontrés', 'Solutions proposées', 'Recommandations'];
        }
        if ($this->avecEvaluations) {
            $colonnes = [...$colonnes, 'Note ex ante validée (%):nombre', 'Appréciation'];
        }

        $classeur->ajouter('Projets', $colonnes, $lignes->map(function ($l) use ($projets, $secteurs, $bailleurs, $zones, $noms, $cadres, $nb, $evaluations) {
            $p = $projets[$l->id];
            $ligne = [$p->id, $p->sigle, $p->intitule, $l->statut, $this->libelle('priorites', $p->priorite_id), $l->tutelle,
                $noms($secteurs, $p->id), $noms($bailleurs, $p->id), $noms($zones, $p->id), $p->contact, $p->annee_demarrage,
                $p->date_debut_prevue, $p->date_fin_prevue, $p->date_approbation, $p->date_signature, $p->date_mise_en_vigueur, $p->date_debut_effective, $p->date_fin_effective,
                $p->duree, $p->date_prorogation, $p->duree_prorogation, $p->cout, $p->cout_devise, $this->libelle('devises', $p->devise_id),
                $l->plan, max(0, (float) $l->cout - (float) $l->plan), $l->budgetise, $l->depense, $l->decaissement, $l->execution_budget, $l->temps, $l->completude,
                $nb[$p->id] ?? 0, $cadres[$p->cadre_developpement_id] ?? null];
            if ($this->interne()) {
                $ligne = [...$ligne, $l->alerte[1] ?? null, $p->dispose_organe_pilotage === null ? null : (bool) $p->dispose_organe_pilotage,
                    $p->a_audit_regulier === null ? null : (bool) $p->a_audit_regulier, $p->problemes_rencontres, $p->solutions_proposees, $p->recommandations];
            }
            if ($this->avecEvaluations) {
                $ligne = [...$ligne, $evaluations[$p->id]->pourcentage ?? null, $evaluations[$p->id]->libelle ?? null];
            }

            return $ligne;
        }));
    }

    private function gouvernance(Classeur $classeur, callable $par, callable $ligneDe, callable $cle): void
    {
        $oui = fn ($v) => $v === null ? null : (bool) $v;

        $annees = $par('projet_pilotage_annees')->sortBy([['projet_id', 'asc'], ['annee', 'asc']])->values();
        $classeur->ajouter('Pilotage par année', [...self::CLE, 'Année:int', 'Sessions prévues:int', 'Sessions tenues:int', 'Recommandations formulées:int', 'Recommandations mises en œuvre:int'],
            $ligneDe($annees, fn ($d) => [$d->annee, $d->nb_sessions_prevues, $d->nb_sessions_tenues, $d->nb_recommandations_formulees, $d->nb_recommandations_mises_oeuvre]));

        $pilotages = $par('governance_pilotages');
        $classeur->ajouter('Organe de pilotage', [...self::CLE, 'Dispose d’un organe', 'Sessions prévues:int', 'Sessions tenues:int'],
            $ligneDe($pilotages, fn ($d) => [$oui($d->dispose_organe_pilotage), $d->nombre_sessions_prevues, $d->nombre_sessions_tenues]));

        $sessions = $this->table('governance_pilotage_sessions')->whereIn('governance_pilotage_id', $pilotages->pluck('id'))->orderBy('date_session')->get();
        $recos = $this->table('governance_pilotage_recommandations')->whereIn('governance_pilotage_session_id', $sessions->pluck('id'))->orderBy('id')->get()->groupBy('governance_pilotage_session_id');
        $pilotage = $pilotages->keyBy('id');
        $classeur->ajouter('Sessions de pilotage', [...self::CLE, 'Date de la session:date', 'Recommandation', 'Réalisée'],
            $sessions->flatMap(fn ($s) => ($recos[$s->id] ?? collect([null]))->map(fn ($r) => [...$cle($pilotage[$s->governance_pilotage_id]->projet_id)[0],
                $s->date_session, $r?->libelle, $r ? (bool) $r->est_realisee : null])));

        $classeur->ajouter('Audits par exercice', [...self::CLE, 'Exercice:int', 'Comptes certifiés', 'Recommandations formulées:int', 'Recommandations mises en œuvre:int'],
            $ligneDe($par('projet_audits_exercices'), fn ($d) => [$d->exercice, $oui($d->comptes_certifies), $d->nb_recommandations_formulees, $d->nb_recommandations_mises_oeuvre]));

        $audits = $par('governance_audits');
        $exercices = $this->table('governance_audit_exercices')->whereIn('governance_audit_id', $audits->pluck('id'))->orderBy('exercice_comptable')->get()->groupBy('governance_audit_id');
        $recos = $this->table('governance_audit_recommandations')->whereIn('governance_audit_exercice_id', $exercices->flatten(1)->pluck('id'))->orderBy('id')->get()->groupBy('governance_audit_exercice_id');
        $classeur->ajouter('Audits détaillés', [...self::CLE, 'Comptes audités', 'Nombre d’audits:int', 'Commentaire', 'Exercice', 'Certifiés sans réserves', 'Recommandation', 'Réalisée'],
            $audits->flatMap(fn ($a) => ($exercices[$a->id] ?? collect([null]))->flatMap(fn ($x) => (($x ? $recos[$x->id] ?? null : null) ?? collect([null]))->map(fn ($r) => [
                ...$cle($a->projet_id)[0], $oui($a->comptes_audites), $a->nombre_audits_realises, $a->commentaire, $x?->exercice_comptable,
                $x ? $oui($x->comptes_certifies_sans_reserves) : null, $r?->libelle, $r ? (bool) $r->est_realisee : null]))));

        $problemes = $par('governance_problemes');
        $solutions = $this->table('governance_solutions')->whereIn('governance_probleme_id', $problemes->pluck('id'))->orderBy('id')->get()->groupBy('governance_probleme_id');
        $classeur->ajouter('Problèmes et solutions', [...self::CLE, 'Problème', 'Solution proposée'],
            $problemes->flatMap(fn ($d) => ($solutions[$d->id] ?? collect([null]))->map(fn ($s) => [...$cle($d->projet_id)[0], $d->libelle, $s?->libelle])));

        $classeur->ajouter('Recommandations', [...self::CLE, 'Destinataire', 'Recommandation'],
            $ligneDe($par('governance_recommandations'), fn ($d) => [$d->destinataire, $d->libelle]));
        $classeur->ajouter('Rapports', [...self::CLE, 'Type', 'Date:date', 'Description', 'Fichier'],
            $ligneDe($par('projet_rapports'), fn ($d) => [$d->type, $d->date_rapport, $d->description, $d->fichier ? basename($d->fichier) : null]));
    }
}
