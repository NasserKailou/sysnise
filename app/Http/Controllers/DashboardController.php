<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Tableau de bord SysNISE.
 *
 * OPTIMISATIONS (par rapport à la version précédente) :
 *  - le contenu du tableau de bord est mis en cache (5 min) : une seule lecture de cache au lieu de ~14 requêtes
 *    SQL à chaque affichage ; ajouter ?refresh=1 à l'URL force le recalcul ;
 *  - les statistiques globales sont regroupées (FILTER) : 4 requêtes au lieu de 8 ;
 *  - la liste « projets / financement » n'utilise plus 5 sous-requêtes corrélées par projet : les montants sont
 *    agrégés UNE seule fois puis joints ;
 *  - les exports CSV sont diffusés en flux (curseur) au lieu de charger toutes les lignes en mémoire + écrire un fichier.
 *
 * Les variables transmises à la vue (breadcrumb, stats, chartsData, projetsFinancement, alertes) sont inchangées.
 */
class DashboardController extends Controller
{
    /** Durée de vie du cache, en secondes. */
    private const CACHE_TTL = 300;
    private const CACHE_KEY = 'sysnise.dashboard.payload.v2';

    /** Identifiants de statut budgétaire (table statut_budgets) */
    private const STATUT_BUDGETISE = 3;
    private const STATUT_DEPENSE   = 2;

