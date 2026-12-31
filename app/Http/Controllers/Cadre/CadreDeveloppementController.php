<?php

namespace App\Http\Controllers\Cadre;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssociationRequest;
use App\Http\Requests\CadreDeveloppementRequest;
use App\Models\CadreDeveloppement;
use App\Models\CadreDeveloppementUser;
use App\Models\User;
use App\Support\Perimetre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class CadreDeveloppementController extends Controller
{
    public function index()
    {
        $utilisateur = auth()->user();

        $cadres = CadreDeveloppement::where('type_cadre_developpement_id', 1)
            ->where(fn ($q) => $q
                ->where('institution_tutelle_id', $utilisateur->institution_tutelle_id)
                ->orWhereHas('cadreDeveloppementUsers', fn ($u) => $u->where('userr', $utilisateur->id)))
            ->with('cadreDeveloppementUsers.userr')
            ->orderByDesc('annee_debut')
            ->get();

        return view('cadreDeveloppement.index', [
            'breadcrumb' => 'Cadres stratégiques > Liste des cadres',
            'cadreDeveloppements' => $cadres,
            'users' => $this->autresUtilisateurs(),
        ]);
    }

    public function create()
    {
        return view('cadreDeveloppement.create', [
            'breadcrumb' => 'Cadres stratégiques > Nouveau',
            'chaineLogiques' => DB::table('view_cadre_logique')->get(),
        ]);
    }

    public function store(CadreDeveloppementRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $cadre = CadreDeveloppement::create($request->safe()->except('chaine_logique_ids') + [
                'type_cadre_developpement_id' => 1,
                'user_id' => auth()->id(),
                'institution_tutelle_id' => auth()->user()->institution_tutelle_id,
            ]);
            $cadre->alignementStrategiques()->sync($this->alignements($request));
        });

        return redirect()->route('cadre_developpements.index')->with('success', 'Cadre de développement créé avec succès.');
    }

    public function show(CadreDeveloppement $cadreDeveloppement)
    {
        return view('cadreDeveloppement.show', [
            'cadreDeveloppement' => $cadreDeveloppement,
            'breadcrumb' => 'Cadres stratégiques > Pièces jointes',
        ]);
    }

    public function edit(CadreDeveloppement $cadreDeveloppement)
    {
        return view('cadreDeveloppement.edit', [
            'breadcrumb' => 'Cadres stratégiques > Mise à jour',
            'cadreDeveloppement' => $cadreDeveloppement,
            'chaineLogiques' => DB::table('view_cadre_logique')->get(),
            'chaineLogiqueNames' => $cadreDeveloppement->alignementStrategiques->pluck('intitule')->implode(', '),
            'chaineLogiqueIds' => $cadreDeveloppement->alignementStrategiques->pluck('id')->implode(','),
        ]);
    }

    public function update(CadreDeveloppementRequest $request, CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        DB::transaction(function () use ($request, $cadreDeveloppement) {
            $cadreDeveloppement->update($request->safe()->except('chaine_logique_ids'));
            if ($request->has('chaine_logique_ids')) {
                $cadreDeveloppement->alignementStrategiques()->sync($this->alignements($request));
            }
        });

        return redirect()->route('cadre_developpements.index')->with('success', 'Cadre de développement modifié avec succès.');
    }

    public function destroy(CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        $cadreDeveloppement->delete();

        return redirect()->route('cadre_developpements.index')->with('success', 'Cadre de développement supprimé avec succès.');
    }

    public function viewAssociations(CadreDeveloppement $cadre)
    {
        return view('cadreDeveloppement.viewAssociations', ['cadre' => $cadre]);
    }

    public function association(CadreDeveloppement $cadre)
    {
        return view('cadreDeveloppement.association', ['cadre' => $cadre, 'users' => $this->autresUtilisateurs()]);
    }

    public function associer(AssociationRequest $request): RedirectResponse
    {
        $donnees = $request->validated();
        $cadre = CadreDeveloppement::findOrFail($donnees['cadre_developpement_id']);
        abort_unless(Perimetre::pour(auth()->user())->accedeAuCadre($cadre), 403);

        $cle = ['cadre_developpement' => $cadre->id, 'userr' => $donnees['user_id']];
        if (CadreDeveloppementUser::where($cle)->exists()) {
            return redirect()->route('cadre_developpements.index')->with('warning', 'Cette association existe déjà.');
        }
        CadreDeveloppementUser::create($cle + ['user_id' => auth()->id()]);

        return redirect()->route('cadre_developpements.index')->with('success', 'Cadre de développement associé avec succès.');
    }

    public function dissocier(string $association): RedirectResponse
    {
        $association = CadreDeveloppementUser::findOrFail($association);

        if ((int) $association->user_id !== auth()->id() && ! auth()->user()->isSuperAdmin()) {
            return redirect()->route('cadre_developpements.index')->with('error', 'Vous n’êtes pas autorisé à supprimer cette association.');
        }
        $association->delete();

        return redirect()->route('cadre_developpements.index')->with('success', 'Association supprimée avec succès.');
    }

    private function autresUtilisateurs()
    {
        return User::where('institution_tutelle_id', '!=', auth()->user()->institution_tutelle_id)->orderBy('name')->get();
    }

    private function alignements(CadreDeveloppementRequest $request): array
    {
        return array_filter(explode(',', (string) $request->input('chaine_logique_ids')));
    }
}
