<?php

namespace App\Services;

use App\Support\Performance as Perf;
use App\Support\Perimetre;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Calculs des pages d'accueil et des tableaux de bord SysNISE.
 * Toutes les requêtes passent par Perimetre::filtrerProjets() : le profil connecté
 * ne reçoit que ses données.
 *
 * Identifiants de référence utilisés (script db/script.sql) :
 *   statut_budgets : 2 Dépensé, 3 Budgétisé
 *   statut_projets : 1 Identification, 2 Formulation, 3 Exécution, 4 Clôture
 *   statut_activites : 1 En cours, 2 Non démarré, 3 Terminé
 *   statut_financements : 1 À rechercher, 2 Complément à rechercher, 5 Acquis, 6 Signé
 *   nature_donnees : 1 Prévision (cible), 2 Réalisation, 3 Valeur de référence
 *   source_financements : 1 PTF, 2 État, 3 cofinancement
 */
class TableauBordService
{
    public const DEPENSE = 2;
    public const BUDGETISE = 3;
    public const EXECUTION = 3;

    public function __construct(public Perimetre $perimetre)
    {
    }

    /* ------------------------------------------------------------------
     | Projets du périmètre, avec les montants et les mesures de temps
     * ------------------------------------------------------------------ */
    public function projets(): Collection
    {
        $annee = (int) date('Y');
        $q = DB::table('projets as p')
            ->leftJoin('statut_projets as sp', 'sp.id', '=', 'p.statut_projet_id')
            ->leftJoin('institution_tutelles as it', 'it.id', '=', 'p.institution_tutelle_id')
            //->leftJoin('secteurs as s', 's.id', '=', 'p.secteur_id')
            ->leftJoinSub(
				DB::table('projet_secteur as ps')
					->join('secteurs as s', 's.id', '=', 'ps.secteur_id')
					->whereNull('ps.deleted_on')
					->whereNull('s.deleted_on')
					->select(
						'ps.projet_id',
						DB::raw("STRING_AGG(DISTINCT s.intitule, ', ') AS secteur")
					)
					->groupBy('ps.projet_id'),
				'sec',
				'sec.projet_id',
				'=',
				'p.id'
			)
			->whereNull('p.deleted_on')
            ->select(
                'p.id', 'p.sigle', 'p.intitule', 'p.statut_projet_id', 'sp.intitule as statut',
                'p.institution_tutelle_id', 'it.intitule as tutelle', 'sec.secteur as secteur',
                'p.cadre_developpement_id', 'p.updated_at',
                DB::raw('COALESCE(p.cout, 0) as cout'),
                'p.date_debut_prevue',
				'p.date_fin_prevue',
				'p.date_debut_effective',
				'p.date_fin_effective',
				'p.date_prorogation',
				'p.duree_prorogation',
                DB::raw('(SELECT COALESCE(SUM(f.montant),0) FROM projet_plan_financements f WHERE f.projet_id = p.id AND f.deleted_on IS NULL) as plan'),
                DB::raw('(SELECT COALESCE(SUM(b.montant),0) FROM projet_budget_annuels b JOIN projet_plan_financements f ON f.id = b.plan_financement_id WHERE f.projet_id = p.id AND b.statut_budget_id = ' . self::DEPENSE . ' AND b.deleted_on IS NULL AND f.deleted_on IS NULL) as depense'),
                DB::raw('(SELECT COALESCE(SUM(b.montant),0) FROM projet_budget_annuels b JOIN projet_plan_financements f ON f.id = b.plan_financement_id WHERE f.projet_id = p.id AND b.statut_budget_id = ' . self::BUDGETISE . ' AND b.deleted_on IS NULL AND f.deleted_on IS NULL) as budgetise'),
                DB::raw("(SELECT COUNT(*) > 0 FROM projet_budget_annuels b JOIN projet_plan_financements f ON f.id = b.plan_financement_id WHERE f.projet_id = p.id AND b.annee = $annee AND b.statut_budget_id = " . self::DEPENSE . ' AND b.deleted_on IS NULL) as suivi_annee')
            )
            ->orderByDesc('p.updated_at');

        return $this->perimetre->filtrerProjets($q)->get()->map(fn ($p) => $this->mesures($p));
    }

