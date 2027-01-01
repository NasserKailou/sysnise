<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CadreDeveloppement;
use App\Models\CadreLogique;
use App\Models\CadreMesureResultat;
use App\Support\Perimetre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CadreController extends Controller
{
    public function index(Request $request)
    {
        $perimetre = Perimetre::pour($request->user());

        return response()->json(CadreDeveloppement::where('type_cadre_developpement_id', 1)->orderByDesc('annee_debut')->get()
            ->filter(fn ($c) => $perimetre->accedeAuCadre($c))->values());
    }

    public function show(CadreDeveloppement $cadre_developpement)
    {
        if (request()->user() instanceof \App\Support\VisiteurPublic) {
            $cadre_developpement->makeHidden('user_id');
        }

        return response()->json($cadre_developpement);
    }

    /** Arbre du cadre de résultats, avec les indicateurs de chaque nœud. */
    public function arbre(CadreDeveloppement $cadre_developpement)
    {
        $noeuds = collect(CadreLogique::getHierarchyByCadreDeveloppement($cadre_developpement->id))->unique('id');
        $indicateurs = CadreMesureResultat::whereIn('cadre_logique_id', $noeuds->pluck('id'))
            ->with('indicateur:id,intitule')->get()->groupBy('cadre_logique_id');
        $enfants = $noeuds->groupBy(fn ($n) => $n->cadre_logique_id ?? 0);

        $construire = function ($noeud) use (&$construire, $enfants, $indicateurs) {
            return [
                'id' => $noeud->id,
                'intitule' => $noeud->intitule,
                'indicateurs' => ($indicateurs[$noeud->id] ?? collect())->pluck('indicateur')->filter()->values(),
                'enfants' => ($enfants[$noeud->id] ?? collect())->map($construire)->values(),
            ];
        };

        return response()->json($noeuds->whereNull('cadre_logique_id')->map($construire)->values());
    }

    public function cmr(string $cadre_developpement)
    {
        $cadre = CadreDeveloppement::findOrFail($cadre_developpement);
        abort_unless(Perimetre::pour(auth()->user())->accedeAuCadre($cadre), 403);

        return response()->json(DB::table('view_cmr')->where('cadre_developpement_id', $cadre->id)
            ->orderBy('parent_id')->orderBy('cadre_id')->get());
    }
}
