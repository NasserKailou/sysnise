-- SysNISE : module d'évaluation des projets, programmes et cadres stratégiques.
-- PostgreSQL. Rejouable sans risque : aucune donnée existante n'est modifiée ni supprimée.
--   psql -U postgres -d <base> -v ON_ERROR_STOP=1 -f database/sql/evaluation.sql
-- (ou : php artisan migrate). Ensuite : php artisan access:sync

SET client_min_messages TO warning;

CREATE TABLE IF NOT EXISTS evaluation_grilles (
    id bigserial PRIMARY KEY,
    code varchar(60) NOT NULL,
    version integer NOT NULL DEFAULT 1,
    intitule varchar(255) NOT NULL,
    description text,
    type_objet varchar(10) NOT NULL DEFAULT 'projet' CHECK (type_objet IN ('projet','cadre')),
    phase varchar(30) NOT NULL DEFAULT 'ex_ante',
    statut varchar(12) NOT NULL DEFAULT 'brouillon' CHECK (statut IN ('brouillon','active','archivee')),
    source varchar(255),
    analyse_financiere boolean NOT NULL DEFAULT false,
    grille_origine_id bigint REFERENCES evaluation_grilles(id),
    user_id bigint REFERENCES users(id),
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6)
);
CREATE UNIQUE INDEX IF NOT EXISTS evaluation_grilles_code_version ON evaluation_grilles (code, version) WHERE deleted_on IS NULL;

CREATE TABLE IF NOT EXISTS evaluation_classes (
    id bigserial PRIMARY KEY,
    grille_id bigint NOT NULL REFERENCES evaluation_grilles(id),
    code varchar(10) NOT NULL,
    libelle varchar(100) NOT NULL,
    seuil_min numeric(5,2) NOT NULL CHECK (seuil_min BETWEEN 0 AND 100),
    couleur varchar(7) NOT NULL DEFAULT '#1463ff',
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6)
);

CREATE TABLE IF NOT EXISTS evaluation_rubriques (
    id bigserial PRIMARY KEY,
    grille_id bigint NOT NULL REFERENCES evaluation_grilles(id),
    rubrique_id bigint REFERENCES evaluation_rubriques(id),
    intitule varchar(255) NOT NULL,
    description text,
    ordre integer NOT NULL DEFAULT 0,
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6)
);
CREATE INDEX IF NOT EXISTS evaluation_rubriques_grille ON evaluation_rubriques (grille_id);

CREATE TABLE IF NOT EXISTS evaluation_criteres (
    id bigserial PRIMARY KEY,
    rubrique_id bigint NOT NULL REFERENCES evaluation_rubriques(id),
    intitule varchar(500) NOT NULL,
    aide text,
    type_reponse varchar(10) NOT NULL DEFAULT 'choix' CHECK (type_reponse IN ('choix','note')),
    points_max numeric(7,2) NOT NULL DEFAULT 0 CHECK (points_max >= 0),
    eliminatoire boolean NOT NULL DEFAULT false,
    justification_obligatoire boolean NOT NULL DEFAULT false,
    regle_auto varchar(30),
    ordre integer NOT NULL DEFAULT 0,
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6)
);
CREATE INDEX IF NOT EXISTS evaluation_criteres_rubrique ON evaluation_criteres (rubrique_id);

CREATE TABLE IF NOT EXISTS evaluation_modalites (
    id bigserial PRIMARY KEY,
    critere_id bigint NOT NULL REFERENCES evaluation_criteres(id),
    libelle varchar(255) NOT NULL,
    points numeric(7,2) NOT NULL DEFAULT 0 CHECK (points >= 0),
    non_concerne boolean NOT NULL DEFAULT false,
    ordre integer NOT NULL DEFAULT 0,
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6)
);
CREATE INDEX IF NOT EXISTS evaluation_modalites_critere ON evaluation_modalites (critere_id);

