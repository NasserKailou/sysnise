<?php

namespace App\Services;

use App\Models\CadreDeveloppement;
use App\Models\Evaluation;
use App\Support\Evaluation\AnalyseFinanciere;
use App\Support\Evaluation\Notation;
use App\Support\Perimetre;
use Illuminate\Support\Collection;

/**
 * Volet « évaluation » des tableaux de bord.
 *
 *  - Les notes de grilles différentes ne se mélangent pas : les moyennes sont calculées grille par grille.
 *  - Seules les évaluations validées entrent dans les moyennes et les appréciations.
 *  - Pour chaque projet (ou cadre) et chaque grille, seule la plus récente compte.
 *  - Le profil « lecteur » ne voit que les évaluations validées.
 */
class TableauEvaluationService
{
    /** Phase de la grille de référence affichée dans la liste des projets. */
    private const REFERENCE = 'ex_ante';

    public function __construct(public Perimetre $perimetre)
    {
    }

    public function global(Collection $projets): array
    {
        $toutes = $this->evaluations()->whereIn('projet_id', $projets->pluck('id'))->get();
        $validees = $this->dernieres($toutes->where('statut', 'validee'));
        $reference = $validees->filter(fn ($e) => $e->grille?->phase === self::REFERENCE)->unique('projet_id');

        // Liste des projets : la note validée de référence, sinon l'état de l'évaluation en cours
        $parProjet = $toutes->filter(fn ($e) => $e->grille?->phase === self::REFERENCE)
            ->groupBy('projet_id')
            ->map(fn ($g) => $g->firstWhere('statut', 'validee') ?? $g->first());

        $appreciations = $reference->filter(fn ($e) => $e->classe)
            ->groupBy(fn ($e) => $e->classe->libelle)
            ->map(fn ($g, $libelle) => [$libelle, $g->count(), $g->first()->classe->couleur, (float) $g->first()->classe->seuil_min])
            ->sortByDesc(fn ($x) => $x[3])->values()->all();
        $nonEvalues = $projets->count() - $reference->count();
        if ($appreciations && $nonEvalues > 0) {
            $appreciations[] = ['Sans évaluation ex ante validée', $nonEvalues, 'var(--sn-piste)'];
        }

        return [
            'nb_projets' => $projets->count(),
            'evalues' => $validees->pluck('projet_id')->unique()->count(),
            'moyenne' => $reference->count() ? round($reference->avg('pourcentage'), 1) : null,
            'nb_reference' => $reference->count(),
            'a_valider' => $toutes->where('statut', 'soumise')->count(),
            'en_cours' => $toutes->whereIn('statut', ['brouillon', 'rejetee'])->count(),
            'appreciations' => $appreciations,
            'grilles' => $validees->groupBy(fn ($e) => $e->grille->code)->map(fn ($g) => (object) [
                'intitule' => $g->sortByDesc(fn ($e) => $e->grille->version)->first()->grille->intitule,
                'nb' => $g->count(),
                'moyenne' => round($g->avg('pourcentage'), 1),
            ])->sortByDesc('nb')->values(),
            'par_projet' => $parProjet,
            'cadres' => $this->cadres(),
        ];
    }

    /** Dernière évaluation du projet sur chaque grille, avec le détail par rubrique. */
    public function projet(int $projet): Collection
    {
        $toutes = $this->evaluations()->where('projet_id', $projet)->with('flux')->get();

        return $toutes->groupBy(fn ($e) => $e->grille?->code)->map(function (Collection $g) {
            $e = $g->first();
            $arbre = Notation::arbre($e->grille);
            $reponses = $e->reponses()->get()->keyBy('critere_id')->map(fn ($r) => [
                'modalite_id' => $r->modalite_id, 'note' => $r->note, 'justification' => $r->justification,
            ])->all();
            $bilan = Notation::calculer($arbre, $reponses, $e->grille->classes);

            return (object) [
                'evaluation' => $e,
                'precedente' => $g->skip(1)->firstWhere('statut', 'validee'),
                'rubriques' => collect($arbre)->map(fn ($r) => (object) (['intitule' => $r['intitule']] + $bilan['rubriques'][$r['id']])),
                'repondus' => $bilan['repondus'],
                'criteres' => $bilan['criteres'],
                'eliminatoires' => count($bilan['eliminatoires']),
                'analyse' => $e->grille->analyse_financiere && $e->flux->isNotEmpty()
                    ? AnalyseFinanciere::analyser($e->flux->toArray(), $e->taux_financier ?? 10, $e->taux_economique ?? 10)
                    : null,
            ];
        })->sortBy(fn ($x) => [$x->evaluation->grille->phase === self::REFERENCE ? 0 : 1, $x->evaluation->grille->intitule])->values();
    }

    /** Ce que l'évaluation demande au profil connecté. */
    public function aTraiter(Collection $projets): array
    {
        $q = Evaluation::whereIn('projet_id', $projets->pluck('id'));
        $items = [];
        if ($this->perimetre->peutValider()) {
            if (! $this->perimetre->user->isSuperAdmin()) {
                $q->where(fn ($w) => $w->whereNull('user_id')->orWhere('user_id', '!=', $this->perimetre->user->id));
            }
            if ($n = $q->where('statut', 'soumise')->count()) {
                $items[] = ['attention', 'À valider', "$n évaluation(s) soumise(s) à votre validation."];
            }
        } elseif ($this->perimetre->profil() === 'projet' && $n = $q->where('statut', 'rejetee')->count()) {
            $items[] = ['critique', 'Renvoyée', "$n évaluation(s) renvoyée(s) : à corriger."];
        }

        return $items;
    }

    private function evaluations()
    {
        return Evaluation::with(['grille.classes', 'classe', 'auteur'])
            ->when($this->perimetre->profil() === 'lecteur', fn ($q) => $q->where('statut', 'validee'))
            ->orderByDesc('date_evaluation')->orderByDesc('id');
    }

    /** La plus récente par objet évalué et par grille (la liste est déjà triée). */
    private function dernieres(Collection $evaluations): Collection
    {
        return $evaluations->filter(fn ($e) => $e->grille && $e->pourcentage !== null)
            ->unique(fn ($e) => $e->projet_id.'-'.$e->cadre_developpement_id.'-'.$e->grille->code)->values();
    }

    /** Dernière évaluation de chaque cadre stratégique (type 1) accessible. */
    private function cadres(): Collection
    {
        $cadres = CadreDeveloppement::where('type_cadre_developpement_id', 1)->get()
            ->filter(fn ($c) => $this->perimetre->accedeAuCadre($c))->keyBy('id');

        return $this->evaluations()->whereIn('cadre_developpement_id', $cadres->keys())->get()
            ->unique(fn ($e) => $e->cadre_developpement_id.'-'.$e->grille?->code)
            ->each(fn ($e) => $e->setRelation('cadre', $cadres[$e->cadre_developpement_id]))->values();
    }
}
