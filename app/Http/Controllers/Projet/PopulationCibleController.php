<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Http\Requests\PopulationCibleProjetRequest;
use App\Models\PopulationCible;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;

class PopulationCibleController extends Controller
{
    public function index(Projet $projet)
    {
        return view('projet.populationCible', [
            'projet' => $projet,
            'populationCibles' => PopulationCible::orderBy('intitule')->get(),
            'breadcrumb' => 'Projet > Population Cible',
        ]);
    }

    public function store(PopulationCibleProjetRequest $request, Projet $projet): RedirectResponse
    {
        $donnees = $request->validated();
        $projet->populationCibles()->syncWithoutDetaching([$donnees['population_cible_id'] => ['effectif' => $donnees['effectif']]]);

        return redirect()->route('projets.populationCibles', $projet)->with('success', 'Population cible enregistrée.');
    }

    public function edit(Projet $projet, string $populationCible)
    {
        $liee = $projet->populationCibles->firstWhere('pivot.population_cible_id', $populationCible);
        abort_if($liee === null, 404);

        return view('projet.editPopulationCible', [
            'projet' => $projet,
            'populationCibles' => PopulationCible::orderBy('intitule')->get(),
            'effectif' => $liee->pivot->effectif,
            'populationCibleId' => $populationCible,
            'breadcrumb' => 'Projet > Mise à jour population cible',
        ]);
    }

    public function update(PopulationCibleProjetRequest $request, Projet $projet): RedirectResponse
    {
        $donnees = $request->validated();
        $projet->populationCibles()->updateExistingPivot($donnees['population_cible_id'], ['effectif' => $donnees['effectif']]);

        return redirect()->route('projets.populationCibles', $projet)->with('success', 'Population cible mise à jour.');
    }

    public function destroy(Projet $projet, string $populationCible): RedirectResponse
    {
        $projet->populationCibles()->detach($populationCible);

        return back()->with('success', 'Population cible supprimée.');
    }
}
