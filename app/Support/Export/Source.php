<?php

namespace App\Support\Export;

use App\Support\Perimetre;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Lectures communes aux exports des projets et des cadres. */
abstract class Source
{
    private array $libelles = [];

    public function __construct(protected Perimetre $perimetre, protected bool $avecEvaluations)
    {
    }

    /** Le profil « lecteur » ne reçoit que les données validées, sans les informations internes. */
    protected function interne(): bool
    {
        return $this->perimetre->profil() !== 'lecteur';
    }

    /** Table sans les lignes supprimées. */
    protected function table(string $table, string $alias = 't'): Builder
    {
        return DB::table("$table as $alias")->whereNull("$alias.deleted_on");
    }

    protected function libelle(string $table, mixed $id, string $colonne = 'intitule'): ?string
    {
        if ($id === null) {
            return null;
        }
        $this->libelles["$table.$colonne"] ??= DB::table($table)->pluck($colonne, 'id')->all();

        return $this->libelles["$table.$colonne"][$id] ?? null;
    }

    /**
     * Nœuds des arbres de résultats, dans l'ordre de lecture.
     *
     * @return Collection<int,object> indexée par identifiant de nœud : cd, id, parent, intitule, niveaux[], chemin
     */
    protected function arbres(array $cadres): Collection
    {
        if (! $cadres) {
            return collect();
        }
        $in = implode(',', array_map('intval', $cadres));
        $noeuds = collect(DB::select("
            WITH RECURSIVE arbre AS (
                SELECT o.cadre_developpement_id AS cd, c.id, c.intitule, NULL::bigint AS parent
                FROM orientation_cadre_developpements o JOIN cadre_logiques c ON c.id = o.cadre_logique_id
                WHERE o.cadre_developpement_id IN ($in) AND o.deleted_on IS NULL AND c.deleted_on IS NULL
                UNION
                SELECT a.cd, c.id, c.intitule, c.cadre_logique_id::bigint
                FROM cadre_logiques c JOIN arbre a ON c.cadre_logique_id = a.id WHERE c.deleted_on IS NULL
            )
            SELECT * FROM arbre ORDER BY cd, id"));

        $enfants = $noeuds->groupBy(fn ($n) => $n->cd.'-'.($n->parent ?? ''));
        $ordre = collect();
        $descendre = function (int $cd, ?int $parent, array $niveaux) use (&$descendre, $enfants, $ordre) {
            foreach ($enfants->get($cd.'-'.($parent ?? ''), []) as $n) {
                if ($ordre->has($n->id)) {
                    continue;
                }
                $n->niveaux = [...$niveaux, $n->intitule];
                $n->chemin = implode(' › ', $n->niveaux);
                $ordre->put($n->id, $n);
                $descendre($cd, (int) $n->id, $n->niveaux);
            }
        };
        foreach ($noeuds->pluck('cd')->unique() as $cd) {
            $descendre((int) $cd, null, []);
        }

        return $ordre;
    }

    /** Produits, activités, hypothèses et indicateurs des nœuds donnés. */
    protected function feuillesDuCadre(Classeur $classeur, Collection $noeuds, array $cle, callable $prefixe, callable $cleDe): void
    {
        $ids = $noeuds->keys()->all();
        $parCle = function (int $noeud) use ($noeuds, $cleDe) {
            return $cleDe($noeuds[$noeud]->cd);
        };
        $lignes = fn (Collection $donnees, callable $ligne) => $donnees->flatMap(
            fn ($d) => array_map(fn ($p) => [...$p, $noeuds[$d->cadre_logique_id]->chemin, ...$ligne($d)], $prefixe($parCle($d->cadre_logique_id)))
        );

        $produits = $this->table('produits')->whereIn('cadre_logique_id', $ids)->orderBy('id')->get();
        $zones = $this->table('produit_zone', 'pz')->join('zones as z', 'z.id', '=', 'pz.zone_id')
            ->whereIn('pz.produit_id', $produits->pluck('id'))->get(['pz.produit_id', 'z.intitule'])->groupBy('produit_id');
        $classeur->ajouter('Produits et livrables', [...$cle, 'Élément du cadre', 'Produit', 'Type', 'Statut', 'Année début:int', 'Année fin:int', 'Durée des travaux:int',
            'Coût prévu:montant', 'Coût réalisé:montant', 'Début réalisation:date', 'Fin réalisation:date', 'Responsable', 'Contact', 'Zones', 'Latitude', 'Longitude', 'Description'],
            $lignes($produits, fn ($d) => [$d->intitule, $this->libelle('type_produits', $d->type_produit_id), $this->libelle('statut_produits', $d->statut_produit_id),
                $d->annee_debut_prevu, $d->annee_fin_prevu, $d->duree_travaux, $d->cout_prevu, $d->cout_realisation, $d->date_debut_realisation, $d->date_fin_realisation,
                $d->responsable, $d->contact_responsable, ($zones[$d->id] ?? collect())->pluck('intitule')->implode(', '), $d->latitude, $d->longitude, $d->description]));

        $activites = $this->table('activites')->whereIn('cadre_logique_id', $ids)->orderBy('id')->get();
        $zones = $this->table('activite_zone', 'az')->join('zones as z', 'z.id', '=', 'az.zone_id')
            ->whereIn('az.activite_id', $activites->pluck('id'))->get(['az.activite_id', 'z.intitule'])->groupBy('activite_id');
        $classeur->ajouter('Activités', [...$cle, 'Élément du cadre', 'Activité', 'Type', 'Statut', 'Année début:int', 'Année fin:int', 'Durée des travaux:int',
            'Coût prévu:montant', 'Coût réalisé:montant', 'Début réalisation:date', 'Fin réalisation:date', 'Responsable', 'Contact', 'Zones', 'Latitude', 'Longitude', 'Description'],
            $lignes($activites, fn ($d) => [$d->intitule, $this->libelle('type_activites', $d->type_activite_id), $this->libelle('statut_activites', $d->statut_activite_id),
                $d->annee_debut_prevu, $d->annee_fin_prevu, $d->duree_travaux, $d->cout_prevu, $d->cout_realisation, $d->date_debut_realisation, $d->date_fin_realisation,
                $d->responsable, $d->contact_responsable, ($zones[$d->id] ?? collect())->pluck('intitule')->implode(', '), $d->latitude, $d->longitude, $d->description]));

        $classeur->ajouter('Hypothèses et risques', [...$cle, 'Élément du cadre', 'Hypothèse', 'Risque'],
            $lignes($this->table('hypothese_risques')->whereIn('cadre_logique_id', $ids)->orderBy('id')->get(), fn ($d) => [$d->hypothese, $d->risque]));

        $mesures = $this->table('cadre_mesure_resultats', 'm')->join('indicateurs as i', 'i.id', '=', 'm.indicateur_id')->whereNull('i.deleted_on')
            ->whereIn('m.cadre_logique_id', $ids)->orderBy('i.code')->get(['m.cadre_logique_id', 'i.*']);
        $valeurs = $this->table('donnee_indicateurs', 'd')->join('periodes as pe', 'pe.id', '=', 'd.periode_id')
            ->whereIn('d.indicateur_id', $mesures->pluck('id')->unique())
            ->when(! $this->interne(), fn ($q) => $q->where('d.statut', 'valide'))
            ->orderBy('d.indicateur_id')->orderBy('pe.intitule')->orderBy('d.zone_id')->get(['d.*', 'pe.intitule as periode'])->groupBy('indicateur_id');

        // Référence la plus ancienne, cible la plus récente, dernière réalisation validée (règle du tableau de bord).
        // À période égale, la zone de plus petit identifiant est retenue ; toutes les zones sont dans la feuille des valeurs.
        $dernier = fn (Collection $v) => $v->where('periode', $v->max('periode'))->first();
        $repere = function (int $indicateur) use ($valeurs, $dernier) {
            $v = $valeurs[$indicateur] ?? collect();
            $reference = $v->where('nature_donnee_id', 3)->first();
            $cible = $dernier($v->where('nature_donnee_id', 1));
            $realise = $dernier($v->where('nature_donnee_id', 2)->where('statut', 'valide'));
            $n = fn ($x) => $x && is_numeric($x->valeur) ? (float) $x->valeur : null;
            [$a, $b, $c] = [$n($reference), $n($cible), $n($realise)];

            return [$reference?->valeur, $cible?->valeur, $realise?->valeur, $realise?->periode,
                ($a !== null && $b !== null && $c !== null && $a != $b) ? round(($c - $a) * 100 / ($b - $a), 1) : null];
        };
        $classeur->ajouter('Indicateurs', [...$cle, 'Élément du cadre', 'Code', 'Indicateur', 'Type', 'Unité', 'Périodicité', 'Référence:nombre', 'Cible:nombre',
            'Réalisé:nombre', 'Période du réalisé', 'Progression (%):nombre', 'Définition', 'Méthode de calcul', 'Méthode de collecte', 'Source'],
            $lignes($mesures, fn ($d) => [$d->code, $d->intitule, $this->libelle('type_indicateurs', $d->type_indicateur_id), $d->unite, $d->periodicite,
                ...$repere($d->id), $d->definition, $d->methode_calcul, $d->methode_collecte, $d->source]));

        $toutes = $valeurs->flatten(1);
        $desagregations = $this->table('donnee_indicateur_desagregation', 'dd')->join('desagregations as g', 'g.id', '=', 'dd.desagregation_id')
            ->whereIn('dd.donnee_indicateur_id', $toutes->pluck('id'))->get(['dd.donnee_indicateur_id', 'g.intitule'])->groupBy('donnee_indicateur_id');
        $parMesure = $mesures->flatMap(fn ($m) => ($valeurs[$m->id] ?? collect())->map(fn ($v) => (object) (['cadre_logique_id' => $m->cadre_logique_id, 'code' => $m->code, 'indicateur' => $m->intitule] + (array) $v)));
        $classeur->ajouter('Valeurs des indicateurs', [...$cle, 'Élément du cadre', 'Code', 'Indicateur', 'Nature', 'Période', 'Zone', 'Désagrégation', 'Valeur:nombre', 'Unité', 'Source', 'Commentaire', 'Statut'],
            $lignes($parMesure, fn ($d) => [$d->code, $d->indicateur, $this->libelle('nature_donnees', $d->nature_donnee_id), $d->periode, $this->libelle('zones', $d->zone_id),
                ($desagregations[$d->id] ?? collect())->pluck('intitule')->implode(', '), $d->valeur, $this->libelle('unite_indicateurs', $d->unite_indicateur_id),
                $this->libelle('source_indicateurs', $d->source_indicateur_id), $this->libelle('commentaire_valeur_indicateurs', $d->commentaire_valeur_indicateur_id),
                ['en_attente' => 'En attente', 'valide' => 'Validée', 'rejete' => 'Rejetée'][$d->statut] ?? $d->statut]));
    }

    /** Évaluations et réponses, pour des projets ou des cadres. */
    protected function feuillesDesEvaluations(Classeur $classeur, string $colonne, array $ids, array $cle, callable $prefixe): void
    {
        if (! $this->avecEvaluations) {
            return;
        }
        $evaluations = $this->table('evaluations', 'e')->join('evaluation_grilles as g', 'g.id', '=', 'e.grille_id')
            ->leftJoin('evaluation_classes as c', 'c.id', '=', 'e.classe_id')->leftJoin('users as u', 'u.id', '=', 'e.user_id')
            ->whereIn("e.$colonne", $ids)->when(! $this->interne(), fn ($q) => $q->where('e.statut', 'validee'))
            ->orderBy("e.$colonne")->orderByDesc('e.date_evaluation')->orderByDesc('e.id')
            ->get(['e.*', 'g.intitule as grille', 'g.version', 'c.libelle as classe', 'u.name as auteur']);
        $statuts = \App\Models\Evaluation::STATUTS;

        $classeur->ajouter('Évaluations', [...$cle, 'Évaluation', 'Grille', 'Version:int', 'Date:date', 'Structure', 'Évaluateur', 'Statut', 'Note:nombre', 'Note maximale:nombre',
            'Note (%):nombre', 'Appréciation', 'Avis', 'Recommandations'],
            $evaluations->flatMap(fn ($e) => array_map(fn ($p) => [...$p, $e->intitule, $e->grille, $e->version, $e->date_evaluation, $e->structure, $e->auteur,
                $statuts[$e->statut] ?? $e->statut, $e->score, $e->score_max, $e->pourcentage, $e->classe, $e->avis, $e->recommandations], $prefixe($e->$colonne))));

        $reponses = $this->table('evaluation_reponses', 'r')->join('evaluation_criteres as c', 'c.id', '=', 'r.critere_id')
            ->join('evaluation_rubriques as b', 'b.id', '=', 'c.rubrique_id')->leftJoin('evaluation_modalites as m', 'm.id', '=', 'r.modalite_id')
            ->whereIn('r.evaluation_id', $evaluations->pluck('id'))->orderBy('b.ordre')->orderBy('c.ordre')->orderBy('c.id')
            ->get(['r.evaluation_id', 'r.note', 'r.justification', 'c.intitule as critere', 'c.points_max', 'b.intitule as rubrique', 'm.libelle', 'm.points'])->groupBy('evaluation_id');
        $classeur->ajouter('Réponses aux évaluations', [...$cle, 'Évaluation', 'Grille', 'Date:date', 'Rubrique', 'Critère', 'Réponse', 'Points:nombre', 'Points maximum:nombre', 'Justification'],
            $evaluations->flatMap(fn ($e) => ($reponses[$e->id] ?? collect())->flatMap(fn ($r) => array_map(fn ($p) => [...$p, $e->intitule, $e->grille, $e->date_evaluation,
                $r->rubrique, $r->critere, $r->libelle, $r->note ?? $r->points, $r->points_max, $r->justification], $prefixe($e->$colonne)))));
    }
}
