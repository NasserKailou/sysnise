<?php

namespace App\Services;

use App\Models\CadreDeveloppement;
use App\Models\User;
use App\Support\Access\AccessManager;
use App\Support\Perimetre;
use App\Support\VisiteurPublic;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Données que l'application mobile conserve hors ligne.
 *
 * Chaque collection est une liste de lignes identifiées et « empreintées ».
 * Le mobile envoie les empreintes qu'il possède : le serveur ne renvoie que les
 * lignes nouvelles ou modifiées, et les identifiants à supprimer. Ce principe
 * couvre aussi les suppressions logiques, les imports et les changements de
 * périmètre, sans dépendre des dates de modification.
 */
class SynchronisationService
{
    /** collection => permissions (noms de routes de l'API) toutes requises. */
    public const COLLECTIONS = [
        'cadres' => ['api.v1.cadre_developpements.index'],
        'resultats' => ['api.v1.cadre_developpements.index'],
        'indicateurs' => ['api.v1.cadre_developpements.index'],
        'valeurs' => ['api.v1.donnee_indicateurs.index'],
        'projets' => ['api.v1.projets.index'],
        'fiches' => ['api.v1.projets.index', 'api.v1.tableau_bord.projet'],
    ];

    private TableauBordService $tableauBord;
    private Perimetre $perimetre;
    private array $memo = [];

    public function __construct(private User $user, private AccessManager $acces)
    {
        $this->perimetre = Perimetre::pour($user);
        $this->tableauBord = new TableauBordService($this->perimetre);
    }

    private function anonyme(): bool
    {
        return $this->user instanceof VisiteurPublic;
    }

    private function peutLire(string $route): bool
    {
        return $this->anonyme() || $this->acces->peutOuvrir($this->user, $route);
    }

    public function autorisee(string $collection): bool
    {
        foreach (self::COLLECTIONS[$collection] as $route) {
            if (! $this->peutLire($route)) {
                return false;
            }
        }

        return true;
    }

