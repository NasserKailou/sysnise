<?php

namespace App\Http\Controllers\Donnees;

use App\Http\Controllers\Controller;
use App\Models\DonneeIndicateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Circuit de validation des valeurs d'indicateurs. */
class ValidationController extends Controller
{
    public function enAttente()
    {
        return $this->liste(DonneeIndicateur::enAttente()->orderByDesc('created_at'), 'validation', 'Validation des données');
    }

    public function validees()
    {
        return $this->liste(DonneeIndicateur::valide()->orderByDesc('updated_at'), 'validees', 'Données validées');
    }

    public function rejetees()
    {
        return $this->liste(DonneeIndicateur::rejete()->orderByDesc('updated_at'), 'rejetees', 'Données rejetées');
    }

    public function valider(string $id): RedirectResponse
    {
        DonneeIndicateur::findOrFail($id)->valider();

        return back()->with('success', 'Donnée validée avec succès.');
    }

    public function rejeter(Request $request, string $id): RedirectResponse
    {
        $donnees = $request->validate(['commentaire_rejet' => ['nullable', 'string', 'max:1000']]);
        DonneeIndicateur::findOrFail($id)->rejeter($donnees['commentaire_rejet'] ?? null);

        return back()->with('success', 'Donnée rejetée.');
    }

    public function validerSelection(Request $request): RedirectResponse
    {
        $nombre = DonneeIndicateur::whereIn('id', $this->selection($request))->enAttente()
            ->update(['statut' => DonneeIndicateur::STATUT_VALIDE, 'commentaire_rejet' => null]);

        return back()->with('success', "$nombre donnée(s) validée(s).");
    }

    public function validerTout(): RedirectResponse
    {
        $nombre = DonneeIndicateur::enAttente()
            ->update(['statut' => DonneeIndicateur::STATUT_VALIDE, 'commentaire_rejet' => null]);

        return back()->with('success', "$nombre donnée(s) validée(s).");
    }

    public function rejeterSelection(Request $request): RedirectResponse
    {
        $motif = $request->validate(['commentaire_rejet' => ['nullable', 'string', 'max:1000']]);
        $nombre = DonneeIndicateur::whereIn('id', $this->selection($request))->enAttente()
            ->update(['statut' => DonneeIndicateur::STATUT_REJETE] + $motif);

        return back()->with('success', "$nombre donnée(s) rejetée(s).");
    }

    private function selection(Request $request): array
    {
        return $request->validate(
            ['donnees_ids' => ['required', 'array'], 'donnees_ids.*' => ['integer']],
            ['donnees_ids.required' => 'Aucune donnée sélectionnée.']
        )['donnees_ids'];
    }

    private function liste($requete, string $vue, string $titre)
    {
        return view("donneeIndicateur.$vue", [
            'donnees' => $requete->with(['natureDonnee', 'indicateur', 'zone', 'periode', 'sourceIndicateur',
                'uniteIndicateur', 'commentaireValeurIndicateur', 'desagregations'])->paginate(50),
            'breadcrumb' => "Cadre stratégique > $titre",
        ]);
    }
}
