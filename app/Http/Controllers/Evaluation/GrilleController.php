<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Requests\CritereEvaluationRequest;
use App\Http\Requests\GrilleEvaluationRequest;
use App\Models\EvaluationCritere;
use App\Models\EvaluationGrille;
use App\Models\EvaluationRubrique;
use App\Support\Evaluation\Duplication;
use App\Support\Evaluation\Notation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Concepteur des grilles d'évaluation : rubriques, critères, modalités, classes. */
class GrilleController extends Controller
{
    public function index()
    {
        $grilles = EvaluationGrille::withCount('evaluations')->with('rubriques.criteres')
            ->orderByRaw("case statut when 'active' then 0 when 'brouillon' then 1 else 2 end")->orderBy('intitule')->orderByDesc('version')->get();

        return view('evaluation.grilles', ['grilles' => $grilles, 'breadcrumb' => 'Grilles d’évaluation']);
    }

    public function store(GrilleEvaluationRequest $request): RedirectResponse
    {
        $grille = DB::transaction(function () use ($request) {
            $grille = EvaluationGrille::create($request->validated() + [
                'code' => 'GRILLE-'.now()->format('ymdHis').'-'.random_int(100, 999), 'statut' => 'brouillon', 'user_id' => auth()->id(),
            ]);
            foreach ([['TS', 'Très satisfaisante', 85, '#0a8a22'], ['S', 'Satisfaisante', 65, '#1463ff'],
                ['PS', 'Passable', 50, '#c77700'], ['SI', 'Insatisfaisante', 0, '#c0392b']] as [$code, $libelle, $seuil, $couleur]) {
                $grille->classes()->create(['code' => $code, 'libelle' => $libelle, 'seuil_min' => $seuil, 'couleur' => $couleur]);
            }

            return $grille;
        });

        return redirect()->route('grilles_evaluation.show', $grille)->with('success', 'Grille créée. Ajoutez ses rubriques.');
    }

    public function show(EvaluationGrille $grille)
    {
        return view('evaluation.concepteur', [
            'grille' => $grille,
            'arbre' => Notation::arbre($grille),
            'verrouillee' => $grille->estVerrouillee(),
            'breadcrumb' => 'Grille d’évaluation',
        ]);
    }

    public function update(GrilleEvaluationRequest $request, EvaluationGrille $grille): RedirectResponse
    {
        $this->modifiable($grille);
        $grille->update($request->validated() + ['analyse_financiere' => false]);

        return back()->with('success', 'Grille mise à jour.');
    }

    /** Activer, archiver ou remettre en brouillon (permis même pour une grille utilisée). */
    public function statut(Request $request, EvaluationGrille $grille): RedirectResponse
    {
        $statut = $request->validate(['statut' => ['required', Rule::in(array_keys(EvaluationGrille::STATUTS))]])['statut'];

        if ($statut === 'active' && ! EvaluationCritere::whereIn('rubrique_id', $grille->rubriques()->pluck('id'))->where('points_max', '>', 0)->exists()) {
            throw ValidationException::withMessages(['statut' => 'Ajoutez au moins un critère noté avant d’activer la grille.']);
        }
        DB::transaction(function () use ($grille, $statut) {
            // Une seule version active par code
            if ($statut === 'active') {
                EvaluationGrille::where('code', $grille->code)->where('id', '!=', $grille->id)->where('statut', 'active')->update(['statut' => 'archivee']);
            }
            $grille->update(['statut' => $statut]);
        });

        return back()->with('success', 'Statut de la grille : '.EvaluationGrille::STATUTS[$statut].'.');
    }

    public function dupliquer(Request $request, EvaluationGrille $grille): RedirectResponse
    {
        $version = $request->boolean('version');
        $copie = Duplication::dupliquer($grille, $version, auth()->id());

        return redirect()->route('grilles_evaluation.show', $copie)
            ->with('success', $version ? "Version {$copie->version} créée en brouillon. Modifiez-la puis activez-la." : 'Copie créée en brouillon.');
    }

