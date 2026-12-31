<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Indicateur;
use Illuminate\Http\Request;

class IndicateurController extends Controller
{
    public function index(Request $request)
    {
        $filtres = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'par_page' => ['nullable', 'integer', 'between:1,200']]);

        return response()->json(Indicateur::query()
            ->when($filtres['q'] ?? null, fn ($r, $q) => $r->where('intitule', 'ilike', '%'.addcslashes($q, '%_\\').'%'))
            ->orderBy('intitule')->paginate($filtres['par_page'] ?? 50));
    }

    public function show(Indicateur $indicateur)
    {
        return response()->json($indicateur->load('desagregations:id,intitule,type_desagregation_id'));
    }
}
