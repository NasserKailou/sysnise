-- =====================================================================
--  SysNISE - mise à jour de la base (PostgreSQL 14+)
--  Ré-exécutable sans risque. Aucune donnée n'est effacée.
--
--  AVANT : sauvegarder la base
--    pg_dump -U postgres -Fc sysnise > sysnise_avant_mise_a_jour.dump
--  EXECUTION :
--    psql -U postgres -d sysnise -v ON_ERROR_STOP=1 -f mise_a_jour.sql
-- =====================================================================
BEGIN;
SET client_min_messages = warning;

-- 1. Colonne « deleted_on » sur toutes les tables métier --------------
DO $$
DECLARE t text;
BEGIN
  FOR t IN
    SELECT tablename FROM pg_tables
    WHERE schemaname = 'public'
      AND tablename NOT IN ('cache','cache_locks','failed_jobs','job_batches','jobs','migrations',
                            'password_reset_tokens','sessions','api_tokens')
      AND tablename NOT LIKE 'gouvernance\_%' AND tablename <> 'projet_gouvernances'
  LOOP
    EXECUTE format('ALTER TABLE public.%I ADD COLUMN IF NOT EXISTS deleted_on timestamp(0) without time zone', t);
  END LOOP;
END $$;

-- 2. Valeurs d'indicateurs : la désagrégation fait partie de l'identité --
--    (sans cela, la saisie « Femmes » écrasait la saisie « Hommes »)
ALTER TABLE donnee_indicateurs ADD COLUMN IF NOT EXISTS desagregation_cle text NOT NULL DEFAULT '';

UPDATE donnee_indicateurs d SET desagregation_cle = s.cle
FROM (SELECT donnee_indicateur_id, string_agg(desagregation_id::text, '_' ORDER BY desagregation_id) AS cle
      FROM donnee_indicateur_desagregation WHERE deleted_on IS NULL GROUP BY donnee_indicateur_id) s
WHERE s.donnee_indicateur_id = d.id AND d.desagregation_cle = '';

DO $$
BEGIN
  IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'donnee_indicateur_pkey' AND conrelid = 'donnee_indicateurs'::regclass) THEN
    ALTER TABLE donnee_indicateurs DROP CONSTRAINT donnee_indicateur_pkey;
    ALTER TABLE donnee_indicateurs ADD CONSTRAINT donnee_indicateurs_pkey PRIMARY KEY (id);
  END IF;
END $$;

CREATE UNIQUE INDEX IF NOT EXISTS donnee_indicateurs_cle_active ON donnee_indicateurs
  (nature_donnee_id, indicateur_id, zone_id, periode_id, source_indicateur_id, unite_indicateur_id,
   commentaire_valeur_indicateur_id, desagregation_cle) WHERE deleted_on IS NULL;

-- 3. Unicité limitée aux lignes non supprimées ------------------------
--    (on peut recréer un libellé qui a été supprimé)
DO $$
DECLARE c record;
BEGIN
  FOR c IN
    SELECT con.conname, rel.relname,
           (SELECT string_agg(quote_ident(a.attname), ', ' ORDER BY k.ord)
              FROM unnest(con.conkey) WITH ORDINALITY k(attnum, ord)
              JOIN pg_attribute a ON a.attrelid = con.conrelid AND a.attnum = k.attnum) AS colonnes
    FROM pg_constraint con
    JOIN pg_class rel ON rel.oid = con.conrelid
    WHERE con.contype = 'u' AND con.connamespace = 'public'::regnamespace
      AND EXISTS (SELECT 1 FROM information_schema.columns i WHERE i.table_schema='public'
                  AND i.table_name = rel.relname AND i.column_name = 'deleted_on')
      -- on conserve les unicités utilisées par une clé étrangère et celles sur « id »
      AND NOT EXISTS (SELECT 1 FROM pg_constraint f WHERE f.contype = 'f' AND f.conindid = con.conindid)
      AND NOT (array_length(con.conkey, 1) = 1 AND EXISTS (SELECT 1 FROM pg_attribute a
               WHERE a.attrelid = con.conrelid AND a.attnum = con.conkey[1] AND a.attname = 'id'))
  LOOP
    EXECUTE format('ALTER TABLE public.%I DROP CONSTRAINT %I', c.relname, c.conname);
    EXECUTE format('CREATE UNIQUE INDEX %I ON public.%I (%s) WHERE deleted_on IS NULL', c.conname, c.relname, c.colonnes);
  END LOOP;
