<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Index de performance SysNISE (PostgreSQL).
 *
 * Pourquoi : PostgreSQL n'indexe PAS automatiquement les colonnes de clés étrangères. Le schéma d'origine
 * (db/script_ok.sql) ne comporte que 6 index (tous « uniques partiels »), donc la plupart des jointures et
 * filtres du tableau de bord, des pages de financement et de la saisie des indicateurs lisent les tables en entier.
 *
 * Sécurité :
 *  - CREATE INDEX CONCURRENTLY : ne bloque pas les écritures pendant la création (d'où $withinTransaction = false) ;
 *  - IF NOT EXISTS : la migration peut être rejouée sans erreur ;
 *  - chaque index n'est créé que si la table ET toutes les colonnes existent (sinon il est ignoré et journalisé) ;
 *  - aucun index UNIQUE n'est créé ici (des doublons existants feraient échouer la migration).
 *
 * Retour arrière : php artisan migrate:rollback --step=1
 */
return new class extends Migration
{
    /** Obligatoire pour CREATE INDEX CONCURRENTLY */
    public $withinTransaction = false;

    /**
     * [nom, table, colonnes, condition partielle (WHERE) ou null, colonnes INCLUDE ou []]
     * Les index « partiels » (WHERE deleted_on IS NULL) ne servent que si la requête filtre sur deleted_on.
     */
    private function indexes(): array
    {
        return [
            // --- Projets / financement (tableau de bord, pages de financement, liste des projets)
            ['idx_sn_projets_institution',        'projets', ['institution_tutelle_id'], 'deleted_on IS NULL', []],
            ['idx_sn_projets_statut',             'projets', ['statut_projet_id'],       'deleted_on IS NULL', []],
            ['idx_sn_ppf_projet',                 'projet_plan_financements', ['projet_id'],  null, []],
            ['idx_sn_ppf_bailleur',               'projet_plan_financements', ['bailleur_id'], null, []],
            // Somme des budgets par financement et par statut (index « couvrant » : pas d'accès à la table)
            ['idx_sn_pba_financement_statut',     'projet_budget_annuels', ['plan_financement_id', 'statut_budget_id'], null, ['montant']],
            ['idx_sn_projet_secteur_projet',      'projet_secteur', ['projet_id'],  null, []],
            ['idx_sn_projet_secteur_secteur',     'projet_secteur', ['secteur_id'], null, []],
            ['idx_sn_projet_zone_projet',         'projet_zone', ['projet_id'], null, []],
            ['idx_sn_projet_zone_zone',           'projet_zone', ['zone_id'],   null, []],
            ['idx_sn_projet_users_projet',        'projet_users', ['projet'], null, []],
            ['idx_sn_projet_users_userr',         'projet_users', ['userr'],  null, []],

            // --- Indicateurs et données (saisie, validation, extraction, import Excel)
            // Clé métier utilisée par updateOrCreate (saisie matricielle + import) ; couvre aussi les filtres par indicateur
            ['idx_sn_di_cle_metier', 'donnee_indicateurs',
                ['indicateur_id', 'zone_id', 'periode_id', 'nature_donnee_id', 'source_indicateur_id', 'unite_indicateur_id', 'commentaire_valeur_indicateur_id'], null, []],
            ['idx_sn_di_periode',                 'donnee_indicateurs', ['periode_id'], null, []],
            ['idx_sn_di_statut_created',          'donnee_indicateurs', ['statut', 'created_at'], null, []],
            ['idx_sn_did_donnee',                 'donnee_indicateur_desagregation', ['donnee_indicateur_id'], null, []],
            ['idx_sn_did_desagregation',          'donnee_indicateur_desagregation', ['desagregation_id'],    null, []],

            // --- Cadres de développement / cadre logique (arborescences, chemin complet)
            ['idx_sn_cl_parent',                  'cadre_logiques', ['cadre_logique_id'], null, []],
            ['idx_sn_ocd_cadre',                  'orientation_cadre_developpements', ['cadre_developpement_id'], null, []],
            ['idx_sn_ocd_logique',                'orientation_cadre_developpements', ['cadre_logique_id'],       null, []],
            ['idx_sn_cd_type',                    'cadre_developpements', ['type_cadre_developpement_id'], 'deleted_on IS NULL', []],
            ['idx_sn_cdfb_cadre',                 'cd_financement_par_bailleurs', ['cadre_developpement_id'], null, []],
            ['idx_sn_cdfab_financement_statut',   'cd_financement_annuel_par_bailleurs', ['plan_financement_id', 'statut_montant_financement_id'], null, ['montant']],

            // --- Zones, utilisateurs, permissions (vérifiées à CHAQUE requête par le middleware)
            ['idx_sn_zones_parent',               'zones', ['zone_id'], null, []],
            ['idx_sn_zones_niveau',               'zones', ['niveau'],  null, []],
            ['idx_sn_users_institution',          'users', ['institution_tutelle_id'], null, []],
            ['idx_sn_role_user',                  'role_user', ['user_id', 'role_id'], null, []],
            ['idx_sn_permission_role',            'permission_role', ['role_id', 'permission_id'], null, []],
            ['idx_sn_permissions_name',           'permissions', ['name'], null, []],
        ];
    }

    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return; // ces index ciblent PostgreSQL (INCLUDE, CONCURRENTLY, index partiels)
        }

        foreach ($this->indexes() as [$name, $table, $columns, $where, $include]) {
            if (!Schema::hasTable($table)) {
                Log::info("[index] table absente, ignoré : {$table} ({$name})");
                continue;
            }
            $missing = array_filter(array_merge($columns, $include), fn ($c) => !Schema::hasColumn($table, $c));
            if ($missing) {
                Log::info("[index] colonne(s) absente(s) sur {$table} : " . implode(',', $missing) . " — {$name} ignoré");
                continue;
            }

            $sql = 'CREATE INDEX CONCURRENTLY IF NOT EXISTS ' . $name . ' ON ' . $table
                 . ' (' . implode(', ', $columns) . ')'
                 . ($include ? ' INCLUDE (' . implode(', ', $include) . ')' : '')
                 . ($where ? ' WHERE ' . $where : '');

            DB::statement($sql);
        }

        // Met à jour les statistiques du planificateur pour que les index soient utilisés immédiatement
        foreach (array_unique(array_column($this->indexes(), 1)) as $table) {
            if (Schema::hasTable($table)) {
                DB::statement('ANALYZE ' . $table);
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }
        foreach ($this->indexes() as [$name]) {
            DB::statement('DROP INDEX CONCURRENTLY IF EXISTS ' . $name);
        }
    }
};