    /** Ajoute à une ligne projet : temps consommé, décaissement, performance, complétude, alerte. */
    public function mesures(object $p): object
    {
        $debut = $this->date($p->date_demarrage_effectif ?? null) ?? $this->date($p->date_debut_effective ?? null) ?? $this->date($p->date_debut_prevue ?? null);
        $fin = $this->date($p->date_prorogation ?? null) ?? $this->date($p->date_fin_prevue ?? null);
        $p->debut = $debut;
        $p->fin = $fin;
        $p->temps = null;
        if ($debut && $fin && $fin->gt($debut)) {
            $total = $debut->diffInDays($fin);
            $ecoule = max(0, min($total, $debut->diffInDays(now(), false)));
            $p->temps = round($ecoule * 100 / $total, 1);
        }
        $p->decaissement = Perf::ratio((float) $p->depense, (float) $p->cout);
        $p->execution_budget = Perf::ratio((float) $p->depense, (float) $p->budgetise);
        // Performance du décaissement : rapportée au temps consommé
        $p->perf = ($p->temps && $p->temps > 0 && $p->decaissement !== null) ? round($p->decaissement * 100 / $p->temps, 1) : null;

        // Complétude de la fiche : plan de financement, cadre de résultats, suivi de l'année
        $criteres = [(float) $p->plan > 0, !empty($p->cadre_developpement_id), (bool) $p->suivi_annee];
        $p->completude = round(array_sum($criteres) * 100 / count($criteres));

        $p->alerte = null;
        if ((int) $p->statut_projet_id === self::EXECUTION) {
            if ($fin && $fin->lt(now()) && ($p->decaissement ?? 0) < 100) {
                $p->alerte = ['critique', 'Date de fin dépassée'];
            } elseif ($p->perf !== null && $p->temps >= 25 && Perf::niveau($p->perf) <= 2) {
                $p->alerte = ['critique', 'Écart temps et décaissement'];
            } elseif ((float) $p->cout > 0 && (float) $p->plan < (float) $p->cout) {
                $p->alerte = ['attention', 'Financement à rechercher'];
            }
        }
        return $p;
    }

    public function synthese(Collection $projets): array
    {
        $cout = (float) $projets->sum('cout');
        $depense = (float) $projets->sum('depense');
        $budgetise = (float) $projets->sum('budgetise');
        $exec = $projets->where('statut_projet_id', self::EXECUTION);
        return [
            'nb' => $projets->count(),
            'nb_execution' => $exec->count(),
            'nb_tutelles' => $projets->pluck('institution_tutelle_id')->filter()->unique()->count(),
            'cout' => $cout,
            'depense' => $depense,
            'decaissement' => Perf::ratio($depense, $cout),
            'execution_budget' => Perf::ratio($depense, $budgetise),
            'nb_alertes' => $projets->filter(fn ($p) => $p->alerte && $p->alerte[0] === 'critique')->count(),
            'completude' => $projets->count() ? round($projets->avg('completude')) : null,
            'suivi_annee' => $exec->count() ? round($exec->where('suivi_annee', true)->count() * 100 / $exec->count()) : null,
            'sans_suivi' => $exec->where('suivi_annee', false)->count(),
            'par_statut' => DB::table('statut_projets')->whereNull('deleted_on')->orderBy('id')->get()->map(fn ($s) => (object) [
                'id' => $s->id, 'intitule' => $s->intitule,
                'nb' => $projets->where('statut_projet_id', $s->id)->count(),
            ]),
        ];
    }

    /** Répartition d'un plan de financement par nature, par source ou par bailleur. */
    public function financement(string $par, ?int $projetId = null): Collection
    {
        [$table, $col] = match ($par) {
            'source' => ['source_financements', 'source_financement_id'],
            'bailleur' => ['bailleurs', 'bailleur_id'],
            default => ['nature_financements', 'nature_financement_id'],
        };
        $q = DB::table('projet_plan_financements as f')
            ->join('projets as p', 'p.id', '=', 'f.projet_id')
            ->leftJoin("$table as r", 'r.id', '=', "f.$col")
            ->leftJoin('statut_financements as st', 'st.id', '=', 'f.statut_financement_id')
            ->whereNull('f.deleted_on')->whereNull('p.deleted_on')
            ->groupBy('r.intitule')
            ->select(DB::raw("COALESCE(r.intitule, 'Non précisé') as intitule"), DB::raw('SUM(f.montant) as montant'),
                DB::raw("STRING_AGG(DISTINCT st.intitule, ', ') as statuts"))
            ->orderByDesc('montant');
        if ($projetId) {
            $q->where('p.id', $projetId);
        }
        return $this->perimetre->filtrerProjets($q)->get();
    }

