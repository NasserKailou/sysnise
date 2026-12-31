<?php

namespace App\Http\Controllers\Cadre;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProduitRequest;
use App\Models\CadreLogique;
use App\Models\ProduitLivrable;
use App\Models\StatutProduit;
use App\Models\TypeProduit;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProduitController extends Controller
{
    use ControlePerimetre;

    public function index(CadreLogique $cadre_logique)
    {
        $this->autoriserNoeud($cadre_logique);

        return view('produit.index', $this->listes() + [
            'breadcrumb' => 'Projet > Produits',
            'cadre_logique' => $cadre_logique,
            'produits' => ProduitLivrable::where('cadre_logique_id', $cadre_logique->id)->orderBy('id')->get(),
        ]);
    }

    public function store(ProduitRequest $request, CadreLogique $cadre_logique): RedirectResponse
    {
        $this->autoriserNoeud($cadre_logique);

        DB::transaction(function () use ($request, $cadre_logique) {
            $element = ProduitLivrable::create($request->safe()->except('zone_ids') + ['cadre_logique_id' => $cadre_logique->id]);
            $element->zones()->sync($this->identifiants($request->input('zone_ids')));
        });

        return redirect()->route('cadre_logiques.produits.index', $cadre_logique->id)
            ->with('success', 'Produit enregistré avec succès.');
    }

    public function show(CadreLogique $cadre_logique, ProduitLivrable $produit)
    {
        $this->verifier($cadre_logique, $produit);

        return view('produit.show', [
            'breadcrumb' => 'Projet > Produits',
            'cadre_logique' => $cadre_logique,
            'produit' => $produit,
            'zonesProduit' => $produit->zones->pluck('intitule')->implode(', '),
        ]);
    }

    public function edit(CadreLogique $cadre_logique, ProduitLivrable $produit)
    {
        $this->verifier($cadre_logique, $produit);

        return view('produit.edit', $this->listes() + [
            'breadcrumb' => 'Projet > Mise à jour produit',
            'cadre_logique' => $cadre_logique,
            'produit' => $produit,
            'produits' => ProduitLivrable::where('cadre_logique_id', $cadre_logique->id)->get(),
            'zoneNames' => $produit->zones->pluck('intitule')->implode(', '),
            'zoneIds' => $produit->zones->pluck('id')->implode(','),
        ]);
    }

    public function update(ProduitRequest $request, CadreLogique $cadre_logique, ProduitLivrable $produit): RedirectResponse
    {
        $this->verifier($cadre_logique, $produit);

        DB::transaction(function () use ($request, $produit) {
            $produit->update($request->safe()->except('zone_ids'));
            if ($request->has('zone_ids')) {
                $produit->zones()->sync($this->identifiants($request->input('zone_ids')));
            }
        });

        return redirect()->route('cadre_logiques.produits.index', $cadre_logique->id)
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(CadreLogique $cadre_logique, ProduitLivrable $produit): RedirectResponse
    {
        $this->verifier($cadre_logique, $produit);
        $produit->delete();

        return redirect()->route('cadre_logiques.produits.index', $cadre_logique->id)
            ->with('success', 'Produit supprimé avec succès.');
    }

    private function verifier(CadreLogique $noeud, ProduitLivrable $element): void
    {
        $this->autoriserNoeud($noeud);
        abort_unless((int) $element->cadre_logique_id === (int) $noeud->id, 404);
    }

    private function listes(): array
    {
        return [
            'statutProduits' => StatutProduit::orderBy('id')->get(),
            'typeProduits' => TypeProduit::orderBy('intitule')->get(),
            'zones' => Zone::orderBy('intitule')->get(),
        ];
    }
}
