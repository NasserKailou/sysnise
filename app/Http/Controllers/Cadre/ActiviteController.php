<?php

namespace App\Http\Controllers\Cadre;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Http\Requests\ActiviteRequest;
use App\Models\Activite;
use App\Models\CadreLogique;
use App\Models\StatutActivite;
use App\Models\TypeActivite;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ActiviteController extends Controller
{
    use ControlePerimetre;

    public function index(CadreLogique $cadre_logique)
    {
        $this->autoriserNoeud($cadre_logique);

        return view('activite.index', $this->listes() + [
            'breadcrumb' => 'Projet > Activités',
            'cadre_logique' => $cadre_logique,
            'activites' => Activite::where('cadre_logique_id', $cadre_logique->id)->orderBy('id')->get(),
        ]);
    }

    public function store(ActiviteRequest $request, CadreLogique $cadre_logique): RedirectResponse
    {
        $this->autoriserNoeud($cadre_logique);

        DB::transaction(function () use ($request, $cadre_logique) {
            $element = Activite::create($request->safe()->except('zone_ids') + ['cadre_logique_id' => $cadre_logique->id]);
            $element->zones()->sync($this->identifiants($request->input('zone_ids')));
        });

        return redirect()->route('cadre_logiques.activites.index', $cadre_logique->id)
            ->with('success', 'Activité enregistrée avec succès.');
    }

    public function show(CadreLogique $cadre_logique, Activite $activite)
    {
        $this->verifier($cadre_logique, $activite);

        return view('activite.show', [
            'breadcrumb' => 'Projet > Activités',
            'cadre_logique' => $cadre_logique,
            'activite' => $activite,
            'zonesActivite' => $activite->zones->pluck('intitule')->implode(', '),
        ]);
    }

    public function edit(CadreLogique $cadre_logique, Activite $activite)
    {
        $this->verifier($cadre_logique, $activite);

        return view('activite.edit', $this->listes() + [
            'breadcrumb' => 'Projet > Mise à jour activité',
            'cadre_logique' => $cadre_logique,
            'activite' => $activite,
            'activites' => Activite::where('cadre_logique_id', $cadre_logique->id)->get(),
            'zoneNames' => $activite->zones->pluck('intitule')->implode(', '),
            'zoneIds' => $activite->zones->pluck('id')->implode(','),
        ]);
    }

    public function update(ActiviteRequest $request, CadreLogique $cadre_logique, Activite $activite): RedirectResponse
    {
        $this->verifier($cadre_logique, $activite);

        DB::transaction(function () use ($request, $activite) {
            $activite->update($request->safe()->except('zone_ids'));
            if ($request->has('zone_ids')) {
                $activite->zones()->sync($this->identifiants($request->input('zone_ids')));
            }
        });

        return redirect()->route('cadre_logiques.activites.index', $cadre_logique->id)
            ->with('success', 'Activité mise à jour avec succès.');
    }

    public function destroy(CadreLogique $cadre_logique, Activite $activite): RedirectResponse
    {
        $this->verifier($cadre_logique, $activite);
        $activite->delete();

        return redirect()->route('cadre_logiques.activites.index', $cadre_logique->id)
            ->with('success', 'Activité supprimée avec succès.');
    }

    private function verifier(CadreLogique $noeud, Activite $element): void
    {
        $this->autoriserNoeud($noeud);
        abort_unless((int) $element->cadre_logique_id === (int) $noeud->id, 404);
    }

    private function listes(): array
    {
        return [
            'statutActivites' => StatutActivite::orderBy('id')->get(),
            'typeActivites' => TypeActivite::orderBy('intitule')->get(),
            'zones' => Zone::orderBy('intitule')->get(),
        ];
    }
}
