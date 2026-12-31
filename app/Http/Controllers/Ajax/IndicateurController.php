<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Desagregation;
use App\Models\Indicateur;
use App\Support\Regle;
use Illuminate\Http\Request;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class IndicateurController extends Controller
{
    public function index()
    {
        return response()->json(Indicateur::orderBy('intitule')->get());
    }

    public function show(Indicateur $indicateur)
    {
        return response()->json($indicateur);
    }

    public function store(Request $request)
    {
        return Indicateur::create($this->saisie($request))->id;
    }

    public function update(Request $request, Indicateur $indicateur)
    {
        $indicateur->update($this->saisie($request));

        return $indicateur->id;
    }

    public function destroy(Indicateur $indicateur)
    {
        $indicateur->delete();

        return response()->noContent();
    }

    public function desagregations(Indicateur $indicateur, string $type)
    {
        return response()->json([
            'selected' => $indicateur->desagregations()->where('desagregations.type_desagregation_id', $type)
                ->select('desagregations.id', 'desagregations.intitule')->get(),
            'notSelected' => Desagregation::where('type_desagregation_id', $type)
                ->whereDoesntHave('indicateurs', fn ($q) => $q->where('indicateur_id', $indicateur->id))
                ->select('id', 'intitule')->get(),
        ]);
    }

    private function saisie(Request $request): array
    {
        return array_filter($request->validate([
            'intitule' => ['required', 'string', 'max:255'],
            'type_indicateur_id' => ['nullable', 'integer'],
        ]), fn ($valeur) => $valeur !== null);
    }
}
