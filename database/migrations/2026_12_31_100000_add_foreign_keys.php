<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Clés étrangères : ajoutées après la création de toutes les tables. */
return new class extends Migration
{
    /** [table, nom, définition] */
    private const CLES = [
        ['activite_zone', 'activite_zone_activite_id_fkey', 'FOREIGN KEY (activite_id) REFERENCES activites(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['activite_zone', 'activite_zone_zone_id_fkey', 'FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['activites', 'activites_cadre_logique_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['activites', 'activites_statut_activite_fkey', 'FOREIGN KEY (statut_activite_id) REFERENCES statut_activites(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['activites', 'activites_type_activite_fkey', 'FOREIGN KEY (type_activite_id) REFERENCES type_activites(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['alignement_strategiques', 'alignement_strategiques_cadre_developpement_id_fkey', 'FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['alignement_strategiques', 'alignement_strategiques_cadre_logique_id_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['api_tokens', 'api_tokens_user_id_fkey', 'FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE'],
        ['cadre_developpement_users', 'cadre_developpement_user_cadre_developpement_fkey', 'FOREIGN KEY (cadre_developpement) REFERENCES cadre_developpements(id)'],
        ['cadre_developpement_users', 'cadre_developpement_user_user_fkey', 'FOREIGN KEY (userr) REFERENCES users(id)'],
        ['cadre_developpement_users', 'cadre_developpement_user_user_id_fkey', 'FOREIGN KEY (user_id) REFERENCES users(id)'],
        ['cadre_developpements', 'cadre_developpements_type_cadre_developpement_id_fkey', 'FOREIGN KEY (type_cadre_developpement_id) REFERENCES type_cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cadre_developpements', 'fk_cadre_developpement_user', 'FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL'],
        ['cadre_developpements', 'fk_institution_tutelle_id_cadre_developpements', 'FOREIGN KEY (institution_tutelle_id) REFERENCES institution_tutelles(id) ON DELETE SET NULL'],
        ['cadre_mesure_resultats', 'cadre_mesure_resultat_cadre_logique_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cadre_mesure_resultats', 'cadre_mesure_resultat_indicateur_fkey', 'FOREIGN KEY (indicateur_id) REFERENCES indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_annuel_par_bailleurs', 'cd_financement_annuel_par_bailleurs_plan_financement_id_fkey', 'FOREIGN KEY (plan_financement_id) REFERENCES cd_financement_par_bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_annuel_par_bailleurs', 'cd_financement_annuel_par_bailleurs_statut_montant_financement_', 'FOREIGN KEY (statut_montant_financement_id) REFERENCES statut_montant_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_annuel_par_resultats', 'cd_financement_annuel_par_resultats_plan_financement_id_fkey', 'FOREIGN KEY (plan_financement_id) REFERENCES cd_financement_par_resultats(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_annuel_par_resultats', 'cd_financement_annuel_par_resultats_statut_montant_financement_', 'FOREIGN KEY (statut_montant_financement_id) REFERENCES statut_montant_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_par_bailleurs', 'cd_financement_par_bailleur_bailleur_id_fkey', 'FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_par_bailleurs', 'cd_financement_par_bailleur_cadre_developpement_id_fkey', 'FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_par_resultats', 'cd_financement_par_resultat_cadre_developpement_id_fkey', 'FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['cd_financement_par_resultats', 'cd_financement_par_resultat_cadre_logique_id_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['composante_produits', 'composante_produit_composante_fkey', 'FOREIGN KEY (composante_id) REFERENCES composantes(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['composante_produits', 'composante_produit_produit_fkey', 'FOREIGN KEY (produit_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['desagregation_indicateur', 'desagregation_fkey', 'FOREIGN KEY (desagregation_id) REFERENCES desagregations(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['desagregation_indicateur', 'indicateur_fkey', 'FOREIGN KEY (indicateur_id) REFERENCES indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['desagregations', 'desagregations_type_desagregation_fkey', 'FOREIGN KEY (type_desagregation_id) REFERENCES type_desagregations(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateur_desagregation', 'did_desagregation_fkey', 'FOREIGN KEY (desagregation_id) REFERENCES desagregations(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateur_desagregation', 'did_donnee_indicateur_fkey', 'FOREIGN KEY (donnee_indicateur_id) REFERENCES donnee_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateurs', 'donnee_indicateurs_commentaire_fkey', 'FOREIGN KEY (commentaire_valeur_indicateur_id) REFERENCES commentaire_valeur_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateurs', 'donnee_indicateurs_indicateur_fkey', 'FOREIGN KEY (indicateur_id) REFERENCES indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateurs', 'donnee_indicateurs_nature_donnee_fkey', 'FOREIGN KEY (nature_donnee_id) REFERENCES nature_donnees(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateurs', 'donnee_indicateurs_periode_fkey', 'FOREIGN KEY (periode_id) REFERENCES periodes(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateurs', 'donnee_indicateurs_source_fkey', 'FOREIGN KEY (source_indicateur_id) REFERENCES source_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateurs', 'donnee_indicateurs_unite_fkey', 'FOREIGN KEY (unite_indicateur_id) REFERENCES unite_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['donnee_indicateurs', 'donnee_indicateurs_zone_fkey', 'FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['gouvernance_audits', 'gouvernance_audits_projet_gouvernance_id_foreign', 'FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE'],
        ['gouvernance_problems', 'gouvernance_problems_projet_gouvernance_id_foreign', 'FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE'],
        ['gouvernance_recommendations', 'gouvernance_recommendations_projet_gouvernance_id_foreign', 'FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE'],
        ['gouvernance_sessions', 'gouvernance_sessions_projet_gouvernance_id_foreign', 'FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE'],
        ['governance_audit_exercices', 'governance_audit_exercices_governance_audit_id_foreign', 'FOREIGN KEY (governance_audit_id) REFERENCES governance_audits(id) ON DELETE CASCADE'],
        ['governance_audit_recommandations', 'governance_audit_recommandations_governance_audit_exercice_id_f', 'FOREIGN KEY (governance_audit_exercice_id) REFERENCES governance_audit_exercices(id) ON DELETE CASCADE'],
        ['governance_audits', 'governance_audits_projet_id_foreign', 'FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE'],
        ['governance_pilotage_recommandations', 'governance_pilotage_recommandations_governance_pilotage_session', 'FOREIGN KEY (governance_pilotage_session_id) REFERENCES governance_pilotage_sessions(id) ON DELETE CASCADE'],
        ['governance_pilotage_sessions', 'governance_pilotage_sessions_governance_pilotage_id_foreign', 'FOREIGN KEY (governance_pilotage_id) REFERENCES governance_pilotages(id) ON DELETE CASCADE'],
        ['governance_pilotages', 'governance_pilotages_projet_id_foreign', 'FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE'],
        ['governance_problemes', 'governance_problemes_projet_id_foreign', 'FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE'],
        ['governance_recommandations', 'governance_recommandations_projet_id_foreign', 'FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE'],
        ['governance_solutions', 'governance_solutions_governance_probleme_id_foreign', 'FOREIGN KEY (governance_probleme_id) REFERENCES governance_problemes(id) ON DELETE CASCADE'],
        ['hypothese_risques', 'hypothese_risque_cadre_logique_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['indicateurs', 'indicateur_type_indicateur_id_fkey', 'FOREIGN KEY (type_indicateur_id) REFERENCES type_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['orientation_cadre_developpements', 'orientation_cadre_developpements_cadre_developpement_id_fkey', 'FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['orientation_cadre_developpements', 'orientation_cadre_developpements_cadre_logique_id_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['permission_role', 'permission_role_permission_id_foreign', 'FOREIGN KEY (permission_id) REFERENCES permissions(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['permission_role', 'permission_role_role_id_foreign', 'FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['piece_jointe_activites', 'piece_jointes_activite_fkey', 'FOREIGN KEY (activite_id) REFERENCES activites(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['piece_jointe_produits', 'piece_jointes_produit_fkey', 'FOREIGN KEY (produit_id) REFERENCES produits(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['piece_jointes', 'fk_piece_jointes_cadre', 'FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['produit_zone', 'produit_zone_produit_id_fkey', 'FOREIGN KEY (produit_id) REFERENCES produits(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['produit_zone', 'produit_zone_zone_id_fkey', 'FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['produits', 'produits_cadre_logique_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['produits', 'produits_statut_produit_fkey', 'FOREIGN KEY (statut_produit_id) REFERENCES statut_produits(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['produits', 'produits_type_produit_fkey', 'FOREIGN KEY (type_produit_id) REFERENCES type_produits(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_bailleur', 'projet_bailleur_bailleur_id_fkey', 'FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_budget_annuels', 'projet_budget_annuel_plan_financement_id_fkey', 'FOREIGN KEY (plan_financement_id) REFERENCES projet_plan_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_cadre_logique', 'projet_cadre_logique_cadre_logique_id_fkey', 'FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_etude_disponible', 'projet_etude_disponible_etude_id_fkey', 'FOREIGN KEY (etude_id) REFERENCES etudes(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_etude_envisagee', 'projet_etude_envisagee_etude_id_fkey', 'FOREIGN KEY (etude_id) REFERENCES etudes(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_etude_envisagee', 'projet_etude_envisagee_source_financement_id_fkey', 'FOREIGN KEY (source_financement_id) REFERENCES source_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_financement_additionnels', 'fk_financement_additionnel_devise', 'FOREIGN KEY (devise_id) REFERENCES devises(id) ON DELETE SET NULL'],
        ['projet_financement_additionnels', 'fk_financement_additionnel_projet', 'FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE'],
        ['projet_gouvernances', 'projet_gouvernances_projet_id_foreign', 'FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE'],
        ['projet_pilotage_sessions', 'projet_pilotage_sessions_projet_pilotage_annee_id_foreign', 'FOREIGN KEY (projet_pilotage_annee_id) REFERENCES projet_pilotage_annees(id) ON DELETE CASCADE'],
        ['projet_plan_financements', 'projet_plan_financement_bailleur_id_fkey', 'FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_plan_financements', 'projet_plan_financement_categorie_depense_id_fkey', 'FOREIGN KEY (categorie_depense_id) REFERENCES categorie_depenses(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_plan_financements', 'projet_plan_financement_composante_id_fkey', 'FOREIGN KEY (composante_id) REFERENCES composantes(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_plan_financements', 'projet_plan_financement_nature_financement_id_fkey', 'FOREIGN KEY (nature_financement_id) REFERENCES nature_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_plan_financements', 'projet_plan_financement_source_financement_id_fkey', 'FOREIGN KEY (source_financement_id) REFERENCES source_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_plan_financements', 'projet_plan_financement_statut_financement_id_fkey', 'FOREIGN KEY (statut_financement_id) REFERENCES statut_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_population_cible', 'projet_population_population_cible_id_fkey', 'FOREIGN KEY (population_cible_id) REFERENCES population_cibles(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_prorogations', 'fk_projet_prorogations_projet', 'FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE'],
        ['projet_secteur', 'projet_secteur_secteur_id_fkey', 'FOREIGN KEY (secteur_id) REFERENCES secteurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projet_users', 'projet_user_user_fkey', 'FOREIGN KEY (userr) REFERENCES users(id)'],
        ['projet_users', 'projet_user_user_id_fkey', 'FOREIGN KEY (user_id) REFERENCES users(id)'],
        ['projet_zone', 'projet_zone_zone_id_fkey', 'FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projets', 'projet_devise_id_fkey', 'FOREIGN KEY (devise_id) REFERENCES devises(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projets', 'projet_user_id_fkey', 'FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL'],
        ['projets', 'projets_cadre_developpement_fkey', 'FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projets', 'projets_institution_tutelle_fkey', 'FOREIGN KEY (institution_tutelle_id) REFERENCES institution_tutelles(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projets', 'projets_priorite_fkey', 'FOREIGN KEY (priorite_id) REFERENCES priorites(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['projets', 'projets_statut_projet_fkey', 'FOREIGN KEY (statut_projet_id) REFERENCES statut_projets(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['recherche_financements', 'recherche_financement_bailleur_id_fkey', 'FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['recherche_financements', 'recherche_financement_nature_financement_id_fkey', 'FOREIGN KEY (nature_financement_id) REFERENCES nature_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['recherche_financements', 'recherche_financement_source_financement_id_fkey', 'FOREIGN KEY (source_financement_id) REFERENCES source_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['recherche_financements', 'recherche_financement_statut_financement_id_fkey', 'FOREIGN KEY (statut_financement_id) REFERENCES statut_financements(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['role_user', 'role_user_role_id_foreign', 'FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['role_user', 'role_user_user_id_foreign', 'FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['route_permissions', 'route_permissions_permission_id_foreign', 'FOREIGN KEY (permission_id) REFERENCES permissions(id) ON UPDATE CASCADE ON DELETE CASCADE'],
        ['users', 'fk_institution_tutelle_id_user', 'FOREIGN KEY (institution_tutelle_id) REFERENCES institution_tutelles(id) ON DELETE SET NULL'],
    ];

    public function up(): void
    {
        foreach (self::CLES as [$table, $nom, $definition]) {
            $existe = DB::selectOne('SELECT 1 FROM pg_constraint WHERE conname = ? AND conrelid = ?::regclass', [$nom, $table]);
            if (! $existe) {
                DB::statement("ALTER TABLE $table ADD CONSTRAINT $nom $definition");
            }
        }
    }

    public function down(): void
    {
        foreach (self::CLES as [$table, $nom]) {
            DB::statement("ALTER TABLE IF EXISTS $table DROP CONSTRAINT IF EXISTS $nom");
        }
    }
};
