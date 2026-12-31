<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClotureProjetRequest;
use App\Models\ClotureProjet;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;

class ClotureController extends Controller
{
    public function index(Projet $projet)
    {
        return view('projet.clotureProjets', [
            'projet' => $projet,
            'clotureProjet' => ClotureProjet::where('projet_id', $projet->id)->get(),
            'breadcrumb' => 'Projet > Clôture du projet',
        ]);
    }

    public function store(ClotureProjetRequest $request, Projet $projet): RedirectResponse
    {
        ClotureProjet::create($this->attributs($request) + ['projet_id' => $projet->id]);

        return back()->with('success', 'Projet clôturé avec succès.');
    }

    public function edit(Projet $projet, ClotureProjet $clotureProjet)
    {
        $this->verifier($projet, $clotureProjet);

        return view('projet.editClotureProjets', [
            'projet' => $projet,
            'clotureProjet' => $clotureProjet,
            'breadcrumb' => 'Projet > Mise à jour clôture projet',
        ]);
    }

    public function update(ClotureProjetRequest $request, Projet $projet, ClotureProjet $clotureProjet): RedirectResponse
    {
        $this->verifier($projet, $clotureProjet);
        $clotureProjet->update($this->attributs($request));

        return back()->with('success', 'Clôture de projet modifiée.');
    }

    public function destroy(Projet $projet, ClotureProjet $clotureProjet): RedirectResponse
    {
        $this->verifier($projet, $clotureProjet);
        $clotureProjet->delete();

        return back()->with('success', 'Clôture de projet supprimée.');
    }

    private function attributs(ClotureProjetRequest $request): array
    {
        $donnees = $request->validated();
        foreach (['rapport_achevement', 'rapport_cloture'] as $champ) {
            unset($donnees[$champ]);
            if ($request->hasFile($champ)) {
                $donnees[$champ] = $request->file($champ)->store('pieces', 'public');
            }
        }

        return $donnees;
    }

    private function verifier(Projet $projet, ClotureProjet $cloture): void
    {
        abort_unless((int) $cloture->projet_id === (int) $projet->id, 404);
    }
}
