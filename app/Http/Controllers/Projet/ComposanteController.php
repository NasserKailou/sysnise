<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Imports\ComposanteImport;
use App\Models\CadreLogique;
use App\Models\Composante;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ComposanteController extends Controller
{
    public function index(Projet $projet)
    {
        return view('composante.index', [
            'breadcrumb' => 'Projets > Composantes',
            'projet' => $projet,
            'composantes' => Composante::where('projet_id', $projet->id)->get(),
            'produits' => $projet->cadreDeveloppement
                ? CadreLogique::getProduitsByCadreDeveloppement($projet->cadreDeveloppement->id)
                : collect(),
        ]);
    }

    public function showUploadForm(Projet $projet)
    {
        return view('composante.upload', ['projet' => $projet]);
    }

    public function upload(Request $request, Projet $projet): RedirectResponse
    {
        $request->validate(['fichier' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240']]);
        Excel::import(new ComposanteImport($projet->id), $request->file('fichier'));

        return back()->with('success', 'Import des composantes effectué avec succès.');
    }
}
