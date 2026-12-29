<?php

namespace App\Http\Controllers;

use App\Services\TableauBordService;
use App\Support\Perimetre;

/**
 * Tableaux de bord SysNISE (décision du 10/11/2026) :
 * un tableau de bord global et un tableau de bord par projet, tous deux selon le profil connecté.
 */
class TableauBordController extends Controller
{
    public function global()
    {
        $svc = new TableauBordService(Perimetre::pour(auth()->user()));
        $projets = $svc->projets();
        $s = $svc->synthese($projets);
        return view('tableau_bord.global', [
            'perimetre' => $svc->perimetre,
            's' => $s,
            'projets' => $projets,
            'nature' => $svc->financement('nature'),
            'qualite' => $svc->perimetre->profil() === 'dgppd' ? $svc->qualiteParTutelle($projets) : null,
            'aTraiter' => $svc->aTraiter($s),
            'breadcrumb' => 'Tableau de bord › Vue globale',
        ]);
    }

    public function projet(int $projet)
    {
        $svc = new TableauBordService(Perimetre::pour(auth()->user()));
        $d = $svc->projet($projet);
        abort_if($d === null, 404, 'Projet introuvable ou hors de votre périmètre.');
        return view('tableau_bord.projet', $d + [
            'perimetre' => $svc->perimetre,
            'breadcrumb' => 'Tableau de bord › ' . ($d['projet']->sigle ?: 'Projet'),
        ]);
    }
}
