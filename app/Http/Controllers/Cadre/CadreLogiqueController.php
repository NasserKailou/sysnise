<?php

namespace App\Http\Controllers\Cadre;

use App\Http\Controllers\Controller;
use App\Imports\CadreLogiqueImport;
use App\Models\CadreDeveloppement;
use App\Models\CadreLogique;
use App\Models\CadreMesureResultat;
use App\Support\Regle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CadreLogiqueController extends Controller
{
    public function index(CadreDeveloppement $cadre_developpement)
    {
        $noeuds = collect(CadreLogique::getHierarchyByCadreDeveloppement($cadre_developpement->id));
        $compteurs = CadreMesureResultat::whereIn('cadre_logique_id', $noeuds->pluck('id'))
            ->selectRaw('cadre_logique_id, count(*) as nb')->groupBy('cadre_logique_id')->pluck('nb', 'cadre_logique_id');

        return view('cadreLogique.index', [
            'breadcrumb' => 'Cadre de résultats',
            'cadreDeveloppement' => $cadre_developpement,
            'noeuds' => $noeuds->map(fn ($n) => [
                'id' => (int) $n->id,
                'parent' => $n->cadre_logique_id === null ? null : (int) $n->cadre_logique_id,
                'nom' => $n->intitule,
                'indicateurs' => (int) ($compteurs[$n->id] ?? 0),
            ])->values(),
        ]);
    }

    public function showUploadForm(CadreDeveloppement $cadre_developpement)
    {
        return view('cadreLogique.upload', ['cadreDeveloppement' => $cadre_developpement]);
    }

    public function upload(Request $request, CadreDeveloppement $cadre_developpement): RedirectResponse
    {
        $request->validate(['fichier' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240']]);
        // Le cadre vient de l'URL (contrôlée par le périmètre), jamais du formulaire
        Excel::import(new CadreLogiqueImport($cadre_developpement->id), $request->file('fichier'));

        return back()->with('success', 'Import du cadre logique effectué avec succès.');
    }
}
