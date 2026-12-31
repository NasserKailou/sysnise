<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Http\Requests\RechercheFinancementRequest;
use App\Models\Bailleur;
use App\Models\NatureFinancement;
use App\Models\Projet;
use App\Models\RechercheFinancement;
use App\Models\SourceFinancement;
use App\Models\StatutFinancement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;

class RechercheFinancementController extends Controller
{
    public function index(Projet $projet)
    {
        return view('projet.rechercheFinancements', $this->listes() + [
            'projet' => $projet,
            'breadcrumb' => 'Projet > Recherches Financements',
        ]);
    }

    public function store(RechercheFinancementRequest $request, Projet $projet): RedirectResponse
    {
        $donnees = $request->validated();
        if ($this->ligne($projet, $donnees)->exists()) {
            return back()->with('error', 'Cette recherche de financement existe déjà.');
        }
        RechercheFinancement::create($donnees + ['projet_id' => $projet->id]);

        return back()->with('success', 'Recherche de financement ajoutée.');
    }

    public function edit(Projet $projet, string $bailleur, string $sourceFinancement, string $statutFinancement, string $natureFinancement)
    {
        $cle = [
            'bailleur_id' => $bailleur, 'source_financement_id' => $sourceFinancement,
            'statut_financement_id' => $statutFinancement, 'nature_financement_id' => $natureFinancement,
        ];
        $ligne = $this->ligne($projet, $cle)->firstOrFail();

        return view('projet.editRechercheFinancements', $this->listes() + [
            'projet' => $projet,
            'bailleurId' => $bailleur,
            'sourceFinancementId' => $sourceFinancement,
            'statutFinancementId' => $statutFinancement,
            'natureFinancementId' => $natureFinancement,
            'montant' => $ligne->montant,
            'breadcrumb' => 'Projet > Mise à jour recherche financement',
        ]);
    }

    public function update(RechercheFinancementRequest $request, Projet $projet): RedirectResponse
    {
        $donnees = $request->validated();
        $ligne = $this->ligne($projet, $donnees)->first();

        if ($ligne === null) {
            return back()->with('error', 'Recherche de financement introuvable.');
        }
        RechercheFinancement::where('id', $ligne->id)->update(['montant' => $donnees['montant'], 'updated_at' => now()]);

        return redirect()->route('projets.rechercheFinancements', $projet)->with('success', 'Recherche de financement mise à jour.');
    }

    public function destroy(Projet $projet, string $bailleur, string $sourceFinancement, string $statutFinancement, string $natureFinancement): RedirectResponse
    {
        $this->ligne($projet, [
            'bailleur_id' => $bailleur, 'source_financement_id' => $sourceFinancement,
            'statut_financement_id' => $statutFinancement, 'nature_financement_id' => $natureFinancement,
        ])->delete();

        return back()->with('success', 'Recherche de financement supprimée.');
    }

    private function ligne(Projet $projet, array $cle): Builder
    {
        $requete = RechercheFinancement::query()->where('projet_id', $projet->id);
        foreach (['bailleur_id', 'source_financement_id', 'statut_financement_id', 'nature_financement_id'] as $colonne) {
            $requete->where($colonne, $cle[$colonne]);
        }

        return $requete;
    }

    private function listes(): array
    {
        return [
            'sourceFinancements' => SourceFinancement::orderBy('intitule')->get(),
            'bailleurs' => Bailleur::orderBy('intitule')->get(),
            'natureFinancements' => NatureFinancement::orderBy('intitule')->get(),
            'statutFinancements' => StatutFinancement::orderBy('intitule')->get(),
        ];
    }
}