END $$;

-- 5. Suppression logique en cascade -----------------------------------
--    Quand un élément est supprimé, ses éléments enfants le sont aussi.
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

-- 6. Vues : les lignes supprimées n'apparaissent plus ------------------
CREATE OR REPLACE VIEW view_cadre_logique AS
WITH RECURSIVE arborescence AS (
  SELECT 'cd_'::text || cd.id AS id, cd.intitule, NULL::text AS parent_id, 0 AS niveau, cd.id AS cadre_developpement_id
    FROM cadre_developpements cd WHERE cd.deleted_on IS NULL
  UNION ALL
  SELECT cl.id::text, cl.intitule, 'cd_'::text || ocd.cadre_developpement_id, 1, ocd.cadre_developpement_id
    FROM orientation_cadre_developpements ocd
    JOIN cadre_logiques cl ON cl.id = ocd.cadre_logique_id AND cl.deleted_on IS NULL
    JOIN cadre_developpements cd ON cd.id = ocd.cadre_developpement_id AND cd.deleted_on IS NULL
   WHERE ocd.deleted_on IS NULL
  UNION ALL
  SELECT cl.id::text, cl.intitule, cl.cadre_logique_id::text, a.niveau + 1, a.cadre_developpement_id
    FROM cadre_logiques cl JOIN arborescence a ON cl.cadre_logique_id::text = a.id
   WHERE a.niveau >= 1 AND cl.deleted_on IS NULL
)
SELECT id, intitule, parent_id, niveau, cadre_developpement_id FROM arborescence ORDER BY niveau, id;

CREATE OR REPLACE VIEW view_cadre_logique_des_cadres_strategiques AS
WITH RECURSIVE arborescence AS (
  SELECT 'cd_'::text || cd.id AS id, cd.intitule, NULL::text AS parent_id, 0 AS niveau, cd.id AS cadre_developpement_id
    FROM cadre_developpements cd WHERE cd.type_cadre_developpement_id = 1 AND cd.deleted_on IS NULL
  UNION ALL
  SELECT cl.id::text, cl.intitule, 'cd_'::text || ocd.cadre_developpement_id, 1, ocd.cadre_developpement_id
    FROM orientation_cadre_developpements ocd
    JOIN cadre_logiques cl ON cl.id = ocd.cadre_logique_id AND cl.deleted_on IS NULL
    JOIN cadre_developpements cd ON cd.id = ocd.cadre_developpement_id AND cd.deleted_on IS NULL
   WHERE ocd.deleted_on IS NULL
  UNION ALL
  SELECT cl.id::text, cl.intitule, cl.cadre_logique_id::text, a.niveau + 1, a.cadre_developpement_id
    FROM cadre_logiques cl JOIN arborescence a ON cl.cadre_logique_id::text = a.id
   WHERE a.niveau >= 1 AND cl.deleted_on IS NULL
)
SELECT id, intitule, parent_id, niveau, cadre_developpement_id FROM arborescence ORDER BY niveau, id;

