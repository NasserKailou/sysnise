<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Suppression logique en cascade : supprimer un élément supprime aussi ses enfants. */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION sn_suppression_en_cascade() RETURNS trigger LANGUAGE plpgsql AS $$
DECLARE i int := 0;
BEGIN
  WHILE i < TG_NARGS LOOP
    EXECUTE format('UPDATE public.%I SET deleted_on = $1 WHERE %I = $2 AND deleted_on IS NULL', TG_ARGV[i], TG_ARGV[i + 1])
      USING NEW.deleted_on, NEW.id;
    i := i + 2;
  END LOOP;
  RETURN NULL;
END $$;

-- Les résultats de premier niveau sont reliés au cadre par la table d'orientation
CREATE OR REPLACE FUNCTION sn_suppression_resultats_du_cadre() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  UPDATE cadre_logiques SET deleted_on = NEW.deleted_on
  WHERE deleted_on IS NULL AND id IN (SELECT cadre_logique_id FROM orientation_cadre_developpements
                                      WHERE cadre_developpement_id = NEW.id AND deleted_on IS NULL);
  RETURN NEW;
END $$;

DO $$
DECLARE r record;
BEGIN
  FOR r IN SELECT * FROM (VALUES
    ('cadre_developpements', 'orientation_cadre_developpements,cadre_developpement_id,alignement_strategiques,cadre_developpement_id,cd_financement_par_bailleurs,cadre_developpement_id,cd_financement_par_resultats,cadre_developpement_id,piece_jointes,cadre_developpement_id,cadre_developpement_users,cadre_developpement'),
    ('cadre_logiques', 'cadre_logiques,cadre_logique_id,cadre_mesure_resultats,cadre_logique_id,hypothese_risques,cadre_logique_id,activites,cadre_logique_id,composante_produits,produit_id,produits,cadre_logique_id,orientation_cadre_developpements,cadre_logique_id,projet_cadre_logique,cadre_logique_id,alignement_strategiques,cadre_logique_id,cd_financement_par_resultats,cadre_logique_id'),
    ('projets', 'composantes,projet_id,projet_plan_financements,projet_id,recherche_financements,projet_id,projet_bailleur,projet_id,projet_secteur,projet_id,projet_zone,projet_id,projet_cadre_logique,projet_id,projet_etude_disponible,projet_id,projet_etude_envisagee,projet_id,projet_population_cible,projet_id,projet_users,projet,projet_prorogations,projet_id,projet_financement_additionnels,projet_id,cloture_projets,projet_id,projet_rapports,projet_id,projet_audits_exercices,projet_id,projet_pilotage_annees,projet_id,piece_jointe_projets,projet_id,governance_audits,projet_id,governance_pilotages,projet_id,governance_problemes,projet_id,governance_recommandations,projet_id'),
    ('composantes', 'composantes,composante_id,composante_produits,composante_id,projet_plan_financements,composante_id'),
    ('projet_plan_financements', 'projet_budget_annuels,plan_financement_id'),
    ('cd_financement_par_bailleurs', 'cd_financement_annuel_par_bailleurs,plan_financement_id'),
    ('cd_financement_par_resultats', 'cd_financement_annuel_par_resultats,plan_financement_id'),
    ('indicateurs', 'cadre_mesure_resultats,indicateur_id,desagregation_indicateur,indicateur_id,donnee_indicateurs,indicateur_id'),
    ('donnee_indicateurs', 'donnee_indicateur_desagregation,donnee_indicateur_id'),
    ('activites', 'piece_jointe_activites,activite_id,activite_zone,activite_id'),
    ('produits', 'piece_jointe_produits,produit_id,produit_zone,produit_id'),
    ('governance_audits', 'governance_audit_exercices,governance_audit_id'),
    ('governance_audit_exercices', 'governance_audit_recommandations,governance_audit_exercice_id'),
    ('governance_pilotages', 'governance_pilotage_sessions,governance_pilotage_id'),
    ('governance_pilotage_sessions', 'governance_pilotage_recommandations,governance_pilotage_session_id'),
    ('governance_problemes', 'governance_solutions,governance_probleme_id'),
    ('projet_pilotage_annees', 'projet_pilotage_sessions,projet_pilotage_annee_id'),
    ('roles', 'role_user,role_id,permission_role,role_id'),
    ('permissions', 'permission_role,permission_id')
  ) AS v(parent, enfants)
  LOOP
    EXECUTE format('DROP TRIGGER IF EXISTS sn_cascade ON public.%I', r.parent);
    EXECUTE format('CREATE TRIGGER sn_cascade AFTER UPDATE OF deleted_on ON public.%I FOR EACH ROW
                    WHEN (OLD.deleted_on IS NULL AND NEW.deleted_on IS NOT NULL)
                    EXECUTE FUNCTION sn_suppression_en_cascade(%s)',
                   r.parent, (SELECT string_agg(quote_literal(x), ',') FROM unnest(string_to_array(r.enfants, ',')) x));
  END LOOP;
END $$;

DROP TRIGGER IF EXISTS sn_cascade_0_resultats ON cadre_developpements;
CREATE TRIGGER sn_cascade_0_resultats BEFORE UPDATE OF deleted_on ON cadre_developpements FOR EACH ROW
  WHEN (OLD.deleted_on IS NULL AND NEW.deleted_on IS NOT NULL)
  EXECUTE FUNCTION sn_suppression_resultats_du_cadre();
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP FUNCTION IF EXISTS sn_suppression_en_cascade() CASCADE;
            DROP FUNCTION IF EXISTS sn_suppression_resultats_du_cadre() CASCADE;');
    }
};