CREATE TABLE IF NOT EXISTS evaluations (
    id bigserial PRIMARY KEY,
    grille_id bigint NOT NULL REFERENCES evaluation_grilles(id),
    projet_id bigint REFERENCES projets(id),
    cadre_developpement_id bigint REFERENCES cadre_developpements(id),
    intitule varchar(255) NOT NULL,
    date_evaluation date NOT NULL DEFAULT CURRENT_DATE,
    structure varchar(255),
    statut varchar(10) NOT NULL DEFAULT 'brouillon' CHECK (statut IN ('brouillon','soumise','validee','rejetee')),
    score numeric(9,2),
    score_max numeric(9,2),
    pourcentage numeric(5,2),
    classe_id bigint REFERENCES evaluation_classes(id),
    taux_financier numeric(5,2) NOT NULL DEFAULT 10,
    taux_economique numeric(5,2) NOT NULL DEFAULT 10,
    avis text,
    recommandations text,
    motif_rejet text,
    user_id bigint REFERENCES users(id),
    validateur_id bigint REFERENCES users(id),
    soumise_le timestamp(6),
    validee_le timestamp(6),
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6),
    CONSTRAINT evaluations_un_seul_objet CHECK (num_nonnulls(projet_id, cadre_developpement_id) = 1)
);
CREATE INDEX IF NOT EXISTS evaluations_projet ON evaluations (projet_id);
CREATE INDEX IF NOT EXISTS evaluations_cadre ON evaluations (cadre_developpement_id);

CREATE TABLE IF NOT EXISTS evaluation_reponses (
    id bigserial PRIMARY KEY,
    evaluation_id bigint NOT NULL REFERENCES evaluations(id),
    critere_id bigint NOT NULL REFERENCES evaluation_criteres(id),
    modalite_id bigint REFERENCES evaluation_modalites(id),
    note numeric(7,2),
    justification text,
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6)
);
CREATE UNIQUE INDEX IF NOT EXISTS evaluation_reponses_unique ON evaluation_reponses (evaluation_id, critere_id) WHERE deleted_on IS NULL;

CREATE TABLE IF NOT EXISTS evaluation_flux (
    id bigserial PRIMARY KEY,
    evaluation_id bigint NOT NULL REFERENCES evaluations(id),
    annee integer NOT NULL CHECK (annee BETWEEN 0 AND 60),
    investissement numeric(20,2) NOT NULL DEFAULT 0,
    recettes numeric(20,2) NOT NULL DEFAULT 0,
    charges numeric(20,2) NOT NULL DEFAULT 0,
    valeur_residuelle numeric(20,2) NOT NULL DEFAULT 0,
    frais_financiers numeric(20,2) NOT NULL DEFAULT 0,
    impot_benefice numeric(20,2) NOT NULL DEFAULT 0,
    effets_indirects numeric(20,2) NOT NULL DEFAULT 0,
    effets_externes numeric(20,2) NOT NULL DEFAULT 0,
    sans_projet numeric(20,2) NOT NULL DEFAULT 0,
    correction_salaire numeric(20,2) NOT NULL DEFAULT 0,
    correction_change numeric(20,2) NOT NULL DEFAULT 0,
    impots_subventions numeric(20,2) NOT NULL DEFAULT 0,
    created_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp(6) DEFAULT CURRENT_TIMESTAMP,
    deleted_on timestamp(6)
);
CREATE UNIQUE INDEX IF NOT EXISTS evaluation_flux_unique ON evaluation_flux (evaluation_id, annee) WHERE deleted_on IS NULL;

-- Suppression logique en cascade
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

DO $$
DECLARE r record;
BEGIN
  FOR r IN SELECT * FROM (VALUES
    ('evaluation_grilles', 'sn_cascade', 'evaluation_rubriques,grille_id,evaluation_classes,grille_id'),
    ('evaluation_rubriques', 'sn_cascade', 'evaluation_rubriques,rubrique_id,evaluation_criteres,rubrique_id'),
    ('evaluation_criteres', 'sn_cascade', 'evaluation_modalites,critere_id'),
    ('evaluations', 'sn_cascade', 'evaluation_reponses,evaluation_id,evaluation_flux,evaluation_id'),
    ('projets', 'sn_cascade_evaluations', 'evaluations,projet_id'),
    ('cadre_developpements', 'sn_cascade_evaluations', 'evaluations,cadre_developpement_id')
  ) AS v(parent, nom, enfants)
  LOOP
    EXECUTE format('DROP TRIGGER IF EXISTS %I ON public.%I', r.nom, r.parent);
    EXECUTE format('CREATE TRIGGER %I AFTER UPDATE OF deleted_on ON public.%I FOR EACH ROW
                    WHEN (OLD.deleted_on IS NULL AND NEW.deleted_on IS NOT NULL)
                    EXECUTE FUNCTION sn_suppression_en_cascade(%s)',
                   r.nom, r.parent, (SELECT string_agg(quote_literal(x), ',') FROM unnest(string_to_array(r.enfants, ',')) x));
  END LOOP;
