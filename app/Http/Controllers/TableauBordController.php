<?php

namespace App\Http\Controllers;

use App\Services\TableauBordService;
use App\Services\TableauEvaluationService;
use App\Support\Access\AccessManager;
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
        // Le volet évaluation suit le droit d'accès au module
        $eval = $this->voitEvaluations() ? new TableauEvaluationService($svc->perimetre) : null;
        return view('tableau_bord.global', [
            'evaluations' => $eval?->global($projets),
            'perimetre' => $svc->perimetre,
            's' => $s,
            'projets' => $projets,
            'nature' => $svc->financement('nature'),
            'qualite' => $svc->perimetre->profil() === 'dgppd' ? $svc->qualiteParTutelle($projets) : null,
            'aTraiter' => array_merge($svc->aTraiter($s), $eval?->aTraiter($projets) ?? []),
            'breadcrumb' => 'Tableau de bord › Vue globale',
        ]);
    }

    public function projet(int $projet)
    {
        $svc = new TableauBordService(Perimetre::pour(auth()->user()));
        $d = $svc->projet($projet);
        abort_if($d === null, 404, 'Projet introuvable ou hors de votre périmètre.');
        $evaluations = $this->voitEvaluations() ? (new TableauEvaluationService($svc->perimetre))->projet($projet) : null;
        foreach ($evaluations ?? [] as $x) {
            $e = $x->evaluation;
            if ($x->eliminatoires && $e->statut === 'validee') {
                $d['alertes'][] = ['critique', "Évaluation « {$e->grille->intitule} » : {$x->eliminatoires} critère(s) éliminatoire(s) non satisfait(s)."];
            }
        }
        return view('tableau_bord.projet', $d + [
            'evaluations' => $evaluations,
            'perimetre' => $svc->perimetre,
            'breadcrumb' => 'Tableau de bord › ' . ($d['projet']->sigle ?: 'Projet'),
        ]);
    }

    private function voitEvaluations(): bool
    {
        return app(AccessManager::class)->peutOuvrir(auth()->user(), 'evaluations.index');
    }
}
