<?php

namespace App\Http\Controllers\Cadre;

use App\Http\Controllers\Concerns\ControlePerimetre;
use App\Http\Controllers\Controller;
use App\Http\Requests\HypotheseRisqueRequest;
use App\Models\CadreLogique;
use App\Models\HypotheseRisque;
use Illuminate\Http\RedirectResponse;

class HypotheseRisqueController extends Controller
{
    use ControlePerimetre;

    public function index(CadreLogique $cadre_logique)
    {
        $this->autoriserNoeud($cadre_logique);

        return view('hypothese_risque.index', [
            'breadcrumb' => 'Cadres stratégiques > Hypothèses et risques',
            'cadre_logique' => $cadre_logique,
            'hypotheses_risques' => HypotheseRisque::where('cadre_logique_id', $cadre_logique->id)->orderBy('id')->get(),
        ]);
    }

    public function store(HypotheseRisqueRequest $request, CadreLogique $cadre_logique): RedirectResponse
    {
        $this->autoriserNoeud($cadre_logique);
        HypotheseRisque::create($request->validated() + ['cadre_logique_id' => $cadre_logique->id]);

        return $this->retour($cadre_logique, 'Hypothèse et risque enregistrés avec succès.');
    }

    public function edit(CadreLogique $cadre_logique, HypotheseRisque $hypothese_risque)
    {
        $this->verifier($cadre_logique, $hypothese_risque);

        return view('hypothese_risque.edit', [
            'breadcrumb' => 'Cadres stratégiques > Mise à jour hypothèse et risque',
            'cadre_logique' => $cadre_logique,
            'hypothese_risque' => $hypothese_risque,
        ]);
    }

    public function update(HypotheseRisqueRequest $request, CadreLogique $cadre_logique, HypotheseRisque $hypothese_risque): RedirectResponse
    {
        $this->verifier($cadre_logique, $hypothese_risque);
        $hypothese_risque->update($request->validated());

        return $this->retour($cadre_logique, 'Hypothèse et risque mis à jour avec succès.');
    }

    public function destroy(CadreLogique $cadre_logique, HypotheseRisque $hypothese_risque): RedirectResponse
    {
        $this->verifier($cadre_logique, $hypothese_risque);
        $hypothese_risque->delete();

        return $this->retour($cadre_logique, 'Hypothèse et risque supprimés avec succès.');
    }

    private function retour(CadreLogique $noeud, string $message): RedirectResponse
    {
        return redirect()->route('cadre_logiques.hypothese_risques.index', $noeud->id)->with('success', $message);
    }

    private function verifier(CadreLogique $noeud, HypotheseRisque $element): void
    {
        $this->autoriserNoeud($noeud);
        abort_unless((int) $element->cadre_logique_id === (int) $noeud->id, 404);
    }
}
