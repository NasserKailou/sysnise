<?php

namespace App\Http\Controllers;

use App\Services\TableauBordService;
use App\Support\Perimetre;

/**
 * Pages d'entrée de l'espace de travail : choix du module et page d'accueil de chaque module.
 * Seuls les 3 modules du départ sont proposés (décision du 11/11/2026).
 */
class ModuleController extends Controller
{
    private function service(): TableauBordService
    {
        return new TableauBordService(Perimetre::pour(auth()->user()));
    }

    public function choix()
    {
        $svc = $this->service();
        $projets = $svc->projets();
        return view('modules.choix', [
            'perimetre' => $svc->perimetre,
            's' => $svc->synthese($projets),
            'cadres' => $svc->cadres(),
            'apd' => $svc->apd(),
        ]);
    }

    public function cadres()
    {
        $svc = $this->service();
        return view('modules.cadres', [
            'perimetre' => $svc->perimetre,
            'c' => $svc->cadres(),
            'breadcrumb' => 'Module 1 › Cadres stratégiques',
        ]);
    }

    public function projets()
    {
        $svc = $this->service();
        $projets = $svc->projets();
        return view('modules.projets', [
            'perimetre' => $svc->perimetre,
            's' => $svc->synthese($projets),
            'recents' => $projets->take(8),
            'aTraiter' => $svc->aTraiter($svc->synthese($projets)),
            'breadcrumb' => 'Module 2 › Projets et programmes',
        ]);
    }

    public function apd()
    {
        $svc = $this->service();
        return view('modules.apd', [
            'perimetre' => $svc->perimetre,
            'a' => $svc->apd(),
            'breadcrumb' => 'Module 3 › Aide publique au développement',
        ]);
    }
}
