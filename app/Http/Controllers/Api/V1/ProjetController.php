<?php

namespace App\Http\Controllers\Api\V1;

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
        return response()->json($projet->load([
            'statutProjet', 'secteurs:id,intitule', 'bailleurs:id,intitule', 'zoneInterventions:id,intitule',
        ]));
    }

    public function tableauDeBord(Request $request)
    {
        $service = new TableauBordService(Perimetre::pour($request->user()));
        $synthese = $service->synthese($service->projets());

        return response()->json(['synthese' => $synthese, 'a_traiter' => $service->aTraiter($synthese)]);
    }

    public function tableauDeBordProjet(Request $request, int $projet)
    {
        $donnees = (new TableauBordService(Perimetre::pour($request->user())))->projet($projet);
        abort_if($donnees === null, 404, 'Projet introuvable ou hors de votre périmètre.');

        return response()->json($donnees);
    }
}