END $$;

-- Grilles de départ : chargées une seule fois (une grille dont le code existe déjà, même supprimée, n'est pas rechargée)
CREATE OR REPLACE FUNCTION pg_temp.sn_rubrique(g bigint, parent bigint, r jsonb, rang int) RETURNS void LANGUAGE plpgsql AS $$
DECLARE rid bigint; cid bigint; c jsonb; m jsonb; s jsonb; i int := 0; j int;
BEGIN
  INSERT INTO evaluation_rubriques (grille_id, rubrique_id, intitule, ordre) VALUES (g, parent, r->>'intitule', rang) RETURNING id INTO rid;
  FOR c IN SELECT * FROM jsonb_array_elements(r->'criteres') LOOP
    i := i + 1; j := 0;
    INSERT INTO evaluation_criteres (rubrique_id, intitule, aide, type_reponse, points_max, eliminatoire, regle_auto, ordre)
    VALUES (rid, c->>'intitule', c->>'aide', c->>'type_reponse', (c->>'points_max')::numeric, (c->>'eliminatoire')::boolean, c->>'regle_auto', i)
    RETURNING id INTO cid;
    FOR m IN SELECT * FROM jsonb_array_elements(c->'modalites') LOOP
      j := j + 1;
      INSERT INTO evaluation_modalites (critere_id, libelle, points, non_concerne, ordre)
      VALUES (cid, m->>'libelle', (m->>'points')::numeric, (m->>'non_concerne')::boolean, j);
    END LOOP;
  END LOOP;
  i := 0;
  FOR s IN SELECT * FROM jsonb_array_elements(r->'sous') LOOP
    i := i + 1;
    PERFORM pg_temp.sn_rubrique(g, rid, s, i);
  END LOOP;
END $$;

CREATE OR REPLACE FUNCTION pg_temp.sn_grille(d jsonb) RETURNS void LANGUAGE plpgsql AS $$
DECLARE g bigint; r jsonb; i int := 0;
BEGIN
  IF EXISTS (SELECT 1 FROM evaluation_grilles WHERE code = d->>'code') THEN RETURN; END IF;
  INSERT INTO evaluation_grilles (code, intitule, description, type_objet, phase, statut, source, analyse_financiere)
  VALUES (d->>'code', d->>'intitule', d->>'description', d->>'type_objet', d->>'phase', d->>'statut', d->>'source', (d->>'analyse')::boolean)
  RETURNING id INTO g;
  INSERT INTO evaluation_classes (grille_id, code, libelle, seuil_min, couleur)
  SELECT g, x->>'code', x->>'libelle', (x->>'seuil_min')::numeric, x->>'couleur' FROM jsonb_array_elements(d->'classes') x;
  FOR r IN SELECT * FROM jsonb_array_elements(d->'rubriques') LOOP
    i := i + 1;
    PERFORM pg_temp.sn_rubrique(g, NULL, r, i);
  END LOOP;
END $$;

-- Évaluation ex ante des projets et programmes (Guide Tome 1, tableaux n°1 et n°2)
SELECT pg_temp.sn_grille($json$
{
 "code": "EXANTE-GIP",
 "intitule": "Évaluation ex ante des projets et programmes",
 "type_objet": "projet",
 "phase": "ex_ante",
 "statut": "active",
 "analyse": true,
 "source": "Guide Tome 1, tableaux n°1 et n°2",
 "description": "Notation sur 100 points : pertinence (20), efficacité (35), durabilité (30), climat (15).",
 "rubriques": [
  {
   "intitule": "Pertinence, conception et qualité",
   "criteres": [],
   "sous": [
    {
     "intitule": "Raison d'être et justification du projet",
     "criteres": [
      {
       "intitule": "Les objectifs et les résultats sont clairement définis, liés aux plans de développement, avec des cibles réalistes",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1.5,
       "modalites": []
      },
      {
       "intitule": "Les extrants et les résultats sont mesurables ; les sources de données et la responsabilité du suivi sont identifiées",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2.5,
       "modalites": []
      },
      {
       "intitule": "La conception est conforme aux lois, règlements, normes techniques et orientations stratégiques",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2.5,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Réalisme du plan de mise en œuvre",
     "criteres": [
      {
       "intitule": "Qualité de l'approche et du contenu du plan de mise en œuvre (logistique, budget, personnel)",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Zone d'intervention et option technique",
     "criteres": [
      {
       "intitule": "Couverture et qualité des consultations des parties prenantes et des bénéficiaires",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1.5,
       "modalites": []
      },
      {
       "intitule": "L'emplacement est justifié",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2.5,
       "modalites": []
      },
      {
       "intitule": "Le plan d'acquisition foncière et de réinstallation (PAR) est pertinent, s'il est applicable",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1.5,
       "modalites": []
      },
      {
       "intitule": "La technologie et la conception technique de base sont justifiées et réalistes",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Réalisme et faisabilité du plan de financement",
     "criteres": [
      {
       "intitule": "L'estimation du besoin total d'investissement et du plan de financement est réaliste",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1,
       "modalites": []
      },
      {
       "intitule": "L'approche pour bénéficier d'un financement budgétaire est conventionnelle",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1,
       "modalites": []
      },
      {
       "intitule": "Des ressources hors budget (région, PPP) sont envisagées",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Critère spécifique au secteur ou à la région",
     "criteres": [
      {
       "intitule": "Critère à définir au cas par cas",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1,
       "modalites": []
      }
     ],
     "sous": []
    }
   ]
  },
  {
   "intitule": "Efficacité attendue dans l'obtention des résultats",
   "criteres": [],
   "sous": [
    {
     "intitule": "Efficacité du processus (délais)",
     "criteres": [
      {
       "intitule": "Calendrier de mise en œuvre du projet, construction comprise",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      },
      {
       "intitule": "Plan d'approvisionnement et calendrier d'utilisation des fonds",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Viabilité financière",
     "criteres": [
      {
       "intitule": "TRI financier supérieur au coût du capital, ou comparaison des coûts unitaires",
       "aide": null,
       "regle_auto": "tri_financier",
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Viabilité économique",
     "criteres": [
      {
       "intitule": "Les coûts et avantages économiques sont identifiés et estimés de manière réaliste",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      },
      {
       "intitule": "TRI économique supérieur au coût d'opportunité du capital, ou analyse coût-efficacité",
       "aide": null,
       "regle_auto": "tri_economique",
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Efficience sociale",
     "criteres": [
      {
       "intitule": "Impact sur la création d'emplois et l'égalité des sexes",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 4,
       "modalites": []
      },
      {
       "intitule": "Réinstallation des ménages affectés et amélioration de leur bien-être",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 3,
       "modalites": []
      },
      {
       "intitule": "Amélioration du revenu des ménages",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 3,
       "modalites": []
      },
      {
       "intitule": "Défense nationale et sécurité sociale, selon le cas",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Efficience environnementale",
     "criteres": [
      {
       "intitule": "Le plan de réponse aux problèmes environnementaux est réaliste",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 3,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Efficience face au changement climatique",
     "criteres": [
      {
       "intitule": "Le plan de réponse aux problèmes liés au changement climatique est réaliste",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 3,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Réalisme des objectifs et indicateurs",
     "criteres": [
      {
       "intitule": "Les objectifs et les délais pour atteindre les extrants et les résultats sont réalistes",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 5,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Critère spécifique au secteur ou à la région",
     "criteres": [
      {
       "intitule": "Critère à définir au cas par cas",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    }
   ]
  },
  {
   "intitule": "Durabilité, risques et mesures d'atténuation",
   "criteres": [],
   "sous": [
    {
     "intitule": "Durabilité des extrants et des résultats",
     "criteres": [
      {
       "intitule": "Les risques sur la continuité des résultats sont identifiés, avec leurs mesures d'atténuation",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 10,
       "modalites": []
      },
      {
       "intitule": "Le financement de l'exploitation et de la maintenance est réaliste",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 9,
       "modalites": []
      },
      {
       "intitule": "Le plan de développement des capacités (formation, équipement, pièces) est plausible",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 9,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Critère spécifique au secteur ou à la région",
     "criteres": [
      {
       "intitule": "Critère à définir au cas par cas",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    }
   ]
  },
  {
   "intitule": "Sensibilité au changement climatique (atténuation et adaptation)",
   "criteres": [],
   "sous": [
    {
     "intitule": "Logique d'intervention",
     "criteres": [
      {
       "intitule": "L'atténuation ou l'adaptation figure dans les objectifs et le cadre logique",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 4,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Vulnérabilité climatique",
     "criteres": [
      {
       "intitule": "La vulnérabilité du projet est analysée et les mesures de mitigation sont documentées",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 3,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Atténuation",
     "criteres": [
      {
       "intitule": "La documentation intègre au moins une mesure de réduction des GES, qui pourra être suivie",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Adaptation",
     "criteres": [
      {
       "intitule": "La documentation intègre au moins une mesure de résilience de l'infrastructure",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 2,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Biodiversité",
     "criteres": [
      {
       "intitule": "Le projet prévoit la création ou la préservation de la biodiversité",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 3,
       "modalites": []
      }
     ],
     "sous": []
    },
    {
     "intitule": "Critère spécifique au secteur ou à la région",
     "criteres": [
      {
       "intitule": "Critère à définir au cas par cas",
       "aide": null,
       "regle_auto": null,
       "eliminatoire": false,
       "type_reponse": "note",
       "points_max": 1,
       "modalites": []
      }
     ],
     "sous": []
    }
   ]
  }
 ],
 "classes": [
  {
   "code": "TS",
   "libelle": "Très satisfaisante",
   "seuil_min": 85,
   "couleur": "#0a8a22"
  },
  {
   "code": "S",
   "libelle": "Satisfaisante",
   "seuil_min": 65,
   "couleur": "#1463ff"
  },
  {
   "code": "PS",
   "libelle": "Passable",
   "seuil_min": 50,
   "couleur": "#c77700"
  },
  {
   "code": "SI",
   "libelle": "Insatisfaisante",
   "seuil_min": 0,
   "couleur": "#c0392b"
  }
 ]
}
$json$::jsonb);

-- Sélection et priorisation : analyse multicritère en 14 critères (Guide Tome 1, section 4.2.1)
SELECT pg_temp.sn_grille($json$
{
 "code": "SELECTION-AMC",
 "intitule": "Sélection et priorisation : analyse multicritère en 14 critères",
 "type_objet": "projet",
 "phase": "selection",
 "statut": "active",
 "source": "Guide Tome 1, section 4.2.1",
 "description": "Les 14 critères viennent du guide. Le guide ne les pondère pas : chaque critère vaut ici 2 points, à ajuster si nécessaire.",
 "rubriques": [
  {
   "intitule": "Opportunité",
   "criteres": [
    {
     "intitule": "Alignement au cadre stratégique de développement",
     "aide": "Le projet est-il conforme aux orientations nationales ou aux priorités sectorielles ?",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Pertinence",
     "aide": "Les résultats apportent-ils une solution aux problèmes des bénéficiaires ?",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Originalité",
     "aide": "Le projet est-il novateur, complémentaire, incompatible ou neutre par rapport aux autres projets ?",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    }
   ],
   "sous": []
  },
  {
   "intitule": "Faisabilité et viabilité",
   "criteres": [
    {
     "intitule": "Faisabilité technique",
     "aide": "Enchaînement logique jusqu'aux produits ; cohérence horizontale et verticale du cadre logique.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Faisabilité socioéconomique",
     "aide": "Importance des changements économiques et sociaux attendus.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Faisabilité environnementale",
     "aide": "Respect des normes et procédures environnementales.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Prise en compte du risque climatique",
     "aide": "Gestion des risques et vulnérabilités liés au changement climatique.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Faisabilité organisationnelle",
     "aide": "Dispositions organisationnelles prévues.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Viabilité",
     "aide": "Conditions de pérennisation des acquis.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    }
   ],
   "sous": []
  },
  {
   "intitule": "Financement et programmation",
   "criteres": [
    {
     "intitule": "Négociation du financement",
     "aide": "Étape de la négociation et plan de financement.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Accord, protocole ou convention de financement",
     "aide": "Niveau d'avancement de la conclusion de la convention.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Référence au cadre programmatique du ministère",
     "aide": "Prise en compte dans le DPPD du ministère.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    }
   ],
   "sous": []
  },
  {
   "intitule": "Préparation",
   "criteres": [
    {
     "intitule": "Outils de mise en œuvre",
     "aide": "Niveau de préparation des outils de mise en œuvre.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Outils de suivi-évaluation",
     "aide": "Niveau de préparation des outils de suivi-évaluation.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    }
   ],
   "sous": []
  }
 ],
 "analyse": false,
 "classes": [
  {
   "code": "TS",
   "libelle": "Très satisfaisante",
   "seuil_min": 85,
   "couleur": "#0a8a22"
  },
  {
   "code": "S",
   "libelle": "Satisfaisante",
   "seuil_min": 65,
   "couleur": "#1463ff"
  },
  {
   "code": "PS",
   "libelle": "Passable",
   "seuil_min": 50,
   "couleur": "#c77700"
  },
  {
   "code": "SI",
   "libelle": "Insatisfaisante",
   "seuil_min": 0,
   "couleur": "#c0392b"
  }
 ]
}
$json$::jsonb);

-- Questionnaire préliminaire d'analyse du risque climatique (Guide Tome 1, annexe 3)
SELECT pg_temp.sn_grille($json$
{
 "code": "RISQUE-CLIMAT",
 "intitule": "Questionnaire préliminaire d'analyse du risque climatique",
 "type_objet": "projet",
 "phase": "risque_climatique",
 "statut": "active",
 "source": "Guide Tome 1, annexe 3",
 "description": "La 1re partie est notée comme dans l'annexe. L'annexe ne note pas la 2e partie : Oui vaut ici 1 point, « Non concerné » sort du calcul. La question sur la zone à risque est informative.",
 "rubriques": [
  {
   "intitule": "Sensibilité aux mesures d'atténuation et d'adaptation",
   "criteres": [
    {
     "intitule": "Prise en compte du changement climatique dans la logique d'intervention",
     "aide": "L'atténuation ou l'adaptation constitue un objectif ; le cadre logique le montre.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Atteint",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement atteint",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non atteint",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Analyse de la vulnérabilité au changement climatique",
     "aide": "Section dédiée, risques conformes aux référentiels, mesures de mitigation documentées.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Atteint",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement atteint",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non atteint",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Intégration de mesures d'atténuation",
     "aide": "Au moins une mesure de réduction des GES, détaillée et suivie.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Atteint",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement atteint",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non atteint",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Intégration de mesures d'adaptation",
     "aide": "Au moins une mesure de résilience de l'infrastructure, détaillée et suivie.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Atteint",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement atteint",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non atteint",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    },
    {
     "intitule": "Contribution au maintien de la biodiversité",
     "aide": "Création ou préservation, avec localisation et surface.",
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Atteint",
       "points": 2,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement atteint",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non atteint",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 2
    }
   ],
   "sous": []
  },
  {
   "intitule": "Effets spécifiques liés au changement climatique",
   "criteres": [
    {
     "intitule": "Le projet se situe-t-il dans une zone à risque (inondations) ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 0
    },
    {
     "intitule": "Une analyse de vulnérabilité (inondations, sécheresses, fortes chaleurs) a-t-elle été réalisée ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Les matériaux de construction choisis sont-ils adaptés aux conditions climatiques extrêmes ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "La conception de l'infrastructure comporte-t-elle des éléments contre les inondations ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Des mesures de gestion de l'eau sont-elles prévues pour les périodes de sécheresse ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Les projections climatiques à long terme ont-elles été prises en compte ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Des stratégies d'urgence sont-elles prévues en cas d'inondations ou de fortes chaleurs ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Les parties prenantes locales ont-elles été consultées sur la résilience climatique ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Des solutions fondées sur la nature sont-elles intégrées ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      },
      {
       "libelle": "Information non disponible",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    }
   ],
   "sous": []
  }
 ],
 "analyse": false,
 "classes": [
  {
   "code": "TS",
   "libelle": "Très satisfaisante",
   "seuil_min": 85,
   "couleur": "#0a8a22"
  },
  {
   "code": "S",
   "libelle": "Satisfaisante",
   "seuil_min": 65,
   "couleur": "#1463ff"
  },
  {
   "code": "PS",
   "libelle": "Passable",
   "seuil_min": 50,
   "couleur": "#c77700"
  },
  {
   "code": "SI",
   "libelle": "Insatisfaisante",
   "seuil_min": 0,
   "couleur": "#c0392b"
  }
 ]
}
$json$::jsonb);

-- Évaluation financière et analyse économique (Guide Tome 2)
SELECT pg_temp.sn_grille($json$
{
 "code": "FINANCE-ECO",
 "intitule": "Évaluation financière et analyse économique",
 "type_objet": "projet",
 "phase": "financiere",
 "statut": "active",
 "analyse": true,
 "source": "Guide Tome 2",
 "description": "Préalables, rentabilité financière et économique (VAN, TRI, ratio coût-bénéfice) et liste de contrôle du genre. La pondération est une proposition, le guide n'en fixe pas.",
 "rubriques": [
  {
   "intitule": "Préalables à l'évaluation",
   "criteres": [
    {
     "intitule": "Étude de marché",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Disponible",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Partielle",
       "points": 0.5,
       "non_concerne": false
      },
      {
       "libelle": "Absente",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Étude technique",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Disponible",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Partielle",
       "points": 0.5,
       "non_concerne": false
      },
      {
       "libelle": "Absente",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Étude environnementale",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Disponible",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Partielle",
       "points": 0.5,
       "non_concerne": false
      },
      {
       "libelle": "Absente",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Évaluation du risque climatique",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Disponible",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Partielle",
       "points": 0.5,
       "non_concerne": false
      },
      {
       "libelle": "Absente",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Étude institutionnelle",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Disponible",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Partielle",
       "points": 0.5,
       "non_concerne": false
      },
      {
       "libelle": "Absente",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Étude sociologique",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Disponible",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Partielle",
       "points": 0.5,
       "non_concerne": false
      },
      {
       "libelle": "Absente",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non concerné",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 1
    }
   ],
   "sous": []
  },
  {
   "intitule": "Rentabilité financière",
   "criteres": [
    {
     "intitule": "La VAN financière est positive ou nulle",
     "aide": null,
     "regle_auto": "van_financiere",
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 5,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 2.5,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non calculable",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 5
    },
    {
     "intitule": "Le TRI financier est au moins égal au taux d'actualisation",
     "aide": null,
     "regle_auto": "tri_financier",
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 5,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 2.5,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non calculable",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 5
    },
    {
     "intitule": "En exploitation, les recettes couvrent les charges chaque année",
     "aide": null,
     "regle_auto": "autonomie",
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 5,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 2.5,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non calculable",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 5
    },
    {
     "intitule": "La rentabilité résiste à l'analyse de sensibilité",
     "aide": null,
     "regle_auto": "sensibilite",
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 5,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 2.5,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non calculable",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 5
    }
   ],
   "sous": []
  },
  {
   "intitule": "Analyse économique",
   "criteres": [
    {
     "intitule": "La VAN économique est positive",
     "aide": null,
     "regle_auto": "van_economique",
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 5,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 2.5,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non calculable",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 5
    },
    {
     "intitule": "Le TRI économique dépasse le coût d'opportunité du capital",
     "aide": null,
     "regle_auto": "tri_economique",
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 5,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 2.5,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non calculable",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 5
    },
    {
     "intitule": "Le ratio coût-bénéfice économique est supérieur à 1",
     "aide": null,
     "regle_auto": "rcb_economique",
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfait",
       "points": 5,
       "non_concerne": false
      },
      {
       "libelle": "Partiellement satisfait",
       "points": 2.5,
       "non_concerne": false
      },
      {
       "libelle": "Non satisfait",
       "points": 0,
       "non_concerne": false
      },
      {
       "libelle": "Non calculable",
       "points": 0,
       "non_concerne": true
      }
     ],
     "points_max": 5
    }
   ],
   "sous": []
  },
  {
   "intitule": "Analyse du genre",
   "criteres": [
    {
     "intitule": "Les hommes et les femmes ont-ils été consultés de la même manière ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "L'analyse part-elle des besoins différenciés des femmes, des hommes, des filles et des garçons ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Les personnes en situation de handicap sont-elles prises en compte ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    },
    {
     "intitule": "Les effets et impacts sont-ils précisés selon le sexe et l'âge ?",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Oui",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Non",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 1
    }
   ],
   "sous": []
  }
 ],
 "classes": [
  {
   "code": "TS",
   "libelle": "Très satisfaisante",
   "seuil_min": 85,
   "couleur": "#0a8a22"
  },
  {
   "code": "S",
   "libelle": "Satisfaisante",
   "seuil_min": 65,
   "couleur": "#1463ff"
  },
  {
   "code": "PS",
   "libelle": "Passable",
   "seuil_min": 50,
   "couleur": "#c77700"
  },
  {
   "code": "SI",
   "libelle": "Insatisfaisante",
   "seuil_min": 0,
   "couleur": "#c0392b"
  }
 ]
}
$json$::jsonb);

-- Évaluation d'un cadre stratégique de développement (Proposition SysNISE (hors guides))
SELECT pg_temp.sn_grille($json$
{
 "code": "CADRE-STRAT",
 "intitule": "Évaluation d'un cadre stratégique de développement",
 "type_objet": "cadre",
 "phase": "mi_parcours",
 "statut": "brouillon",
 "source": "Proposition SysNISE (hors guides)",
 "description": "Les deux guides portent sur les projets. Cette grille est une proposition à discuter avant activation.",
 "rubriques": [
  {
   "intitule": "Pertinence et cohérence",
   "criteres": [
    {
     "intitule": "Les objectifs répondent aux priorités nationales et aux besoins des populations",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    },
    {
     "intitule": "La chaîne des résultats est cohérente, des orientations aux extrants",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    },
    {
     "intitule": "Le cadre est cohérent avec les politiques sectorielles et régionales et les engagements internationaux",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    }
   ],
   "sous": []
  },
  {
   "intitule": "Mesurabilité et suivi",
   "criteres": [
    {
     "intitule": "Les résultats ont des indicateurs avec valeurs de référence et cibles",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    },
    {
     "intitule": "Les données sont produites à la fréquence prévue et validées",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    },
    {
     "intitule": "Le dispositif de pilotage et de suivi-évaluation fonctionne",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    }
   ],
   "sous": []
  },
  {
   "intitule": "Mise en œuvre et résultats",
   "criteres": [
    {
     "intitule": "Les projets et programmes sont alignés sur le cadre",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    },
    {
     "intitule": "Le financement mobilisé est à la hauteur des besoins",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    },
    {
     "intitule": "Les cibles intermédiaires sont atteintes",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    },
    {
     "intitule": "Les acquis ont des chances d'être durables",
     "aide": null,
     "regle_auto": null,
     "eliminatoire": false,
     "type_reponse": "choix",
     "modalites": [
      {
       "libelle": "Satisfaisant",
       "points": 4,
       "non_concerne": false
      },
      {
       "libelle": "Plutôt satisfaisant",
       "points": 3,
       "non_concerne": false
      },
      {
       "libelle": "Insuffisant",
       "points": 1,
       "non_concerne": false
      },
      {
       "libelle": "Absent",
       "points": 0,
       "non_concerne": false
      }
     ],
     "points_max": 4
    }
   ],
   "sous": []
  }
 ],
 "analyse": false,
 "classes": [
  {
   "code": "TS",
   "libelle": "Très satisfaisante",
   "seuil_min": 85,
   "couleur": "#0a8a22"
  },
  {
   "code": "S",
   "libelle": "Satisfaisante",
   "seuil_min": 65,
   "couleur": "#1463ff"
  },
  {
   "code": "PS",
   "libelle": "Passable",
   "seuil_min": 50,
   "couleur": "#c77700"
  },
  {
   "code": "SI",
   "libelle": "Insatisfaisante",
   "seuil_min": 0,
   "couleur": "#c0392b"
  }
 ]
}
$json$::jsonb);
