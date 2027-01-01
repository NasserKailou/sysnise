<?php

namespace App\Http\Controllers\Api\V1;

use App\Support\VisiteurPublic;
use App\Http\Controllers\Controller;
use App\Models\Projet;
use App\Services\TableauBordService;
use App\Support\Perimetre;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    /** Projets du périmètre du compte, avec montants et mesures de temps. */
    public function index(Request $request)
    {
        return response()->json((new TableauBordService(Perimetre::pour($request->user())))->projets()->values());
    }

    public function show(Projet $projet)
    {
        $projet->load([
            'statutProjet', 'secteurs:id,intitule', 'bailleurs:id,intitule', 'zoneInterventions:id,intitule',
        ]);
        if (request()->user() instanceof VisiteurPublic) {
            $projet->makeHidden(['contact', 'user_id', 'rapport_rempli_par']);
        }

        return response()->json($projet);
    }

    public function tableauDeBord(Request $request)
    {
        $service = new TableauBordService(Perimetre::pour($request->user()));
        $synthese = $service->synthese($service->projets());

        // Les tâches à traiter sont internes : jamais sans compte.
        $aTraiter = $request->user() instanceof VisiteurPublic ? [] : $service->aTraiter($synthese);

        return response()->json(['synthese' => $synthese, 'a_traiter' => $aTraiter]);
    }

    public function tableauDeBordProjet(Request $request, int $projet)
    {
        $donnees = (new TableauBordService(Perimetre::pour($request->user())))->projet($projet);
        abort_if($donnees === null, 404, 'Projet introuvable ou hors de votre périmètre.');
        if ($request->user() instanceof VisiteurPublic) {
            unset($donnees['projet']->contact, $donnees['projet']->user_id, $donnees['projet']->rapport_rempli_par, $donnees['rapport']);
        }

        return response()->json($donnees);
    }
}