CREATE OR REPLACE VIEW view_cmr AS
WITH RECURSIVE nodes AS (
  SELECT cd.id AS cadre_id, cd.intitule, NULL::bigint AS parent_id, 1 AS niveau, cd.id AS cadre_developpement_id
    FROM cadre_developpements cd WHERE cd.deleted_on IS NULL
  UNION ALL
  SELECT cl.id, cl.intitule, ocd.cadre_developpement_id, 2, ocd.cadre_developpement_id
    FROM orientation_cadre_developpements ocd
    JOIN cadre_logiques cl ON cl.id = ocd.cadre_logique_id AND cl.deleted_on IS NULL
    JOIN cadre_developpements cd ON cd.id = ocd.cadre_developpement_id AND cd.deleted_on IS NULL
   WHERE ocd.deleted_on IS NULL
  UNION ALL
  SELECT c.id, c.intitule, c.cadre_logique_id, n_1.niveau + 1, n_1.cadre_developpement_id
    FROM cadre_logiques c JOIN nodes n_1 ON c.cadre_logique_id = n_1.cadre_id AND n_1.niveau >= 2
   WHERE c.deleted_on IS NULL
)
SELECT n.cadre_developpement_id, n.cadre_id, n.intitule AS cadre_intitule, n.parent_id, n.niveau,
       i.id AS indicateur_id, i.intitule AS indicateur_intitule, di.valeur, z.intitule AS zone_intitule,
       u.intitule AS unite_intitule, s.intitule AS source_intitule, nd.intitule AS nature_donnee_intitule,
       p.intitule AS periode_intitule, string_agg(DISTINCT dsg.intitule::text, ', '::text) AS desagregations
  FROM nodes n
  LEFT JOIN cadre_mesure_resultats cmr ON cmr.cadre_logique_id = n.cadre_id AND cmr.deleted_on IS NULL
  LEFT JOIN indicateurs i ON i.id = cmr.indicateur_id AND i.deleted_on IS NULL
  LEFT JOIN donnee_indicateurs di ON di.indicateur_id = i.id AND di.deleted_on IS NULL
  LEFT JOIN zones z ON z.id = di.zone_id
  LEFT JOIN unite_indicateurs u ON u.id = di.unite_indicateur_id
  LEFT JOIN source_indicateurs s ON s.id = di.source_indicateur_id
  LEFT JOIN nature_donnees nd ON nd.id = di.nature_donnee_id
  LEFT JOIN periodes p ON p.id = di.periode_id
  LEFT JOIN donnee_indicateur_desagregation did ON did.donnee_indicateur_id = di.id AND did.deleted_on IS NULL
  LEFT JOIN desagregations dsg ON dsg.id = did.desagregation_id
 WHERE n.niveau >= 2
 GROUP BY n.cadre_developpement_id, n.cadre_id, n.intitule, n.parent_id, n.niveau, i.id, i.intitule, di.id, di.valeur,
          z.intitule, u.intitule, s.intitule, nd.intitule, p.intitule
 ORDER BY n.cadre_developpement_id, n.parent_id NULLS FIRST, n.cadre_id, i.id;

CREATE OR REPLACE VIEW view_extraction_donnees AS
SELECT di.id, di.nature_donnee_id, nd.intitule AS nature_donnee_intitule, di.indicateur_id, i.intitule AS indicateur_intitule,
       di.zone_id, z.intitule AS zone_intitule, di.source_indicateur_id, si.intitule AS source_indicateur_intitule,
       di.unite_indicateur_id, ui.intitule AS unite_indicateur_intitule, di.commentaire_valeur_indicateur_id,
       cvi.intitule AS commentaire_intitule, di.periode_id, p.intitule AS periode_intitule, di.valeur,
       string_agg(DISTINCT d.id::text, ', '::text) AS desagregation_ids,
       string_agg(DISTINCT d.intitule::text, ', '::text) AS desagregations
  FROM donnee_indicateurs di
  LEFT JOIN nature_donnees nd ON di.nature_donnee_id = nd.id
  LEFT JOIN indicateurs i ON di.indicateur_id = i.id
  LEFT JOIN zones z ON di.zone_id = z.id
  LEFT JOIN periodes p ON di.periode_id = p.id
  LEFT JOIN source_indicateurs si ON di.source_indicateur_id = si.id
  LEFT JOIN unite_indicateurs ui ON di.unite_indicateur_id = ui.id
  LEFT JOIN commentaire_valeur_indicateurs cvi ON di.commentaire_valeur_indicateur_id = cvi.id
  LEFT JOIN donnee_indicateur_desagregation did ON di.id = did.donnee_indicateur_id AND did.deleted_on IS NULL
  LEFT JOIN desagregations d ON did.desagregation_id = d.id
 WHERE di.deleted_on IS NULL
 GROUP BY di.id, nd.intitule, i.intitule, z.intitule, si.intitule, ui.intitule, cvi.intitule, p.intitule
 ORDER BY i.intitule, z.intitule, p.intitule;

