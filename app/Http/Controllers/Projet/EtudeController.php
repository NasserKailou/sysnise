<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Http\Requests\EtudeEnvisageeRequest;
use App\Models\Etude;
use App\Models\EtudeDisponible;
use App\Models\EtudeEnvisagee;
use App\Models\Projet;
use App\Models\SourceFinancement;
use App\Support\Regle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EtudeController extends Controller
{
    public function disponibles(Projet $projet)
    {
        return view('projet.etudeDisponibles', [
            'projet' => $projet,
            'etudes' => Etude::orderBy('intitule')->get(),
            'breadcrumb' => 'Projet > Études disponibles',
        ]);
    }

    public function storeDisponible(Request $request, Projet $projet): RedirectResponse
    {
        $donnees = $request->validate([
            'etude_id' => ['required', 'integer', Regle::existe('etudes')],
            'fichier' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt', 'max:20480'],
        ]);
        $donnees['fichier'] = $request->file('fichier')->store('pieces', 'public');
        EtudeDisponible::create($donnees + ['projet_id' => $projet->id]);

        return back()->with('success', 'Étude ajoutée.');
    }

    public function destroyDisponible(Projet $projet, string $etude): RedirectResponse
    {
        $projet->etudeDisponibles()->detach($etude);

        return back()->with('success', 'Étude supprimée.');
    }

    public function envisagees(Projet $projet)
    {
        return view('projet.etudeEnvisagees', [
            'projet' => $projet,
            'etudes' => Etude::orderBy('intitule')->get(),
            'sourceFinancements' => SourceFinancement::orderBy('intitule')->get(),
            'breadcrumb' => 'Projet > Études envisagées',
        ]);
    }

    public function storeEnvisagee(EtudeEnvisageeRequest $request, Projet $projet): RedirectResponse
    {
        $donnees = $request->validated();
        if (EtudeEnvisagee::where('projet_id', $projet->id)->where('etude_id', $donnees['etude_id'])->exists()) {
            return back()->with('error', 'Cette étude est déjà envisagée pour ce projet.');
        }
        $projet->etudeEnvisagees()->attach($donnees['etude_id'], ['source_financement_id' => $donnees['source_financement_id']]);

        return back()->with('success', 'Étude ajoutée.');
    }

    public function editEnvisagee(Projet $projet, Etude $etude, SourceFinancement $sourceFinancement)
    {
        return view('projet.editEtudeEnvisagees', [
            'projet' => $projet,
            'etudeId' => $etude->id,
            'sourceFinancementId' => $sourceFinancement->id,
            'etudes' => Etude::orderBy('intitule')->get(),
            'sourceFinancements' => SourceFinancement::orderBy('intitule')->get(),
            'breadcrumb' => 'Projet > Mise à jour étude envisagée',
        ]);
    }

    public function updateEnvisagee(EtudeEnvisageeRequest $request, Projet $projet, Etude $etude, SourceFinancement $sourceFinancement): RedirectResponse
    {
        $ligne = EtudeEnvisagee::where('projet_id', $projet->id)
            ->where('etude_id', $etude->id)
            ->where('source_financement_id', $sourceFinancement->id)
            ->firstOrFail();

        EtudeEnvisagee::where('id', $ligne->id)->update($request->validated() + ['updated_at' => now()]);

        return redirect()->route('projets.etudeEnvisagees', $projet)->with('success', 'Étude envisagée mise à jour.');
    }

    public function destroyEnvisagee(Projet $projet, string $etude): RedirectResponse
    {
        $projet->etudeEnvisagees()->detach($etude);

        return back()->with('success', 'Étude supprimée.');
    }
}
