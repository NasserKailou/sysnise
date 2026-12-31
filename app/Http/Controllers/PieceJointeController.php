<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Requests\FichierRequest;
use App\Models\Activite;
use App\Models\CadreDeveloppement;
use App\Models\PieceJointe;
use App\Models\PieceJointeActivite;
use App\Models\PieceJointeProduit;
use App\Models\PieceJointeProjet;
use App\Models\ProduitLivrable;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Pièces jointes des cadres, projets, activités et produits.
 * La route indique la cible (« cible »). La suppression est logique : le fichier est conservé.
 */
class PieceJointeController extends Controller
{
    use ControlePerimetre;

    /** cible => [modèle parent, modèle pièce, colonne] */
    private const CIBLES = [
        'cadre' => [CadreDeveloppement::class, PieceJointe::class, 'cadre_developpement_id'],
        'projet' => [Projet::class, PieceJointeProjet::class, 'projet_id'],
        'activite' => [Activite::class, PieceJointeActivite::class, 'activite_id'],
        'produit' => [ProduitLivrable::class, PieceJointeProduit::class, 'produit_id'],
    ];

    public function store(FichierRequest $request, string $parent): RedirectResponse
    {
        [$modeleParent, $modelePiece, $colonne] = $this->cible($request);
        $this->autoriser($modeleParent::findOrFail($parent));

        $modelePiece::create([
            'intitule' => $request->validated('intitule'),
            'fichier' => $request->file('fichier')->store('pieces', 'public'),
            $colonne => $parent,
        ]);

        return back()->with('success', 'Pièce jointe ajoutée avec succès.');
    }

    public function destroy(Request $request, string $parent, string $piece): RedirectResponse
    {
        [$modeleParent, $modelePiece, $colonne] = $this->cible($request);
        $this->autoriser($modeleParent::findOrFail($parent));
        $modelePiece::where($colonne, $parent)->findOrFail($piece)->delete();

        return back()->with('success', 'Pièce jointe supprimée avec succès.');
    }

    private function cible(Request $request): array
    {
        return self::CIBLES[$request->route()->defaults['cible']];
    }

    private function autoriser(object $parent): void
    {
        match (true) {
            $parent instanceof Projet => $this->autoriserProjet($parent),
            $parent instanceof CadreDeveloppement => abort_unless(\App\Support\Perimetre::pour(auth()->user())->accedeAuCadre($parent), 403),
            default => $parent->cadreLogique && $this->autoriserNoeud($parent->cadreLogique),
        };
    }
}
