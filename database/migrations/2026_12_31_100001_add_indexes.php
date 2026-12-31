<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Unicité (limitée aux lignes non supprimées) et index de performance. */
return new class extends Migration
{
    private const UNICITES = [
        ['activite_zone', 'activite_zone_unique', 'UNIQUE (id)'],
        ['alignement_strategiques', 'alignement_strategiques_unique', 'UNIQUE (id)'],
        ['api_tokens', 'api_tokens_empreinte_key', 'UNIQUE (empreinte)'],
        ['donnee_indicateur_desagregation', 'donnee_indicateur_desagregation_unique', 'UNIQUE (id)'],
        ['donnee_indicateurs', 'donnee_indicateurs_id_unique', 'UNIQUE (id)'],
        ['failed_jobs', 'failed_jobs_uuid_unique', 'UNIQUE (uuid)'],
        ['produit_zone', 'produit_zone_unique', 'UNIQUE (id)'],
        ['projet_bailleur', 'projet_bailleur_unique', 'UNIQUE (id)'],
        ['projet_cadre_logique', 'projet_cadre_logique_unique', 'UNIQUE (id)'],
        ['projet_etude_disponible', 'projet_etude_disponible_unique', 'UNIQUE (id)'],
        ['projet_etude_envisagee', 'projet_etude_envisagee_unique', 'UNIQUE (id)'],
        ['projet_gouvernances', 'projet_gouvernances_projet_id_unique', 'UNIQUE (projet_id)'],
        ['projet_secteur', 'projet_secteur_unique', 'UNIQUE (id)'],
        ['projet_zone', 'projet_zone_unique', 'UNIQUE (id)'],
    ];

    private const INDEX = [
        'CREATE UNIQUE INDEX IF NOT EXISTS bailleurs_intitule_unique ON bailleurs (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS cadre_developpement_user_cadre_developpement_user_key ON cadre_developpement_users (cadre_developpement, userr) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS cadre_mesure_resultat_unique ON cadre_mesure_resultats (indicateur_id, cadre_logique_id) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS categorie_depenses_intitule_unique ON categorie_depenses (intitule) WHERE (deleted_on IS NULL)',
        'CREATE INDEX IF NOT EXISTS cd_financement_annuel_par_bailleurs_unique_active ON cd_financement_annuel_par_bailleurs (plan_financement_id, annee, statut_montant_financement_id)',
        'CREATE INDEX IF NOT EXISTS cd_financement_annuel_par_resultats_unique_active ON cd_financement_annuel_par_resultats (plan_financement_id, annee, statut_montant_financement_id)',
        'CREATE INDEX IF NOT EXISTS cd_financement_par_bailleurs_unique_active ON cd_financement_par_bailleurs (cadre_developpement_id, bailleur_id)',
        'CREATE INDEX IF NOT EXISTS cd_financement_par_resultats_unique_active ON cd_financement_par_resultats (cadre_developpement_id, cadre_logique_id)',
        'CREATE UNIQUE INDEX IF NOT EXISTS commentaire_valeur_indicateurs_intitule_unique ON commentaire_valeur_indicateurs (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS composante_produit_unique ON composante_produits (produit_id, composante_id) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS desagregation_indicateur_unique ON desagregation_indicateur (desagregation_id, indicateur_id) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS desagregations_intitule_unique ON desagregations (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS devises_intitule_unique ON devises (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS donnee_indicateurs_cle_active ON donnee_indicateurs (nature_donnee_id, indicateur_id, zone_id, periode_id, source_indicateur_id, unite_indicateur_id, commentaire_valeur_indicateur_id, desagregation_cle) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS etudes_intitule_unique ON etudes (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS governance_audits_projet_id_unique ON governance_audits (projet_id) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS governance_pilotages_projet_id_unique ON governance_pilotages (projet_id) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS institution_tutelles_intitule_unique ON institution_tutelles (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS intitule_unique ON indicateurs (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS nature_donnees_intitule_unique ON nature_donnees (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS nature_financements_intitule_unique ON nature_financements (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS periodes_intitule_unique ON periodes (intitule) WHERE (deleted_on IS NULL)',
        'CREATE INDEX IF NOT EXISTS permissions_module_index ON permissions (module)',
        'CREATE UNIQUE INDEX IF NOT EXISTS permissions_name_unique ON permissions (name) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS population_cibles_intitule_unique ON population_cibles (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS priorites_intitule_unique ON priorites (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS projet_audits_exercices_projet_id_exercice_unique ON projet_audits_exercices (projet_id, exercice) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS projet_budget_annuel_unique ON projet_budget_annuels (plan_financement_id, annee, statut_budget_id) WHERE (deleted_on IS NULL)',
        'CREATE INDEX IF NOT EXISTS projet_budget_annuels_unique_active ON projet_budget_annuels (plan_financement_id, annee, statut_budget_id)',
        'CREATE UNIQUE INDEX IF NOT EXISTS projet_pilotage_annees_projet_id_annee_unique ON projet_pilotage_annees (projet_id, annee) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS projet_plan_financement_unique ON projet_plan_financements (projet_id, composante_id, source_financement_id, bailleur_id, statut_financement_id, nature_financement_id, categorie_depense_id) WHERE (deleted_on IS NULL)',
        'CREATE INDEX IF NOT EXISTS projet_plan_financements_unique_active ON projet_plan_financements (projet_id, composante_id, source_financement_id, bailleur_id, statut_financement_id, nature_financement_id, categorie_depense_id)',
        'CREATE UNIQUE INDEX IF NOT EXISTS projet_user_projet_user_key ON projet_users (projet, userr) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS roles_name_unique ON roles (name) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS route_permissions_route_key_unique ON route_permissions (route_key) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS secteurs_intitule_unique ON secteurs (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS source_financements_intitule_unique ON source_financements (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS source_indicateurs_intitule_unique ON source_indicateurs (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS statut_activites_intitule_unique ON statut_activites (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS statut_budgets_intitule_unique ON statut_budgets (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS statut_financements_intitule_unique ON statut_financements (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS statut_montant_financements_intitule_unique ON statut_montant_financements (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS statut_produits_intitule_unique ON statut_produits (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS statut_projets_intitule_unique ON statut_projets (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS type_activites_intitule_unique ON type_activites (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS type_cadre_developpements_intitule_unique ON type_cadre_developpements (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS type_desagregations_intitule_unique ON type_desagregations (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS type_indicateurs_intitule_unique ON type_indicateurs (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS type_produits_intitule_unique ON type_produits (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS unite_indicateurs_intitule_unique ON unite_indicateurs (intitule) WHERE (deleted_on IS NULL)',
        'CREATE UNIQUE INDEX IF NOT EXISTS users_email_unique ON users (email) WHERE (deleted_on IS NULL)',
        'CREATE INDEX IF NOT EXISTS idx_sn_projets_institution ON projets (institution_tutelle_id) WHERE deleted_on IS NULL',
        'CREATE INDEX IF NOT EXISTS idx_sn_pba_financement_statut ON projet_budget_annuels (plan_financement_id, statut_budget_id) INCLUDE (montant)',
        'CREATE INDEX IF NOT EXISTS idx_sn_projet_zone_projet ON projet_zone (projet_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_di_periode ON donnee_indicateurs (periode_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_di_statut_created ON donnee_indicateurs (statut, created_at)',
        'CREATE INDEX IF NOT EXISTS idx_sn_did_donnee ON donnee_indicateur_desagregation (donnee_indicateur_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_ocd_cadre ON orientation_cadre_developpements (cadre_developpement_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_cdfb_cadre ON cd_financement_par_bailleurs (cadre_developpement_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_cdfab_financement_statut ON cd_financement_annuel_par_bailleurs (plan_financement_id, statut_montant_financement_id) INCLUDE (montant)',
        'CREATE INDEX IF NOT EXISTS idx_sn_zones_parent ON zones (zone_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_role_user ON role_user (user_id, role_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_permission_role ON permission_role (role_id, permission_id)',
        'CREATE INDEX IF NOT EXISTS idx_sn_permissions_name ON permissions (name)',
    ];

    public function up(): void
    {
        foreach (self::UNICITES as [$table, $nom, $definition]) {
            if (! DB::selectOne('SELECT 1 FROM pg_class WHERE relname = ?', [$nom])) {
                DB::statement("ALTER TABLE $table ADD CONSTRAINT $nom $definition");
            }
        }
        foreach (self::INDEX as $sql) {
            DB::statement($sql);
        }
    }

    public function down(): void
    {
        foreach (self::UNICITES as [$table, $nom]) {
            DB::statement("ALTER TABLE IF EXISTS $table DROP CONSTRAINT IF EXISTS $nom");
        }
        foreach (self::INDEX as $sql) {
            preg_match('/IF NOT EXISTS (\w+)/', $sql, $m);
            DB::statement("DROP INDEX IF EXISTS {$m[1]}");
        }
    }
};