    /** Complétude moyenne des fiches par ministère (réservé à la DGPPD). */
    public function qualiteParTutelle(Collection $projets): Collection
    {
        return $projets->groupBy('tutelle')->map(fn ($g, $t) => (object) [
            'tutelle' => $t ?: 'Tutelle non renseignée',
            'nb' => $g->count(),
            'completude' => round($g->avg('completude')),
        ])->sortByDesc('completude')->values();
    }

    /** Ce qui attend le profil connecté. */
    public function aTraiter(array $s): array
    {
        $enAttente = $this->valeursIndicateurs('en_attente');
        $rejetees = $this->valeursIndicateurs('rejete');
        $items = [];
        $profil = $this->perimetre->profil();
        if ($profil === 'projet') {
            if ($rejetees) $items[] = ['critique', 'Rejeté', "$rejetees valeur(s) d'indicateur rejetée(s) : à corriger."];
            if ($s['sans_suivi']) $items[] = ['attention', 'À saisir', $s['sans_suivi'] . ' projet(s) sans dépense saisie pour ' . date('Y') . '.'];
        } elseif (in_array($profil, ['dep', 'dgppd'], true)) {
            if ($enAttente) $items[] = ['attention', 'À valider', "$enAttente valeur(s) d'indicateur en attente de validation."];
            if ($s['sans_suivi']) $items[] = ['critique', 'En retard', $s['sans_suivi'] . ' projet(s) en exécution sans dépense saisie pour ' . date('Y') . '.'];
            if ($s['nb_alertes']) $items[] = ['critique', 'Alerte', $s['nb_alertes'] . ' projet(s) en alerte critique.'];
        }
        return $items;
    }

    /** Nombre de valeurs d'indicateurs à un statut donné (en_attente, valide, rejete). */
    public function valeursIndicateurs(string $statut): int
    {
        return (int) DB::table('donnee_indicateurs')->where('statut', $statut)->whereNull('deleted_on')->count();
    }

    /* ------------------------------------------------------------------
     | Module 1 : cadres stratégiques
     * ------------------------------------------------------------------ */
    public function cadres(): array
    {
        $annee = (int) date('Y');
        $q = DB::table('cadre_developpements as cd')
            ->where('cd.type_cadre_developpement_id', 1)->whereNull('cd.deleted_on');
        if ($this->perimetre->profil() === 'dep') {
            $q->where('cd.institution_tutelle_id', $this->perimetre->user->institution_tutelle_id);
        }
        $cadres = $q->orderByDesc('cd.annee_debut')->get(['cd.id', 'cd.intitule', 'cd.annee_debut', 'cd.annee_fin']);
        $ids = $cadres->pluck('id')->all();
        $indic = $this->indicateursDesCadres($ids);

        $parCadre = $cadres->map(function ($c) use ($indic) {
            $l = $indic->where('cd', $c->id);
            $n = $l->count();
            return (object) [
                'intitule' => $c->intitule, 'periode' => trim(($c->annee_debut ?? '') . '-' . ($c->annee_fin ?? ''), '-'),
                'nb' => $n, 'renseignement' => $n ? round($l->whereNotNull('realise')->count() * 100 / $n) : null,
            ];
        });
        $n = $indic->count();
        $avecCible = $indic->filter(fn ($i) => $i->cible !== null && $i->reference !== null && $i->realise !== null && $i->cible != $i->reference);
        return [
            'nb_cadres' => $cadres->filter(fn ($c) => (!$c->annee_debut || $c->annee_debut <= $annee) && (!$c->annee_fin || $c->annee_fin >= $annee))->count(),
            'nb_cadres_total' => $cadres->count(),
            'nb_indicateurs' => $n,
            'nb_avec_cible' => $indic->whereNotNull('cible')->count(),
            'renseignement' => $n ? round($indic->whereNotNull('realise')->count() * 100 / $n) : null,
            'cibles_atteintes' => $avecCible->count() ? round($avecCible->filter(fn ($i) => (($i->realise - $i->reference) / ($i->cible - $i->reference)) >= 0.75)->count() * 100 / $avecCible->count()) : null,
            'par_cadre' => $parCadre,
            'circuit' => ['en_attente' => $this->valeursIndicateurs('en_attente'), 'valide' => $this->valeursIndicateurs('valide'), 'rejete' => $this->valeursIndicateurs('rejete')],
        ];
    }

