<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Http\Requests\MontantAnnuelRequest;
use App\Models\Projet;
use App\Models\ProjetBudgetAnnuel;
use App\Models\ProjetPlanFinancement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    /** type => [statut_budget_id, relation, vue, paramètre, libellé] */
    private const TYPES = [
        'prevu' => [1, 'budgetsAnnuelsPrevus', 'budgetAnnuelPrevu', 'budgetAnnuelPrevu', 'prévu'],
        'depense' => [2, 'budgetsAnnuelsDepenses', 'budgetAnnuelDepense', 'budgetAnnuelDepense', 'dépensé'],
        'budgetise' => [3, 'budgetsAnnuels', 'budgetAnnuel', 'budgetAnnuel', 'budgétisé'],
    ];

    public function index(Request $request, Projet $projet, ProjetPlanFinancement $planFinancement)
    {
        abort_unless((int) $planFinancement->projet_id === (int) $projet->id, 404);
        [, $relation, $vue, , $libelle] = $this->type($request);

        return view("projet.{$vue}", [
            'projet' => $projet,
            'planFinancement' => $planFinancement,
            'budgets' => $planFinancement->{$relation}()->orderBy('annee')->get(),
            'breadcrumb' => "Projet > Montants {$libelle}s par année",
        ]);
    }

    public function store(MontantAnnuelRequest $request, Projet $projet, ProjetPlanFinancement $planFinancement): RedirectResponse
    {
        abort_unless((int) $planFinancement->projet_id === (int) $projet->id, 404);
        [$statut, $relation, , , $libelle] = $this->type($request);

        if ($this->anneeExiste($planFinancement->id, $statut, $request->validated('annee'))) {
            return back()->withInput()->with('error', "Un montant {$libelle} existe déjà pour cette année.");
        }
        $planFinancement->{$relation}()->create($request->validated() + ['statut_budget_id' => $statut]);

        return back()->with('success', "Montant annuel {$libelle} ajouté.");
    }

    public function edit(Request $request, Projet $projet, string $budget)
    {
        [, , $vue, $variable, $libelle] = $this->type($request);

        return view('projet.edit'.ucfirst($vue), [
            'projet' => $projet,
            $variable => $this->budget($request, $projet, $budget),
            'breadcrumb' => "Projet > Mise à jour montant annuel {$libelle}",
        ]);
    }

    public function update(MontantAnnuelRequest $request, Projet $projet, string $budget): RedirectResponse
    {
        $ligne = $this->budget($request, $projet, $budget);

        if ($this->anneeExiste($ligne->plan_financement_id, $ligne->statut_budget_id, $request->validated('annee'), $ligne->id)) {
            return back()->withInput()->with('error', 'Un montant existe déjà pour cette année.');
        }
        $ligne->update($request->validated());

        return back()->with('success', 'Montant annuel modifié.');
    }

    public function destroy(Request $request, Projet $projet, string $budget): RedirectResponse
    {
        // Seule la ligne de budget est supprimée (jamais le projet)
        $this->budget($request, $projet, $budget)->delete();

        return back()->with('success', 'Montant annuel supprimé.');
    }

    private function type(Request $request): array
    {
        return self::TYPES[$request->route()->defaults['type']];
    }

    private function budget(Request $request, Projet $projet, string $id): ProjetBudgetAnnuel
    {
        return ProjetBudgetAnnuel::query()
            ->where('statut_budget_id', $this->type($request)[0])
            ->whereIn('plan_financement_id', $projet->planFinancements()->select('id'))
            ->findOrFail($id);
    }

    private function anneeExiste(int $plan, int $statut, int|string $annee, ?int $sauf = null): bool
    {
        return ProjetBudgetAnnuel::where('plan_financement_id', $plan)->where('statut_budget_id', $statut)
            ->where('annee', $annee)->when($sauf, fn ($q) => $q->whereKeyNot($sauf))->exists();
    }
}
