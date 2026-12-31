<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Desagregation;
use App\Support\Regle;
use Illuminate\Http\Request;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class DesagregationController extends Controller
{
    public function index()
    {
        return response()->json(Desagregation::orderBy('intitule')->get());
    }

    public function show(Desagregation $desagregation)
    {
        return response()->json($desagregation);
    }

    public function store(Request $request)
    {
        return Desagregation::create($request->validate([
            'intitule' => ['required', 'string', 'max:255'],
            'type_desagregation_id' => ['required', 'integer', Regle::existe('type_desagregations')],
        ]))->id;
    }

    public function update(Request $request, Desagregation $desagregation)
    {
        $desagregation->update($request->validate(['intitule' => ['required', 'string', 'max:255']]));

        return $desagregation->id;
    }

    public function destroy(Desagregation $desagregation)
    {
        $desagregation->delete();

        return response()->noContent();
    }
}
