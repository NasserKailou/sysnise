<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Models\CadreLogique;
use App\Models\CadreMesureResultat;
use App\Models\Indicateur;
use App\Support\Regle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class MesureController extends Controller
{
    use ControlePerimetre;

    public function store(Request $request)
    {
        $this->associer($request->validate($this->regles()));

        return response()->noContent();
    }

    public function destroy(CadreLogique $cadre_logique, string $indicateur)
    {
        $this->autoriserNoeud($cadre_logique);
        CadreMesureResultat::where('cadre_logique_id', $cadre_logique->id)->where('indicateur_id', $indicateur)
            ->get()->each->delete();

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
                $this->autoriserNoeud(CadreLogique::findOrFail($association['cadre_logique_id']));
                $lignes = CadreMesureResultat::where($association)->get();
                $lignes->each->delete();
                $nombre += $lignes->count();
            }

            return $nombre;
        });

        return response()->json(['message' => "$nombre association(s) supprimée(s) avec succès"]);
    }

    public function indicateurs(CadreLogique $cadre_logique)
    {
        $this->autoriserNoeud($cadre_logique);

        return response()->json([
            'selected' => $this->associes($cadre_logique),
            'notSelected' => Indicateur::whereDoesntHave('cadreMesureResultats', fn ($q) => $q->where('cadre_logique_id', $cadre_logique->id))
                ->select('id', 'intitule')->orderBy('intitule')->get(),
        ]);
    }

    public function indicateursAssocies(CadreLogique $cadre_logique)
    {
        return response()->json($this->associes($cadre_logique));
    }

    private function associes(CadreLogique $noeud)
    {
        return CadreMesureResultat::where('cadre_logique_id', $noeud->id)->with('indicateur:id,intitule')
            ->get()->pluck('indicateur')->filter()->values();
    }

    private function regles(string $prefixe = ''): array
    {
        return [
            $prefixe.'cadre_logique_id' => ['required', 'integer', Regle::existe('cadre_logiques')],
            $prefixe.'indicateur_id' => ['required', 'integer', Regle::existe('indicateurs')],
        ];
    }

    private function lot(Request $request): array
    {
        return $request->validate(['associations' => ['required', 'array', 'max:500']] + $this->regles('associations.*.'))['associations'];
    }

    private function associer(array $association): void
    {
        $this->autoriserNoeud(CadreLogique::findOrFail($association['cadre_logique_id']));
        CadreMesureResultat::firstOrCreate([
            'cadre_logique_id' => $association['cadre_logique_id'],
            'indicateur_id' => $association['indicateur_id'],
        ]);
    }
}
