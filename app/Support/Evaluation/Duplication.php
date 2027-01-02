<?php

namespace App\Support\Evaluation;

use App\Models\EvaluationGrille;
use Illuminate\Support\Facades\DB;

/** Copie complète d'une grille : nouvelle version (même code) ou nouvelle grille. */
final class Duplication
{
    public static function dupliquer(EvaluationGrille $source, bool $nouvelleVersion, ?int $auteur): EvaluationGrille
    {
        return DB::transaction(function () use ($source, $nouvelleVersion, $auteur) {
            $code = $source->code;
            $intitule = $source->intitule;
            if ($nouvelleVersion) {
                $version = (int) EvaluationGrille::withTrashed()->where('code', $code)->max('version') + 1;
            } else {
                $version = 1;
                $base = mb_substr(preg_replace('/-COPIE\d*$/', '', $code), 0, 50);
                for ($i = 1; EvaluationGrille::withTrashed()->where('code', $code = "$base-COPIE$i")->exists(); $i++) {
                }
                $intitule = mb_substr("$intitule (copie)", 0, 255);
            }

            $copie = EvaluationGrille::create(array_merge($source->only(['description', 'type_objet', 'phase', 'source', 'analyse_financiere']), [
                'code' => $code, 'version' => $version, 'intitule' => $intitule, 'statut' => 'brouillon',
                'grille_origine_id' => $source->id, 'user_id' => $auteur,
            ]));

            foreach ($source->classes as $classe) {
                $copie->classes()->create($classe->only(['code', 'libelle', 'seuil_min', 'couleur']));
            }

            $rubriques = $source->rubriques()->with('criteres.modalites')->get();
            $copier = function (?int $parent, ?int $nouveauParent) use (&$copier, $rubriques, $copie) {
                foreach ($rubriques->where('rubrique_id', $parent) as $r) {
                    $nr = $copie->rubriques()->create(['rubrique_id' => $nouveauParent] + $r->only(['intitule', 'description', 'ordre']));
                    foreach ($r->criteres as $c) {
                        $nc = $nr->criteres()->create($c->only(['intitule', 'aide', 'type_reponse', 'points_max', 'eliminatoire', 'justification_obligatoire', 'regle_auto', 'ordre']));
                        foreach ($c->modalites as $m) {
                            $nc->modalites()->create($m->only(['libelle', 'points', 'non_concerne', 'ordre']));
                        }
                    }
                    $copier($r->id, $nr->id);
                }
            };
            $copier(null, null);

            return $copie;
        });
    }
}
