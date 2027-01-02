<?php

namespace App\Support\Export;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Toutes les données d'un ou plusieurs cadres de développement : une feuille « Cadres »
 * (une ligne par cadre), puis une feuille par type de détail.
 */
final class ExportCadres extends Source
{
    private const CLE = ['ID cadre:int', 'Cadre'];

    /**
     * @param  Collection<int,\App\Models\CadreDeveloppement>  $cadres  périmètre déjà vérifié
     * @param  Collection<int,object>  $projets  lignes de TableauBordService::projets()
     */
    public function classeur(Collection $cadres, Collection $projets): Classeur
    {
        $cadres = $cadres->keyBy('id');
        $ids = $cadres->keys()->map(fn ($i) => (int) $i)->all();
        $cle = fn ($id) => [[(int) $id, $cadres[$id]->intitule]];
        $noeuds = $this->arbres($ids);
        $classeur = new Classeur;

        $parBailleur = $this->table('cd_financement_par_bailleurs')->whereIn('cadre_developpement_id', $ids)->orderBy('id')->get();
        $parResultat = $this->table('cd_financement_par_resultats')->whereIn('cadre_developpement_id', $ids)->orderBy('id')->get();

        // Projets : ceux dont c'est le cadre de résultats, et ceux alignés sur un de ses éléments
        $alignements = $this->table('projet_cadre_logique')->whereIn('cadre_logique_id', $noeuds->keys())->get();
        $rattaches = $projets->filter(fn ($p) => $p->cadre_developpement_id && $cadres->has($p->cadre_developpement_id))
            ->map(fn ($p) => [$p->cadre_developpement_id, $p, 'Cadre de résultats du projet', null])->values()
            ->concat($alignements->map(function ($a) use ($projets, $noeuds) {
                $p = $projets->firstWhere('id', $a->projet_id);

                return $p ? [$noeuds[$a->cadre_logique_id]->cd, $p, 'Alignement stratégique', $noeuds[$a->cadre_logique_id]->chemin] : null;
            })->filter());

        $nbIndicateurs = $this->table('cadre_mesure_resultats')->whereIn('cadre_logique_id', $noeuds->keys())->get(['cadre_logique_id', 'indicateur_id'])
            ->groupBy(fn ($m) => $noeuds[$m->cadre_logique_id]->cd)->map(fn ($g) => $g->pluck('indicateur_id')->unique()->count());
        $compter = fn (string $table) => $this->table($table)->whereIn('cadre_logique_id', $noeuds->keys())->pluck('cadre_logique_id')
            ->countBy(fn ($n) => $noeuds[$n]->cd);
        [$nbProduits, $nbActivites] = [$compter('produits'), $compter('activites')];
        $parents = DB::table('cadre_developpements')->pluck('intitule', 'id');

        $classeur->ajouter('Cadres', [...self::CLE, 'Type', 'Structure responsable', 'Institution de tutelle', 'Année de début:int', 'Année de fin:int', 'Cadre parent',
            'Coût total:montant', 'Financement par bailleurs:montant', 'Financement par résultats:montant', 'Éléments du cadre:int', 'Produits:int', 'Activités:int',
            'Indicateurs:int', 'Projets rattachés:int', 'Description'],
            $cadres->values()->map(fn ($c) => [$c->id, $c->intitule, $this->libelle('type_cadre_developpements', $c->type_cadre_developpement_id), $c->structure_responsable,
                $this->libelle('institution_tutelles', $c->institution_tutelle_id), $c->annee_debut, $c->annee_fin, $parents[$c->cadre_developpement_id] ?? null,
                $c->cout_total_financement, $parBailleur->where('cadre_developpement_id', $c->id)->sum('montant'), $parResultat->where('cadre_developpement_id', $c->id)->sum('montant'),
                $noeuds->where('cd', $c->id)->count(), $nbProduits[$c->id] ?? 0, $nbActivites[$c->id] ?? 0, $nbIndicateurs[$c->id] ?? 0,
                $rattaches->where('0', $c->id)->pluck('1.id')->unique()->count(), $c->description]));

        $profondeur = max(1, (int) $noeuds->max(fn ($n) => count($n->niveaux)));
        $classeur->ajouter('Arbre des résultats', [...self::CLE, 'Niveau:int', ...array_map(fn ($i) => "Niveau $i", range(1, $profondeur)), 'Élément', 'Chemin complet'],
            $noeuds->values()->map(fn ($n) => [...$cle($n->cd)[0], count($n->niveaux), ...array_pad($n->niveaux, $profondeur, null), $n->intitule, $n->chemin]));

        $this->feuillesDuCadre($classeur, $noeuds, self::CLE, $cle, fn ($cd) => $cd);

        $this->financements($classeur, 'par bailleur', 'Bailleur', $parBailleur, 'cd_financement_annuel_par_bailleurs',
            fn ($d) => $this->libelle('bailleurs', $d->bailleur_id), $cle);
        $this->financements($classeur, 'par résultat', 'Élément du cadre', $parResultat, 'cd_financement_annuel_par_resultats',
            fn ($d) => $noeuds[$d->cadre_logique_id]->chemin ?? $this->libelle('cadre_logiques', $d->cadre_logique_id), $cle);

        $classeur->ajouter('Projets rattachés', [...self::CLE, 'Lien', 'Élément du cadre', 'ID projet:int', 'Sigle', 'Projet', 'Statut', 'Institution de tutelle', 'Secteurs',
            'Coût total:montant', 'Plan de financement:montant', 'Dépensé:montant', 'Décaissement (%):nombre', 'Temps consommé (%):nombre'],
            $rattaches->map(fn ($r) => [...$cle($r[0])[0], $r[2], $r[3], $r[1]->id, $r[1]->sigle, $r[1]->intitule, $r[1]->statut, $r[1]->tutelle, $r[1]->secteur,
                $r[1]->cout, $r[1]->plan, $r[1]->depense, $r[1]->decaissement, $r[1]->temps]));

        $classeur->ajouter('Documents', [...self::CLE, 'Intitulé', 'Fichier'],
            $this->table('piece_jointes')->whereIn('cadre_developpement_id', $ids)->orderBy('id')->get()
                ->map(fn ($d) => [...$cle($d->cadre_developpement_id)[0], $d->intitule, $d->fichier ? basename($d->fichier) : null]));

        $this->feuillesDesEvaluations($classeur, 'cadre_developpement_id', $ids, self::CLE, $cle);

        return $classeur;
    }

    private function financements(Classeur $classeur, string $titre, string $colonne, Collection $plans, string $table, callable $objet, callable $cle): void
    {
        $classeur->ajouter("Financement $titre", [...self::CLE, $colonne, 'Montant:montant'],
            $plans->map(fn ($d) => [...$cle($d->cadre_developpement_id)[0], $objet($d), $d->montant]));

        $plan = $plans->keyBy('id');
        $classeur->ajouter("Annuel $titre", [...self::CLE, $colonne, 'Année:int', 'Statut', 'Montant:montant'],
            $this->table($table)->whereIn('plan_financement_id', $plan->keys())->orderBy('plan_financement_id')->orderBy('annee')->get()
                ->map(fn ($d) => [...$cle($plan[$d->plan_financement_id]->cadre_developpement_id)[0], $objet($plan[$d->plan_financement_id]), $d->annee,
                    $this->libelle('statut_montant_financements', $d->statut_montant_financement_id), $d->montant]));
    }
}