    /**
     * Indicateurs rattachés aux arbres de cadres donnés, avec référence, cible et dernière réalisation validée.
     * Une ligne par (cadre, indicateur).
     */
    public function indicateursDesCadres(array $cadreIds): Collection
    {
        if (!$cadreIds) {
            return collect();
        }
        $in = implode(',', array_map('intval', $cadreIds));
        $sql = "
        WITH RECURSIVE arbre AS (
            SELECT o.cadre_developpement_id AS cd, c.id
            FROM orientation_cadre_developpements o JOIN cadre_logiques c ON c.id = o.cadre_logique_id
            WHERE o.cadre_developpement_id IN ($in) AND o.deleted_on IS NULL AND c.deleted_on IS NULL
            UNION
            SELECT a.cd, c.id FROM cadre_logiques c JOIN arbre a ON c.cadre_logique_id = a.id WHERE c.deleted_on IS NULL
        ),
        ind AS (
            SELECT DISTINCT a.cd, m.indicateur_id FROM arbre a JOIN cadre_mesure_resultats m ON m.cadre_logique_id = a.id AND m.deleted_on IS NULL
        ),
        val AS (
            SELECT d.indicateur_id, d.nature_donnee_id, d.statut, d.valeur, pe.intitule AS periode
            FROM donnee_indicateurs d JOIN periodes pe ON pe.id = d.periode_id
            WHERE d.indicateur_id IN (SELECT indicateur_id FROM ind) AND d.deleted_on IS NULL
        )
        SELECT ind.cd, i.id, i.code, i.intitule, i.unite,
            (SELECT v.valeur FROM val v WHERE v.indicateur_id = i.id AND v.nature_donnee_id = 3 ORDER BY v.periode ASC LIMIT 1) AS reference,
            (SELECT v.valeur FROM val v WHERE v.indicateur_id = i.id AND v.nature_donnee_id = 1 ORDER BY v.periode DESC LIMIT 1) AS cible,
            (SELECT v.valeur FROM val v WHERE v.indicateur_id = i.id AND v.nature_donnee_id = 2 AND v.statut = 'valide' ORDER BY v.periode DESC LIMIT 1) AS realise,
            (SELECT v.periode FROM val v WHERE v.indicateur_id = i.id AND v.nature_donnee_id = 2 AND v.statut = 'valide' ORDER BY v.periode DESC LIMIT 1) AS periode_realise
        FROM ind JOIN indicateurs i ON i.id = ind.indicateur_id AND i.deleted_on IS NULL
        ORDER BY ind.cd, i.code";
        return collect(DB::select($sql))->map(function ($r) {
            foreach (['reference', 'cible', 'realise'] as $k) {
                $r->$k = is_numeric($r->$k) ? (float) $r->$k : null;
            }
            $r->progression = ($r->cible !== null && $r->reference !== null && $r->realise !== null && $r->cible != $r->reference)
                ? round(($r->realise - $r->reference) * 100 / ($r->cible - $r->reference), 1) : null;
            return $r;
        });
    }