    public function index(Request $request)
    {
        if ($request->boolean('refresh')) {
            Cache::forget(self::CACHE_KEY);
        }

        $data = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $stats              = $this->getGlobalStats();
            $chartsData         = $this->getChartsData();
            $projetsFinancement = $this->getProjetsFinancement();
            $alertes            = $this->getAlertes($projetsFinancement);

            return compact('stats', 'chartsData', 'projetsFinancement', 'alertes');
        });

        $breadcrumb = "Tableau de Bord > Vue d'ensemble";

        return view('dashboard.index', [
            'breadcrumb'         => $breadcrumb,
            'stats'              => $data['stats'],
            'chartsData'         => $data['chartsData'],
            'projetsFinancement' => $data['projetsFinancement'],
            'alertes'            => $data['alertes'],
        ]);
    }

    /** À appeler après une modification importante des données si l'on veut un rafraîchissement immédiat. */
    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function getGlobalStats(): array
    {
        $totalFinancement = (float) DB::table('projet_plan_financements')
            ->whereNull('deleted_on')
            ->sum('montant');

        // Budget prévu (statut 3) et dépensé (statut 2) : UNE requête
        $budgets = DB::table('projet_budget_annuels')
            ->whereNull('deleted_on')
            ->selectRaw('COALESCE(SUM(montant) FILTER (WHERE statut_budget_id = ?), 0) AS prevu', [self::STATUT_BUDGETISE])
            ->selectRaw('COALESCE(SUM(montant) FILTER (WHERE statut_budget_id = ?), 0) AS depense', [self::STATUT_DEPENSE])
            ->first();

        $budgetPrevu   = (float) $budgets->prevu;
        $budgetDepense = (float) $budgets->depense;
        $tauxExecution = $budgetPrevu > 0 ? ($budgetDepense / $budgetPrevu) * 100 : 0;

        // Nombre de projets (total + actifs) : UNE requête
        $projets = DB::table('projets as p')
            ->leftJoin('statut_projets as sp', 'p.statut_projet_id', '=', 'sp.id')
            ->whereNull('p.deleted_on')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw(
                "COUNT(*) FILTER (WHERE LOWER(sp.intitule) LIKE '%exécution%' OR LOWER(sp.intitule) LIKE '%en cours%') AS actifs"
            )
            ->first();

        return [
            'total_projets'        => (int) $projets->total,
            'projets_actifs'       => (int) $projets->actifs,
            'total_cadres'         => DB::table('cadre_developpements')
                ->where('type_cadre_developpement_id', 1)
                ->whereNull('deleted_on')
                ->count(),
            'total_indicateurs'    => DB::table('indicateurs')->whereNull('deleted_on')->count(),
            'total_financement'    => $totalFinancement,
            'total_budget_prevu'   => $budgetPrevu,
            'total_budget_depense' => $budgetDepense,
            'taux_execution'       => $tauxExecution,
        ];
    }

    private function getChartsData(): array
    {
        return [
            'financement_par_secteur'  => $this->getFinancementParSecteur(),
            'financement_par_region'   => $this->getFinancementParRegion(),
            'projets_par_statut'       => $this->getProjetsParStatut(),
            'financement_par_bailleur' => $this->getFinancementParBailleur(),
            'evolution_budgets'        => $this->getEvolutionBudgets(),
        ];
    }

    private function getFinancementParSecteur()
    {
        return DB::table('projet_plan_financements as ppf')
            ->join('projets as p', 'ppf.projet_id', '=', 'p.id')
            ->join('projet_secteur as ps', 'p.id', '=', 'ps.projet_id')
            ->join('secteurs as s', 'ps.secteur_id', '=', 's.id')
            ->select('s.intitule as secteur', DB::raw('SUM(ppf.montant) as montant'))
            ->whereNull('ppf.deleted_on')->whereNull('p.deleted_on')
            ->whereNull('ps.deleted_on')->whereNull('s.deleted_on')
            ->groupBy('s.id', 's.intitule')->orderByDesc('montant')->get();
    }

    private function getFinancementParRegion()
    {
        return DB::table('projet_plan_financements as ppf')
            ->join('projets as p', 'ppf.projet_id', '=', 'p.id')
            ->join('projet_zone as pz', 'p.id', '=', 'pz.projet_id')
            ->join('zones as z', 'pz.zone_id', '=', 'z.id')
            ->select('z.intitule as region', DB::raw('SUM(ppf.montant) as montant'))
            ->where('z.niveau', 2)->whereNull('ppf.deleted_on')
            ->whereNull('pz.deleted_on')->whereNull('z.deleted_on')->whereNull('p.deleted_on')
            ->groupBy('z.id', 'z.intitule')->orderByDesc('montant')->get();
    }

    private function getProjetsParStatut()
    {
        return DB::table('projets as p')
            ->join('statut_projets as sp', 'p.statut_projet_id', '=', 'sp.id')
            ->select('sp.intitule as statut', DB::raw('COUNT(*) as nombre'))
            ->whereNull('p.deleted_on')->whereNull('sp.deleted_on')
            ->groupBy('sp.id', 'sp.intitule')->orderByDesc('nombre')->get();
    }

    private function getFinancementParBailleur()
    {
        return DB::table('projet_plan_financements as ppf')
            ->join('bailleurs as b', 'ppf.bailleur_id', '=', 'b.id')
            ->select('b.intitule as bailleur', DB::raw('SUM(ppf.montant) as montant'))
            ->join('projets as p', 'ppf.projet_id', '=', 'p.id')
            ->whereNull('ppf.deleted_on')->whereNull('p.deleted_on')->whereNull('b.deleted_on')
            ->groupBy('b.id', 'b.intitule')->orderByDesc('montant')->limit(10)->get();
    }

    private function getEvolutionBudgets()
    {
        return DB::table('projet_budget_annuels as pba')
            ->join('statut_budgets as sb', 'pba.statut_budget_id', '=', 'sb.id')
            ->select('pba.annee', 'sb.intitule as type', DB::raw('SUM(pba.montant) as montant'))
            ->join('projet_plan_financements as ppf', 'pba.plan_financement_id', '=', 'ppf.id')
            ->whereNull('pba.deleted_on')->whereNull('ppf.deleted_on')
            ->groupBy('pba.annee', 'sb.id', 'sb.intitule')
            ->orderBy('pba.annee')->get();
    }

    /**
     * Liste des projets avec leur financement.
     * Les montants budgétisé / dépensé sont agrégés une seule fois par projet (sous-requête jointe),
     * au lieu de 5 sous-requêtes corrélées recalculées pour chaque projet.
     */
    private function getProjetsFinancement()
    {
        $budgets = DB::table('projet_budget_annuels as pba')
            ->join('projet_plan_financements as ppf', 'pba.plan_financement_id', '=', 'ppf.id')
            ->whereNull('pba.deleted_on')
            ->whereNull('ppf.deleted_on')
            ->groupBy('ppf.projet_id')
            ->select('ppf.projet_id')
            ->selectRaw('SUM(pba.montant) FILTER (WHERE pba.statut_budget_id = ?) AS budgetise', [self::STATUT_BUDGETISE])
            ->selectRaw('SUM(pba.montant) FILTER (WHERE pba.statut_budget_id = ?) AS depense', [self::STATUT_DEPENSE]);

        $secteurs = DB::table('projet_secteur as ps')
            ->join('secteurs as s', 'ps.secteur_id', '=', 's.id')
            ->whereNull('ps.deleted_on')->whereNull('s.deleted_on')
            ->groupBy('ps.projet_id')
            ->select('ps.projet_id')
            ->selectRaw("STRING_AGG(DISTINCT s.intitule, ', ') AS secteurs");

        return DB::table('projets as p')
            ->leftJoin('statut_projets as sp', 'p.statut_projet_id', '=', 'sp.id')
            ->leftJoin('institution_tutelles as it', 'p.institution_tutelle_id', '=', 'it.id')
            ->leftJoinSub($secteurs, 'sec', 'sec.projet_id', '=', 'p.id')
            ->leftJoinSub($budgets, 'b', 'b.projet_id', '=', 'p.id')
            ->whereNull('p.deleted_on')
            ->select(
                'p.id', 'p.sigle', 'p.intitule', 'p.date_debut_prevue', 'p.date_fin_prevue',
                'sp.intitule as statut', 'it.intitule as institution_tutelle', 'sec.secteurs'
            )
            ->selectRaw('COALESCE(p.cout, 0) AS financement_prevu')
            ->selectRaw('COALESCE(b.budgetise, 0) AS budget_budgetise')
            ->selectRaw('COALESCE(b.depense, 0) AS budget_depense')
            ->selectRaw(
                'CASE WHEN COALESCE(b.budgetise, 0) = 0 THEN 0
                      ELSE ROUND((COALESCE(b.depense, 0) * 100.0 / b.budgetise)::numeric, 2) END AS taux_consommation'
            )
            ->orderBy('p.intitule')
            ->get();
    }

    private function getAlertes($projets)
    {
        $today = now()->startOfDay();
        return $projets->map(function ($p) use ($today) {
            $execution = (float) ($p->taux_consommation ?? 0);
            $debut = $p->date_debut_prevue ? \Carbon\Carbon::parse($p->date_debut_prevue) : null;
            $fin = $p->date_fin_prevue ? \Carbon\Carbon::parse($p->date_fin_prevue) : null;

            $temps = null;
            if ($debut && $fin && $fin->gt($debut)) {
                $total = max(1, $debut->diffInDays($fin));
                $elapsed = max(0, min($total, $debut->diffInDays($today)));
                $temps = round(($elapsed / $total) * 100, 1);
            }

            $niveau = null;
            $message = null;
            if ($temps !== null && $temps >= 70 && $execution < 40) {
                $niveau = 'critique';
                $message = 'Avancement financier très inférieur au calendrier';
            } elseif ($temps !== null && $temps >= 50 && $execution < 50) {
                $niveau = 'attention';
                $message = 'Exécution financière à surveiller';
            } elseif ($fin && $fin->lt($today) && $execution < 80) {
                $niveau = 'critique';
                $message = 'Date de fin dépassée avec exécution insuffisante';
            }

            if (!$niveau) return null;

            return [
                'id' => $p->id,
                'sigle' => $p->sigle,
                'intitule' => $p->intitule,
                'niveau' => $niveau,
                'message' => $message,
                'execution' => $execution,
                'temps' => $temps,
            ];
        })->filter()->sortByDesc(fn ($a) => $a['niveau'] === 'critique')->values();
    }

    public function exportProjetsFichierPlat()
    {
        $query = DB::table('projets as p')
            ->leftJoin('statut_projets as sp', 'p.statut_projet_id', '=', 'sp.id')
            ->leftJoin('institution_tutelles as it', 'p.institution_tutelle_id', '=', 'it.id')
            ->select('p.id as projet_id', 'p.sigle', 'p.intitule', 'p.annee_demarrage',
                'p.date_debut_prevue', 'p.date_fin_prevue', 'p.cout',
                'sp.intitule as statut', 'it.intitule as institution_tutelle')
            ->whereNull('p.deleted_on')->orderBy('p.id');

        return $this->streamCsv($query, 'projets_fichier_plat_');
    }

    public function exportCadresFichierPlat()
    {
        $query = DB::table('cadre_developpements as cd')
            ->select('cd.id as cadre_id', 'cd.intitule', 'cd.structure_responsable',
                'cd.annee_debut', 'cd.annee_fin')
            ->where('cd.type_cadre_developpement_id', 1)
            ->whereNull('cd.deleted_on')->orderBy('cd.id');

        return $this->streamCsv($query, 'cadres_strategiques_');
    }

    /** Export CSV diffusé en flux : pas de fichier temporaire, mémoire constante. */
    private function streamCsv($query, string $prefix)
    {
        $filename = $prefix . date('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            $headerWritten = false;
            foreach ($query->cursor() as $row) {
                $row = (array) $row;
                if (!$headerWritten) {
                    fputcsv($out, array_keys($row));
                    $headerWritten = true;
                }
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
