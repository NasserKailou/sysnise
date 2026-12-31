<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlanFinancementRequest;
use App\Models\Bailleur;
use App\Models\CategorieDepense;
use App\Models\Composante;
use App\Models\NatureFinancement;
use App\Models\Projet;
use App\Models\ProjetPlanFinancement;
use App\Models\SourceFinancement;
use App\Models\StatutFinancement;
use App\Support\Nombre;
use App\Support\Regle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlanFinancementController extends Controller
{
    public function index(Projet $projet)
    {
        return view('projet.planFinancements', $this->listes($projet) + [
            'projet' => $projet,
            'planFinancements' => $this->avecTotaux(ProjetPlanFinancement::where('projet_id', $projet->id)
                ->with(['bailleur', 'composante', 'natureFinancement', 'statutFinancement', 'sourceFinancement', 'categorieDepense']))->get(),
            'breadcrumb' => 'Projet > Plans Financements',
        ]);
    }

    public function store(PlanFinancementRequest $request, Projet $projet): RedirectResponse
    {
        $donnees = $this->attributs($request);

        if (ProjetPlanFinancement::where('projet_id', $projet->id)->where(collect($donnees)->except('montant')->all())->exists()) {
            return back()->with('error', 'Ce plan de financement existe déjà.');
        }
        $projet->planFinancements()->create($donnees);

        return back()->with('success', 'Plan de financement ajouté.');
    }

    public function edit(Projet $projet, ProjetPlanFinancement $planFinancement)
    {
        $this->verifierProjet($projet, $planFinancement);

        return view('projet.editPlanFinancements', $this->listes($projet) + [
            'projet' => $projet,
            'planFinancement' => $planFinancement,
            'composanteId' => $planFinancement->composante_id,
            'sourceFinancementId' => $planFinancement->source_financement_id,
            'bailleurId' => $planFinancement->bailleur_id,
            'categorieDepenseId' => $planFinancement->categorie_depense_id,
            'natureFinancementId' => $planFinancement->nature_financement_id,
            'statutFinancementId' => $planFinancement->statut_financement_id,
            'montant' => $planFinancement->montant,
            'breadcrumb' => 'Projet > Mise à jour plan financement',
        ]);
    }

    public function update(PlanFinancementRequest $request, Projet $projet, ProjetPlanFinancement $planFinancement): RedirectResponse
    {
        $this->verifierProjet($projet, $planFinancement);
        $planFinancement->update($this->attributs($request));

        return redirect()->route('projets.planFinancements', $projet)->with('success', 'Plan de financement mis à jour.');
    }

    public function destroy(Projet $projet, ProjetPlanFinancement $planFinancement): RedirectResponse
    {
        $this->verifierProjet($projet, $planFinancement);
        $planFinancement->delete();

        return back()->with('success', 'Plan de financement supprimé.');
    }

    /* ----- Vues simplifiées : par composante, par bailleur, par catégorie de dépense ----- */

    private const AXES = [
        'composante' => ['colonne' => 'composante_id', 'champ' => 'composante_ids', 'table' => 'composantes', 'vue' => 'financementParComposante', 'variable' => 'composanteId', 'libelle' => 'composante'],
        'bailleur' => ['colonne' => 'bailleur_id', 'champ' => 'bailleur_id', 'table' => 'bailleurs', 'vue' => 'financementParBailleur', 'variable' => 'bailleurId', 'libelle' => 'bailleur'],
        'categorie' => ['colonne' => 'categorie_depense_id', 'champ' => 'categorie_depense_id', 'table' => 'categorie_depenses', 'vue' => 'financementParCategorieDepense', 'variable' => 'categorieDepenseId', 'libelle' => 'catégorie de dépense'],
    ];

    public function parAxe(Request $request, Projet $projet)
    {
        $axe = $this->axe($request);
        $relation = ['composante_id' => 'composante', 'bailleur_id' => 'bailleur', 'categorie_depense_id' => 'categorieDepense'][$axe['colonne']];

        return view("projet.{$axe['vue']}", $this->listes($projet) + [
            'projet' => $projet,
            'planFinancements' => $this->avecTotaux(ProjetPlanFinancement::where('projet_id', $projet->id)
                ->whereNotNull($axe['colonne'])->with($relation))->get(),
            'breadcrumb' => "Projet > Financements par {$axe['libelle']}",
        ]);
    }

    public function storeParAxe(Request $request, Projet $projet): RedirectResponse
    {
        $axe = $this->axe($request);
        [$valeur, $montant] = $this->saisieAxe($request, $axe);

        if ($this->ligneAxe($projet, $axe, $valeur)->exists()) {
            return back()->with('error', "Un montant existe déjà pour ce choix ({$axe['libelle']}).");
        }
        $projet->planFinancements()->create([$axe['colonne'] => $valeur, 'montant' => $montant]);

        return back()->with('success', 'Financement ajouté.');
    }

    public function editParAxe(Request $request, Projet $projet, string $valeur)
    {
        $axe = $this->axe($request);
        $plan = $this->ligneAxe($projet, $axe, $valeur)->firstOrFail();

        return view('projet.edit'.ucfirst($axe['vue']), $this->listes($projet) + [
            'projet' => $projet,
            'planFinancement' => $plan,
            $axe['variable'] => $valeur,
            'montant' => $plan->montant,
            'breadcrumb' => "Projet > Mise à jour financement par {$axe['libelle']}",
        ]);
    }

    public function updateParAxe(Request $request, Projet $projet, ProjetPlanFinancement $planFinancement): RedirectResponse
    {
        $this->verifierProjet($projet, $planFinancement);
        $axe = $this->axe($request);
        [$valeur, $montant] = $this->saisieAxe($request, $axe);
        $planFinancement->update([$axe['colonne'] => $valeur, 'montant' => $montant]);

        return redirect()->route("projets.{$axe['vue']}", $projet)->with('success', 'Financement mis à jour.');
    }

    public function destroyParAxe(Request $request, Projet $projet, string $valeur): RedirectResponse
    {
        $this->ligneAxe($projet, $this->axe($request), $valeur)->firstOrFail()->delete();

        return back()->with('success', 'Financement supprimé.');
    }

    /* ----- Outils ----- */

    private function axe(Request $request): array
    {
        return self::AXES[$request->route()->defaults['axe']];
    }

    private function saisieAxe(Request $request, array $axe): array
    {
        $request->merge(['montant' => Nombre::lire($request->input('montant'))]);
        $donnees = $request->validate([
            $axe['champ'] => ['required', 'integer', Regle::existe($axe['table'])],
            'montant' => ['required', 'numeric', 'min:0', 'max:999999999999999'],
        ]);

        return [$donnees[$axe['champ']], $donnees['montant']];
    }

    /** La ligne « simplifiée » d'un axe : toutes les autres dimensions sont vides. */
    private function ligneAxe(Projet $projet, array $axe, mixed $valeur): Builder
    {
        $requete = ProjetPlanFinancement::query()->where('projet_id', $projet->id)->where($axe['colonne'], $valeur);
        foreach (['composante_id', 'bailleur_id', 'source_financement_id', 'statut_financement_id', 'nature_financement_id', 'categorie_depense_id'] as $colonne) {
            if ($colonne !== $axe['colonne']) {
                $requete->whereNull($colonne);
            }
        }

        return $requete;
    }

    private function attributs(PlanFinancementRequest $request): array
    {
        $donnees = $request->validated();
        $donnees['composante_id'] = $donnees['composante_ids'];
        unset($donnees['composante_ids']);

        return $donnees;
    }

    private function avecTotaux(Builder $requete): Builder
    {
        return $requete
            ->withSum('budgetsAnnuels as total_budgetise', 'montant')
            ->withSum('budgetsAnnuelsPrevus as total_prevu', 'montant')
            ->withSum('budgetsAnnuelsDepenses as total_depense', 'montant');
    }

    private function verifierProjet(Projet $projet, ProjetPlanFinancement $plan): void
    {
        abort_unless((int) $plan->projet_id === (int) $projet->id, 404);
    }

    private function listes(Projet $projet): array
    {
        return [
            'composantes' => Composante::where('projet_id', $projet->id)->get(),
            'sourceFinancements' => SourceFinancement::orderBy('intitule')->get(),
            'bailleurs' => Bailleur::orderBy('intitule')->get(),
            'natureFinancements' => NatureFinancement::orderBy('intitule')->get(),
            'statutFinancements' => StatutFinancement::orderBy('intitule')->get(),
            'categorieDepenses' => CategorieDepense::orderBy('intitule')->get(),
        ];
    }
}