    /* ------------------------------------------------------------------
     | Module 3 : aide publique au développement
     | Le module n'existe pas encore. En attendant, ces chiffres viennent
     | des plans de financement des projets (source PTF).
     * ------------------------------------------------------------------ */
    public function apd(): array
    {
        $base = DB::table('projet_plan_financements as f')
            ->join('projets as p', 'p.id', '=', 'f.projet_id')
            ->whereNull('f.deleted_on')->whereNull('p.deleted_on')->whereIn('f.source_financement_id', [1, 3]);
        $base = $this->perimetre->filtrerProjets($base);
        $depSql = '(SELECT COALESCE(SUM(b.montant),0) FROM projet_budget_annuels b WHERE b.plan_financement_id = f.id AND b.statut_budget_id = ' . self::DEPENSE . ' AND b.deleted_on IS NULL)';

        $parBailleur = (clone $base)->leftJoin('bailleurs as ba', 'ba.id', '=', 'f.bailleur_id')
            ->groupBy('ba.intitule')
            ->select(DB::raw("COALESCE(ba.intitule,'Partenaire non précisé') as intitule"), DB::raw('SUM(f.montant) as montant'), DB::raw("SUM($depSql) as depense"))
            ->orderByDesc('montant')->get()
            ->map(function ($r) { $r->decaissement = Perf::ratio((float) $r->depense, (float) $r->montant); return $r; });

        $signe = (float) (clone $base)->whereIn('f.statut_financement_id', [5, 6])->sum('f.montant');
        $total = (float) $parBailleur->sum('montant');
        $depense = (float) $parBailleur->sum('depense');
        $nature = (clone $base)->leftJoin('nature_financements as n', 'n.id', '=', 'f.nature_financement_id')
            ->groupBy('n.intitule')->select(DB::raw("COALESCE(n.intitule,'Non précisé') as intitule"), DB::raw('SUM(f.montant) as montant'))->get();
        return [
            'nb_partenaires' => (clone $base)->whereNotNull('f.bailleur_id')->distinct()->count('f.bailleur_id'),
            'nb_projets' => (clone $base)->distinct()->count('f.projet_id'),
            'total' => $total,
            'signe' => $signe,
            'depense' => $depense,
            'decaissement' => Perf::ratio($depense, $total),
            'par_bailleur' => $parBailleur,
            'par_nature' => $nature,
        ];
    }

    /* ------------------------------------------------------------------
     | Tableau de bord d'un projet
     * ------------------------------------------------------------------ */
    public function projet(int $id): ?array
    {
        $ligne = $this->projets()->firstWhere('id', $id);

        return $ligne ? $this->detail($ligne) : null; // null : hors périmètre ou inexistant
    }

    /**
     * Détail d'un projet à partir d'une ligne de projets() (périmètre déjà appliqué).
     * Séparé de projet() pour ne pas relire tout le portefeuille à chaque projet.
     */
    public function detail(object $ligne): array
    {
        $id = (int) $ligne->id;
        $p = DB::table('projets as p')
            ->leftJoin('priorites as pr', 'pr.id', '=', 'p.priorite_id')
            ->leftJoin('cadre_developpements as cd', 'cd.id', '=', 'p.cadre_developpement_id')
            ->where('p.id', $id)
            ->first(['p.*', 'pr.intitule as priorite', 'cd.intitule as cadre']);

        $zones = DB::table('projet_zone as pz')->join('zones as z', 'z.id', '=', 'pz.zone_id')->where('pz.projet_id', $id)->whereNull('pz.deleted_on')->whereNull('z.deleted_on')->get(['z.intitule', 'z.niveau']);

        // Budget par année
        $annees = DB::table('projet_budget_annuels as b')->join('projet_plan_financements as f', 'f.id', '=', 'b.plan_financement_id')
            ->where('f.projet_id', $id)->whereNull('b.deleted_on')->whereNull('f.deleted_on')
            ->groupBy('b.annee')->orderBy('b.annee')
            ->select('b.annee',
                DB::raw('SUM(CASE WHEN b.statut_budget_id = ' . self::BUDGETISE . ' THEN b.montant ELSE 0 END) as budgetise'),
                DB::raw('SUM(CASE WHEN b.statut_budget_id = ' . self::DEPENSE . ' THEN b.montant ELSE 0 END) as depense'))->get();

        // Exécution par composante
        $composantes = DB::table('projet_plan_financements as f')->leftJoin('composantes as c', 'c.id', '=', 'f.composante_id')
            ->where('f.projet_id', $id)->whereNull('f.deleted_on')->groupBy('c.intitule')
            ->select(DB::raw("COALESCE(c.intitule,'Sans composante') as intitule"), DB::raw('SUM(f.montant) as prevu'),
                DB::raw('SUM((SELECT COALESCE(SUM(b.montant),0) FROM projet_budget_annuels b WHERE b.plan_financement_id = f.id AND b.statut_budget_id = ' . self::DEPENSE . ' AND b.deleted_on IS NULL)) as depense'))
            ->orderBy('intitule')->get();

        // Activités et indicateurs du cadre de résultats du projet
        $activites = collect();
        $indicateurs = collect();
        if ($p->cadre_developpement_id) {
            $arbre = "WITH RECURSIVE arbre AS (
                SELECT c.id FROM orientation_cadre_developpements o JOIN cadre_logiques c ON c.id = o.cadre_logique_id WHERE o.cadre_developpement_id = ? AND o.deleted_on IS NULL AND c.deleted_on IS NULL
                UNION SELECT c.id FROM cadre_logiques c JOIN arbre a ON c.cadre_logique_id = a.id WHERE c.deleted_on IS NULL)";
            $activites = collect(DB::select("$arbre SELECT COALESCE(s.intitule,'Sans statut') as statut, s.id, COUNT(*) as nb FROM activites a2 LEFT JOIN statut_activites s ON s.id = a2.statut_activite_id WHERE a2.deleted_on IS NULL AND a2.cadre_logique_id IN (SELECT id FROM arbre) GROUP BY s.id, s.intitule ORDER BY s.id", [$p->cadre_developpement_id]));
            $indicateurs = $this->indicateursDesCadres([$p->cadre_developpement_id]);
        }
        $nbAct = (int) $activites->sum('nb');
        $nbTerm = (int) optional($activites->firstWhere('id', 3))->nb;

