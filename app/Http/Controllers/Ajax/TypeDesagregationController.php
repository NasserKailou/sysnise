<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\TypeDesagregation;
use App\Support\Regle;
use Illuminate\Http\Request;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class TypeDesagregationController extends Controller
{
    public function index()
    {
        return response()->json(TypeDesagregation::orderBy('intitule')->get());
    }

    public function show(TypeDesagregation $type_desagregation)
    {
        return response()->json($type_desagregation);
    }

    public function store(Request $request)
    {
        return TypeDesagregation::create($request->validate([
            'intitule' => ['required', 'string', 'max:255', Regle::unique('type_desagregations')],
        ]))->id;
    }

    public function update(Request $request, TypeDesagregation $type_desagregation)
    {
        $type_desagregation->update($request->validate([
            'intitule' => ['required', 'string', 'max:255', Regle::unique('type_desagregations', 'intitule', $type_desagregation->id)],
        ]));

        return $type_desagregation->id;
    }

    public function destroy(TypeDesagregation $type_desagregation)
    {
        $type_desagregation->delete();

        return response()->noContent();
    }
}
