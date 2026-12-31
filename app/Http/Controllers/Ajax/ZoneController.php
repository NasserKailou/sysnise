<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use App\Support\Regle;
use Illuminate\Http\Request;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class ZoneController extends Controller
{
    public function index()
    {
        return response()->json(Zone::all());
    }

    public function show(Zone $zone)
    {
        return response()->json($zone);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'intitule' => ['required', 'string', 'max:255'],
            'niveau' => ['required', 'integer', 'min:0'],
            'zone_id' => ['nullable', 'integer', 'min:0'],
        ]);
        $parent = (int) ($donnees['zone_id'] ?? 0);
        if ($parent > 0) {
            Zone::findOrFail($parent);
        }

        return Zone::create(['zone_id' => $parent ?: null] + $donnees)->id;
    }

    public function update(Request $request, Zone $zone)
    {
        $zone->update($request->validate(['intitule' => ['required', 'string', 'max:255']]));

        return $zone->id;
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();

        return response()->noContent();
    }
}
