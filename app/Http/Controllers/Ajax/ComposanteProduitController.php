<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Models\CadreLogique;
use App\Models\Composante;
use App\Models\ComposanteProduit;
use App\Models\Projet;
use App\Support\Regle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class ComposanteProduitController extends Controller
{
    use ControlePerimetre;

    public function store(Request $request)
    {
        $this->associer($request->validate($this->regles()));

        return response()->noContent();
    }

    public function destroy(Composante $composante, string $produit)
    {
        $this->controler($composante->id);
        ComposanteProduit::where('composante_id', $composante->id)->where('produit_id', $produit)->get()->each->delete();

        return response()->noContent();
    }

    public function storeBatch(Request $request)
    {
        $associations = $this->lot($request);
        DB::transaction(fn () => array_map($this->associer(...), $associations));

        return response()->json(['message' => 'Associations enregistrées avec succès']);
    }

    public function deleteBatch(Request $request)
    {
        $nombre = DB::transaction(function () use ($request) {
            $nombre = 0;
            foreach ($this->lot($request) as $association) {
                $this->controler($association['composante_id']);
                $lignes = ComposanteProduit::where($association)->get();
                $lignes->each->delete();
                $nombre += $lignes->count();
            }

            return $nombre;
        });

        return response()->json(['message' => "$nombre association(s) supprimée(s) avec succès"]);
    }

    public function associes(Composante $composante)
    {
        $this->controler($composante->id);

        return response()->json($this->produits($composante->id));
    }

    public function disponibles(Projet $projet, Composante $composante)
    {
        $this->autoriserProjet($projet);
        abort_unless((int) $composante->projet_id === (int) $projet->id, 404);

        return response()->json([
            'selected' => $this->produits($composante->id),
            'notSelected' => $projet->cadreDeveloppement
                ? CadreLogique::getProduitsNonAssocieByCadreDeveloppement($projet->cadreDeveloppement->id, $composante->id)
                : [],
        ]);
    }

    private function produits(int $composante)
    {
        return ComposanteProduit::where('composante_id', $composante)->with('produit:id,intitule')
            ->get()->pluck('produit')->filter()->values();
    }

    private function regles(string $prefixe = ''): array
    {
        return [
            $prefixe.'composante_id' => ['required', 'integer', Regle::existe('composantes')],
            $prefixe.'produit_id' => ['required', 'integer', Regle::existe('cadre_logiques')],
        ];
    }

    private function lot(Request $request): array
    {
        return $request->validate(['associations' => ['required', 'array', 'max:500']] + $this->regles('associations.*.'))['associations'];
    }

    private function associer(array $association): void
    {
        $this->controler($association['composante_id']);
        ComposanteProduit::firstOrCreate([
            'composante_id' => $association['composante_id'],
            'produit_id' => $association['produit_id'],
        ]);
    }

    private function controler(int|string $composante): void
    {
        $projet = Projet::find(Composante::findOrFail($composante)->projet_id);
        if ($projet !== null) {
            $this->autoriserProjet($projet);
        }
    }
}
