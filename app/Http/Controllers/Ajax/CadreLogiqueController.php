<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Models\CadreDeveloppement;
use App\Models\CadreLogique;
use App\Models\OrientationCadreDeveloppement;
use App\Support\Perimetre;
use App\Support\Regle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class CadreLogiqueController extends Controller
{
    use ControlePerimetre;

    public function index()
    {
        return response()->json(CadreLogique::all());
    }

    public function show(CadreLogique $cadre_logique)
    {
        $this->autoriserNoeud($cadre_logique);

        return response()->json($cadre_logique);
    }

    public function store(Request $request)
    {
        $racine = (int) $request->input('cadre_logique_id') <= 0;
        $donnees = $request->validate([
            'intitule' => ['required', 'string', 'max:255'],
            'niveau' => ['nullable', 'integer', 'min:0'],
            'cadre_logique_id' => $racine ? ['nullable'] : ['integer', Regle::existe('cadre_logiques')],
            'cadre_developpement_id' => $racine ? ['required', 'integer', Regle::existe('cadre_developpements')] : ['nullable'],
        ]);

        if ($racine) {
            $cadre = CadreDeveloppement::findOrFail($donnees['cadre_developpement_id']);
            abort_unless(Perimetre::pour($request->user())->accedeAuCadre($cadre), 403);
        } else {
            $this->autoriserNoeud(CadreLogique::findOrFail($donnees['cadre_logique_id']));
        }

        return DB::transaction(function () use ($donnees, $racine) {
            $noeud = CadreLogique::create([
                'intitule' => $donnees['intitule'],
                'niveau' => $donnees['niveau'] ?? null,
                'cadre_logique_id' => $racine ? null : $donnees['cadre_logique_id'],
            ]);
            if ($racine) {
                OrientationCadreDeveloppement::create([
                    'cadre_developpement_id' => $donnees['cadre_developpement_id'],
                    'cadre_logique_id' => $noeud->id,
                    'intitule' => $noeud->intitule,
                ]);
            }

            return $noeud->id;
        });
    }

    public function update(Request $request, CadreLogique $cadre_logique)
    {
        $this->autoriserNoeud($cadre_logique);
        $donnees = $request->validate(['intitule' => ['required', 'string', 'max:255']]);
        $cadre_logique->update($donnees);
        OrientationCadreDeveloppement::where('cadre_logique_id', $cadre_logique->id)->get()
            ->each->update($donnees);

        return $cadre_logique->id;
    }

    public function destroy(CadreLogique $cadre_logique)
    {
        $this->autoriserNoeud($cadre_logique);
        $cadre_logique->delete();

        return response()->noContent();
    }

    /** Glisser-déposer : change le parent d'un nœud. */
    public function updateParent(Request $request, string $id)
    {
        $noeud = CadreLogique::findOrFail($id);
        $this->autoriserNoeud($noeud);

        $donnees = $request->validate([
            'parent_id' => ['nullable', 'integer', Regle::existe('cadre_logiques')],
            'cadre_developpement_id' => ['required', 'integer', Regle::existe('cadre_developpements')],
        ]);
        $parent = $donnees['parent_id'] ?? null;

        if ($parent !== null) {
            if ($noeud->contient((int) $parent)) {
                return response()->json(['error' => 'Un élément ne peut pas être placé sous lui-même.'], 422);
            }
            $this->autoriserNoeud(CadreLogique::findOrFail($parent));
        }
        $cadre = CadreDeveloppement::findOrFail($donnees['cadre_developpement_id']);
        abort_unless(Perimetre::pour($request->user())->accedeAuCadre($cadre), 403);

        $ancien = $noeud->cadre_logique_id;

        $action = DB::transaction(function () use ($noeud, $parent, $ancien, $cadre) {
            $noeud->update(['cadre_logique_id' => $parent]);
            $lien = ['cadre_logique_id' => $noeud->id, 'cadre_developpement_id' => $cadre->id];

            if ($ancien === null && $parent !== null) {
                OrientationCadreDeveloppement::where($lien)->get()->each->delete();

                return 'removed_from_orientation';
            }
            if ($ancien !== null && $parent === null) {
                OrientationCadreDeveloppement::firstOrCreate($lien, ['intitule' => $noeud->intitule]);

                return 'added_to_orientation';
            }

            return 'no_orientation_change';
        });

        return response()->json([
            'success' => true,
            'message' => 'Parent mis à jour avec succès',
            'data' => [
                'id' => $noeud->id, 'cadre_logique_id' => $parent, 'old_parent_id' => $ancien,
                'new_parent_id' => $parent, 'orientation_action' => $action,
            ],
        ]);
    }
}
