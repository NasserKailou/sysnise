<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Http\Requests\FluxEvaluationRequest;
use App\Models\CadreDeveloppement;
use App\Models\Evaluation;
use App\Models\EvaluationCritere;
use App\Models\EvaluationGrille;
use App\Models\Projet;
use App\Support\Evaluation\AnalyseFinanciere;
use App\Support\Evaluation\Notation;
use App\Support\Nombre;
use App\Support\Perimetre;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EvaluationController extends Controller
{
    use ControlePerimetre;

    /** type_cadre_developpement_id des cadres stratégiques (2 = cadre d'un projet ou programme). */
    private const CADRE_STRATEGIQUE = 1;

    public function index(Request $request)
    {
        $evaluations = $this->visibles()->with(['grille', 'projet', 'cadre', 'classe', 'auteur'])
            ->orderByDesc('date_evaluation')->orderByDesc('id')->get();
        $grilles = EvaluationGrille::where('statut', 'active')->orderBy('intitule')->get();

        return view('evaluation.index', [
            'evaluations' => $evaluations,
            'grilles' => $grilles,
            'projets' => $this->projets()->orderBy('sigle')->get(['id', 'sigle', 'intitule']),
            'cadres' => $this->cadres(self::CADRE_STRATEGIQUE),
            'preselection' => ['projet' => $request->integer('projet') ?: null, 'cadre' => $request->integer('cadre') ?: null],
            'breadcrumb' => 'Évaluations',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $d = $request->validate([
            'grille_id' => ['required', Rule::exists('evaluation_grilles', 'id')->where('statut', 'active')->whereNull('deleted_on')],
            'projet_id' => ['nullable', 'integer'],
            'cadre_developpement_id' => ['nullable', 'integer'],
            'intitule' => ['nullable', 'string', 'max:255'],
            'date_evaluation' => ['required', 'date', 'before_or_equal:today'],
            'structure' => ['nullable', 'string', 'max:255'],
        ]);
        $grille = EvaluationGrille::findOrFail($d['grille_id']);

        if ($grille->type_objet === 'projet') {
            $objet = $this->projets()->find($d['projet_id'] ?? 0)
                ?? throw ValidationException::withMessages(['projet_id' => 'Choisissez un projet de votre périmètre.']);
            $d['cadre_developpement_id'] = null;
        } else {
            $objet = $this->cadres(self::CADRE_STRATEGIQUE)->firstWhere('id', (int) ($d['cadre_developpement_id'] ?? 0))
                ?? throw ValidationException::withMessages(['cadre_developpement_id' => 'Choisissez un cadre de votre périmètre.']);
            $d['projet_id'] = null;
        }
        $d['intitule'] = $d['intitule'] ?: mb_substr($grille->intitule.' — '.($objet->sigle ?? $objet->intitule), 0, 255);

        $evaluation = Evaluation::create($d + ['statut' => 'brouillon', 'user_id' => auth()->id()]);

        return redirect()->route('evaluations.show', $evaluation)->with('success', 'Évaluation ouverte. Les réponses sont enregistrées au fur et à mesure.');
    }

    public function show(Evaluation $evaluation)
    {
        $this->autoriser($evaluation);
        $evaluation->load(['grille.classes', 'projet.statutProjet', 'cadre', 'auteur', 'validateur', 'flux']);
        $arbre = Notation::arbre($evaluation->grille);
        $reponses = $evaluation->reponses()->get()->keyBy('critere_id')->map(fn ($r) => [
            'modalite_id' => $r->modalite_id, 'note' => $r->note, 'justification' => $r->justification,
        ])->all();

        return view('evaluation.saisie', [
            'evaluation' => $evaluation,
            'arbre' => $arbre,
            'reponses' => $reponses,
            'bilan' => $this->bilan(Notation::calculer($arbre, $reponses, $evaluation->grille->classes)),
            'analyse' => $this->analyse($evaluation, $arbre),
            'peutDecider' => $this->peutDecider($evaluation),
            'breadcrumb' => 'Évaluation',
        ]);
    }

    public function update(Request $request, Evaluation $evaluation): RedirectResponse
    {
        $this->ouverte($evaluation);
        $evaluation->update($request->validate([
            'intitule' => ['required', 'string', 'max:255'],
            'date_evaluation' => ['required', 'date', 'before_or_equal:today'],
            'structure' => ['nullable', 'string', 'max:255'],
            'avis' => ['nullable', 'string', 'max:5000'],
            'recommandations' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('success', 'Fiche enregistrée.');
    }

    /** Enregistrement d'une réponse à la volée. */
    public function repondre(Request $request, Evaluation $evaluation, int $critere): JsonResponse
    {
        $this->ouverte($evaluation);
        $modele = EvaluationCritere::whereHas('rubrique', fn ($q) => $q->where('grille_id', $evaluation->grille_id))->findOrFail($critere);
        if ($request->has('note')) {
            $request->merge(['note' => Nombre::lire($request->input('note'))]);
        }
        $d = $request->validate([
            'modalite_id' => ['nullable', 'integer', Rule::exists('evaluation_modalites', 'id')->where('critere_id', $modele->id)->whereNull('deleted_on')],
            'note' => ['nullable', 'numeric', 'min:0', 'max:'.$modele->points_max],
            'justification' => ['nullable', 'string', 'max:3000'],
        ], ['note.max' => 'La note ne peut pas dépasser '.Nombre::format($modele->points_max).'.']);

        $valeurs = $modele->type_reponse === 'note'
            ? ['note' => $d['note'] ?? null, 'modalite_id' => null]
            : ['modalite_id' => $d['modalite_id'] ?? null, 'note' => null];

        $evaluation->reponses()->updateOrCreate(['critere_id' => $modele->id], $valeurs + ['justification' => $d['justification'] ?? null]);

        return response()->json(['bilan' => $this->bilan(Notation::actualiser($evaluation))]);
    }

    /** Flux annuels et taux d'actualisation. */
    public function analyser(FluxEvaluationRequest $request, Evaluation $evaluation): JsonResponse
    {
        $this->ouverte($evaluation);
        abort_unless($evaluation->grille->analyse_financiere, 404);
        $d = $request->validated();

        DB::transaction(function () use ($evaluation, $d) {
            $evaluation->update(['taux_financier' => $d['taux_financier'], 'taux_economique' => $d['taux_economique']]);
            $annees = [];
            foreach ($d['flux'] as $ligne) {
                $valeurs = [];
                foreach (AnalyseFinanciere::COLONNES as $c) {
                    $valeurs[$c] = $ligne[$c] ?? 0;
                }
                $evaluation->flux()->updateOrCreate(['annee' => $ligne['annee']], $valeurs);
                $annees[] = $ligne['annee'];
            }
            $evaluation->flux()->whereNotIn('annee', $annees)->get()->each->delete();
        });
        $evaluation->load('flux');

        return response()->json(['analyse' => $this->analyse($evaluation, Notation::arbre($evaluation->grille))]);
    }

    public function soumettre(Evaluation $evaluation): RedirectResponse
    {
        $this->ouverte($evaluation);
        $bilan = Notation::actualiser($evaluation);
        if ($bilan['manquants'] || $bilan['sans_justification']) {
            return back()->with('error', sprintf('Évaluation incomplète : %d critère(s) sans réponse, %d justification(s) obligatoire(s) manquante(s).',
                count($bilan['manquants']), count($bilan['sans_justification'])));
        }
        $evaluation->update(['statut' => 'soumise', 'soumise_le' => now(), 'motif_rejet' => null]);

        return back()->with('success', 'Évaluation soumise à validation.');
    }

    public function valider(Evaluation $evaluation): RedirectResponse
    {
        $this->aDecider($evaluation);
        $evaluation->update(['statut' => 'validee', 'validee_le' => now(), 'validateur_id' => auth()->id()]);

        return back()->with('success', 'Évaluation validée.');
    }

    public function rejeter(Request $request, Evaluation $evaluation): RedirectResponse
    {
        $this->aDecider($evaluation);
        $motif = $request->validate(['motif_rejet' => ['required', 'string', 'max:2000']])['motif_rejet'];
        $evaluation->update(['statut' => 'rejetee', 'motif_rejet' => $motif, 'validateur_id' => auth()->id()]);

        return back()->with('success', 'Évaluation renvoyée à son auteur.');
    }

    public function destroy(Evaluation $evaluation): RedirectResponse
    {
        $this->autoriser($evaluation);
        abort_unless($evaluation->modifiable() || auth()->user()->isSuperAdmin(), 403, 'Une évaluation soumise ou validée ne peut pas être supprimée.');
        $evaluation->delete();

        return redirect()->route('evaluations.index')->with('success', 'Évaluation supprimée.');
    }

    /** Priorisation (Tome 1, tableau n°3) : dernière évaluation validée de chaque objet. */
    public function classement(Request $request)
    {
        [$grille, $groupes, $grilles, $provisoire] = $this->donneesClassement($request);

        return view('evaluation.classement', compact('grille', 'groupes', 'grilles', 'provisoire') + ['breadcrumb' => 'Classement des évaluations']);
    }

    public function exporter(Request $request)
    {
        [$grille, $groupes] = $this->donneesClassement($request);
        abort_if($grille === null, 404);

        return response()->streamDownload(function () use ($groupes) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, ['Secteur', 'Rang', 'Sigle', 'Intitulé', 'Tutelle', 'Coût total', 'Note (%)', 'Appréciation', 'Statut', 'Date'], ';', '"', '');
            // Les cellules commençant par =, +, - ou @ seraient exécutées par le tableur
            $sur = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'$v" : $v;
            foreach ($groupes as $secteur => $lignes) {
                foreach ($lignes->values() as $i => $e) {
                    fputcsv($f, array_map($sur, [(string) $secteur, $i + 1, $e->projet?->sigle, $e->projet?->intitule ?? $e->cadre?->intitule,
                        $e->projet?->institutionTutelle?->intitule, $e->projet?->cout, str_replace('.', ',', (string) $e->pourcentage),
                        $e->classe?->libelle, Evaluation::STATUTS[$e->statut], $e->date_evaluation?->format('d/m/Y')]), ';', '"', '');
                }
            }
            fclose($f);
        }, 'classement-'.$grille->code.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function donneesClassement(Request $request): array
    {
        $grilles = EvaluationGrille::whereHas('evaluations')->orderBy('intitule')->orderByDesc('version')->get();
        $grille = $grilles->firstWhere('id', $request->integer('grille')) ?? $grilles->first();
        $provisoire = $request->boolean('provisoire');
        $groupes = collect();

        if ($grille) {
            $groupes = $this->visibles()->where('grille_id', $grille->id)
                ->whereIn('statut', $provisoire ? ['validee', 'soumise', 'brouillon'] : ['validee'])->whereNotNull('pourcentage')
                ->with(['projet.secteurs', 'projet.institutionTutelle', 'cadre', 'classe'])
                ->orderByDesc('date_evaluation')->orderByDesc('id')->get()
                ->unique(fn ($e) => $e->projet_id.'-'.$e->cadre_developpement_id)
                ->sortByDesc('pourcentage')
                ->groupBy(fn ($e) => $e->projet?->secteurs->first()?->intitule ?? ($e->projet ? 'Secteur non renseigné' : 'Cadres stratégiques'))
                ->sortKeys();
        }

        return [$grille, $groupes, $grilles, $provisoire];
    }

    /* ---------- Périmètre ---------- */

    private function projets(): Builder
    {
        $q = Projet::query();
        if (! auth()->user()->isSuperAdmin()) {
            Perimetre::pour(auth()->user())->filtrerProjets($q->getQuery(), 'projets');
        }

        return $q;
    }

    private function cadres(?int $type = null): Collection
    {
        $perimetre = Perimetre::pour(auth()->user());

        return CadreDeveloppement::when($type, fn ($q) => $q->where('type_cadre_developpement_id', $type))
            ->orderBy('intitule')->get()->filter(fn ($c) => $perimetre->accedeAuCadre($c))->values();
    }

    private function visibles(): Builder
    {
        if (auth()->user()->isSuperAdmin()) {
            return Evaluation::query();
        }
        $projets = $this->projets()->pluck('id');
        $cadres = $this->cadres()->pluck('id');

        return Evaluation::query()->where(fn ($q) => $q->whereIn('projet_id', $projets)->orWhereIn('cadre_developpement_id', $cadres));
    }

    private function autoriser(Evaluation $evaluation): void
    {
        if ($evaluation->projet_id) {
            $this->autoriserProjet($evaluation->projet()->firstOrFail());
        } else {
            $cadre = $evaluation->cadre()->firstOrFail();
            abort_unless(Perimetre::pour(auth()->user())->accedeAuCadre($cadre), 403, 'Ce cadre est hors de votre périmètre.');
        }
    }

    private function ouverte(Evaluation $evaluation): void
    {
        $this->autoriser($evaluation);
        abort_unless($evaluation->modifiable(), 403, 'Cette évaluation est soumise ou validée : elle ne se modifie plus.');
    }

    /** Validation : profil DEP ou DGPPD, et jamais sa propre évaluation (sauf administrateur). */
    private function peutDecider(Evaluation $evaluation): bool
    {
        $u = auth()->user();

        return $u->isSuperAdmin() || (Perimetre::pour($u)->peutValider() && (int) $evaluation->user_id !== (int) $u->id);
    }

    private function aDecider(Evaluation $evaluation): void
    {
        $this->autoriser($evaluation);
        abort_unless($evaluation->statut === 'soumise', 403, 'Seule une évaluation soumise peut être validée ou renvoyée.');
        abort_unless($this->peutDecider($evaluation), 403, 'La validation revient à la DEP ou à la DGPPD, par une autre personne que l’auteur.');
    }

    /* ---------- Mise en forme pour l'écran ---------- */

    private function bilan(array $bilan): array
    {
        $bilan['classe'] = $bilan['classe']?->only(['code', 'libelle', 'couleur']);

        return $bilan;
    }

    private function analyse(Evaluation $evaluation, array $arbre): ?array
    {
        if (! $evaluation->grille->analyse_financiere) {
            return null;
        }
        $resultats = AnalyseFinanciere::analyser($evaluation->flux->toArray(), $evaluation->taux_financier ?? 10, $evaluation->taux_economique ?? 10);

        $suggestions = [];
        $parcourir = function (array $rubriques) use (&$parcourir, &$suggestions, $resultats, $evaluation) {
            foreach ($rubriques as $r) {
                foreach ($r['criteres'] as $c) {
                    if ($c['regle_auto'] && $s = AnalyseFinanciere::suggestion($c['regle_auto'], $resultats, $evaluation->taux_financier ?? 10, $evaluation->taux_economique ?? 10)) {
                        $suggestions[$c['id']] = $s;
                    }
                }
                $parcourir($r['sous']);
            }
        };
        $parcourir($arbre);

        return ['resultats' => $resultats, 'suggestions' => (object) $suggestions];
    }
}
