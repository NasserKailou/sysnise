<?php

namespace App\Support\Evaluation;

use App\Models\Evaluation;
use App\Models\EvaluationGrille;
use Illuminate\Support\Collection;

/**
 * Calcul de la note : points obtenus / points possibles des critères applicables.
 * Un critère « non concerné » sort du calcul ; un critère à 0 point est informatif.
 */
final class Notation
{
    /** Arbre des rubriques de la grille, avec critères et modalités. */
    public static function arbre(EvaluationGrille $grille): array
    {
        $rubriques = $grille->rubriques()->with('criteres.modalites')->get();

        return self::niveau($rubriques, null);
    }

    private static function niveau(Collection $rubriques, ?int $parent): array
    {
        return $rubriques->where('rubrique_id', $parent)->values()->map(fn ($r) => [
            'id' => $r->id,
            'intitule' => $r->intitule,
            'description' => $r->description,
            'criteres' => $r->criteres->map(fn ($c) => [
                'id' => $c->id,
                'intitule' => $c->intitule,
                'aide' => $c->aide,
                'type_reponse' => $c->type_reponse,
                'points_max' => $c->points_max,
                'eliminatoire' => $c->eliminatoire,
                'justification_obligatoire' => $c->justification_obligatoire,
                'regle_auto' => $c->regle_auto,
                'modalites' => $c->modalites->map(fn ($m) => [
                    'id' => $m->id, 'libelle' => $m->libelle, 'points' => $m->points, 'non_concerne' => $m->non_concerne,
                ])->values()->all(),
            ])->values()->all(),
            'sous' => self::niveau($rubriques, $r->id),
        ])->all();
    }

    /**
     * @param  array  $arbre  résultat de arbre()
     * @param  array<int,array{modalite_id:?int,note:?float,justification:?string}>  $reponses  par critère
     */
    public static function calculer(array $arbre, array $reponses, Collection $classes): array
    {
        $bilan = ['rubriques' => [], 'manquants' => [], 'sans_justification' => [], 'eliminatoires' => [], 'repondus' => 0, 'criteres' => 0];
        $obtenu = $possible = 0.0;

        $parcourir = function (array $rubrique) use (&$parcourir, &$bilan, $reponses): array {
            $points = $max = 0.0;
            $total = $faits = 0;
            foreach ($rubrique['criteres'] as $c) {
                $total++;
                $r = $reponses[$c['id']] ?? null;
                $modalite = null;
                if ($r && $r['modalite_id']) {
                    $modalite = collect($c['modalites'])->firstWhere('id', $r['modalite_id']);
                }
                $valeur = $c['type_reponse'] === 'note' ? ($r['note'] ?? null) : ($modalite['points'] ?? null);

                if ($valeur === null) {
                    $bilan['manquants'][] = $c['id'];
                    $max += $c['points_max'];

                    continue;
                }
                $faits++;
                if ($c['justification_obligatoire'] && trim((string) ($r['justification'] ?? '')) === '') {
                    $bilan['sans_justification'][] = $c['id'];
                }
                if ($modalite && $modalite['non_concerne']) {
                    continue;
                }
                $points += min((float) $valeur, $c['points_max']);
                $max += $c['points_max'];
                if ($c['eliminatoire'] && (float) $valeur <= 0) {
                    $bilan['eliminatoires'][] = $c['id'];
                }
            }
            foreach ($rubrique['sous'] as $sous) {
                [$p, $m, $t, $f] = $parcourir($sous);
                $points += $p;
                $max += $m;
                $total += $t;
                $faits += $f;
            }
            $bilan['rubriques'][$rubrique['id']] = [
                'score' => round($points, 2), 'max' => round($max, 2), 'criteres' => $total, 'repondus' => $faits,
                'pourcentage' => $max > 0 ? round($points / $max * 100, 2) : null,
            ];

            return [$points, $max, $total, $faits];
        };

        foreach ($arbre as $rubrique) {
            [$p, $m, $t, $f] = $parcourir($rubrique);
            $obtenu += $p;
            $possible += $m;
            $bilan['criteres'] += $t;
            $bilan['repondus'] += $f;
        }

        $pourcentage = $possible > 0 ? round($obtenu / $possible * 100, 2) : null;
        $classe = null;
        if ($pourcentage !== null && $bilan['repondus'] > 0) {
            $tries = $classes->sortByDesc('seuil_min');
            $classe = $bilan['eliminatoires'] ? $tries->last() : $tries->first(fn ($c) => $pourcentage >= $c->seuil_min);
        }

        return $bilan + ['score' => round($obtenu, 2), 'max' => round($possible, 2), 'pourcentage' => $pourcentage, 'classe' => $classe];
    }

    /** Recalcule et mémorise la note d'une évaluation. */
    public static function actualiser(Evaluation $evaluation): array
    {
        $grille = $evaluation->grille;
        $reponses = $evaluation->reponses()->get()->keyBy('critere_id')->map(fn ($r) => [
            'modalite_id' => $r->modalite_id, 'note' => $r->note, 'justification' => $r->justification,
        ])->all();
        $bilan = self::calculer(self::arbre($grille), $reponses, $grille->classes);

        $evaluation->update([
            'score' => $bilan['score'], 'score_max' => $bilan['max'],
            'pourcentage' => $bilan['repondus'] ? $bilan['pourcentage'] : null,
            'classe_id' => $bilan['classe']?->id,
        ]);

        return $bilan;
    }
}