    public function destroy(EvaluationGrille $grille): RedirectResponse
    {
        if ($grille->estVerrouillee()) {
            return back()->with('error', 'Cette grille porte des évaluations : archivez-la au lieu de la supprimer.');
        }
        $grille->delete();

        return redirect()->route('grilles_evaluation.index')->with('success', 'Grille supprimée.');
    }

    /* ---------- Rubriques ---------- */

    public function storeRubrique(Request $request, EvaluationGrille $grille): JsonResponse
    {
        $this->modifiable($grille);
        $donnees = $this->validerRubrique($request) + ['rubrique_id' => null];
        if ($request->filled('rubrique_id')) {
            $parent = $this->rubrique($grille, (int) $request->validate(['rubrique_id' => ['integer']])['rubrique_id']);
            if ($parent->rubrique_id !== null) {
                throw ValidationException::withMessages(['rubrique_id' => 'Deux niveaux de rubriques au maximum.']);
            }
            $donnees['rubrique_id'] = $parent->id;
        }
        $donnees['ordre'] = 1 + (int) $grille->rubriques()->where('rubrique_id', $donnees['rubrique_id'])->max('ordre');
        $grille->rubriques()->create($donnees);

        return $this->arbre($grille);
    }

    public function updateRubrique(Request $request, EvaluationGrille $grille, int $rubrique): JsonResponse
    {
        $this->modifiable($grille);
        $this->rubrique($grille, $rubrique)->update($this->validerRubrique($request));

        return $this->arbre($grille);
    }

    public function destroyRubrique(EvaluationGrille $grille, int $rubrique): JsonResponse
    {
        $this->modifiable($grille);
        $this->rubrique($grille, $rubrique)->delete(); // les enfants suivent (déclencheurs)

        return $this->arbre($grille);
    }

    /* ---------- Critères et modalités ---------- */

    public function storeCritere(CritereEvaluationRequest $request, EvaluationGrille $grille, int $rubrique): JsonResponse
    {
        $this->modifiable($grille);
        $parent = $this->rubrique($grille, $rubrique);
        DB::transaction(function () use ($request, $parent) {
            $critere = $parent->criteres()->create($this->champsCritere($request) + ['ordre' => 1 + (int) $parent->criteres()->max('ordre')]);
            $this->enregistrerModalites($critere, $request);
        });

        return $this->arbre($grille);
    }

    public function updateCritere(CritereEvaluationRequest $request, EvaluationGrille $grille, int $critere): JsonResponse
    {
        $this->modifiable($grille);
        $modele = $this->critere($grille, $critere);
        DB::transaction(function () use ($request, $modele) {
            $modele->update($this->champsCritere($request));
            $this->enregistrerModalites($modele, $request);
        });

        return $this->arbre($grille);
    }

    public function destroyCritere(EvaluationGrille $grille, int $critere): JsonResponse
    {
        $this->modifiable($grille);
        $this->critere($grille, $critere)->delete();

        return $this->arbre($grille);
    }

    /** Glisser-déposer : nouvel ordre (et nouveau parent) d'une liste de rubriques ou de critères. */
    public function ordre(Request $request, EvaluationGrille $grille): JsonResponse
    {
        $this->modifiable($grille);
        $d = $request->validate([
            'type' => ['required', Rule::in(['rubrique', 'critere'])],
            'parent' => ['nullable', 'integer'],
            'ids' => ['required', 'array', 'max:500'],
            'ids.*' => ['integer', 'distinct'],
        ]);
        $parent = empty($d['parent']) ? null : $this->rubrique($grille, (int) $d['parent']);

        DB::transaction(function () use ($d, $grille, $parent) {
            foreach ($d['ids'] as $rang => $id) {
                if ($d['type'] === 'critere') {
                    abort_if($parent === null, 422);
                    $this->critere($grille, $id)->update(['rubrique_id' => $parent->id, 'ordre' => $rang + 1]);
                } else {
                    $r = $this->rubrique($grille, $id);
                    if ($parent !== null && ($parent->id === $r->id || $parent->rubrique_id !== null || $grille->rubriques()->where('rubrique_id', $r->id)->exists())) {
                        throw ValidationException::withMessages(['parent' => 'Deux niveaux de rubriques au maximum.']);
                    }
                    $r->update(['rubrique_id' => $parent?->id, 'ordre' => $rang + 1]);
                }
            }
        });

        return $this->arbre($grille);
    }