-- 7. Jetons d'accès des applications mobiles (API) ---------------------
CREATE TABLE IF NOT EXISTS api_tokens (
  id           bigserial PRIMARY KEY,
  user_id      bigint NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  appareil     varchar(120) NOT NULL,
  empreinte    char(64) NOT NULL UNIQUE,
  dernier_usage timestamp(0) without time zone,
  expire_le    timestamp(0) without time zone NOT NULL,
  created_at   timestamp(0) without time zone,
  updated_at   timestamp(0) without time zone
);

-- Coûts : « integer » plafonne à 2,1 milliards de FCFA, insuffisant
ALTER TABLE produits  ALTER COLUMN cout_prevu TYPE bigint, ALTER COLUMN cout_realisation TYPE bigint;
ALTER TABLE activites ALTER COLUMN cout_prevu TYPE bigint, ALTER COLUMN cout_realisation TYPE bigint;

-- Routes désormais nommées : les droits déjà attribués sont conservés
UPDATE route_permissions SET route_key = v.nouveau
FROM (VALUES
  ('GET /donnee_indicateurs/create',   'donnee_indicateurs.create'),
  ('GET /export_data_template',        'donnee_indicateurs.modele'),
  ('GET /afficher_cmr/{cadre_id}',     'cadre_developpements.cmr.show'),
  ('GET /telecharger_cmr/{cadre_id}',  'cadre_developpements.cmr.telecharger')
) AS v(ancien, nouveau)
WHERE route_key = v.ancien
  AND NOT EXISTS (SELECT 1 FROM route_permissions r WHERE r.route_key = v.nouveau);

-- Un administrateur ou un agent central peut n'avoir aucune institution de tutelle
ALTER TABLE users ALTER COLUMN institution_tutelle_id DROP NOT NULL;

-- Compteurs d'identifiants : remis après le plus grand id existant (sinon « duplicate key » à l'ajout)
DO $$
DECLARE r record; maxi bigint;
BEGIN
  -- La séquence est lue dans la valeur par défaut (elle n'est pas toujours « possédée » par la colonne)
  FOR r IN SELECT c.table_name, c.column_name, substring(c.column_default FROM $re$nextval\('([^']+)'$re$) AS seq
           FROM information_schema.columns c
           JOIN information_schema.tables t ON t.table_schema = c.table_schema AND t.table_name = c.table_name AND t.table_type = 'BASE TABLE'
           WHERE c.table_schema = 'public' AND c.column_name = 'id' LOOP
    CONTINUE WHEN r.seq IS NULL;
    EXECUTE format('SELECT max(%I) FROM %I', r.column_name, r.table_name) INTO maxi;
    IF maxi IS NOT NULL THEN
      PERFORM setval(r.seq::regclass, GREATEST(maxi, 1));
    END IF;
  END LOOP;
END $$;

COMMIT;

-- =====================================================================
--  FACULTATIF - tables de l'ancienne gouvernance, utilisées nulle part.
--  Décommenter uniquement après vérification et sauvegarde.
-- =====================================================================
-- DROP TABLE IF EXISTS gouvernance_audits, gouvernance_problems, gouvernance_recommendations,
--                      gouvernance_sessions, projet_gouvernances;