    /** @return array<string, array{hash:string, data:array}> lignes indexées par identifiant */
    public function collection(string $nom): array
    {
        if (! $this->autorisee($nom)) {
            return []; // droit retiré : le mobile efface ce qu'il avait
        }

        $lignes = [];
        foreach ($this->$nom() as $cle => $ligne) {
            $json = json_encode($ligne, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            $lignes[(string) $cle] = ['hash' => substr(md5($json), 0, 16), 'data' => json_decode($json, true)];
        }

        return $lignes;
    }

    public static function empreinte(array $lignes): string
    {
        $paires = [];
        foreach ($lignes as $id => $ligne) {
            $paires[] = $id . ':' . $ligne['hash'];
        }
        sort($paires, SORT_STRING);

        return md5(implode('|', $paires));
    }

    /* ------------------------------------------------------------------ Sources */

    private function listeProjets(): Collection
    {
        return $this->memo['projets'] ??= $this->tableauBord->projets()->keyBy('id');
    }

    private function listeCadres(): Collection
    {
        return $this->memo['cadres'] ??= CadreDeveloppement::where('type_cadre_developpement_id', 1)
            ->orderByDesc('annee_debut')->get()
            ->filter(fn (CadreDeveloppement $c) => $this->perimetre->accedeAuCadre($c))
            ->keyBy('id');
    }

    private function cadres(): array
    {
        $tutelles = DB::table('institution_tutelles')->pluck('intitule', 'id');

        return $this->listeCadres()->map(fn ($c) => [
            'id' => $c->id,
            'intitule' => $c->intitule,
            'description' => $c->description,
            'structure' => $c->structure_responsable,
            'tutelle' => $tutelles[$c->institution_tutelle_id] ?? null,
            'annee_debut' => $c->annee_debut,
            'annee_fin' => $c->annee_fin,
            'cout' => $this->nombre($c->cout_total_financement),
        ])->all();
    }

    /** Nœuds des arbres de résultats, avec les identifiants des indicateurs rattachés. */
    private function resultats(): array
    {
        $ids = $this->listeCadres()->keys()->map(fn ($i) => (int) $i)->all();
        if (! $ids) {
            return [];
        }
        $in = implode(',', $ids);
        $noeuds = DB::select("
            WITH RECURSIVE arbre AS (
                SELECT o.cadre_developpement_id AS cd, c.id, NULL::bigint AS parent, c.intitule, 0 AS profondeur
                FROM orientation_cadre_developpements o JOIN cadre_logiques c ON c.id = o.cadre_logique_id
                WHERE o.cadre_developpement_id IN ($in) AND o.deleted_on IS NULL AND c.deleted_on IS NULL
                UNION ALL
                SELECT a.cd, c.id, a.id::bigint, c.intitule, a.profondeur + 1
                FROM cadre_logiques c JOIN arbre a ON c.cadre_logique_id = a.id
                WHERE c.deleted_on IS NULL AND a.profondeur < 12
            )
            SELECT cd, id, parent, intitule, profondeur FROM arbre ORDER BY cd, profondeur, id");

        $liens = DB::table('cadre_mesure_resultats')->whereNull('deleted_on')
            ->whereIn('cadre_logique_id', array_column($noeuds, 'id'))
            ->orderBy('indicateur_id')->get(['cadre_logique_id', 'indicateur_id'])
            ->groupBy('cadre_logique_id');

        $lignes = [];
        foreach ($noeuds as $n) {
            $lignes[$n->cd . '-' . $n->id] = [
                'cadre' => (int) $n->cd,
                'id' => (int) $n->id,
                'parent' => $n->parent === null ? null : (int) $n->parent,
                'intitule' => $n->intitule,
                'indicateurs' => ($liens[$n->id] ?? collect())->pluck('indicateur_id')->map(fn ($i) => (int) $i)->unique()->values()->all(),
            ];
        }

        return $lignes;
    }

    /** Suivi des indicateurs : une ligne par (cadre, indicateur), cadres des projets compris. */
    private function suivi(): Collection
    {
        if (isset($this->memo['suivi'])) {
            return $this->memo['suivi'];
        }
        $cadres = $this->listeCadres()->keys();
        if ($this->peutLire('api.v1.projets.index')) {
            $cadres = $cadres->merge($this->listeProjets()->pluck('cadre_developpement_id')->filter());
        }

        return $this->memo['suivi'] = $this->tableauBord->indicateursDesCadres($cadres->unique()->values()->all());
    }

    private function indicateurs(): array
    {
        $suivi = $this->suivi();
        $fiches = DB::table('indicateurs')->whereIn('id', $suivi->pluck('id')->unique()->all())->get()->keyBy('id');

        $lignes = [];
        foreach ($suivi as $s) {
            $f = $fiches[$s->id] ?? null;
            $lignes[$s->cd . '-' . $s->id] = (array) $s + [
                'definition' => $f?->definition,
                'methode_calcul' => $f?->methode_calcul,
                'source' => $f?->source,
                'periodicite' => $f?->periodicite,
            ];
        }

        return $lignes;
    }

    private function valeurs(): array
    {
        $ids = $this->suivi()->pluck('id')->unique()->values()->all();
        if (! $ids) {
            return [];
        }

        $desagregations = DB::table('donnee_indicateur_desagregation as dd')
            ->join('donnee_indicateurs as d', 'd.id', '=', 'dd.donnee_indicateur_id')
            ->join('desagregations as g', 'g.id', '=', 'dd.desagregation_id')
            ->whereIn('d.indicateur_id', $ids)->whereNull('dd.deleted_on')->whereNull('g.deleted_on')
            ->orderBy('g.intitule')->get(['dd.donnee_indicateur_id as id', 'g.intitule'])
            ->groupBy('id');

        return DB::table('donnee_indicateurs as d')
            ->join('periodes as pe', 'pe.id', '=', 'd.periode_id')
            ->leftJoin('zones as z', 'z.id', '=', 'd.zone_id')
            ->leftJoin('source_indicateurs as s', 's.id', '=', 'd.source_indicateur_id')
            ->whereIn('d.indicateur_id', $ids)->whereNull('d.deleted_on')
            // Sans compte : ni valeurs rejetées, ni réalisations non validées.
            ->when($this->anonyme(), fn ($q) => $q->where('d.statut', '<>', 'rejete')
                ->where(fn ($w) => $w->where('d.nature_donnee_id', '<>', 2)->orWhere('d.statut', 'valide')))
            ->get(['d.id', 'd.indicateur_id', 'd.nature_donnee_id as nature', 'd.valeur', 'd.statut', 'd.commentaire_rejet',
                'pe.intitule as periode', 'z.intitule as zone', 's.intitule as source'])
            ->keyBy('id')
            ->map(fn ($v) => [
                'indicateur' => (int) $v->indicateur_id,
                'nature' => (int) $v->nature,
                'valeur' => $this->nombre($v->valeur),
                'texte' => is_numeric($v->valeur) ? null : $v->valeur,
                'statut' => $v->statut,
                'motif' => $this->anonyme() ? null : $v->commentaire_rejet,
                'periode' => $v->periode,
                'zone' => $v->zone,
                'source' => $v->source,
                'desagregation' => isset($desagregations[$v->id]) ? $desagregations[$v->id]->pluck('intitule')->implode(', ') : null,
            ])->all();
    }

    private function projets(): array
    {
        return $this->listeProjets()->map(fn ($p) => [
            'id' => (int) $p->id,
            'sigle' => $p->sigle,
            'intitule' => $p->intitule,
            'statut_id' => (int) $p->statut_projet_id,
            'statut' => $p->statut,
            'tutelle' => $p->tutelle,
            'secteur' => $p->secteur,
            'cadre' => $p->cadre_developpement_id,
            'cout' => (float) $p->cout,
            'plan' => (float) $p->plan,
            'depense' => (float) $p->depense,
            'budgetise' => (float) $p->budgetise,
            'debut' => $p->debut?->toDateString(),
            'fin' => $p->fin?->toDateString(),
            'temps' => $p->temps,
            'decaissement' => $p->decaissement,
            'execution_budget' => $p->execution_budget,
            'performance' => $p->perf,
            'completude' => $p->completude,
            'alerte_niveau' => $p->alerte[0] ?? null,
            'alerte' => $p->alerte[1] ?? null,
        ])->all();
    }

    private function fiches(): array
    {
        return $this->listeProjets()->map(function ($ligne) {
            $d = $this->tableauBord->detail($ligne);
            $p = $d['projet'];
            $id = (int) $ligne->id;

            return [
                'id' => $id,
                'contact' => $this->anonyme() ? null : $p->contact,
                'priorite' => $p->priorite,
                'cadre' => $p->cadre,
                'cadre_id' => $p->cadre_developpement_id,
                'date_signature' => $p->date_signature,
                'date_mise_en_vigueur' => $p->date_mise_en_vigueur,
                'date_prorogation' => $p->date_prorogation,
                'duree' => $p->duree,
                'zones' => $d['zones']->pluck('intitule')->sort()->values(),
                'reste' => $d['reste'],
                'par_source' => $d['source'],
                'par_nature' => $d['nature'],
                'par_bailleur' => $d['bailleur'],
                'annees' => $d['annees'],
                'composantes' => $d['composantes'],
                'activites' => $d['activites'],
                'nb_activites' => $d['nb_activites'],
                'nb_terminees' => $d['nb_terminees'],
                'alertes' => array_map(fn ($a) => ['niveau' => $a[0], 'texte' => $a[1]], $d['alertes']),
                'gouvernance' => $this->gouvernance($id, $p, $d),
            ];
        })->all();
    }

    private function gouvernance(int $projet, object $p, array $d): array
    {
        $lire = fn (string $table, string $colonne, array $valeurs) => DB::table($table)
            ->whereIn($colonne, $valeurs)->whereNull('deleted_on')->orderBy('id')->get();

        $pilotage = $lire('governance_pilotages', 'projet_id', [$projet])->last();
        $sessions = $lire('governance_pilotage_sessions', 'governance_pilotage_id', [$pilotage->id ?? 0]);
        $recoSessions = $lire('governance_pilotage_recommandations', 'governance_pilotage_session_id', $sessions->pluck('id')->all())
            ->groupBy('governance_pilotage_session_id');
        $audit = $lire('governance_audits', 'projet_id', [$projet])->last();
        $exercices = $lire('governance_audit_exercices', 'governance_audit_id', [$audit->id ?? 0]);
        $recoAudits = $lire('governance_audit_recommandations', 'governance_audit_exercice_id', $exercices->pluck('id')->all())
            ->groupBy('governance_audit_exercice_id');
        $problemes = $lire('governance_problemes', 'projet_id', [$projet]);
        $solutions = $lire('governance_solutions', 'governance_probleme_id', $problemes->pluck('id')->all())
            ->groupBy('governance_probleme_id');
        $recommandations = $lire('governance_recommandations', 'projet_id', [$projet]);

        $recos = fn ($liste) => collect($liste)->map(fn ($r) => ['libelle' => $r->libelle, 'realisee' => (bool) $r->est_realisee])->values();

        return [
            'organe_pilotage' => $pilotage->dispose_organe_pilotage ?? $p->dispose_organe_pilotage,
            'sessions_prevues' => $pilotage->nombre_sessions_prevues ?? null,
            'sessions_tenues' => $pilotage->nombre_sessions_tenues ?? null,
            'sessions' => $sessions->sortByDesc('date_session')->map(fn ($s) => [
                'date' => $s->date_session,
                'recommandations' => $recos($recoSessions[$s->id] ?? []),
            ])->values(),
            'annuel' => $d['pilotage_annee'] ? [
                'annee' => $d['pilotage_annee']->annee,
                'prevues' => $d['pilotage_annee']->nb_sessions_prevues,
                'tenues' => $d['pilotage_annee']->nb_sessions_tenues,
            ] : null,
            'comptes_audites' => $audit->comptes_audites ?? $p->a_audit_regulier,
            'nombre_audits' => $audit->nombre_audits_realises ?? null,
            'commentaire_audit' => $audit->commentaire ?? null,
            'exercices' => $exercices->sortByDesc('exercice_comptable')->map(fn ($e) => [
                'exercice' => $e->exercice_comptable,
                'sans_reserve' => $e->comptes_certifies_sans_reserves,
                'recommandations' => $recos($recoAudits[$e->id] ?? []),
            ])->values(),
            'problemes' => $problemes->map(fn ($pb) => [
                'libelle' => $pb->libelle,
                'solutions' => collect($solutions[$pb->id] ?? [])->pluck('libelle')->values(),
            ])->values(),
            'recommandations' => $recommandations->map(fn ($r) => ['destinataire' => $r->destinataire, 'libelle' => $r->libelle])->values(),
            'notes_problemes' => $p->problemes_rencontres,
            'notes_solutions' => $p->solutions_proposees,
            'notes_recommandations' => $p->recommandations,
        ];
    }

    private function nombre(mixed $v): ?float
    {
        return is_numeric($v) ? (float) $v : null;
    }
}