    public function classes(Request $request, EvaluationGrille $grille): RedirectResponse
    {
        $this->modifiable($grille);
        $classes = $request->validate([
            'classes' => ['required', 'array', 'min:2', 'max:8'],
            'classes.*.code' => ['required', 'string', 'max:10'],
            'classes.*.libelle' => ['required', 'string', 'max:100'],
            'classes.*.seuil_min' => ['required', 'numeric', 'between:0,100', 'distinct'],
            'classes.*.couleur' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], ['classes.*.seuil_min.distinct' => 'Deux classes ne peuvent pas avoir le même seuil.'])['classes'];

        if (min(array_column($classes, 'seuil_min')) != 0) {
            throw ValidationException::withMessages(['classes' => 'La classe la plus basse doit commencer à 0 %.']);
        }
        DB::transaction(function () use ($grille, $classes) {
            $grille->classes()->get()->each->delete();
            foreach ($classes as $c) {
                $grille->classes()->create($c);
            }
        });

        return back()->with('success', 'Classes de performance mises à jour.');
    }

    /* ---------- Outils ---------- */

    private function modifiable(EvaluationGrille $grille): void
    {
        if ($grille->estVerrouillee()) {
            throw ValidationException::withMessages(['grille' => 'Cette grille porte déjà des évaluations : créez une nouvelle version pour la modifier.']);
        }
    }

    private function arbre(EvaluationGrille $grille): JsonResponse
    {
        return response()->json(['arbre' => Notation::arbre($grille)]);
    }

    private function rubrique(EvaluationGrille $grille, int $id): EvaluationRubrique
    {
        return $grille->rubriques()->findOrFail($id);
    }

    private function critere(EvaluationGrille $grille, int $id): EvaluationCritere
    {
        return EvaluationCritere::whereIn('rubrique_id', $grille->rubriques()->pluck('id'))->findOrFail($id);
    }

    private function validerRubrique(Request $request): array
    {
        return $request->validate(['intitule' => ['required', 'string', 'max:255'], 'description' => ['nullable', 'string', 'max:3000']]);
    }

    private function champsCritere(CritereEvaluationRequest $request): array
    {
        $d = $request->safe()->except('modalites');

        return ['eliminatoire' => $d['eliminatoire'] ?? false, 'justification_obligatoire' => $d['justification_obligatoire'] ?? false] + $d;
    }

    private function enregistrerModalites(EvaluationCritere $critere, CritereEvaluationRequest $request): void
    {
        $gardees = [];
        $saisies = $critere->type_reponse === 'choix' ? array_values($request->validated()['modalites'] ?? []) : [];
        foreach ($saisies as $rang => $m) {
            $valeurs = ['libelle' => $m['libelle'], 'points' => empty($m['non_concerne']) ? $m['points'] : 0,
                'non_concerne' => ! empty($m['non_concerne']), 'ordre' => $rang + 1];
            $existante = empty($m['id']) ? null : $critere->modalites()->find($m['id']);
            if ($existante) {
                $existante->update($valeurs);
            } else {
                $existante = $critere->modalites()->create($valeurs);
            }
            $gardees[] = $existante->id;
        }
        $critere->modalites()->whereNotIn('id', $gardees)->get()->each->delete();
    }
}
