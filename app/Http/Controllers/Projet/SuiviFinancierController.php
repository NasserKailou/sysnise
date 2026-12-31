<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Models\Projet;
use App\Models\ProjetFinancementAdditionnel;
use App\Models\ProjetProrogation;
use App\Support\Nombre;
use App\Support\Regle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SuiviFinancierController extends Controller
{
    public function storeProrogation(Request $request, Projet $projet): RedirectResponse
    {
        $projet->prorogations()->create($request->validate(['date_prorogation' => ['required', 'date']]));

        return back()->with('success', 'Prorogation ajoutée.');
    }

    public function updateProrogation(Request $request, ProjetProrogation $prorogation): RedirectResponse
    {
        $prorogation->update($request->validate(['date_prorogation' => ['required', 'date']]));

        return back()->with('success', 'Prorogation mise à jour.');
    }

    public function destroyProrogation(ProjetProrogation $prorogation): RedirectResponse
    {
        $prorogation->delete();

        return back()->with('success', 'Prorogation supprimée.');
    }

    public function storeFinancement(Request $request, Projet $projet): RedirectResponse
    {
        $projet->financementsAdditionnels()->create($this->financement($request));

        return back()->with('success', 'Financement additionnel ajouté.');
    }

    public function updateFinancement(Request $request, ProjetFinancementAdditionnel $financement): RedirectResponse
    {
        $financement->update($this->financement($request));

        return back()->with('success', 'Financement additionnel mis à jour.');
    }

    public function destroyFinancement(ProjetFinancementAdditionnel $financement): RedirectResponse
    {
        $financement->delete();

        return back()->with('success', 'Financement additionnel supprimé.');
    }

    private function financement(Request $request): array
    {
        $request->merge([
            'cout' => Nombre::lire($request->input('cout')),
            'cout_devise' => Nombre::lire($request->input('cout_devise')),
        ]);

        return $request->validate([
            'cout' => ['required', 'numeric', 'min:0'],
            'cout_devise' => ['nullable', 'numeric', 'min:0'],
            'devise_id' => ['nullable', 'integer', Regle::existe('devises')],
        ]);
    }
}
