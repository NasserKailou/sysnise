<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Models\Composante;
use App\Models\Projet;
use App\Support\Regle;
use Illuminate\Http\Request;

/** Appels AJAX des écrans à arborescence (session + jeton CSRF). */
class ComposanteController extends Controller
{
    use ControlePerimetre;

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'intitule' => ['required', 'string', 'max:255'],
            'projet_id' => ['required', 'integer', Regle::existe('projets')],
            'composante_id' => ['nullable', 'integer', 'min:0'],
        ]);
        $this->autoriserProjet(Projet::findOrFail($donnees['projet_id']));

        $parent = (int) ($donnees['composante_id'] ?? 0);
        if ($parent > 0) {
            Composante::where('projet_id', $donnees['projet_id'])->findOrFail($parent);
        }

        return Composante::create([
            'intitule' => $donnees['intitule'],
            'projet_id' => $donnees['projet_id'],
            'composante_id' => $parent ?: null,
        ])->id;
    }

    public function show(Composante $composante)
    {
        $this->controler($composante);

        return response()->json($composante);
    }

    public function update(Request $request, Composante $composante)
    {
        $this->controler($composante);
        $composante->update($request->validate(['intitule' => ['required', 'string', 'max:255']]));

        return $composante->id;
    }

    public function destroy(Composante $composante)
    {
        $this->controler($composante);
        $composante->delete();

        return response()->noContent();
    }

    private function controler(Composante $composante): void
    {
        $projet = Projet::find($composante->projet_id);
        if ($projet !== null) {
            $this->autoriserProjet($projet);
        }
    }
}
