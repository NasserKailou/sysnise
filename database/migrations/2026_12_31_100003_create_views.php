<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Vues utilisées par l'application (cadres de résultats, CMR, extraction). */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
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
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS view_cadre_logique, view_cadre_logique_des_cadres_strategiques, view_cmr, view_extraction_donnees;');
    }
};