        // Gouvernance
        $an = (int) date('Y');
        $pilotage = DB::table('projet_pilotage_annees')->whereNull('deleted_on')->where('projet_id', $id)->orderBy('annee')->get();
        $pilAn = $pilotage->firstWhere('annee', $an);
        $audit = DB::table('projet_audits_exercices')->whereNull('deleted_on')->where('projet_id', $id)->orderByDesc('exercice')->first();
        $rapport = DB::table('projet_rapports')->whereNull('deleted_on')->where('projet_id', $id)->orderByDesc('date_rapport')->first();

        $alertes = [];
        if ($ligne->alerte && $ligne->alerte[1] !== 'Financement à rechercher') {
            $alertes[] = [$ligne->alerte[0], $ligne->alerte[1] . ($ligne->temps !== null ? ' : temps consommé ' . Perf::nombre($ligne->temps) . ' %, décaissement ' . Perf::nombre($ligne->decaissement) . ' %.' : '.')];
        }
        $reste = (float) $ligne->cout - (float) $ligne->plan;
        if ($reste > 0) $alertes[] = ['attention', Perf::millions($reste) . ' millions de FCFA restent à rechercher, soit ' . Perf::nombre(Perf::ratio($reste, (float) $ligne->cout)) . ' % du coût.'];
        $sansValeur = $indicateurs->whereNull('realise')->count();
        if ($sansValeur) $alertes[] = ['attention', "$sansValeur indicateur(s) sans valeur réalisée validée."];
        if ($pilAn && $pilAn->nb_sessions_prevues && $pilAn->nb_sessions_tenues < $pilAn->nb_sessions_prevues) $alertes[] = ['info', "{$pilAn->nb_sessions_tenues} session(s) de pilotage tenue(s) sur {$pilAn->nb_sessions_prevues} prévues en $an."];

        return [
            'ligne' => $ligne,
            'projet' => $p,
            'zones' => $zones,
            'source' => $this->financement('source', $id),
            'nature' => $this->financement('nature', $id),
            'bailleur' => $this->financement('bailleur', $id),
            'reste' => max(0, $reste),
            'annees' => $annees,
            'composantes' => $composantes,
            'activites' => $activites,
            'nb_activites' => $nbAct,
            'nb_terminees' => $nbTerm,
            'pct_terminees' => Perf::ratio($nbTerm, $nbAct),
            'indicateurs' => $indicateurs,
            'pilotage_annee' => $pilAn,
            'pilotage_cumul' => ['prevues' => (int) $pilotage->sum('nb_sessions_prevues'), 'tenues' => (int) $pilotage->sum('nb_sessions_tenues')],
            'audit' => $audit,
            'rapport' => $rapport,
            'alertes' => $alertes,
        ];
    }

    private function date($v): ?Carbon
    {
        if (!$v) return null;
        try { return Carbon::parse($v)->startOfDay(); } catch (\Throwable) { return null; }
    }
}
