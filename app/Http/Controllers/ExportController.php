<?php

namespace App\Http\Controllers;

use App\Models\CadreDeveloppement;
use App\Services\TableauBordService;
use App\Support\Access\AccessManager;
use App\Support\Export\Classeur;
use App\Support\Export\ExportCadres;
use App\Support\Export\ExportProjets;
use App\Support\Perimetre;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/** Exports Excel complets des projets et des cadres de développement, limités au périmètre du compte. */
class ExportController extends Controller
{
    public function projet(int $projet)
    {
        $lignes = $this->lignesProjets()->where('id', $projet)->values();
        abort_if($lignes->isEmpty(), 404, 'Projet introuvable ou hors de votre périmètre.');

        return $this->telecharger($this->exportProjets()->classeur($lignes), 'projet_'.($lignes[0]->sigle ?: $projet));
    }

    public function projets()
    {
        $lignes = $this->lignesProjets()->sortBy('sigle')->values();

        return $this->telecharger($this->exportProjets()->classeur($lignes), 'portefeuille_projets');
    }

    public function cadre(CadreDeveloppement $cadre_developpement)
    {
        abort_unless($this->perimetre()->accedeAuCadre($cadre_developpement), 403, 'Ce cadre est hors de votre périmètre.');

        return $this->telecharger($this->exportCadres(collect([$cadre_developpement])), 'cadre_'.Str::limit($cadre_developpement->intitule, 40, ''));
    }

    /** Tous les cadres stratégiques (type 1) accessibles. */
    public function cadres()
    {
        $perimetre = $this->perimetre();
        $cadres = CadreDeveloppement::where('type_cadre_developpement_id', 1)->orderBy('intitule')->get()
            ->filter(fn ($c) => $perimetre->accedeAuCadre($c))->values();

        return $this->telecharger($this->exportCadres($cadres), 'cadres_strategiques');
    }

    private function perimetre(): Perimetre
    {
        return Perimetre::pour(auth()->user());
    }

    private function lignesProjets()
    {
        return (new TableauBordService($this->perimetre()))->projets();
    }

    private function voitEvaluations(): bool
    {
        return app(AccessManager::class)->peutOuvrir(auth()->user(), 'evaluations.index');
    }

    private function exportProjets(): ExportProjets
    {
        return new ExportProjets($this->perimetre(), $this->voitEvaluations());
    }

    private function exportCadres($cadres): Classeur
    {
        return (new ExportCadres($this->perimetre(), $this->voitEvaluations()))->classeur($cadres, $this->lignesProjets());
    }

    private function telecharger(Classeur $classeur, string $nom)
    {
        set_time_limit(300);

        return Excel::download($classeur, Str::slug($nom, '_').'_'.date('Ymd_Hi').'.xlsx');
    }
}
