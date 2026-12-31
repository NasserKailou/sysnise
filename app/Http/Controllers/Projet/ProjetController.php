<?php

namespace App\Http\Controllers\Projet;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssociationRequest;
use App\Http\Requests\CadreDeveloppementRequest;
use App\Http\Requests\ProjetRequest;
use App\Models\Bailleur;
use App\Models\CadreDeveloppement;
use App\Models\Devise;
use App\Models\InstitutionTutelle;
use App\Models\NatureFinancement;
use App\Models\PopulationCible;
use App\Models\Priorite;
use App\Models\Projet;
use App\Models\ProjetUser;
use App\Models\Secteur;
use App\Models\SourceFinancement;
use App\Models\StatutFinancement;
use App\Models\StatutProjet;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProjetController extends Controller
{
    public function index()
    {
        $utilisateur = auth()->user();

        // Projets de ma tutelle, ou auxquels j'ai été associé
        $projets = Projet::query()
            ->where(fn ($q) => $q
                ->where('institution_tutelle_id', $utilisateur->institution_tutelle_id)
                ->orWhereHas('projetUsers', fn ($u) => $u->where('userr', $utilisateur->id)))
            ->with(['projetUsers.userr', 'statutProjet'])
            ->orderBy('sigle')
            ->get();

        return view('projet.index', [
            'projets' => $projets,
            'users' => User::where('institution_tutelle_id', '!=', $utilisateur->institution_tutelle_id)->orderBy('name')->get(),
            'breadcrumb' => 'Projets > Liste projets',
        ]);
    }

    public function create()
    {
        return view('projet.create', $this->listes() + [
            'projets' => Projet::where('institution_tutelle_id', auth()->user()->institution_tutelle_id)->orderBy('sigle')->get(),
            'breadcrumb' => 'Projet > Nouveau Projet',
        ]);
    }

    public function store(ProjetRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $projet = Projet::create($request->safe()->except($this->champsMultiples()) + ['user_id' => auth()->id()]);
            $this->synchroniserListes($projet, $request);
        });

        return redirect()->route('projets.index')->with('success', 'Projet enregistré avec succès.');
    }

    public function show(Projet $projet)
    {
        return view('projet.show', [
            'projet' => $projet,
            'zoneInterventions' => $projet->zoneInterventions->pluck('intitule')->implode(', '),
            'positionnementStrategiques' => $projet->positionnementStrategiques->pluck('intitule')->implode(', '),
            'breadcrumb' => 'Projet > Détail Projet',
        ]);
    }

    public function edit(Projet $projet)
    {
        $selection = [];
        foreach ([
            'zone' => $projet->zoneInterventions,
            'secteur' => $projet->secteurs,
            'bailleur' => $projet->bailleurs,
            'chaineLogique' => $projet->positionnementStrategiques,
        ] as $nom => $elements) {
            $selection["{$nom}Names"] = $elements->pluck('intitule')->implode(', ');
            $selection["{$nom}Ids"] = $elements->pluck('id')->implode(',');
        }

        return view('projet.edit', $this->listes() + $selection + [
            'projet' => $projet,
            'projets' => Projet::orderBy('sigle')->get(),
            'breadcrumb' => 'Projet > Mise à jour projet',
        ]);
    }

    public function update(ProjetRequest $request, Projet $projet): RedirectResponse
    {
        DB::transaction(function () use ($request, $projet) {
            $projet->update($request->safe()->except($this->champsMultiples()));
            $this->synchroniserListes($projet, $request);
        });

        return redirect()->route('projets.index')->with('success', 'Projet mis à jour avec succès.');
    }

    public function destroy(Projet $projet): RedirectResponse
    {
        $projet->delete();

        return redirect()->route('projets.index')->with('success', 'Projet supprimé.');
    }

    /* ----- Cadre de résultats du projet ----- */

    public function cadreProjet(Projet $projet)
    {
        return view('projet.cadreProjet', ['projet' => $projet, 'breadcrumb' => 'Projet > Cadre de Résultats']);
    }

    public function storeCadreProjet(CadreDeveloppementRequest $request, Projet $projet): RedirectResponse
    {
        $cadre = DB::transaction(function () use ($request, $projet) {
            $cadre = CadreDeveloppement::create($request->safe()->except('chaine_logique_ids') + [
                'type_cadre_developpement_id' => 2,
                'user_id' => auth()->id(),
                'institution_tutelle_id' => auth()->user()->institution_tutelle_id,
            ]);
            $projet->update(['cadre_developpement_id' => $cadre->id]);

            return $cadre;
        });

        return redirect()->route('cadre_developpements.cadres_logiques.index', $cadre->id)
            ->with('success', 'Cadre de projet initialisé avec succès.');
    }

    public function editCadreProjet(Projet $projet)
    {
        return view('projet.editCadreProjet', ['projet' => $projet, 'breadcrumb' => 'Projet > Cadre de Résultats']);
    }

    public function updateCadreProjet(CadreDeveloppementRequest $request, Projet $projet): RedirectResponse
    {
        abort_if($projet->cadreDeveloppement === null, 404);
        $projet->cadreDeveloppement->update($request->safe()->except('chaine_logique_ids'));

        return redirect()->route('cadre_developpements.cadres_logiques.index', $projet->cadreDeveloppement->id)
            ->with('success', 'Cadre de projet mis à jour.');
    }

    /* ----- Utilisateurs associés ----- */

    public function viewAssociations(Projet $projet)
    {
        return view('projet.viewAssociations', ['projet' => $projet]);
    }

    public function association(Projet $projet)
    {
        return view('projet.association', [
            'projet' => $projet,
            'users' => User::where('institution_tutelle_id', '!=', auth()->user()->institution_tutelle_id)->orderBy('name')->get(),
        ]);
    }

    public function associer(AssociationRequest $request): RedirectResponse
    {
        $donnees = $request->validated();
        $cle = ['projet' => $donnees['projet_id'], 'userr' => $donnees['user_id']];

        if (ProjetUser::where($cle)->exists()) {
            return redirect()->route('projets.index')->with('error', 'Cette association existe déjà.');
        }
        ProjetUser::create($cle + ['user_id' => auth()->id()]);

        return redirect()->route('projets.index')->with('success', 'Projet associé avec succès.');
    }

    public function dissocier(string $association): RedirectResponse
    {
        $association = ProjetUser::findOrFail($association);

        if ((int) $association->user_id !== auth()->id() && ! auth()->user()->isSuperAdmin()) {
            return redirect()->route('projets.index')->with('error', 'Vous n’êtes pas autorisé à supprimer cette association.');
        }
        $association->delete();

        return redirect()->route('projets.index')->with('success', 'Association supprimée.');
    }

    /* ----- Outils ----- */

    private function listes(): array
    {
        return [
            'statutProjets' => StatutProjet::orderBy('id')->get(),
            'zones' => Zone::orderBy('intitule')->get(),
            'devises' => Devise::orderBy('intitule')->get(),
            'secteurs' => Secteur::orderBy('intitule')->get(),
            'bailleurs' => Bailleur::orderBy('intitule')->get(),
            'chaineLogiques' => DB::table('view_cadre_logique_des_cadres_strategiques')->get(),
            'priorites' => Priorite::orderBy('id')->get(),
            'populationCibles' => PopulationCible::orderBy('intitule')->get(),
            'institutionTutelles' => InstitutionTutelle::orderBy('intitule')->get(),
            'statutFinancements' => StatutFinancement::orderBy('intitule')->get(),
            'natureFinancements' => NatureFinancement::orderBy('intitule')->get(),
            'sourceFinancements' => SourceFinancement::orderBy('intitule')->get(),
            'instituion_tutelle_id' => auth()->user()->institution_tutelle_id,
        ];
    }

    private function champsMultiples(): array
    {
        return ['zone_ids', 'secteur_ids', 'bailleur_ids', 'chaine_logique_ids'];
    }

    private function synchroniserListes(Projet $projet, ProjetRequest $request): void
    {
        foreach ([
            'zone_ids' => 'zoneInterventions',
            'secteur_ids' => 'secteurs',
            'bailleur_ids' => 'bailleurs',
            'chaine_logique_ids' => 'positionnementStrategiques',
        ] as $champ => $relation) {
            // Un champ absent du formulaire ne doit pas vider la liste
            if ($request->has($champ)) {
                $projet->{$relation}()->sync(array_filter(explode(',', (string) $request->input($champ))));
            }
        }
    }
}
