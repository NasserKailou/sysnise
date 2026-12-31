-- Adminer 4.8.1 PostgreSQL 18.1 dump

DROP TABLE IF EXISTS "activite_zone";
DROP SEQUENCE IF EXISTS activite_zone_id_seq;
CREATE SEQUENCE activite_zone_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."activite_zone" (
    "id" bigint DEFAULT nextval('activite_zone_id_seq') NOT NULL,
    "activite_id" bigint NOT NULL,
    "zone_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "activite_zone_pkey" PRIMARY KEY ("activite_id", "zone_id"),
    CONSTRAINT "activite_zone_unique" UNIQUE ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "activites";
DROP SEQUENCE IF EXISTS activites_id_seq;
CREATE SEQUENCE activites_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."activites" (
    "id" bigint DEFAULT nextval('activites_id_seq') NOT NULL,
    "cadre_logique_id" bigint NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "annee_debut_prevu" integer,
    "annee_fin_prevu" integer,
    "duree_travaux" integer,
    "cout_prevu" bigint,
    "responsable" character varying(255),
    "contact_responsable" character varying(255),
    "statut_activite_id" bigint,
    "description" character varying(255),
    "date_debut_realisation" date,
    "date_fin_realisation" date,
    "cout_realisation" bigint,
    "latitude" double precision,
    "longitude" double precision,
    "activite_id" bigint,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "type_activite_id" bigint,
    "deleted_on" timestamp(0),
    CONSTRAINT "activites_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."activites" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('piece_jointe_activites', 'activite_id', 'activite_zone', 'activite_id');;

DELIMITER ;

DROP TABLE IF EXISTS "alignement_strategiques";
DROP SEQUENCE IF EXISTS alignement_strategiques_id_seq;
CREATE SEQUENCE alignement_strategiques_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."alignement_strategiques" (
    "id" bigint DEFAULT nextval('alignement_strategiques_id_seq') NOT NULL,
    "cadre_developpement_id" bigint NOT NULL,
    "cadre_logique_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "alignement_strategiques_pkey" PRIMARY KEY ("cadre_developpement_id", "cadre_logique_id"),
    CONSTRAINT "alignement_strategiques_unique" UNIQUE ("id")
) WITH (oids = false);

INSERT INTO "alignement_strategiques" ("id", "cadre_developpement_id", "cadre_logique_id", "created_at", "updated_at", "deleted_on") VALUES
(1,	14,	24,	'2026-02-14 11:14:21',	'2026-02-14 11:14:21',	NULL),
(2,	18,	4,	'2026-08-13 09:08:43',	'2026-08-13 09:08:43',	NULL);

DROP TABLE IF EXISTS "api_tokens";
DROP SEQUENCE IF EXISTS api_tokens_id_seq;
CREATE SEQUENCE api_tokens_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."api_tokens" (
    "id" bigint DEFAULT nextval('api_tokens_id_seq') NOT NULL,
    "user_id" bigint NOT NULL,
    "appareil" character varying(120) NOT NULL,
    "empreinte" character(64) NOT NULL,
    "dernier_usage" timestamp(0),
    "expire_le" timestamp(0) NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    CONSTRAINT "api_tokens_empreinte_key" UNIQUE ("empreinte"),
    CONSTRAINT "api_tokens_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "bailleurs";
DROP SEQUENCE IF EXISTS bailleurs_id_seq;
CREATE SEQUENCE bailleurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."bailleurs" (
    "id" bigint DEFAULT nextval('bailleurs_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "bailleurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "bailleurs_intitule_unique" ON "public"."bailleurs" USING btree ("intitule");

INSERT INTO "bailleurs" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Banque Mondiale',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'UNICEF',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'ETAT',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'test bailleur',	'2026-06-18 10:21:06',	'2026-06-18 10:21:06',	NULL);

DROP TABLE IF EXISTS "cache";
CREATE TABLE "public"."cache" (
    "key" character varying(255) NOT NULL,
    "value" text NOT NULL,
    "expiration" integer NOT NULL,
    CONSTRAINT "cache_pkey" PRIMARY KEY ("key")
) WITH (oids = false);

INSERT INTO "cache" ("key", "value", "expiration") VALUES
('sysnise_cache_access.user.2.v1',	'a:3:{s:5:"roles";a:1:{i:0;s:5:"admin";}s:11:"permissions";a:287:{i:0;s:14:"administration";i:1;s:29:"dashboard.export.projets.view";i:2;s:28:"dashboard.export.cadres.view";i:3;s:23:"projets.governance.view";i:4;s:34:"projets.governance.pilotage.update";i:5;s:34:"projets.governance.sessions.create";i:6;s:34:"projets.governance.sessions.delete";i:7;s:50:"projets.governance.sessions.recommandations.create";i:8;s:58:"projets.governance.sessions.recommandations.toggle.execute";i:9;s:50:"projets.governance.sessions.recommandations.delete";i:10;s:31:"projets.governance.audit.update";i:11;s:41:"projets.governance.audit.exercices.create";i:12;s:41:"projets.governance.audit.exercices.delete";i:13;s:47:"projets.governance.audit.recommandations.create";i:14;s:55:"projets.governance.audit.recommandations.toggle.execute";i:15;s:47:"projets.governance.audit.recommandations.delete";i:16;s:35:"projets.governance.problemes.create";i:17;s:35:"projets.governance.problemes.delete";i:18;s:45:"projets.governance.problemes.solutions.create";i:19;s:35:"projets.governance.solutions.delete";i:20;s:41:"projets.governance.recommandations.create";i:21;s:41:"projets.governance.recommandations.delete";i:22;s:20:"zones.upload.execute";i:23;s:10:"zones.view";i:24;s:12:"zones.create";i:25;s:12:"zones.update";i:26;s:12:"zones.delete";i:27;s:24:"type_desagregations.view";i:28;s:26:"type_desagregations.create";i:29;s:26:"type_desagregations.update";i:30;s:26:"type_desagregations.delete";i:31;s:19:"desagregations.view";i:32;s:21:"desagregations.create";i:33;s:21:"desagregations.update";i:34;s:21:"desagregations.delete";i:35;s:28:"natureDonnees.upload.execute";i:36;s:19:"nature_donnees.view";i:37;s:21:"nature_donnees.create";i:38;s:21:"nature_donnees.update";i:39;s:21:"nature_donnees.delete";i:40;s:23:"periodes.upload.execute";i:41;s:13:"periodes.view";i:42;s:15:"periodes.create";i:43;s:15:"periodes.update";i:44;s:15:"periodes.delete";i:45;s:32:"sourceIndicateurs.upload.execute";i:46;s:23:"source_indicateurs.view";i:47;s:25:"source_indicateurs.create";i:48;s:25:"source_indicateurs.update";i:49;s:25:"source_indicateurs.delete";i:50;s:31:"uniteIndicateurs.upload.execute";i:51;s:22:"unite_indicateurs.view";i:52;s:24:"unite_indicateurs.create";i:53;s:24:"unite_indicateurs.update";i:54;s:24:"unite_indicateurs.delete";i:55;s:35:"commentaire_valeur_indicateurs.view";i:56;s:37:"commentaire_valeur_indicateurs.create";i:57;s:37:"commentaire_valeur_indicateurs.update";i:58;s:37:"commentaire_valeur_indicateurs.delete";i:59;s:24:"source_financements.view";i:60;s:26:"source_financements.create";i:61;s:26:"source_financements.update";i:62;s:26:"source_financements.delete";i:63;s:24:"nature_financements.view";i:64;s:26:"nature_financements.create";i:65;s:26:"nature_financements.update";i:66;s:26:"nature_financements.delete";i:67;s:24:"statut_financements.view";i:68;s:26:"statut_financements.create";i:69;s:26:"statut_financements.update";i:70;s:26:"statut_financements.delete";i:71;s:23:"categorie_depenses.view";i:72;s:25:"categorie_depenses.create";i:73;s:25:"categorie_depenses.update";i:74;s:25:"categorie_depenses.delete";i:75;s:14:"bailleurs.view";i:76;s:16:"bailleurs.create";i:77;s:16:"bailleurs.update";i:78;s:16:"bailleurs.delete";i:79;s:12:"devises.view";i:80;s:14:"devises.create";i:81;s:14:"devises.update";i:82;s:14:"devises.delete";i:83;s:13:"secteurs.view";i:84;s:15:"secteurs.create";i:85;s:15:"secteurs.update";i:86;s:15:"secteurs.delete";i:87;s:14:"priorites.view";i:88;s:16:"priorites.create";i:89;s:16:"priorites.update";i:90;s:16:"priorites.delete";i:91;s:25:"institution_tutelles.view";i:92;s:27:"institution_tutelles.create";i:93;s:27:"institution_tutelles.update";i:94;s:27:"institution_tutelles.delete";i:95;s:22:"population_cibles.view";i:96;s:24:"population_cibles.create";i:97;s:24:"population_cibles.update";i:98;s:24:"population_cibles.delete";i:99;s:20:"statut_produits.view";i:100;s:22:"statut_produits.create";i:101;s:22:"statut_produits.update";i:102;s:22:"statut_produits.delete";i:103;s:18:"type_produits.view";i:104;s:20:"type_produits.create";i:105;s:20:"type_produits.update";i:106;s:20:"type_produits.delete";i:107;s:21:"statut_activites.view";i:108;s:23:"statut_activites.create";i:109;s:23:"statut_activites.update";i:110;s:23:"statut_activites.delete";i:111;s:19:"type_activites.view";i:112;s:21:"type_activites.create";i:113;s:21:"type_activites.update";i:114;s:21:"type_activites.delete";i:115;s:19:"statut_projets.view";i:116;s:21:"statut_projets.create";i:117;s:21:"statut_projets.update";i:118;s:21:"statut_projets.delete";i:119;s:11:"etudes.view";i:120;s:13:"etudes.create";i:121;s:13:"etudes.update";i:122;s:13:"etudes.delete";i:123;s:12:"projets.view";i:124;s:14:"projets.create";i:125;s:14:"projets.update";i:126;s:14:"projets.delete";i:127;s:24:"projets.composantes.view";i:128;s:34:"projets.composantes.upload.execute";i:129;s:24:"projets.associer.execute";i:130;s:25:"projets.dissocier.execute";i:131;s:26:"projets.prorogation.update";i:132;s:26:"projets.prorogation.delete";i:133;s:26:"projets.financement.update";i:134;s:26:"projets.financement.delete";i:135;s:26:"projets.prorogation.create";i:136;s:26:"projets.financement.create";i:137;s:35:"projets.piece_jointe_projets.create";i:138;s:35:"projets.piece_jointe_projets.update";i:139;s:35:"projets.piece_jointe_projets.delete";i:140;s:24:"projets.cadreProjet.view";i:141;s:26:"projets.cadreProjet.create";i:142;s:26:"projets.cadreProjet.update";i:143;s:29:"projets.populationCibles.view";i:144;s:31:"projets.populationCibles.create";i:145;s:31:"projets.populationCibles.update";i:146;s:31:"projets.populationCibles.delete";i:147;s:29:"projets.etudeDisponibles.view";i:148;s:31:"projets.etudeDisponibles.create";i:149;s:31:"projets.etudeDisponibles.delete";i:150;s:28:"projets.etudeEnvisagees.view";i:151;s:30:"projets.etudeEnvisagees.create";i:152;s:30:"projets.etudeEnvisagees.update";i:153;s:30:"projets.etudeEnvisagees.delete";i:154;s:34:"projets.rechercheFinancements.view";i:155;s:36:"projets.rechercheFinancements.create";i:156;s:36:"projets.rechercheFinancements.update";i:157;s:36:"projets.rechercheFinancements.delete";i:158;s:29:"projets.planFinancements.view";i:159;s:31:"projets.planFinancements.create";i:160;s:31:"projets.planFinancements.update";i:161;s:31:"projets.planFinancements.delete";i:162;s:37:"projets.financementParComposante.view";i:163;s:39:"projets.financementParComposante.create";i:164;s:39:"projets.financementParComposante.update";i:165;s:39:"projets.financementParComposante.delete";i:166;s:43:"projets.financementParCategorieDepense.view";i:167;s:45:"projets.financementParCategorieDepense.create";i:168;s:45:"projets.financementParCategorieDepense.update";i:169;s:45:"projets.financementParCategorieDepense.delete";i:170;s:35:"projets.financementParBailleur.view";i:171;s:37:"projets.financementParBailleur.create";i:172;s:37:"projets.financementParBailleur.update";i:173;s:37:"projets.financementParBailleur.delete";i:174;s:55:"projets.financementParComposante.budgetAnnuelPrevu.view";i:175;s:47:"projets.planFinancements.budgetAnnuelPrevu.view";i:176;s:49:"projets.planFinancements.budgetAnnuelPrevu.create";i:177;s:49:"projets.planFinancements.budgetAnnuelPrevu.update";i:178;s:49:"projets.planFinancements.budgetAnnuelPrevu.delete";i:179;s:49:"projets.planFinancements.budgetAnnuelDepense.view";i:180;s:51:"projets.planFinancements.budgetAnnuelDepense.create";i:181;s:51:"projets.planFinancements.budgetAnnuelDepense.update";i:182;s:51:"projets.planFinancements.budgetAnnuelDepense.delete";i:183;s:50:"projets.financementParComposante.budgetAnnuel.view";i:184;s:42:"projets.planFinancements.budgetAnnuel.view";i:185;s:44:"projets.planFinancements.budgetAnnuel.create";i:186;s:44:"projets.planFinancements.budgetAnnuel.update";i:187;s:44:"projets.planFinancements.budgetAnnuel.delete";i:188;s:27:"projets.clotureProjets.view";i:189;s:29:"projets.clotureProjets.create";i:190;s:29:"projets.clotureProjets.update";i:191;s:29:"projets.clotureProjets.delete";i:192;s:25:"projets.associations.view";i:193;s:24:"projets.association.view";i:194;s:25:"cadre_developpements.view";i:195;s:27:"cadre_developpements.create";i:196;s:27:"cadre_developpements.update";i:197;s:27:"cadre_developpements.delete";i:198;s:41:"cadre_developpements.piece_jointes.create";i:199;s:41:"cadre_developpements.piece_jointes.update";i:200;s:41:"cadre_developpements.piece_jointes.delete";i:201;s:48:"cadre_developpements.financementParResultat.view";i:202;s:50:"cadre_developpements.financementParResultat.create";i:203;s:48:"cadre_developpements.financementParBailleur.view";i:204;s:50:"cadre_developpements.financementParBailleur.create";i:205;s:50:"cadre_developpements.financementParBailleur.update";i:206;s:50:"cadre_developpements.financementParBailleur.delete";i:207;s:64:"cadre_developpements.financementParBailleur.montantMobilise.view";i:208;s:66:"cadre_developpements.financementParBailleur.montantMobilise.create";i:209;s:66:"cadre_developpements.financementParBailleur.montantMobilise.update";i:210;s:66:"cadre_developpements.financementParBailleur.montantMobilise.delete";i:211;s:64:"cadre_developpements.financementParBailleur.montantConsomme.view";i:212;s:66:"cadre_developpements.financementParBailleur.montantConsomme.create";i:213;s:66:"cadre_developpements.financementParBailleur.montantConsomme.update";i:214;s:66:"cadre_developpements.financementParBailleur.montantConsomme.delete";i:215;s:65:"cadre_developpements.financementParBailleur.montantRecherche.view";i:216;s:67:"cadre_developpements.financementParBailleur.montantRecherche.create";i:217;s:67:"cadre_developpements.financementParBailleur.montantRecherche.update";i:218;s:67:"cadre_developpements.financementParBailleur.montantRecherche.delete";i:219;s:50:"cadre_developpements.financementParResultat.update";i:220;s:50:"cadre_developpements.financementParResultat.delete";i:221;s:64:"cadre_developpements.financementParResultat.montantMobilise.view";i:222;s:66:"cadre_developpements.financementParResultat.montantMobilise.create";i:223;s:66:"cadre_developpements.financementParResultat.montantMobilise.update";i:224;s:66:"cadre_developpements.financementParResultat.montantMobilise.delete";i:225;s:64:"cadre_developpements.financementParResultat.montantConsomme.view";i:226;s:66:"cadre_developpements.financementParResultat.montantConsomme.create";i:227;s:66:"cadre_developpements.financementParResultat.montantConsomme.update";i:228;s:66:"cadre_developpements.financementParResultat.montantConsomme.delete";i:229;s:65:"cadre_developpements.financementParResultat.montantRecherche.view";i:230;s:67:"cadre_developpements.financementParResultat.montantRecherche.create";i:231;s:67:"cadre_developpements.financementParResultat.montantRecherche.update";i:232;s:67:"cadre_developpements.financementParResultat.montantRecherche.delete";i:233;s:38:"cadre_developpements.associations.view";i:234;s:37:"cadre_developpements.association.view";i:235;s:41:"cadre_developpements.cadres_logiques.view";i:236;s:51:"cadre_developpements.cadres_logiques.upload.execute";i:237;s:37:"cadre_developpements.associer.execute";i:238;s:38:"cadre_developpements.dissocier.execute";i:239;s:37:"cadre_logiques.hypothese_risques.view";i:240;s:39:"cadre_logiques.hypothese_risques.create";i:241;s:39:"cadre_logiques.hypothese_risques.update";i:242;s:39:"cadre_logiques.hypothese_risques.delete";i:243;s:28:"cadre_logiques.produits.view";i:244;s:30:"cadre_logiques.produits.create";i:245;s:30:"cadre_logiques.produits.update";i:246;s:30:"cadre_logiques.produits.delete";i:247;s:37:"produits.piece_jointe_produits.create";i:248;s:37:"produits.piece_jointe_produits.update";i:249;s:37:"produits.piece_jointe_produits.delete";i:250;s:29:"cadre_logiques.activites.view";i:251;s:31:"cadre_logiques.activites.create";i:252;s:31:"cadre_logiques.activites.update";i:253;s:31:"cadre_logiques.activites.delete";i:254;s:39:"activites.piece_jointe_activites.create";i:255;s:39:"activites.piece_jointe_activites.update";i:256;s:39:"activites.piece_jointe_activites.delete";i:257;s:26:"indicateurs.upload.execute";i:258;s:33:"indicateurs.desagregation.execute";i:259;s:30:"donnee_indicateurs.create.view";i:260;s:25:"donnee_indicateurs.create";i:261;s:37:"donnee_indicateurs.uploadData.execute";i:262;s:42:"donneeIndicateur.extractionDonnees.execute";i:263;s:40:"donneeIndicateur.parametreSaisie.execute";i:264;s:37:"donneeIndicateur.matriceSaisie.create";i:265;s:32:"donneeIndicateur.validation.view";i:266;s:30:"donneeIndicateur.validees.view";i:267;s:30:"donneeIndicateur.rejetees.view";i:268;s:32:"donneeIndicateur.valider.execute";i:269;s:32:"donneeIndicateur.rejeter.execute";i:270;s:39:"donneeIndicateur.valider.global.execute";i:271;s:37:"donneeIndicateur.valider.tout.execute";i:272;s:39:"donneeIndicateur.rejeter.global.execute";i:273;s:25:"export_data_template.view";i:274;s:31:"export_cadre_data_template.view";i:275;s:17:"afficher_cmr.view";i:276;s:20:"telecharger_cmr.view";i:277;s:21:"projets.pilotage.view";i:278;s:31:"projets.pilotage.general.update";i:279;s:30:"projets.pilotage-annees.create";i:280;s:30:"projets.pilotage-annees.update";i:281;s:30:"projets.pilotage-annees.delete";i:282;s:31:"projets.audits-exercices.create";i:283;s:31:"projets.audits-exercices.update";i:284;s:31:"projets.audits-exercices.delete";i:285;s:23:"projets.rapports.create";i:286;s:23:"projets.rapports.delete";}s:5:"super";b:1;}',	2106207337),
('sysnise_cache_access.version',	'i:3;',	2108988945),
('sysnise_cache_access.user.2.v3',	'a:3:{s:5:"roles";a:1:{i:0;s:5:"admin";}s:11:"permissions";a:287:{i:0;s:14:"administration";i:1;s:29:"dashboard.export.projets.view";i:2;s:28:"dashboard.export.cadres.view";i:3;s:23:"projets.governance.view";i:4;s:34:"projets.governance.pilotage.update";i:5;s:34:"projets.governance.sessions.create";i:6;s:34:"projets.governance.sessions.delete";i:7;s:50:"projets.governance.sessions.recommandations.create";i:8;s:58:"projets.governance.sessions.recommandations.toggle.execute";i:9;s:50:"projets.governance.sessions.recommandations.delete";i:10;s:31:"projets.governance.audit.update";i:11;s:41:"projets.governance.audit.exercices.create";i:12;s:41:"projets.governance.audit.exercices.delete";i:13;s:47:"projets.governance.audit.recommandations.create";i:14;s:55:"projets.governance.audit.recommandations.toggle.execute";i:15;s:47:"projets.governance.audit.recommandations.delete";i:16;s:35:"projets.governance.problemes.create";i:17;s:35:"projets.governance.problemes.delete";i:18;s:45:"projets.governance.problemes.solutions.create";i:19;s:35:"projets.governance.solutions.delete";i:20;s:41:"projets.governance.recommandations.create";i:21;s:41:"projets.governance.recommandations.delete";i:22;s:20:"zones.upload.execute";i:23;s:10:"zones.view";i:24;s:12:"zones.create";i:25;s:12:"zones.update";i:26;s:12:"zones.delete";i:27;s:24:"type_desagregations.view";i:28;s:26:"type_desagregations.create";i:29;s:26:"type_desagregations.update";i:30;s:26:"type_desagregations.delete";i:31;s:19:"desagregations.view";i:32;s:21:"desagregations.create";i:33;s:21:"desagregations.update";i:34;s:21:"desagregations.delete";i:35;s:28:"natureDonnees.upload.execute";i:36;s:19:"nature_donnees.view";i:37;s:21:"nature_donnees.create";i:38;s:21:"nature_donnees.update";i:39;s:21:"nature_donnees.delete";i:40;s:23:"periodes.upload.execute";i:41;s:13:"periodes.view";i:42;s:15:"periodes.create";i:43;s:15:"periodes.update";i:44;s:15:"periodes.delete";i:45;s:32:"sourceIndicateurs.upload.execute";i:46;s:23:"source_indicateurs.view";i:47;s:25:"source_indicateurs.create";i:48;s:25:"source_indicateurs.update";i:49;s:25:"source_indicateurs.delete";i:50;s:31:"uniteIndicateurs.upload.execute";i:51;s:22:"unite_indicateurs.view";i:52;s:24:"unite_indicateurs.create";i:53;s:24:"unite_indicateurs.update";i:54;s:24:"unite_indicateurs.delete";i:55;s:35:"commentaire_valeur_indicateurs.view";i:56;s:37:"commentaire_valeur_indicateurs.create";i:57;s:37:"commentaire_valeur_indicateurs.update";i:58;s:37:"commentaire_valeur_indicateurs.delete";i:59;s:24:"source_financements.view";i:60;s:26:"source_financements.create";i:61;s:26:"source_financements.update";i:62;s:26:"source_financements.delete";i:63;s:24:"nature_financements.view";i:64;s:26:"nature_financements.create";i:65;s:26:"nature_financements.update";i:66;s:26:"nature_financements.delete";i:67;s:24:"statut_financements.view";i:68;s:26:"statut_financements.create";i:69;s:26:"statut_financements.update";i:70;s:26:"statut_financements.delete";i:71;s:23:"categorie_depenses.view";i:72;s:25:"categorie_depenses.create";i:73;s:25:"categorie_depenses.update";i:74;s:25:"categorie_depenses.delete";i:75;s:14:"bailleurs.view";i:76;s:16:"bailleurs.create";i:77;s:16:"bailleurs.update";i:78;s:16:"bailleurs.delete";i:79;s:12:"devises.view";i:80;s:14:"devises.create";i:81;s:14:"devises.update";i:82;s:14:"devises.delete";i:83;s:13:"secteurs.view";i:84;s:15:"secteurs.create";i:85;s:15:"secteurs.update";i:86;s:15:"secteurs.delete";i:87;s:14:"priorites.view";i:88;s:16:"priorites.create";i:89;s:16:"priorites.update";i:90;s:16:"priorites.delete";i:91;s:25:"institution_tutelles.view";i:92;s:27:"institution_tutelles.create";i:93;s:27:"institution_tutelles.update";i:94;s:27:"institution_tutelles.delete";i:95;s:22:"population_cibles.view";i:96;s:24:"population_cibles.create";i:97;s:24:"population_cibles.update";i:98;s:24:"population_cibles.delete";i:99;s:20:"statut_produits.view";i:100;s:22:"statut_produits.create";i:101;s:22:"statut_produits.update";i:102;s:22:"statut_produits.delete";i:103;s:18:"type_produits.view";i:104;s:20:"type_produits.create";i:105;s:20:"type_produits.update";i:106;s:20:"type_produits.delete";i:107;s:21:"statut_activites.view";i:108;s:23:"statut_activites.create";i:109;s:23:"statut_activites.update";i:110;s:23:"statut_activites.delete";i:111;s:19:"type_activites.view";i:112;s:21:"type_activites.create";i:113;s:21:"type_activites.update";i:114;s:21:"type_activites.delete";i:115;s:19:"statut_projets.view";i:116;s:21:"statut_projets.create";i:117;s:21:"statut_projets.update";i:118;s:21:"statut_projets.delete";i:119;s:11:"etudes.view";i:120;s:13:"etudes.create";i:121;s:13:"etudes.update";i:122;s:13:"etudes.delete";i:123;s:12:"projets.view";i:124;s:14:"projets.create";i:125;s:14:"projets.update";i:126;s:14:"projets.delete";i:127;s:24:"projets.composantes.view";i:128;s:34:"projets.composantes.upload.execute";i:129;s:24:"projets.associer.execute";i:130;s:25:"projets.dissocier.execute";i:131;s:26:"projets.prorogation.update";i:132;s:26:"projets.prorogation.delete";i:133;s:26:"projets.financement.update";i:134;s:26:"projets.financement.delete";i:135;s:26:"projets.prorogation.create";i:136;s:26:"projets.financement.create";i:137;s:35:"projets.piece_jointe_projets.create";i:138;s:35:"projets.piece_jointe_projets.update";i:139;s:35:"projets.piece_jointe_projets.delete";i:140;s:24:"projets.cadreProjet.view";i:141;s:26:"projets.cadreProjet.create";i:142;s:26:"projets.cadreProjet.update";i:143;s:29:"projets.populationCibles.view";i:144;s:31:"projets.populationCibles.create";i:145;s:31:"projets.populationCibles.update";i:146;s:31:"projets.populationCibles.delete";i:147;s:29:"projets.etudeDisponibles.view";i:148;s:31:"projets.etudeDisponibles.create";i:149;s:31:"projets.etudeDisponibles.delete";i:150;s:28:"projets.etudeEnvisagees.view";i:151;s:30:"projets.etudeEnvisagees.create";i:152;s:30:"projets.etudeEnvisagees.update";i:153;s:30:"projets.etudeEnvisagees.delete";i:154;s:34:"projets.rechercheFinancements.view";i:155;s:36:"projets.rechercheFinancements.create";i:156;s:36:"projets.rechercheFinancements.update";i:157;s:36:"projets.rechercheFinancements.delete";i:158;s:29:"projets.planFinancements.view";i:159;s:31:"projets.planFinancements.create";i:160;s:31:"projets.planFinancements.update";i:161;s:31:"projets.planFinancements.delete";i:162;s:37:"projets.financementParComposante.view";i:163;s:39:"projets.financementParComposante.create";i:164;s:39:"projets.financementParComposante.update";i:165;s:39:"projets.financementParComposante.delete";i:166;s:43:"projets.financementParCategorieDepense.view";i:167;s:45:"projets.financementParCategorieDepense.create";i:168;s:45:"projets.financementParCategorieDepense.update";i:169;s:45:"projets.financementParCategorieDepense.delete";i:170;s:35:"projets.financementParBailleur.view";i:171;s:37:"projets.financementParBailleur.create";i:172;s:37:"projets.financementParBailleur.update";i:173;s:37:"projets.financementParBailleur.delete";i:174;s:55:"projets.financementParComposante.budgetAnnuelPrevu.view";i:175;s:47:"projets.planFinancements.budgetAnnuelPrevu.view";i:176;s:49:"projets.planFinancements.budgetAnnuelPrevu.create";i:177;s:49:"projets.planFinancements.budgetAnnuelPrevu.update";i:178;s:49:"projets.planFinancements.budgetAnnuelPrevu.delete";i:179;s:49:"projets.planFinancements.budgetAnnuelDepense.view";i:180;s:51:"projets.planFinancements.budgetAnnuelDepense.create";i:181;s:51:"projets.planFinancements.budgetAnnuelDepense.update";i:182;s:51:"projets.planFinancements.budgetAnnuelDepense.delete";i:183;s:50:"projets.financementParComposante.budgetAnnuel.view";i:184;s:42:"projets.planFinancements.budgetAnnuel.view";i:185;s:44:"projets.planFinancements.budgetAnnuel.create";i:186;s:44:"projets.planFinancements.budgetAnnuel.update";i:187;s:44:"projets.planFinancements.budgetAnnuel.delete";i:188;s:27:"projets.clotureProjets.view";i:189;s:29:"projets.clotureProjets.create";i:190;s:29:"projets.clotureProjets.update";i:191;s:29:"projets.clotureProjets.delete";i:192;s:25:"projets.associations.view";i:193;s:24:"projets.association.view";i:194;s:25:"cadre_developpements.view";i:195;s:27:"cadre_developpements.create";i:196;s:27:"cadre_developpements.update";i:197;s:27:"cadre_developpements.delete";i:198;s:41:"cadre_developpements.piece_jointes.create";i:199;s:41:"cadre_developpements.piece_jointes.update";i:200;s:41:"cadre_developpements.piece_jointes.delete";i:201;s:48:"cadre_developpements.financementParResultat.view";i:202;s:50:"cadre_developpements.financementParResultat.create";i:203;s:48:"cadre_developpements.financementParBailleur.view";i:204;s:50:"cadre_developpements.financementParBailleur.create";i:205;s:50:"cadre_developpements.financementParBailleur.update";i:206;s:50:"cadre_developpements.financementParBailleur.delete";i:207;s:64:"cadre_developpements.financementParBailleur.montantMobilise.view";i:208;s:66:"cadre_developpements.financementParBailleur.montantMobilise.create";i:209;s:66:"cadre_developpements.financementParBailleur.montantMobilise.update";i:210;s:66:"cadre_developpements.financementParBailleur.montantMobilise.delete";i:211;s:64:"cadre_developpements.financementParBailleur.montantConsomme.view";i:212;s:66:"cadre_developpements.financementParBailleur.montantConsomme.create";i:213;s:66:"cadre_developpements.financementParBailleur.montantConsomme.update";i:214;s:66:"cadre_developpements.financementParBailleur.montantConsomme.delete";i:215;s:65:"cadre_developpements.financementParBailleur.montantRecherche.view";i:216;s:67:"cadre_developpements.financementParBailleur.montantRecherche.create";i:217;s:67:"cadre_developpements.financementParBailleur.montantRecherche.update";i:218;s:67:"cadre_developpements.financementParBailleur.montantRecherche.delete";i:219;s:50:"cadre_developpements.financementParResultat.update";i:220;s:50:"cadre_developpements.financementParResultat.delete";i:221;s:64:"cadre_developpements.financementParResultat.montantMobilise.view";i:222;s:66:"cadre_developpements.financementParResultat.montantMobilise.create";i:223;s:66:"cadre_developpements.financementParResultat.montantMobilise.update";i:224;s:66:"cadre_developpements.financementParResultat.montantMobilise.delete";i:225;s:64:"cadre_developpements.financementParResultat.montantConsomme.view";i:226;s:66:"cadre_developpements.financementParResultat.montantConsomme.create";i:227;s:66:"cadre_developpements.financementParResultat.montantConsomme.update";i:228;s:66:"cadre_developpements.financementParResultat.montantConsomme.delete";i:229;s:65:"cadre_developpements.financementParResultat.montantRecherche.view";i:230;s:67:"cadre_developpements.financementParResultat.montantRecherche.create";i:231;s:67:"cadre_developpements.financementParResultat.montantRecherche.update";i:232;s:67:"cadre_developpements.financementParResultat.montantRecherche.delete";i:233;s:38:"cadre_developpements.associations.view";i:234;s:37:"cadre_developpements.association.view";i:235;s:41:"cadre_developpements.cadres_logiques.view";i:236;s:51:"cadre_developpements.cadres_logiques.upload.execute";i:237;s:37:"cadre_developpements.associer.execute";i:238;s:38:"cadre_developpements.dissocier.execute";i:239;s:37:"cadre_logiques.hypothese_risques.view";i:240;s:39:"cadre_logiques.hypothese_risques.create";i:241;s:39:"cadre_logiques.hypothese_risques.update";i:242;s:39:"cadre_logiques.hypothese_risques.delete";i:243;s:28:"cadre_logiques.produits.view";i:244;s:30:"cadre_logiques.produits.create";i:245;s:30:"cadre_logiques.produits.update";i:246;s:30:"cadre_logiques.produits.delete";i:247;s:37:"produits.piece_jointe_produits.create";i:248;s:37:"produits.piece_jointe_produits.update";i:249;s:37:"produits.piece_jointe_produits.delete";i:250;s:29:"cadre_logiques.activites.view";i:251;s:31:"cadre_logiques.activites.create";i:252;s:31:"cadre_logiques.activites.update";i:253;s:31:"cadre_logiques.activites.delete";i:254;s:39:"activites.piece_jointe_activites.create";i:255;s:39:"activites.piece_jointe_activites.update";i:256;s:39:"activites.piece_jointe_activites.delete";i:257;s:26:"indicateurs.upload.execute";i:258;s:33:"indicateurs.desagregation.execute";i:259;s:30:"donnee_indicateurs.create.view";i:260;s:25:"donnee_indicateurs.create";i:261;s:37:"donnee_indicateurs.uploadData.execute";i:262;s:42:"donneeIndicateur.extractionDonnees.execute";i:263;s:40:"donneeIndicateur.parametreSaisie.execute";i:264;s:37:"donneeIndicateur.matriceSaisie.create";i:265;s:32:"donneeIndicateur.validation.view";i:266;s:30:"donneeIndicateur.validees.view";i:267;s:30:"donneeIndicateur.rejetees.view";i:268;s:32:"donneeIndicateur.valider.execute";i:269;s:32:"donneeIndicateur.rejeter.execute";i:270;s:39:"donneeIndicateur.valider.global.execute";i:271;s:37:"donneeIndicateur.valider.tout.execute";i:272;s:39:"donneeIndicateur.rejeter.global.execute";i:273;s:25:"export_data_template.view";i:274;s:31:"export_cadre_data_template.view";i:275;s:17:"afficher_cmr.view";i:276;s:20:"telecharger_cmr.view";i:277;s:21:"projets.pilotage.view";i:278;s:31:"projets.pilotage.general.update";i:279;s:30:"projets.pilotage-annees.create";i:280;s:30:"projets.pilotage-annees.update";i:281;s:30:"projets.pilotage-annees.delete";i:282;s:31:"projets.audits-exercices.create";i:283;s:31:"projets.audits-exercices.update";i:284;s:31:"projets.audits-exercices.delete";i:285;s:23:"projets.rapports.create";i:286;s:23:"projets.rapports.delete";}s:5:"super";b:1;}',	2108988945),
('sysnise_cache_sysnise.dashboard.payload.v2',	'YTo0OntzOjU6InN0YXRzIjthOjg6e3M6MTM6InRvdGFsX3Byb2pldHMiO2k6NDtzOjE0OiJwcm9qZXRzX2FjdGlmcyI7aTozO3M6MTI6InRvdGFsX2NhZHJlcyI7aTo0O3M6MTc6InRvdGFsX2luZGljYXRldXJzIjtpOjc1O3M6MTc6InRvdGFsX2ZpbmFuY2VtZW50IjtkOjc0ODYyNzA7czoxODoidG90YWxfYnVkZ2V0X3ByZXZ1IjtkOjgwNTA1ODtzOjIwOiJ0b3RhbF9idWRnZXRfZGVwZW5zZSI7ZDoxMjtzOjE0OiJ0YXV4X2V4ZWN1dGlvbiI7ZDowLjAwMTQ5MDU3NTgzNDI4NzcxNTg7fXM6MTA6ImNoYXJ0c0RhdGEiO2E6NTp7czoyMzoiZmluYW5jZW1lbnRfcGFyX3NlY3RldXIiO086Mjk6IklsbHVtaW5hdGVcU3VwcG9ydFxDb2xsZWN0aW9uIjoyOntzOjg6IgAqAGl0ZW1zIjthOjM6e2k6MDtPOjg6InN0ZENsYXNzIjoyOntzOjc6InNlY3RldXIiO3M6NzoiRWxldmFnZSI7czo3OiJtb250YW50IjtzOjEwOiI3NDg0NjkwLjAwIjt9aToxO086ODoic3RkQ2xhc3MiOjI6e3M6Nzoic2VjdGV1ciI7czoxMToiQWdyaWN1bHR1cmUiO3M6NzoibW9udGFudCI7czoxMDoiNzQ4NDY0MC4wMCI7fWk6MjtPOjg6InN0ZENsYXNzIjoyOntzOjc6InNlY3RldXIiO3M6OToiRWR1Y2F0aW9uIjtzOjc6Im1vbnRhbnQiO3M6NToiODAuMDAiO319czoyODoiACoAZXNjYXBlV2hlbkNhc3RpbmdUb1N0cmluZyI7YjowO31zOjIyOiJmaW5hbmNlbWVudF9wYXJfcmVnaW9uIjtPOjI5OiJJbGx1bWluYXRlXFN1cHBvcnRcQ29sbGVjdGlvbiI6Mjp7czo4OiIAKgBpdGVtcyI7YTozOntpOjA7Tzo4OiJzdGRDbGFzcyI6Mjp7czo2OiJyZWdpb24iO3M6NToiRE9TU08iO3M6NzoibW9udGFudCI7czoxMDoiNzQ4NDY0MC4wMCI7fWk6MTtPOjg6InN0ZENsYXNzIjoyOntzOjY6InJlZ2lvbiI7czo2OiJBR0FERVoiO3M6NzoibW9udGFudCI7czoxMDoiNzQ4NDY0MC4wMCI7fWk6MjtPOjg6InN0ZENsYXNzIjoyOntzOjY6InJlZ2lvbiI7czo2OiJNQVJBREkiO3M6NzoibW9udGFudCI7czoxMDoiNzQ4NDY0MC4wMCI7fX1zOjI4OiIAKgBlc2NhcGVXaGVuQ2FzdGluZ1RvU3RyaW5nIjtiOjA7fXM6MTg6InByb2pldHNfcGFyX3N0YXR1dCI7TzoyOToiSWxsdW1pbmF0ZVxTdXBwb3J0XENvbGxlY3Rpb24iOjI6e3M6ODoiACoAaXRlbXMiO2E6Mjp7aTowO086ODoic3RkQ2xhc3MiOjI6e3M6Njoic3RhdHV0IjtzOjEwOiJFeMOpY3V0aW9uIjtzOjY6Im5vbWJyZSI7aTozO31pOjE7Tzo4OiJzdGRDbGFzcyI6Mjp7czo2OiJzdGF0dXQiO3M6MTQ6IklkZW50aWZpY2F0aW9uIjtzOjY6Im5vbWJyZSI7aToxO319czoyODoiACoAZXNjYXBlV2hlbkNhc3RpbmdUb1N0cmluZyI7YjowO31zOjI0OiJmaW5hbmNlbWVudF9wYXJfYmFpbGxldXIiO086Mjk6IklsbHVtaW5hdGVcU3VwcG9ydFxDb2xsZWN0aW9uIjoyOntzOjg6IgAqAGl0ZW1zIjthOjM6e2k6MDtPOjg6InN0ZENsYXNzIjoyOntzOjg6ImJhaWxsZXVyIjtzOjQ6IkVUQVQiO3M6NzoibW9udGFudCI7czo5OiI5ODc4OTcuMDAiO31pOjE7Tzo4OiJzdGRDbGFzcyI6Mjp7czo4OiJiYWlsbGV1ciI7czoxMzoidGVzdCBiYWlsbGV1ciI7czo3OiJtb250YW50IjtzOjg6Ijg1NTIyLjAwIjt9aToyO086ODoic3RkQ2xhc3MiOjI6e3M6ODoiYmFpbGxldXIiO3M6NjoiVU5JQ0VGIjtzOjc6Im1vbnRhbnQiO3M6NToiNTAuMDAiO319czoyODoiACoAZXNjYXBlV2hlbkNhc3RpbmdUb1N0cmluZyI7YjowO31zOjE3OiJldm9sdXRpb25fYnVkZ2V0cyI7TzoyOToiSWxsdW1pbmF0ZVxTdXBwb3J0XENvbGxlY3Rpb24iOjI6e3M6ODoiACoAaXRlbXMiO2E6Njp7aTowO086ODoic3RkQ2xhc3MiOjM6e3M6NToiYW5uZWUiO2k6MjAyMjtzOjQ6InR5cGUiO3M6MTA6IkJ1ZGdldGlzw6kiO3M6NzoibW9udGFudCI7czo3OiI1MDAwLjAwIjt9aToxO086ODoic3RkQ2xhc3MiOjM6e3M6NToiYW5uZWUiO2k6MjAyMztzOjQ6InR5cGUiO3M6NjoiUHLDqXZ1IjtzOjc6Im1vbnRhbnQiO3M6MTE6IjcwMDAwMDAwLjAwIjt9aToyO086ODoic3RkQ2xhc3MiOjM6e3M6NToiYW5uZWUiO2k6MjAyNTtzOjQ6InR5cGUiO3M6NjoiUHLDqXZ1IjtzOjc6Im1vbnRhbnQiO3M6NToiMjUuMDAiO31pOjM7Tzo4OiJzdGRDbGFzcyI6Mzp7czo1OiJhbm5lZSI7aToyMDI1O3M6NDoidHlwZSI7czo5OiJEw6lwZW5zw6kiO3M6NzoibW9udGFudCI7czo1OiIxMi4wMCI7fWk6NDtPOjg6InN0ZENsYXNzIjozOntzOjU6ImFubmVlIjtpOjIwMjU7czo0OiJ0eXBlIjtzOjEwOiJCdWRnZXRpc8OpIjtzOjc6Im1vbnRhbnQiO3M6OToiODAwMDI4LjAwIjt9aTo1O086ODoic3RkQ2xhc3MiOjM6e3M6NToiYW5uZWUiO2k6MjAyNjtzOjQ6InR5cGUiO3M6MTA6IkJ1ZGdldGlzw6kiO3M6NzoibW9udGFudCI7czo1OiIzMC4wMCI7fX1zOjI4OiIAKgBlc2NhcGVXaGVuQ2FzdGluZ1RvU3RyaW5nIjtiOjA7fX1zOjE4OiJwcm9qZXRzRmluYW5jZW1lbnQiO086Mjk6IklsbHVtaW5hdGVcU3VwcG9ydFxDb2xsZWN0aW9uIjoyOntzOjg6IgAqAGl0ZW1zIjthOjQ6e2k6MDtPOjg6InN0ZENsYXNzIjoxMjp7czoyOiJpZCI7aToxO3M6NToic2lnbGUiO3M6NToiUENSU1MiO3M6ODoiaW50aXR1bGUiO3M6NToiUENSU1MiO3M6MTc6ImRhdGVfZGVidXRfcHJldnVlIjtzOjEwOiIyMDI2LTA1LTIzIjtzOjE1OiJkYXRlX2Zpbl9wcmV2dWUiO3M6MTA6IjIwMjYtMDgtMjkiO3M6Njoic3RhdHV0IjtzOjEwOiJFeMOpY3V0aW9uIjtzOjE5OiJpbnN0aXR1dGlvbl90dXRlbGxlIjtzOjM5OiJNaW5pc3TDqHJlIGRlIGxFY29ub21pZSBldCBkZXMgRmluYW5jZXMiO3M6ODoic2VjdGV1cnMiO3M6MjA6IkFncmljdWx0dXJlLCBFbGV2YWdlIjtzOjE3OiJmaW5hbmNlbWVudF9wcmV2dSI7ZDo2OTU4OTtzOjE2OiJidWRnZXRfYnVkZ2V0aXNlIjtzOjk6IjgwNTAwMC4wMCI7czoxNDoiYnVkZ2V0X2RlcGVuc2UiO3M6MToiMCI7czoxNzoidGF1eF9jb25zb21tYXRpb24iO3M6NDoiMC4wMCI7fWk6MTtPOjg6InN0ZENsYXNzIjoxMjp7czoyOiJpZCI7aTo0O3M6NToic2lnbGUiO3M6NzoiUEhBU0FPQyI7czo4OiJpbnRpdHVsZSI7czo5OiJQSEFTQU9DIDIiO3M6MTc6ImRhdGVfZGVidXRfcHJldnVlIjtOO3M6MTU6ImRhdGVfZmluX3ByZXZ1ZSI7TjtzOjY6InN0YXR1dCI7czoxNDoiSWRlbnRpZmljYXRpb24iO3M6MTk6Imluc3RpdHV0aW9uX3R1dGVsbGUiO3M6Mzk6Ik1pbmlzdMOocmUgZGUgbEVjb25vbWllIGV0IGRlcyBGaW5hbmNlcyI7czo4OiJzZWN0ZXVycyI7czo5OiJFZHVjYXRpb24iO3M6MTc6ImZpbmFuY2VtZW50X3ByZXZ1IjtkOjcwMDAwMDAwMDA7czoxNjoiYnVkZ2V0X2J1ZGdldGlzZSI7czo1OiIyMy4wMCI7czoxNDoiYnVkZ2V0X2RlcGVuc2UiO3M6NToiMTIuMDAiO3M6MTc6InRhdXhfY29uc29tbWF0aW9uIjtzOjU6IjUyLjE3Ijt9aToyO086ODoic3RkQ2xhc3MiOjEyOntzOjI6ImlkIjtpOjM7czo1OiJzaWdsZSI7czo1OiJ0ZXN0MiI7czo4OiJpbnRpdHVsZSI7czo0OiJ0ZXMyIjtzOjE3OiJkYXRlX2RlYnV0X3ByZXZ1ZSI7TjtzOjE1OiJkYXRlX2Zpbl9wcmV2dWUiO047czo2OiJzdGF0dXQiO3M6MTA6IkV4w6ljdXRpb24iO3M6MTk6Imluc3RpdHV0aW9uX3R1dGVsbGUiO3M6Mzk6Ik1pbmlzdMOocmUgZGUgbEVjb25vbWllIGV0IGRlcyBGaW5hbmNlcyI7czo4OiJzZWN0ZXVycyI7czoxNToiRWxldmFnZSwgU2FudMOpIjtzOjE3OiJmaW5hbmNlbWVudF9wcmV2dSI7ZDowO3M6MTY6ImJ1ZGdldF9idWRnZXRpc2UiO3M6MToiMCI7czoxNDoiYnVkZ2V0X2RlcGVuc2UiO3M6MToiMCI7czoxNzoidGF1eF9jb25zb21tYXRpb24iO3M6MToiMCI7fWk6MztPOjg6InN0ZENsYXNzIjoxMjp7czoyOiJpZCI7aToyO3M6NToic2lnbGUiO3M6NDoidGVzdCI7czo4OiJpbnRpdHVsZSI7czo0OiJ0ZXN0IjtzOjE3OiJkYXRlX2RlYnV0X3ByZXZ1ZSI7TjtzOjE1OiJkYXRlX2Zpbl9wcmV2dWUiO047czo2OiJzdGF0dXQiO3M6MTA6IkV4w6ljdXRpb24iO3M6MTk6Imluc3RpdHV0aW9uX3R1dGVsbGUiO3M6Mzk6Ik1pbmlzdMOocmUgZGUgbEVjb25vbWllIGV0IGRlcyBGaW5hbmNlcyI7czo4OiJzZWN0ZXVycyI7czo3OiJFbGV2YWdlIjtzOjE3OiJmaW5hbmNlbWVudF9wcmV2dSI7ZDowO3M6MTY6ImJ1ZGdldF9idWRnZXRpc2UiO3M6NToiMzUuMDAiO3M6MTQ6ImJ1ZGdldF9kZXBlbnNlIjtzOjE6IjAiO3M6MTc6InRhdXhfY29uc29tbWF0aW9uIjtzOjQ6IjAuMDAiO319czoyODoiACoAZXNjYXBlV2hlbkNhc3RpbmdUb1N0cmluZyI7YjowO31zOjc6ImFsZXJ0ZXMiO086Mjk6IklsbHVtaW5hdGVcU3VwcG9ydFxDb2xsZWN0aW9uIjoyOntzOjg6IgAqAGl0ZW1zIjthOjE6e2k6MDthOjc6e3M6MjoiaWQiO2k6MTtzOjU6InNpZ2xlIjtzOjU6IlBDUlNTIjtzOjg6ImludGl0dWxlIjtzOjU6IlBDUlNTIjtzOjY6Im5pdmVhdSI7czo4OiJjcml0aXF1ZSI7czo3OiJtZXNzYWdlIjtzOjUxOiJBdmFuY2VtZW50IGZpbmFuY2llciB0csOocyBpbmbDqXJpZXVyIGF1IGNhbGVuZHJpZXIiO3M6OToiZXhlY3V0aW9uIjtkOjA7czo1OiJ0ZW1wcyI7ZDoxMDA7fX1zOjI4OiIAKgBlc2NhcGVXaGVuQ2FzdGluZ1RvU3RyaW5nIjtiOjA7fX0=',	1798729459);

DROP TABLE IF EXISTS "cache_locks";
CREATE TABLE "public"."cache_locks" (
    "key" character varying(255) NOT NULL,
    "owner" character varying(255) NOT NULL,
    "expiration" integer NOT NULL,
    CONSTRAINT "cache_locks_pkey" PRIMARY KEY ("key")
) WITH (oids = false);


DROP TABLE IF EXISTS "cadre_developpement_users";
DROP SEQUENCE IF EXISTS cadre_developpement_users_id_seq;
CREATE SEQUENCE cadre_developpement_users_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cadre_developpement_users" (
    "id" bigint DEFAULT nextval('cadre_developpement_users_id_seq') NOT NULL,
    "cadre_developpement" bigint NOT NULL,
    "userr" bigint NOT NULL,
    "user_id" bigint NOT NULL,
    "created_at" timestamp,
    "updated_at" timestamp,
    "deleted_on" timestamp(0),
    CONSTRAINT "cadre_developpement_user_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "cadre_developpement_user_cadre_developpement_user_key" ON "public"."cadre_developpement_users" USING btree ("cadre_developpement", "userr");


DROP TABLE IF EXISTS "cadre_developpements";
DROP SEQUENCE IF EXISTS cadre_developpements_id_seq;
CREATE SEQUENCE cadre_developpements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cadre_developpements" (
    "id" bigint DEFAULT nextval('cadre_developpements_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "structure_responsable" character varying(255),
    "annee_debut" integer,
    "annee_fin" integer,
    "description" text,
    "cadre_developpement_id" bigint,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "type_cadre_developpement_id" bigint DEFAULT '1',
    "user_id" bigint,
    "institution_tutelle_id" bigint NOT NULL,
    "cout_total_financement" bigint,
    "deleted_on" timestamp,
    CONSTRAINT "cadre_developpements_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "cadre_developpements" ("id", "intitule", "structure_responsable", "annee_debut", "annee_fin", "description", "cadre_developpement_id", "created_at", "updated_at", "type_cadre_developpement_id", "user_id", "institution_tutelle_id", "cout_total_financement", "deleted_on") VALUES
(1,	'PRR',	'Ministère de l''Economie et des Finances',	2025,	2029,	NULL,	NULL,	'2026-01-14 17:44:20',	'2026-01-14 17:44:20',	1,	1,	1,	NULL,	NULL),
(13,	'test',	NULL,	2026,	2026,	NULL,	NULL,	'2026-02-11 14:38:24',	'2026-02-11 14:38:24',	2,	1,	1,	NULL,	NULL),
(14,	'PRODEHA',	'MEHA',	2016,	2030,	NULL,	NULL,	'2026-02-14 11:14:21',	'2026-02-14 11:14:21',	1,	1,	1,	NULL,	NULL),
(15,	'PDS',	'MSP',	2019,	2026,	NULL,	NULL,	'2026-03-24 11:01:52',	'2026-03-24 11:06:50',	1,	1,	1,	30000000,	NULL),
(16,	'PCRSS',	NULL,	2026,	2026,	NULL,	NULL,	'2026-06-18 11:36:33',	'2026-06-18 11:36:33',	2,	2,	1,	NULL,	NULL),
(17,	'test',	NULL,	2026,	2026,	NULL,	NULL,	'2026-06-24 12:58:59',	'2026-06-24 12:58:59',	2,	2,	1,	NULL,	NULL),
(18,	'PDS',	'MSP',	2019,	2024,	NULL,	NULL,	'2026-08-13 09:08:43',	'2026-08-13 09:08:43',	1,	2,	1,	45863651,	NULL),
(19,	'PHASAOC 2',	NULL,	2026,	2026,	NULL,	NULL,	'2026-08-13 10:11:00',	'2026-08-13 10:11:00',	2,	2,	1,	NULL,	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."cadre_developpements" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('orientation_cadre_developpements', 'cadre_developpement_id', 'alignement_strategiques', 'cadre_developpement_id', 'cd_financement_par_bailleurs', 'cadre_developpement_id', 'cd_financement_par_resultats', 'cadre_developpement_id', 'piece_jointes', 'cadre_developpement_id', 'cadre_developpement_users', 'cadre_developpement');;

CREATE TRIGGER "sn_cascade_0_resultats" BEFORE UPDATE OF ON "public"."cadre_developpements" FOR EACH ROW EXECUTE FUNCTION sn_suppression_resultats_du_cadre();;

DELIMITER ;

DROP TABLE IF EXISTS "cadre_logiques";
DROP SEQUENCE IF EXISTS cadre_logiques_id_seq;
CREATE SEQUENCE cadre_logiques_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cadre_logiques" (
    "id" bigint DEFAULT nextval('cadre_logiques_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "niveau" integer,
    "cadre_logique_id" bigint,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "cadre_logiques_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "cadre_logiques" ("id", "intitule", "niveau", "cadre_logique_id", "created_at", "updated_at", "deleted_on") VALUES
(3,	'Impact : les conditions de vie des populations sont améliorées de manière durable',	NULL,	2,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(4,	'Changement Global 1 : la défense et la sécurité des personnes et des biens sont améliorées tout en préservant les intérêts fondamentaux du Niger',	NULL,	3,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(5,	'Changement Global 2 : les populations sont bien gouvernées de manière transparente, inclusive et redevable',	NULL,	3,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(6,	'Changement Global 3 : La croissance économique inclusive et créatrice d’emplois pour la souveraineté économique est améliorée',	NULL,	3,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(7,	'Changement Global 4 : l’offre des services sociaux et de la protection sociale est améliorée à travers notamment des reformes appropriées',	NULL,	3,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(8,	'Changement intermédiaire 1.1 : La défense nationale et la sécurisation du territoire sont renforcées',	NULL,	4,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(9,	'Changement intermédiaire 1.2 : Les conditions pour une paix durable et une cohésion sociale plus forte au sein des communautés sont établies tout en consolidant l’unité nationale',	NULL,	4,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(10,	'Changement intermédiaire 2.1 : L’accès des citoyens aux services judiciaires de qualité est renforcé, garantissant une justice indépendante et efficace',	NULL,	5,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(11,	'Changement intermédiaire 2.2 : La performance de l’administration publique (centrale et locale) est améliorée via la modernisation des processus, la promotion du mérite et la lutte contre la corruption',	NULL,	5,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(12,	'Changement intermédiaire 2.3 : Le cadre politique et institutionnel, participatif et souverain, favorisant la stabilité démocratique est opérationnel',	NULL,	5,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(13,	'Changement intermédiaire 2.4 : les fondements d’une identité nationale sont renforcés, favorisant la paix et la résilience sociale',	NULL,	5,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(14,	'Changement intermédiaire 3.1 :  la gestion de l’économie est améliorée',	NULL,	6,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(15,	'Changement intermédiaire 3.2 :  Les conditions pour une souveraineté alimentaire progressive sont créées',	NULL,	6,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(16,	'Changement intermédiaire 3.3 : Les approches innovantes pour l’écoulement des produits agricoles sont développées',	NULL,	6,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(17,	'Changement intermédiaire 3.4 : Les chaines de valeur minières et pétrolières sont développées',	NULL,	6,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(18,	'Changement intermédiaire 3.5 : Les acteurs économiques bénéficient des services énergétiques, de transport et de TIC de qualité',	NULL,	6,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(19,	'Changement intermédiaire 4.1 : Le système éducatif nigérien est adapté aux besoins d’insertion socio – économique des populations',	NULL,	7,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(20,	'Changement intermédiaire 4.2 : les recherches fondamentale et appliquée sont valorisées',	NULL,	7,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(21,	'Changement intermédiaire 4.3 : Les populations ont accès équitablement aux services de santé et d’hygiène de qualité',	NULL,	7,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(22,	'Changement intermédiaire 4.4 : Un système de protection sociale dynamique et adapté à la prévention et à la prise en charge efficace des situations de vulnérabilité est opérationnel',	NULL,	7,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(23,	'Changement intermédiaire 4.5 les conditions favorables à la protection, à l’employabilité et à l’entrepreneuriat des jeunes sont créées',	NULL,	7,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(24,	'Changement intermédiaire 4.6 : Les populations ont accès à l’eau potable de qualité et un cadre de vie sain',	NULL,	7,	'2026-01-14 17:46:13',	'2026-01-14 17:46:13',	NULL),
(27,	'IMPACT',	NULL,	26,	'2026-01-14 22:53:50',	'2026-01-14 22:53:50',	NULL),
(28,	'Effet1',	NULL,	27,	'2026-01-14 22:53:55',	'2026-01-14 22:53:55',	NULL),
(63,	'Impact',	NULL,	NULL,	'2026-02-14 11:14:55',	'2026-02-14 11:14:55',	NULL),
(32,	'Effet2',	NULL,	30,	'2026-01-15 09:43:50',	'2026-01-15 09:43:50',	NULL),
(33,	'CMR',	NULL,	NULL,	'2026-01-15 09:44:03',	'2026-01-15 09:44:09',	NULL),
(30,	'Impact',	NULL,	33,	'2026-01-15 09:43:42',	'2026-01-15 09:44:13',	NULL),
(31,	'Effet 1',	NULL,	NULL,	'2026-01-15 09:43:47',	'2026-01-15 09:45:10',	NULL),
(34,	'CMR',	NULL,	NULL,	'2026-01-15 15:33:07',	'2026-01-15 15:33:07',	NULL),
(35,	'Impact',	NULL,	34,	'2026-01-15 15:33:13',	'2026-01-15 15:33:13',	NULL),
(36,	'Effet 1',	NULL,	35,	'2026-01-15 15:33:18',	'2026-01-15 15:33:18',	NULL),
(37,	'Produit 1.1',	NULL,	36,	'2026-01-15 15:33:25',	'2026-01-15 15:33:25',	NULL),
(38,	'Effet2',	NULL,	35,	'2026-01-15 15:33:34',	'2026-01-15 15:33:47',	NULL),
(39,	'Produit 2.1',	NULL,	38,	'2026-01-15 15:33:59',	'2026-01-15 15:33:59',	NULL),
(40,	'PHASAOC',	NULL,	NULL,	'2026-01-20 14:16:50',	'2026-01-20 14:16:50',	NULL),
(42,	'Impact',	NULL,	41,	'2026-01-20 14:17:01',	'2026-01-20 14:17:01',	NULL),
(43,	'Effet 1',	NULL,	42,	'2026-01-20 14:17:07',	'2026-01-20 14:17:07',	NULL),
(44,	'Produit 1.1',	NULL,	43,	'2026-01-20 14:17:14',	'2026-01-20 14:17:14',	NULL),
(46,	'Effet 2',	NULL,	42,	'2026-01-20 14:17:31',	'2026-01-20 14:17:31',	NULL),
(47,	'Produit 2.1',	NULL,	46,	'2026-01-20 14:17:40',	'2026-01-20 14:17:40',	NULL),
(48,	'Produit 2.2',	NULL,	46,	'2026-01-20 14:17:46',	'2026-01-20 14:17:46',	NULL),
(49,	'Logique d''intervention',	NULL,	40,	'2026-01-20 14:17:56',	'2026-01-20 14:17:56',	NULL),
(50,	'Objectif général',	NULL,	49,	'2026-01-20 14:18:09',	'2026-01-20 14:18:09',	NULL),
(51,	'Objectif spécifique 1',	NULL,	50,	'2026-01-20 14:18:18',	'2026-01-20 14:18:18',	NULL),
(54,	'Logique d''intervention',	NULL,	NULL,	'2026-02-01 15:03:31',	'2026-02-01 15:03:31',	NULL),
(55,	'Objectif global',	NULL,	54,	'2026-02-01 15:03:39',	'2026-02-01 15:03:39',	NULL),
(56,	'Objectif spécifique 1',	NULL,	55,	'2026-02-01 15:03:53',	'2026-02-01 15:03:53',	NULL),
(57,	'Objectif spécifique 2',	NULL,	55,	'2026-02-01 15:03:58',	'2026-02-01 15:04:02',	NULL),
(45,	'Produit test',	NULL,	43,	'2026-01-20 14:17:23',	'2026-01-20 16:30:57',	NULL),
(41,	'CMR',	NULL,	40,	'2026-01-20 14:16:55',	'2026-01-20 16:32:06',	NULL),
(53,	'Financement',	NULL,	NULL,	'2026-01-20 16:39:01',	'2026-01-20 16:39:01',	NULL),
(26,	'CMR',	NULL,	NULL,	'2026-01-14 22:53:45',	'2026-02-02 01:37:31',	NULL),
(58,	'Produit 1.2',	NULL,	36,	'2026-02-02 14:56:46',	'2026-02-02 14:56:46',	NULL),
(59,	'Effet 2',	NULL,	27,	'2026-02-08 16:36:15',	'2026-02-08 16:36:15',	NULL),
(60,	'Produit 2.1',	NULL,	59,	'2026-02-08 16:36:21',	'2026-02-08 16:36:21',	NULL),
(61,	'Produit 2.2',	NULL,	59,	'2026-02-08 16:36:25',	'2026-02-08 16:36:25',	NULL),
(62,	'Produit 1.2',	NULL,	28,	'2026-02-08 16:36:32',	'2026-02-08 16:36:32',	NULL),
(29,	'Produit 1.1',	NULL,	28,	'2026-01-14 22:54:32',	'2026-02-08 16:36:39',	NULL),
(64,	'Objectif global',	NULL,	63,	'2026-02-14 11:15:02',	'2026-02-14 11:15:02',	NULL),
(66,	'Impact : intitule',	NULL,	65,	'2026-03-24 12:14:53',	'2026-03-24 12:14:53',	NULL),
(67,	'Effet global 1 : intitule',	NULL,	66,	'2026-03-24 12:15:07',	'2026-03-24 12:15:07',	NULL),
(73,	'Impact : les conditions de vie des populations sont améliorées de manière durable',	NULL,	72,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(69,	'Objectif global',	NULL,	68,	'2026-03-24 12:15:44',	'2026-03-24 12:15:44',	NULL),
(70,	'Objectif spécifique 1',	NULL,	69,	'2026-03-24 12:15:55',	'2026-03-24 12:15:55',	NULL),
(71,	'Objectif spécifique 2',	NULL,	69,	'2026-03-24 12:16:00',	'2026-03-24 12:16:00',	NULL),
(74,	'Changement Global 1 : la défense et la sécurité des personnes et des biens sont améliorées tout en préservant les intérêts fondamentaux du Niger',	NULL,	73,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(2,	'Resultats',	NULL,	NULL,	'2026-01-14 17:46:13',	'2026-06-24 12:40:23',	NULL),
(75,	'Changement Global 2 : les populations sont bien gouvernées de manière transparente, inclusive et redevable',	NULL,	73,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(76,	'Changement Global 3 : La croissance économique inclusive et créatrice d’emplois pour la souveraineté économique est améliorée',	NULL,	73,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(77,	'Changement Global 4 : l’offre des services sociaux et de la protection sociale est améliorée à travers notamment des reformes appropriées',	NULL,	73,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(78,	'Changement intermédiaire 1.1 : La défense nationale et la sécurisation du territoire sont renforcées',	NULL,	74,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(79,	'Changement intermédiaire 1.2 : Les conditions pour une paix durable et une cohésion sociale plus forte au sein des communautés sont établies tout en consolidant l’unité nationale',	NULL,	74,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(80,	'Changement intermédiaire 2.1 : L’accès des citoyens aux services judiciaires de qualité est renforcé, garantissant une justice indépendante et efficace',	NULL,	75,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(81,	'Changement intermédiaire 2.2 : La performance de l’administration publique (centrale et locale) est améliorée via la modernisation des processus, la promotion du mérite et la lutte contre la corruption',	NULL,	75,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(82,	'Changement intermédiaire 2.3 : Le cadre politique et institutionnel, participatif et souverain, favorisant la stabilité démocratique est opérationnel',	NULL,	75,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(83,	'Changement intermédiaire 2.4 : les fondements d’une identité nationale sont renforcés, favorisant la paix et la résilience sociale',	NULL,	75,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(84,	'Changement intermédiaire 3.1 :  la gestion de l’économie est améliorée',	NULL,	76,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(85,	'Changement intermédiaire 3.2 :  Les conditions pour une souveraineté alimentaire progressive sont créées',	NULL,	76,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(86,	'Changement intermédiaire 3.3 : Les approches innovantes pour l’écoulement des produits agricoles sont développées',	NULL,	76,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(87,	'Changement intermédiaire 3.4 : Les chaines de valeur minières et pétrolières sont développées',	NULL,	76,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(88,	'Changement intermédiaire 3.5 : Les acteurs économiques bénéficient des services énergétiques, de transport et de TIC de qualité',	NULL,	76,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(89,	'Changement intermédiaire 4.1 : Le système éducatif nigérien est adapté aux besoins d’insertion socio – économique des populations',	NULL,	77,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(90,	'Changement intermédiaire 4.2 : les recherches fondamentale et appliquée sont valorisées',	NULL,	77,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(91,	'Changement intermédiaire 4.3 : Les populations ont accès équitablement aux services de santé et d’hygiène de qualité',	NULL,	77,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(92,	'Changement intermédiaire 4.4 : Un système de protection sociale dynamique et adapté à la prévention et à la prise en charge efficace des situations de vulnérabilité est opérationnel',	NULL,	77,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(93,	'Changement intermédiaire 4.5 les conditions favorables à la protection, à l’employabilité et à l’entrepreneuriat des jeunes sont créées',	NULL,	77,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(94,	'Changement intermédiaire 4.6 : Les populations ont accès à l’eau potable de qualité et un cadre de vie sain',	NULL,	77,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(72,	'CMR',	NULL,	0,	'2026-03-30 14:58:17',	'2026-03-30 14:58:40',	NULL),
(95,	'CMR',	NULL,	NULL,	'2026-05-14 11:03:33',	'2026-05-14 11:03:33',	NULL),
(96,	'Effet global 1',	NULL,	95,	'2026-05-14 11:03:42',	'2026-05-14 11:03:42',	NULL),
(97,	'Effet sectoriel 1',	NULL,	96,	'2026-05-14 11:03:52',	'2026-05-14 11:03:52',	NULL),
(98,	'Produit 1',	NULL,	97,	'2026-05-14 11:03:58',	'2026-05-14 11:03:58',	NULL),
(99,	'CMR',	NULL,	NULL,	'2026-06-23 07:58:20',	'2026-06-23 07:58:20',	NULL),
(101,	'Effet global 1',	NULL,	100,	'2026-06-23 07:58:34',	'2026-06-23 07:58:34',	NULL),
(102,	'Effet sectoriel 1.1',	NULL,	101,	'2026-06-23 07:58:45',	'2026-06-23 07:58:45',	NULL),
(103,	'Produit 1',	NULL,	102,	'2026-06-23 07:58:52',	'2026-06-23 07:58:52',	NULL),
(105,	'Impact',	NULL,	99,	'2026-06-23 07:59:57',	'2026-06-23 07:59:57',	NULL),
(106,	'Effet global',	NULL,	105,	'2026-06-23 08:00:15',	'2026-06-23 08:00:15',	NULL),
(107,	'Produit 1.1',	NULL,	106,	'2026-06-23 08:00:33',	'2026-06-23 08:00:33',	NULL),
(112,	'CMR',	NULL,	NULL,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(113,	'Impact : les conditions de vie des populations sont améliorées de manière durable',	NULL,	112,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(114,	'Changement Global 1 : la défense et la sécurité des personnes et des biens sont améliorées tout en préservant les intérêts fondamentaux du Niger',	NULL,	113,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(115,	'Changement Global 2 : les populations sont bien gouvernées de manière transparente, inclusive et redevable',	NULL,	113,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(116,	'Changement Global 3 : La croissance économique inclusive et créatrice d’emplois pour la souveraineté économique est améliorée',	NULL,	113,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(117,	'Changement Global 4 : l’offre des services sociaux et de la protection sociale est améliorée à travers notamment des reformes appropriées',	NULL,	113,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(118,	'Changement intermédiaire 1.1 : La défense nationale et la sécurisation du territoire sont renforcées',	NULL,	114,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(119,	'Changement intermédiaire 1.2 : Les conditions pour une paix durable et une cohésion sociale plus forte au sein des communautés sont établies tout en consolidant l’unité nationale',	NULL,	114,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(120,	'Changement intermédiaire 2.1 : L’accès des citoyens aux services judiciaires de qualité est renforcé, garantissant une justice indépendante et efficace',	NULL,	115,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(121,	'Changement intermédiaire 2.2 : La performance de l’administration publique (centrale et locale) est améliorée via la modernisation des processus, la promotion du mérite et la lutte contre la corruption',	NULL,	115,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(122,	'Changement intermédiaire 2.3 : Le cadre politique et institutionnel, participatif et souverain, favorisant la stabilité démocratique est opérationnel',	NULL,	115,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(123,	'Changement intermédiaire 2.4 : les fondements d’une identité nationale sont renforcés, favorisant la paix et la résilience sociale',	NULL,	115,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(124,	'Changement intermédiaire 3.1 :  la gestion de l’économie est améliorée',	NULL,	116,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(125,	'Changement intermédiaire 3.2 :  Les conditions pour une souveraineté alimentaire progressive sont créées',	NULL,	116,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(126,	'Changement intermédiaire 3.3 : Les approches innovantes pour l’écoulement des produits agricoles sont développées',	NULL,	116,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(127,	'Changement intermédiaire 3.4 : Les chaines de valeur minières et pétrolières sont développées',	NULL,	116,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(128,	'Changement intermédiaire 3.5 : Les acteurs économiques bénéficient des services énergétiques, de transport et de TIC de qualité',	NULL,	116,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(129,	'Changement intermédiaire 4.1 : Le système éducatif nigérien est adapté aux besoins d’insertion socio – économique des populations',	NULL,	117,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(130,	'Changement intermédiaire 4.2 : les recherches fondamentale et appliquée sont valorisées',	NULL,	117,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(131,	'Changement intermédiaire 4.3 : Les populations ont accès équitablement aux services de santé et d’hygiène de qualité',	NULL,	117,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(132,	'Changement intermédiaire 4.4 : Un système de protection sociale dynamique et adapté à la prévention et à la prise en charge efficace des situations de vulnérabilité est opérationnel',	NULL,	117,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(133,	'Changement intermédiaire 4.5 les conditions favorables à la protection, à l’employabilité et à l’entrepreneuriat des jeunes sont créées',	NULL,	117,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(134,	'Changement intermédiaire 4.6 : Les populations ont accès à l’eau potable de qualité et un cadre de vie sain',	NULL,	117,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(135,	'CMR',	NULL,	NULL,	'2026-08-13 10:12:24',	'2026-08-13 10:12:24',	NULL),
(136,	'Effe 1',	NULL,	135,	'2026-08-13 10:12:30',	'2026-08-13 10:12:30',	NULL),
(137,	'Effet 2',	NULL,	135,	'2026-08-13 10:12:36',	'2026-08-13 10:12:36',	NULL),
(138,	'Produit 1.1',	NULL,	136,	'2026-08-13 10:12:43',	'2026-08-13 10:12:43',	NULL),
(139,	'Produit 1.2',	NULL,	136,	'2026-08-13 10:12:54',	'2026-08-13 10:12:54',	NULL),
(140,	'Produit 2.1',	NULL,	137,	'2026-08-13 10:13:03',	'2026-08-13 10:13:03',	NULL),
(141,	'Produit 2.2',	NULL,	137,	'2026-08-13 10:13:09',	'2026-08-13 10:13:09',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."cadre_logiques" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('cadre_logiques', 'cadre_logique_id', 'cadre_mesure_resultats', 'cadre_logique_id', 'hypothese_risques', 'cadre_logique_id', 'activites', 'cadre_logique_id', 'composante_produits', 'produit_id', 'produits', 'cadre_logique_id', 'orientation_cadre_developpements', 'cadre_logique_id', 'projet_cadre_logique', 'cadre_logique_id', 'alignement_strategiques', 'cadre_logique_id', 'cd_financement_par_resultats', 'cadre_logique_id');;

DELIMITER ;

DROP TABLE IF EXISTS "cadre_mesure_resultats";
DROP SEQUENCE IF EXISTS cadre_mesure_resultats_id_seq;
CREATE SEQUENCE cadre_mesure_resultats_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cadre_mesure_resultats" (
    "id" bigint DEFAULT nextval('cadre_mesure_resultats_id_seq') NOT NULL,
    "indicateur_id" bigint NOT NULL,
    "cadre_logique_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "cadre_mesure_resultats_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "cadre_mesure_resultat_unique" ON "public"."cadre_mesure_resultats" USING btree ("indicateur_id", "cadre_logique_id");

INSERT INTO "cadre_mesure_resultats" ("id", "indicateur_id", "cadre_logique_id", "created_at", "updated_at", "deleted_on") VALUES
(1,	20,	28,	'2026-01-14 22:54:06',	'2026-01-14 22:54:06',	NULL),
(2,	25,	28,	'2026-01-14 22:54:06',	'2026-01-14 22:54:06',	NULL),
(3,	25,	27,	'2026-01-14 22:54:09',	'2026-01-14 22:54:09',	NULL),
(4,	39,	27,	'2026-01-14 22:54:11',	'2026-01-14 22:54:11',	NULL),
(5,	25,	29,	'2026-01-14 22:54:44',	'2026-01-14 22:54:44',	NULL),
(6,	75,	73,	'2026-03-30 15:52:46',	'2026-03-30 15:52:46',	NULL),
(7,	25,	73,	'2026-04-01 09:52:45',	'2026-04-01 09:52:45',	NULL),
(8,	39,	73,	'2026-04-01 09:52:46',	'2026-04-01 09:52:46',	NULL),
(9,	66,	73,	'2026-04-01 09:53:05',	'2026-04-01 09:53:05',	NULL),
(10,	34,	73,	'2026-04-01 09:53:12',	'2026-04-01 09:53:12',	NULL),
(11,	18,	73,	'2026-04-01 09:53:18',	'2026-04-01 09:53:18',	NULL),
(12,	40,	73,	'2026-04-01 09:54:06',	'2026-04-01 09:54:06',	NULL),
(13,	20,	3,	'2026-05-21 12:35:08',	'2026-05-21 12:35:08',	NULL),
(14,	27,	3,	'2026-05-21 12:35:13',	'2026-05-21 12:35:13',	NULL),
(15,	20,	106,	'2026-06-24 13:36:53',	'2026-06-24 13:36:53',	NULL),
(16,	25,	106,	'2026-06-24 13:36:54',	'2026-06-24 13:36:54',	NULL),
(17,	11,	107,	'2026-06-24 13:36:56',	'2026-06-24 13:36:56',	NULL),
(18,	66,	107,	'2026-06-24 13:36:59',	'2026-06-24 13:36:59',	NULL),
(19,	42,	5,	'2026-12-31 15:06:25',	'2026-12-31 15:06:25',	NULL),
(20,	12,	5,	'2026-12-31 15:06:25',	'2026-12-31 15:06:25',	NULL);

DROP TABLE IF EXISTS "categorie_depenses";
DROP SEQUENCE IF EXISTS categorie_depenses_id_seq;
CREATE SEQUENCE categorie_depenses_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."categorie_depenses" (
    "id" bigint DEFAULT nextval('categorie_depenses_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "categorie_depenses_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "categorie_depenses_intitule_unique" ON "public"."categorie_depenses" USING btree ("intitule");

INSERT INTO "categorie_depenses" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Biens',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Travaux',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Fonctionnement',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'test catégorie',	'2026-06-18 10:35:50',	'2026-06-18 10:35:50',	NULL),
(3,	'Services (consultations)',	'2026-01-14 18:42:57.958402',	'2026-08-13 10:34:31',	NULL);

DROP TABLE IF EXISTS "cd_financement_annuel_par_bailleurs";
DROP SEQUENCE IF EXISTS cd_financement_annuel_par_bailleurs_id_seq;
CREATE SEQUENCE cd_financement_annuel_par_bailleurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cd_financement_annuel_par_bailleurs" (
    "id" bigint DEFAULT nextval('cd_financement_annuel_par_bailleurs_id_seq') NOT NULL,
    "plan_financement_id" bigint NOT NULL,
    "annee" integer NOT NULL,
    "statut_montant_financement_id" integer NOT NULL,
    "montant" numeric(15,2),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "cd_financement_annuel_par_bailleurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "cd_financement_annuel_par_bailleurs_unique_active" ON "public"."cd_financement_annuel_par_bailleurs" USING btree ("plan_financement_id", "annee", "statut_montant_financement_id");

INSERT INTO "cd_financement_annuel_par_bailleurs" ("id", "plan_financement_id", "annee", "statut_montant_financement_id", "montant", "created_at", "updated_at", "deleted_on") VALUES
(4,	3,	2025,	1,	2000000.00,	'2026-03-24 11:46:17',	'2026-03-24 11:46:17',	NULL),
(6,	3,	2025,	2,	1500000.00,	'2026-03-24 11:54:12',	'2026-03-24 11:54:12',	NULL),
(7,	2,	2025,	2,	2000000.00,	'2026-03-30 10:50:26',	'2026-03-30 10:50:26',	NULL);

DROP TABLE IF EXISTS "cd_financement_annuel_par_resultats";
DROP SEQUENCE IF EXISTS cd_financement_annuel_par_resultats_id_seq;
CREATE SEQUENCE cd_financement_annuel_par_resultats_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cd_financement_annuel_par_resultats" (
    "id" bigint DEFAULT nextval('cd_financement_annuel_par_resultats_id_seq') NOT NULL,
    "plan_financement_id" bigint NOT NULL,
    "annee" integer NOT NULL,
    "statut_montant_financement_id" integer NOT NULL,
    "montant" numeric(15,2),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "cd_financement_annuel_par_resultats_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "cd_financement_annuel_par_resultats_unique_active" ON "public"."cd_financement_annuel_par_resultats" USING btree ("plan_financement_id", "annee", "statut_montant_financement_id");

INSERT INTO "cd_financement_annuel_par_resultats" ("id", "plan_financement_id", "annee", "statut_montant_financement_id", "montant", "created_at", "updated_at", "deleted_on") VALUES
(7,	4,	2025,	1,	1500000.00,	'2026-03-24 12:13:36',	'2026-03-24 12:13:36',	NULL);

DROP TABLE IF EXISTS "cd_financement_par_bailleurs";
DROP SEQUENCE IF EXISTS cd_financement_par_bailleurs_id_seq;
CREATE SEQUENCE cd_financement_par_bailleurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cd_financement_par_bailleurs" (
    "id" bigint DEFAULT nextval('cd_financement_par_bailleurs_id_seq') NOT NULL,
    "cadre_developpement_id" bigint NOT NULL,
    "bailleur_id" bigint,
    "montant" numeric(15,2),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "cd_financement_par_bailleur_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "cd_financement_par_bailleurs_unique_active" ON "public"."cd_financement_par_bailleurs" USING btree ("cadre_developpement_id", "bailleur_id");

INSERT INTO "cd_financement_par_bailleurs" ("id", "cadre_developpement_id", "bailleur_id", "montant", "created_at", "updated_at", "deleted_on") VALUES
(2,	15,	2,	7000000.00,	'2026-03-24 11:05:09',	'2026-03-24 11:05:09',	NULL),
(3,	15,	3,	3000000.00,	'2026-03-24 11:19:20',	'2026-03-24 11:29:01',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."cd_financement_par_bailleurs" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('cd_financement_annuel_par_bailleurs', 'plan_financement_id');;

DELIMITER ;

DROP TABLE IF EXISTS "cd_financement_par_resultats";
DROP SEQUENCE IF EXISTS cd_financement_par_resultats_id_seq;
CREATE SEQUENCE cd_financement_par_resultats_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cd_financement_par_resultats" (
    "id" bigint DEFAULT nextval('cd_financement_par_resultats_id_seq') NOT NULL,
    "cadre_developpement_id" bigint NOT NULL,
    "cadre_logique_id" bigint,
    "montant" numeric(15,2),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "cd_financement_par_resultat_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "cd_financement_par_resultats_unique_active" ON "public"."cd_financement_par_resultats" USING btree ("cadre_developpement_id", "cadre_logique_id");

INSERT INTO "cd_financement_par_resultats" ("id", "cadre_developpement_id", "cadre_logique_id", "montant", "created_at", "updated_at", "deleted_on") VALUES
(4,	15,	4,	2000000.00,	'2026-03-24 12:11:29',	'2026-03-24 12:11:29',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."cd_financement_par_resultats" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('cd_financement_annuel_par_resultats', 'plan_financement_id');;

DELIMITER ;

DROP TABLE IF EXISTS "cloture_projets";
DROP SEQUENCE IF EXISTS cloture_projets_id_seq;
CREATE SEQUENCE cloture_projets_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."cloture_projets" (
    "id" bigint DEFAULT nextval('cloture_projets_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "cout_effectif" double precision,
    "date_debut_effectif" date,
    "date_fin_effectif" date,
    "duree_effectif" integer,
    "rapport_achevement" text,
    "conclusion_rapport_achevement" text,
    "date_rapport_achevement" date,
    "rapport_cloture" text,
    "conclusion_rapport_cloture" text,
    "date_rapport_cloture" date,
    "date_fermeture_comptes" date,
    "reference_document_fermeture_comptes" text,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "cloture_projets_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "commentaire_valeur_indicateurs";
DROP SEQUENCE IF EXISTS commentaire_valeur_indicateurs_id_seq;
CREATE SEQUENCE commentaire_valeur_indicateurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."commentaire_valeur_indicateurs" (
    "id" bigint DEFAULT nextval('commentaire_valeur_indicateurs_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "commentaire_valeur_indicateurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "commentaire_valeur_indicateurs_intitule_unique" ON "public"."commentaire_valeur_indicateurs" USING btree ("intitule");

INSERT INTO "commentaire_valeur_indicateurs" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'RAS',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'...',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'///',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "composante_produits";
DROP SEQUENCE IF EXISTS composante_produits_id_seq;
CREATE SEQUENCE composante_produits_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."composante_produits" (
    "id" bigint DEFAULT nextval('composante_produits_id_seq') NOT NULL,
    "produit_id" bigint NOT NULL,
    "composante_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "composante_produits_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "composante_produit_unique" ON "public"."composante_produits" USING btree ("produit_id", "composante_id");

INSERT INTO "composante_produits" ("id", "produit_id", "composante_id", "created_at", "updated_at", "deleted_on") VALUES
(11,	98,	13,	'2026-05-14 11:04:24',	'2026-05-14 11:04:24',	NULL),
(13,	138,	40,	'2026-08-13 10:13:32',	'2026-08-13 10:13:32',	NULL),
(14,	139,	40,	'2026-08-13 10:13:32',	'2026-08-13 10:13:32',	NULL),
(15,	140,	41,	'2026-08-13 10:13:44',	'2026-08-13 10:13:44',	NULL),
(16,	141,	41,	'2026-08-13 10:13:45',	'2026-08-13 10:13:45',	NULL);

DROP TABLE IF EXISTS "composantes";
DROP SEQUENCE IF EXISTS composantes_id_seq;
CREATE SEQUENCE composantes_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."composantes" (
    "id" bigint DEFAULT nextval('composantes_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "composante_id" bigint,
    "projet_id" bigint,
    "niveau" integer,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "composantes_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "composantes" ("id", "intitule", "composante_id", "projet_id", "niveau", "created_at", "updated_at", "deleted_on") VALUES
(13,	'Composante 1',	NULL,	6,	NULL,	'2026-05-14 11:04:20',	'2026-05-14 11:04:20',	NULL),
(32,	'composante 1',	NULL,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(33,	'composante 2',	NULL,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(34,	'composante 1.1',	32,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(35,	'composante 1.2',	32,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(36,	'composante 1.3',	32,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(37,	'composante 2.1',	33,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(38,	'composante 2.2',	33,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(39,	'composante 2.3',	33,	1,	NULL,	'2026-07-08 11:28:46',	'2026-07-08 11:28:46',	NULL),
(40,	'Compsante 1',	NULL,	4,	NULL,	'2026-08-13 10:13:30',	'2026-08-13 10:13:30',	NULL),
(41,	'Compsante 2',	NULL,	4,	NULL,	'2026-08-13 10:13:36',	'2026-08-13 10:13:36',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."composantes" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('composantes', 'composante_id', 'composante_produits', 'composante_id', 'projet_plan_financements', 'composante_id');;

DELIMITER ;

DROP TABLE IF EXISTS "desagregation_indicateur";
DROP SEQUENCE IF EXISTS desagregation_indicateur_id_seq;
CREATE SEQUENCE desagregation_indicateur_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."desagregation_indicateur" (
    "id" bigint DEFAULT nextval('desagregation_indicateur_id_seq') NOT NULL,
    "desagregation_id" bigint NOT NULL,
    "indicateur_id" bigint NOT NULL,
    "deleted_on" timestamp(0),
    CONSTRAINT "desagregation_indicateur_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "desagregation_indicateur_unique" ON "public"."desagregation_indicateur" USING btree ("desagregation_id", "indicateur_id");


DROP TABLE IF EXISTS "desagregations";
DROP SEQUENCE IF EXISTS desagregations_id_seq;
CREATE SEQUENCE desagregations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."desagregations" (
    "id" bigint DEFAULT nextval('desagregations_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "type_desagregation_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "desagregations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "desagregations_intitule_unique" ON "public"."desagregations" USING btree ("intitule");

INSERT INTO "desagregations" ("id", "intitule", "type_desagregation_id", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Femme',	1,	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Homme',	1,	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Urbain',	2,	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Rural',	2,	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'Total',	3,	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "devises";
DROP SEQUENCE IF EXISTS devises_id_seq;
CREATE SEQUENCE devises_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."devises" (
    "id" bigint DEFAULT nextval('devises_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "devises_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "devises_intitule_unique" ON "public"."devises" USING btree ("intitule");

INSERT INTO "devises" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'USD',	'2026-01-14 22:57:41.237633',	'2026-01-14 22:57:41.237633',	NULL),
(2,	'EUR',	'2026-01-14 22:57:41.237633',	'2026-01-14 22:57:41.237633',	NULL);

DROP TABLE IF EXISTS "donnee_indicateur_desagregation";
DROP SEQUENCE IF EXISTS donnee_indicateur_desagregation_id_seq;
CREATE SEQUENCE donnee_indicateur_desagregation_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."donnee_indicateur_desagregation" (
    "id" bigint DEFAULT nextval('donnee_indicateur_desagregation_id_seq') NOT NULL,
    "donnee_indicateur_id" bigint NOT NULL,
    "desagregation_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "donnee_indicateur_desagregation_pkey" PRIMARY KEY ("donnee_indicateur_id", "desagregation_id"),
    CONSTRAINT "donnee_indicateur_desagregation_unique" UNIQUE ("id")
) WITH (oids = false);

INSERT INTO "donnee_indicateur_desagregation" ("id", "donnee_indicateur_id", "desagregation_id", "created_at", "updated_at", "deleted_on") VALUES
(1,	1,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(2,	2,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(3,	3,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(4,	4,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(5,	5,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(6,	6,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(7,	7,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(8,	8,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(9,	9,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(10,	10,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(11,	11,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(12,	12,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(13,	13,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(14,	14,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(15,	15,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(16,	16,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(17,	17,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(18,	18,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(19,	19,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(20,	20,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(21,	21,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(22,	22,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(23,	23,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(24,	24,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(25,	25,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(26,	26,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(27,	27,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(28,	28,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(29,	29,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(30,	30,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(31,	31,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(32,	32,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(33,	33,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(34,	34,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(35,	35,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(36,	36,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(37,	37,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(38,	38,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(39,	39,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(40,	40,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(41,	41,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(42,	42,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(43,	43,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(44,	44,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(45,	45,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(46,	46,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(47,	47,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(48,	48,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(49,	49,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(50,	50,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(51,	51,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(52,	52,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(53,	53,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(54,	54,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(55,	55,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(56,	56,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(57,	57,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(58,	58,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(59,	59,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(60,	60,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(61,	61,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(62,	62,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(63,	63,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(64,	64,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(65,	65,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(66,	66,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(67,	67,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(68,	68,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(69,	69,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(70,	70,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(71,	71,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(72,	72,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(73,	73,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(74,	74,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(75,	75,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(76,	76,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(77,	77,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(78,	78,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(79,	79,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(80,	80,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(81,	81,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(82,	82,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(83,	83,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(84,	84,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(85,	85,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(86,	86,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(87,	87,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(88,	88,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(89,	89,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(90,	90,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(91,	91,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(92,	92,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(93,	93,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(94,	94,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(95,	95,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(96,	96,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(97,	97,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(98,	98,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(99,	99,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(100,	100,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(101,	101,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(102,	102,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(103,	103,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(104,	104,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(105,	105,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(106,	106,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(107,	107,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(108,	108,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(109,	109,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(110,	110,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(111,	111,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(112,	112,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(113,	113,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(114,	114,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(115,	115,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(116,	116,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(117,	117,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(118,	118,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(119,	119,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(120,	120,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(121,	121,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(122,	122,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(123,	123,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(124,	124,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(125,	125,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(126,	126,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(127,	127,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(128,	128,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(129,	129,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(130,	130,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(131,	131,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(132,	132,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(133,	133,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(134,	134,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(135,	135,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(136,	136,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(137,	137,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(138,	138,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(139,	139,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(140,	140,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(141,	141,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(142,	142,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(143,	143,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(144,	144,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(145,	145,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(146,	146,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(147,	147,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(148,	148,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(149,	149,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(150,	150,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(151,	151,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(152,	152,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(153,	153,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(154,	154,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(155,	155,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(156,	156,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(157,	157,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(158,	158,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(159,	159,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(160,	160,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(161,	161,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(162,	162,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(163,	163,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(164,	164,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(165,	165,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(166,	166,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(167,	167,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(168,	168,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(169,	169,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(170,	170,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(171,	171,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(172,	172,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(173,	173,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(174,	174,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(175,	175,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(176,	176,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(177,	177,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(178,	178,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(179,	179,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(180,	180,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(181,	181,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(182,	182,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(183,	183,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(184,	184,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(185,	185,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(186,	186,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(187,	187,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(188,	188,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(189,	189,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(190,	190,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(191,	191,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(192,	192,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(193,	193,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(194,	194,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(195,	195,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(196,	196,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(197,	197,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(198,	198,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(199,	199,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(200,	200,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(201,	201,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(202,	202,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(203,	203,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(204,	204,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(205,	205,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(206,	206,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(207,	207,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(208,	208,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(209,	209,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(210,	210,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(211,	211,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(212,	212,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(213,	213,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(214,	214,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(215,	215,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(216,	216,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(217,	217,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(218,	218,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(219,	219,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(220,	220,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(221,	221,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(222,	222,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(223,	223,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(224,	224,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(225,	225,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(226,	226,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(227,	227,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(228,	228,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(229,	229,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(230,	230,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(231,	231,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(232,	232,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(233,	233,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(234,	234,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(235,	235,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(236,	236,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(237,	237,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(238,	238,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(239,	239,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(240,	240,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(241,	241,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(242,	242,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(243,	243,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(244,	244,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(245,	245,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(246,	246,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(247,	247,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(248,	248,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(249,	249,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(250,	250,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(251,	251,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(252,	252,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(253,	253,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(254,	254,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(255,	255,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(256,	256,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(257,	257,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(258,	258,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(259,	259,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(260,	260,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(261,	261,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(262,	262,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(263,	263,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(264,	264,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(265,	265,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(266,	266,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(267,	267,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(268,	268,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(269,	269,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(270,	270,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(271,	271,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(272,	272,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(273,	273,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(274,	274,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(275,	275,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(276,	276,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(277,	277,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(278,	278,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(279,	279,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(280,	280,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(281,	281,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(282,	282,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(283,	283,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(284,	284,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(285,	285,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(286,	286,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(287,	287,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(288,	288,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(289,	289,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(290,	290,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(291,	291,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(292,	292,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(293,	293,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(294,	294,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(295,	295,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(296,	296,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(297,	297,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(298,	298,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(299,	299,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(300,	300,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(301,	301,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(302,	302,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(303,	303,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(304,	304,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(305,	305,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(306,	306,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(307,	307,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(308,	308,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(309,	309,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(310,	310,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(311,	311,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(312,	312,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(313,	313,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(314,	314,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(315,	315,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(316,	316,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(317,	317,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(318,	318,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(319,	319,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(320,	320,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(321,	321,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(322,	322,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(323,	323,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(324,	324,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(325,	325,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(326,	326,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(327,	327,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(328,	328,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(329,	329,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(330,	330,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(331,	331,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(332,	332,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(333,	333,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(334,	334,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(335,	335,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(336,	336,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(337,	337,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(338,	338,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(339,	339,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(340,	340,	5,	'2026-01-14 19:05:30.239223',	'2026-01-14 19:05:30.239223',	NULL),
(341,	341,	5,	'2026-02-10 12:37:12.080294',	'2026-02-10 12:37:12.080294',	NULL),
(342,	342,	5,	'2026-02-10 12:37:50.584383',	'2026-02-10 12:37:50.584383',	NULL),
(343,	343,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(344,	344,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(345,	345,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(346,	346,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(347,	347,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(348,	348,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(349,	349,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(350,	350,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(351,	351,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(352,	352,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(353,	353,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(354,	354,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(355,	355,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(356,	356,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(357,	357,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(358,	358,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(359,	359,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(360,	360,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(361,	361,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(362,	362,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(363,	363,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(364,	364,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(365,	365,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(366,	366,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(367,	367,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(368,	368,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(369,	369,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(370,	370,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(371,	371,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(372,	372,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(373,	373,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(374,	374,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(375,	375,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(376,	376,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(377,	377,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(378,	378,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(379,	379,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(380,	380,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(381,	381,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(382,	382,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(383,	383,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(384,	384,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(385,	385,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(386,	386,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(387,	387,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(388,	388,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(389,	389,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(390,	390,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(391,	391,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(392,	392,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(393,	393,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(394,	394,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(395,	395,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(396,	396,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(397,	397,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(398,	398,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(399,	399,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(400,	400,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(401,	401,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(402,	402,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(403,	403,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(404,	404,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(405,	405,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(406,	406,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(407,	407,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(408,	408,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(409,	409,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(410,	410,	5,	'2026-03-30 17:58:36.480438',	'2026-03-30 17:58:36.480438',	NULL),
(411,	411,	5,	'2026-04-01 12:08:03.151559',	'2026-04-01 12:08:03.151559',	NULL),
(412,	412,	5,	'2026-04-01 12:08:03.151559',	'2026-04-01 12:08:03.151559',	NULL),
(413,	413,	5,	'2026-04-01 12:08:03.151559',	'2026-04-01 12:08:03.151559',	NULL),
(414,	414,	5,	'2026-04-01 12:08:03.151559',	'2026-04-01 12:08:03.151559',	NULL),
(415,	415,	5,	'2026-08-13 11:17:44.119421',	'2026-08-13 11:17:44.119421',	NULL),
(416,	416,	5,	'2026-08-13 11:21:48.499934',	'2026-08-13 11:21:48.499934',	NULL),
(417,	417,	5,	'2026-08-13 11:21:48.499934',	'2026-08-13 11:21:48.499934',	NULL),
(418,	418,	5,	'2026-08-13 11:21:48.499934',	'2026-08-13 11:21:48.499934',	NULL),
(419,	419,	5,	'2026-08-13 11:21:48.499934',	'2026-08-13 11:21:48.499934',	NULL);

DROP TABLE IF EXISTS "donnee_indicateurs";
DROP SEQUENCE IF EXISTS donnee_indicateurs_id_seq;
CREATE SEQUENCE donnee_indicateurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."donnee_indicateurs" (
    "id" bigint DEFAULT nextval('donnee_indicateurs_id_seq') NOT NULL,
    "nature_donnee_id" bigint NOT NULL,
    "indicateur_id" bigint NOT NULL,
    "zone_id" bigint NOT NULL,
    "periode_id" bigint NOT NULL,
    "source_indicateur_id" bigint NOT NULL,
    "unite_indicateur_id" bigint NOT NULL,
    "commentaire_valeur_indicateur_id" bigint NOT NULL,
    "valeur" double precision NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "statut" character varying(50),
    "commentaire_rejet" text,
    "deleted_on" timestamp(0),
    "desagregation_cle" text DEFAULT '' NOT NULL,
    CONSTRAINT "donnee_indicateurs_id_unique" UNIQUE ("id"),
    CONSTRAINT "donnee_indicateurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "donnee_indicateurs_cle_active" ON "public"."donnee_indicateurs" USING btree ("nature_donnee_id", "indicateur_id", "zone_id", "periode_id", "source_indicateur_id", "unite_indicateur_id", "commentaire_valeur_indicateur_id", "desagregation_cle");

INSERT INTO "donnee_indicateurs" ("id", "nature_donnee_id", "indicateur_id", "zone_id", "periode_id", "source_indicateur_id", "unite_indicateur_id", "commentaire_valeur_indicateur_id", "valeur", "created_at", "updated_at", "statut", "commentaire_rejet", "deleted_on", "desagregation_cle") VALUES
(1,	1,	1,	1,	26,	1,	1,	1,	39.34,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(2,	1,	2,	1,	26,	1,	1,	1,	68.2,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(3,	1,	3,	1,	26,	2,	2,	1,	65.92,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(4,	1,	4,	1,	26,	1,	1,	1,	82.5,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(5,	1,	5,	1,	26,	3,	1,	1,	16.5,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(6,	1,	6,	1,	26,	4,	1,	1,	54.49,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(7,	1,	7,	1,	26,	5,	1,	1,	30.95,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(8,	1,	8,	1,	26,	5,	1,	1,	20,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(9,	1,	9,	1,	26,	1,	1,	1,	13.4,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(10,	1,	10,	1,	26,	1,	1,	1,	73.5,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(11,	1,	11,	1,	26,	6,	1,	1,	76,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(12,	1,	12,	1,	26,	7,	3,	1,	18,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(13,	1,	13,	1,	26,	7,	1,	1,	70.15,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(14,	1,	14,	1,	26,	1,	1,	1,	43.4,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(15,	1,	15,	1,	26,	8,	4,	1,	3,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(16,	1,	16,	1,	26,	9,	1,	1,	60,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(17,	1,	17,	1,	26,	10,	1,	1,	74,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(18,	1,	18,	1,	26,	7,	1,	1,	75,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(19,	1,	19,	1,	26,	7,	1,	1,	35,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(20,	1,	20,	1,	26,	11,	1,	1,	80,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(21,	1,	21,	1,	26,	12,	5,	1,	90,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(22,	1,	22,	1,	26,	13,	1,	1,	6.6,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(23,	1,	23,	1,	26,	1,	6,	1,	0.306,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(24,	1,	24,	1,	26,	14,	1,	1,	92,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(25,	1,	25,	1,	26,	15,	1,	1,	50,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(26,	1,	26,	1,	26,	16,	1,	1,	8.4,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(27,	1,	28,	1,	26,	18,	1,	1,	9.2,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(28,	1,	29,	1,	26,	13,	1,	1,	29,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(29,	1,	30,	1,	26,	19,	1,	1,	43,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(30,	1,	31,	1,	26,	19,	1,	1,	10,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(31,	1,	32,	1,	26,	19,	1,	1,	5,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(32,	1,	33,	1,	26,	13,	1,	1,	7,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(33,	1,	34,	1,	26,	20,	1,	1,	40.3,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(34,	1,	35,	1,	26,	21,	1,	1,	18.7,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(35,	1,	36,	1,	26,	22,	1,	1,	34,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(36,	1,	37,	1,	26,	22,	1,	1,	60,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(37,	1,	38,	1,	26,	23,	1,	1,	3.7,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(38,	1,	39,	1,	26,	23,	1,	1,	7.1,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(39,	1,	40,	1,	26,	24,	1,	1,	29.8,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(40,	1,	41,	1,	26,	25,	7,	1,	12.31,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(41,	1,	42,	1,	26,	26,	3,	1,	24,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(42,	1,	43,	1,	26,	27,	1,	1,	75,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(43,	1,	44,	1,	26,	27,	1,	1,	62,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(44,	1,	45,	1,	26,	1,	1,	1,	38.5,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(45,	1,	46,	1,	26,	28,	8,	1,	65,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(46,	1,	47,	1,	26,	29,	9,	1,	287.2,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(47,	1,	48,	1,	26,	30,	1,	1,	44.3,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(48,	1,	49,	1,	26,	30,	1,	1,	13.6,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(49,	1,	50,	1,	26,	30,	1,	1,	7.95,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(50,	1,	51,	1,	26,	30,	1,	1,	14.68,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(51,	1,	52,	1,	26,	31,	2,	1,	2.86,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(52,	1,	53,	1,	26,	32,	10,	1,	61,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(53,	1,	54,	1,	26,	33,	5,	1,	2.05,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(54,	1,	55,	1,	26,	22,	1,	1,	20,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(55,	1,	58,	1,	26,	37,	1,	1,	61.49,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(56,	1,	59,	1,	26,	38,	1,	1,	52.57,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(57,	1,	60,	1,	26,	39,	1,	1,	35,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(58,	1,	61,	1,	26,	40,	1,	1,	8.7,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(59,	1,	62,	1,	26,	41,	1,	1,	45,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(60,	1,	63,	1,	26,	1,	1,	1,	62.1,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(61,	1,	64,	1,	26,	42,	1,	1,	23.2,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(62,	1,	65,	1,	26,	1,	1,	1,	9.4,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(63,	1,	66,	1,	26,	43,	1,	1,	90.47,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(64,	1,	67,	1,	26,	43,	1,	1,	55.83,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(65,	1,	68,	1,	26,	44,	1,	1,	18,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(66,	1,	69,	1,	26,	45,	1,	1,	30,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(67,	1,	70,	1,	26,	46,	1,	1,	62.7,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(68,	1,	71,	1,	26,	47,	1,	1,	50,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(69,	1,	1,	1,	27,	1,	1,	1,	37.14,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(70,	1,	2,	1,	27,	1,	1,	1,	66.5,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(71,	1,	3,	1,	27,	2,	2,	1,	65.95,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(72,	1,	4,	1,	27,	1,	1,	1,	84.2,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(73,	1,	5,	1,	27,	3,	1,	1,	12.8,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(74,	1,	6,	1,	27,	4,	1,	1,	55.86,	'2026-01-14 18:05:30',	'2026-01-14 18:05:30',	'en_attente',	NULL,	NULL,	'5'),
(75,	1,	7,	1,	27,	5,	1,	1,	25.95,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(76,	1,	8,	1,	27,	5,	1,	1,	21.88,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(77,	1,	9,	1,	27,	1,	1,	1,	15.5,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(78,	1,	10,	1,	27,	1,	1,	1,	80,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(79,	1,	11,	1,	27,	6,	1,	1,	77,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(80,	1,	12,	1,	27,	7,	3,	1,	17,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(81,	1,	13,	1,	27,	7,	1,	1,	71.64,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(82,	1,	14,	1,	27,	1,	1,	1,	45.1,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(83,	1,	15,	1,	27,	8,	4,	1,	4,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(84,	1,	16,	1,	27,	9,	1,	1,	70,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(85,	1,	17,	1,	27,	10,	1,	1,	78,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(86,	1,	18,	1,	27,	7,	1,	1,	87.5,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(87,	1,	19,	1,	27,	7,	1,	1,	40,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(88,	1,	20,	1,	27,	11,	1,	1,	85,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(89,	1,	21,	1,	27,	12,	5,	1,	95,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(90,	1,	22,	1,	27,	13,	1,	1,	6.7,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(91,	1,	23,	1,	27,	1,	6,	1,	0.3,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(92,	1,	24,	1,	27,	14,	1,	1,	93,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(93,	1,	25,	1,	27,	15,	1,	1,	75,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(94,	1,	26,	1,	27,	16,	1,	1,	8.9,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(95,	1,	28,	1,	27,	18,	1,	1,	8.5,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(96,	1,	29,	1,	27,	13,	1,	1,	29.45,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(97,	1,	30,	1,	27,	19,	1,	1,	46,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(98,	1,	31,	1,	27,	19,	1,	1,	7,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(99,	1,	32,	1,	27,	19,	1,	1,	5,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(100,	1,	33,	1,	27,	13,	1,	1,	6.9,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(101,	1,	34,	1,	27,	20,	1,	1,	41.8,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(102,	1,	35,	1,	27,	21,	1,	1,	17.9,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(103,	1,	36,	1,	27,	22,	1,	1,	36,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(104,	1,	37,	1,	27,	22,	1,	1,	61,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(105,	1,	38,	1,	27,	23,	1,	1,	4,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(106,	1,	39,	1,	27,	23,	1,	1,	7.1,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(107,	1,	40,	1,	27,	24,	1,	1,	35,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(108,	1,	41,	1,	27,	25,	7,	1,	12.84,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(109,	1,	42,	1,	27,	26,	3,	1,	25,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(110,	1,	43,	1,	27,	27,	1,	1,	100,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(111,	1,	44,	1,	27,	27,	1,	1,	66,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(112,	1,	45,	1,	27,	1,	1,	1,	39.92,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(113,	1,	46,	1,	27,	28,	8,	1,	62,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(114,	1,	47,	1,	27,	29,	9,	1,	264,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(115,	1,	48,	1,	27,	30,	1,	1,	46.3,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(116,	1,	49,	1,	27,	30,	1,	1,	14.6,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(117,	1,	50,	1,	27,	30,	1,	1,	8.8,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(118,	1,	51,	1,	27,	30,	1,	1,	15.66,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(119,	1,	52,	1,	27,	31,	2,	1,	3.02,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(120,	1,	53,	1,	27,	32,	10,	1,	59.5,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(121,	1,	54,	1,	27,	33,	5,	1,	2.02,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(122,	1,	55,	1,	27,	22,	1,	1,	40,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(123,	1,	58,	1,	27,	37,	1,	1,	63.56,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(124,	1,	59,	1,	27,	38,	1,	1,	57.64,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(125,	1,	60,	1,	27,	39,	1,	1,	45,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(126,	1,	61,	1,	27,	40,	1,	1,	7.7,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(127,	1,	62,	1,	27,	41,	1,	1,	55,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(128,	1,	63,	1,	27,	1,	1,	1,	71.6,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(129,	1,	64,	1,	27,	42,	1,	1,	25,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(130,	1,	65,	1,	27,	1,	1,	1,	9,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(131,	1,	66,	1,	27,	43,	1,	1,	95,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(132,	1,	67,	1,	27,	43,	1,	1,	58.02,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(133,	1,	68,	1,	27,	44,	1,	1,	20,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(134,	1,	69,	1,	27,	45,	1,	1,	40,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(135,	1,	70,	1,	27,	46,	1,	1,	66.8,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(136,	1,	71,	1,	27,	47,	1,	1,	60,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(137,	1,	1,	1,	28,	1,	1,	1,	36.07,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(138,	1,	2,	1,	28,	1,	1,	1,	64.84,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(139,	1,	3,	1,	28,	2,	2,	1,	66.38,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(140,	1,	4,	1,	28,	1,	1,	1,	85.94,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(141,	1,	5,	1,	28,	3,	1,	1,	9,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(142,	1,	6,	1,	28,	4,	1,	1,	57.26,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(143,	1,	7,	1,	28,	5,	1,	1,	20.95,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(144,	1,	8,	1,	28,	5,	1,	1,	23.77,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(145,	1,	9,	1,	28,	1,	1,	1,	17.93,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(146,	1,	10,	1,	28,	1,	1,	1,	83.54,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(147,	1,	11,	1,	28,	6,	1,	1,	79,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(148,	1,	12,	1,	28,	7,	3,	1,	17,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(149,	1,	13,	1,	28,	7,	1,	1,	72,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(150,	1,	14,	1,	28,	1,	1,	1,	46.87,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(151,	1,	15,	1,	28,	8,	4,	1,	5,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(152,	1,	16,	1,	28,	9,	1,	1,	80,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(153,	1,	17,	1,	28,	10,	1,	1,	92,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(154,	1,	18,	1,	28,	7,	1,	1,	100,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(155,	1,	19,	1,	28,	7,	1,	1,	45,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(156,	1,	20,	1,	28,	11,	1,	1,	90,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(157,	1,	21,	1,	28,	12,	5,	1,	100,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(158,	1,	22,	1,	28,	13,	1,	1,	6.5,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(159,	1,	23,	1,	28,	1,	6,	1,	0.294,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(160,	1,	24,	1,	28,	14,	1,	1,	94,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(161,	1,	25,	1,	28,	15,	1,	1,	85,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(162,	1,	26,	1,	28,	16,	1,	1,	9.3,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(163,	1,	28,	1,	28,	18,	1,	1,	7.9,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(164,	1,	29,	1,	28,	13,	1,	1,	29.91,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(165,	1,	30,	1,	28,	19,	1,	1,	49,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(166,	1,	31,	1,	28,	19,	1,	1,	8,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(167,	1,	32,	1,	28,	19,	1,	1,	4,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(168,	1,	33,	1,	28,	13,	1,	1,	6.8,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(169,	1,	34,	1,	28,	20,	1,	1,	42.7,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(170,	1,	35,	1,	28,	21,	1,	1,	19.6,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(171,	1,	36,	1,	28,	22,	1,	1,	40,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(172,	1,	37,	1,	28,	22,	1,	1,	62,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(173,	1,	38,	1,	28,	23,	1,	1,	4.3,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(174,	1,	39,	1,	28,	23,	1,	1,	7.3,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(175,	1,	40,	1,	28,	24,	1,	1,	41.11,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(176,	1,	41,	1,	28,	25,	7,	1,	13.11,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(177,	1,	42,	1,	28,	26,	3,	1,	24,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(178,	1,	43,	1,	28,	27,	1,	1,	100,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(179,	1,	44,	1,	28,	27,	1,	1,	70,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(180,	1,	45,	1,	28,	1,	1,	1,	39.92,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(181,	1,	46,	1,	28,	28,	8,	1,	59,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(182,	1,	47,	1,	28,	29,	9,	1,	264,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(183,	1,	48,	1,	28,	30,	1,	1,	48.3,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(184,	1,	49,	1,	28,	30,	1,	1,	15.6,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(185,	1,	50,	1,	28,	30,	1,	1,	9.55,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(186,	1,	51,	1,	28,	30,	1,	1,	16.64,	'2026-01-14 18:05:31',	'2026-01-14 18:05:31',	'en_attente',	NULL,	NULL,	'5'),
(187,	1,	52,	1,	28,	31,	2,	1,	3.17,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(188,	1,	53,	1,	28,	32,	10,	1,	58.04,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(189,	1,	54,	1,	28,	33,	5,	1,	1.99,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(190,	1,	55,	1,	28,	22,	1,	1,	57,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(191,	1,	58,	1,	28,	37,	1,	1,	65.7,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(192,	1,	59,	1,	28,	38,	1,	1,	62.7,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(193,	1,	60,	1,	28,	39,	1,	1,	55,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(194,	1,	61,	1,	28,	40,	1,	1,	6.8,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(195,	1,	62,	1,	28,	41,	1,	1,	67,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(196,	1,	63,	1,	28,	1,	1,	1,	81,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(197,	1,	64,	1,	28,	42,	1,	1,	26.9,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(198,	1,	65,	1,	28,	1,	1,	1,	8.6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(199,	1,	66,	1,	28,	43,	1,	1,	95,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(200,	1,	67,	1,	28,	43,	1,	1,	60.21,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(201,	1,	68,	1,	28,	44,	1,	1,	22,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(202,	1,	69,	1,	28,	45,	1,	1,	40,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(203,	1,	70,	1,	28,	46,	1,	1,	66.84,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(204,	1,	71,	1,	28,	47,	1,	1,	65,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(205,	1,	1,	1,	29,	1,	1,	1,	35.91,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(206,	1,	2,	1,	29,	1,	1,	1,	63.23,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(207,	1,	3,	1,	29,	2,	2,	1,	66.81,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(208,	1,	4,	1,	29,	1,	1,	1,	87.71,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(209,	1,	5,	1,	29,	3,	1,	1,	5.3,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(210,	1,	6,	1,	29,	4,	1,	1,	58.7,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(211,	1,	7,	1,	29,	5,	1,	1,	15.95,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(212,	1,	8,	1,	29,	5,	1,	1,	25.66,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(213,	1,	9,	1,	29,	1,	1,	1,	20.74,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(214,	1,	10,	1,	29,	1,	1,	1,	87.23,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(215,	1,	11,	1,	29,	6,	1,	1,	80,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(216,	1,	12,	1,	29,	7,	3,	1,	15,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(217,	1,	13,	1,	29,	7,	1,	1,	73,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(218,	1,	14,	1,	29,	1,	1,	1,	48.7,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(219,	1,	15,	1,	29,	8,	4,	1,	6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(220,	1,	16,	1,	29,	9,	1,	1,	90,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(221,	1,	17,	1,	29,	10,	1,	1,	96,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(222,	1,	18,	1,	29,	7,	1,	1,	100,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(223,	1,	19,	1,	29,	7,	1,	1,	50,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(224,	1,	20,	1,	29,	11,	1,	1,	95,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(225,	1,	21,	1,	29,	12,	5,	1,	105,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(226,	1,	22,	1,	29,	13,	1,	1,	6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(227,	1,	23,	1,	29,	1,	6,	1,	0.288,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(228,	1,	24,	1,	29,	14,	1,	1,	95,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(229,	1,	25,	1,	29,	15,	1,	1,	90,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(230,	1,	26,	1,	29,	16,	1,	1,	9.6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(231,	1,	28,	1,	29,	18,	1,	1,	7.4,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(232,	1,	29,	1,	29,	13,	1,	1,	30.37,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(233,	1,	30,	1,	29,	19,	1,	1,	53,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(234,	1,	31,	1,	29,	19,	1,	1,	14,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(235,	1,	32,	1,	29,	19,	1,	1,	5,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(236,	1,	33,	1,	29,	13,	1,	1,	6.7,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(237,	1,	34,	1,	29,	20,	1,	1,	43.6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(238,	1,	35,	1,	29,	21,	1,	1,	20.5,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(239,	1,	36,	1,	29,	22,	1,	1,	42,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(240,	1,	37,	1,	29,	22,	1,	1,	63,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(241,	1,	38,	1,	29,	23,	1,	1,	4.2,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(242,	1,	39,	1,	29,	23,	1,	1,	6.9,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(243,	1,	40,	1,	29,	24,	1,	1,	48.28,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(244,	1,	41,	1,	29,	25,	7,	1,	13.26,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(245,	1,	42,	1,	29,	26,	3,	1,	22,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(246,	1,	43,	1,	29,	27,	1,	1,	100,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(247,	1,	44,	1,	29,	27,	1,	1,	75,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(248,	1,	45,	1,	29,	1,	1,	1,	41.39,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(249,	1,	46,	1,	29,	28,	8,	1,	56,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(250,	1,	47,	1,	29,	29,	9,	1,	240.8,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(251,	1,	48,	1,	29,	30,	1,	1,	50.3,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(252,	1,	49,	1,	29,	30,	1,	1,	16.6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(253,	1,	50,	1,	29,	30,	1,	1,	10.3,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(254,	1,	51,	1,	29,	30,	1,	1,	17.62,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(255,	1,	52,	1,	29,	31,	2,	1,	3.34,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(256,	1,	53,	1,	29,	32,	10,	1,	56.61,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(257,	1,	54,	1,	29,	33,	5,	1,	1.96,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(258,	1,	55,	1,	29,	22,	1,	1,	28,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(259,	1,	58,	1,	29,	37,	1,	1,	67.91,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(260,	1,	59,	1,	29,	38,	1,	1,	67.77,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(261,	1,	60,	1,	29,	39,	1,	1,	65,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(262,	1,	61,	1,	29,	40,	1,	1,	6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(263,	1,	62,	1,	29,	41,	1,	1,	82,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(264,	1,	63,	1,	29,	1,	1,	1,	90.5,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(265,	1,	64,	1,	29,	42,	1,	1,	29,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(266,	1,	65,	1,	29,	1,	1,	1,	8.3,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(267,	1,	66,	1,	29,	43,	1,	1,	95,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(268,	1,	67,	1,	29,	43,	1,	1,	62.4,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(269,	1,	68,	1,	29,	44,	1,	1,	25,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(270,	1,	69,	1,	29,	45,	1,	1,	40,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(271,	1,	70,	1,	29,	46,	1,	1,	66.88,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(272,	1,	71,	1,	29,	47,	1,	1,	68,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(273,	1,	1,	1,	30,	1,	1,	1,	34.71,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(274,	1,	2,	1,	30,	1,	1,	1,	61.65,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(275,	1,	3,	1,	30,	2,	2,	1,	67.24,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(276,	1,	4,	1,	30,	1,	1,	1,	89.51,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(277,	1,	5,	1,	30,	3,	1,	1,	1.5,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(278,	1,	6,	1,	30,	4,	1,	1,	60.18,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(279,	1,	7,	1,	30,	5,	1,	1,	10.95,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(280,	1,	8,	1,	30,	5,	1,	1,	27.54,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(281,	1,	9,	1,	30,	1,	1,	1,	23.99,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(282,	1,	10,	1,	30,	1,	1,	1,	91.09,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(283,	1,	11,	1,	30,	6,	1,	1,	80,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(284,	1,	12,	1,	30,	7,	3,	1,	15,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(285,	1,	13,	1,	30,	7,	1,	1,	74,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(286,	1,	14,	1,	30,	1,	1,	1,	50.61,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(287,	1,	15,	1,	30,	8,	4,	1,	7,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(288,	1,	16,	1,	30,	9,	1,	1,	100,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(289,	1,	17,	1,	30,	10,	1,	1,	100,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(290,	1,	18,	1,	30,	7,	1,	1,	100,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(291,	1,	19,	1,	30,	7,	1,	1,	50,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(292,	1,	20,	1,	30,	11,	1,	1,	100,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(293,	1,	21,	1,	30,	12,	5,	1,	110,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(294,	1,	22,	1,	30,	13,	1,	1,	6,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(295,	1,	23,	1,	30,	1,	6,	1,	0.283,	'2026-01-14 18:05:32',	'2026-01-14 18:05:32',	'en_attente',	NULL,	NULL,	'5'),
(296,	1,	24,	1,	30,	14,	1,	1,	96,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(297,	1,	25,	1,	30,	15,	1,	1,	95,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(298,	1,	26,	1,	30,	16,	1,	1,	9.8,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(299,	1,	28,	1,	30,	18,	1,	1,	6.8,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(300,	1,	29,	1,	30,	13,	1,	1,	30.84,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(301,	1,	30,	1,	30,	19,	1,	1,	56,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(302,	1,	31,	1,	30,	19,	1,	1,	16,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(303,	1,	32,	1,	30,	19,	1,	1,	5,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(305,	1,	34,	1,	30,	20,	1,	1,	44.5,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(306,	1,	35,	1,	30,	21,	1,	1,	21.5,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(308,	1,	37,	1,	30,	22,	1,	1,	64,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(311,	1,	40,	1,	30,	24,	1,	1,	56.71,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(312,	1,	41,	1,	30,	25,	7,	1,	13.41,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(313,	1,	42,	1,	30,	26,	3,	1,	20,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(314,	1,	43,	1,	30,	27,	1,	1,	100,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(315,	1,	44,	1,	30,	27,	1,	1,	80,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(316,	1,	45,	1,	30,	1,	1,	1,	42.92,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(317,	1,	46,	1,	30,	28,	8,	1,	54,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(318,	1,	47,	1,	30,	29,	9,	1,	240.8,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(319,	1,	48,	1,	30,	30,	1,	1,	52.3,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(320,	1,	49,	1,	30,	30,	1,	1,	17.6,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(323,	1,	52,	1,	30,	31,	2,	1,	3.52,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(324,	1,	53,	1,	30,	32,	10,	1,	55.22,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(325,	1,	54,	1,	30,	33,	5,	1,	1.93,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(328,	1,	59,	1,	30,	38,	1,	1,	72.83,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(331,	1,	62,	1,	30,	41,	1,	1,	100,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(332,	1,	63,	1,	30,	1,	1,	1,	100,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(333,	1,	64,	1,	30,	42,	1,	1,	31.3,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(335,	1,	66,	1,	30,	43,	1,	1,	95,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(336,	1,	67,	1,	30,	43,	1,	1,	64.59,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(337,	1,	68,	1,	30,	44,	1,	1,	27,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(338,	1,	69,	1,	30,	45,	1,	1,	40,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(339,	1,	70,	1,	30,	46,	1,	1,	66.92,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(340,	1,	71,	1,	30,	47,	1,	1,	70,	'2026-01-14 18:05:33',	'2026-01-14 18:05:33',	'en_attente',	NULL,	NULL,	'5'),
(326,	1,	55,	1,	30,	22,	1,	1,	10,	'2026-01-14 18:05:33',	'2026-01-14 18:06:15',	'valide',	NULL,	NULL,	'5'),
(310,	1,	39,	1,	30,	23,	1,	1,	6.5,	'2026-01-14 18:05:33',	'2026-01-14 18:06:31',	'valide',	NULL,	NULL,	'5'),
(321,	1,	50,	1,	30,	30,	1,	1,	11.05,	'2026-01-14 18:05:33',	'2026-01-14 18:06:31',	'valide',	NULL,	NULL,	'5'),
(322,	1,	51,	1,	30,	30,	1,	1,	18.6,	'2026-01-14 18:05:33',	'2026-01-14 18:06:31',	'valide',	NULL,	NULL,	'5'),
(327,	1,	58,	1,	30,	37,	1,	1,	70.2,	'2026-01-14 18:05:33',	'2026-01-14 18:06:31',	'valide',	NULL,	NULL,	'5'),
(342,	2,	1,	1,	26,	1,	1,	1,	10,	'2026-02-10 11:37:50',	'2026-02-10 11:37:50',	'en_attente',	NULL,	NULL,	'5'),
(329,	1,	60,	1,	30,	39,	1,	1,	80,	'2026-01-14 18:05:33',	'2026-01-14 18:08:16',	'rejete',	'données non conforme',	NULL,	'5'),
(330,	1,	61,	1,	30,	40,	1,	1,	5.3,	'2026-01-14 18:05:33',	'2026-01-14 18:08:16',	'rejete',	'données non conforme',	NULL,	'5'),
(309,	1,	38,	1,	30,	23,	1,	1,	4.2,	'2026-01-14 18:05:33',	'2026-01-14 18:09:18',	'valide',	NULL,	NULL,	'5'),
(307,	1,	36,	1,	30,	22,	1,	1,	45,	'2026-01-14 18:05:33',	'2026-01-15 09:47:00',	'valide',	NULL,	NULL,	'5'),
(334,	1,	65,	1,	30,	1,	1,	1,	7.9,	'2026-01-14 18:05:33',	'2026-01-15 09:47:00',	'valide',	NULL,	NULL,	'5'),
(304,	1,	33,	1,	30,	13,	1,	1,	6.6,	'2026-01-14 18:05:33',	'2026-01-15 09:48:49',	'valide',	NULL,	NULL,	'5'),
(341,	2,	1,	1,	25,	1,	1,	1,	10.2,	'2026-02-10 11:37:12',	'2026-02-10 11:37:12',	'en_attente',	NULL,	NULL,	'5'),
(343,	3,	1,	1,	22,	1,	1,	1,	41.2,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(344,	3,	2,	1,	22,	1,	1,	1,	71.5,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(345,	3,	3,	1,	24,	2,	2,	1,	65.9,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(346,	3,	4,	1,	22,	1,	1,	1,	79.2,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(347,	3,	5,	1,	25,	3,	1,	1,	20.3,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(348,	3,	6,	1,	23,	4,	1,	1,	50.37,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(349,	3,	7,	1,	24,	5,	1,	1,	35.95,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(350,	3,	8,	1,	24,	5,	1,	1,	18.04,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(351,	3,	9,	1,	22,	1,	1,	1,	9.3,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(352,	3,	10,	1,	22,	1,	1,	1,	60.4,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(353,	3,	11,	1,	23,	6,	1,	1,	74.4,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(354,	3,	12,	1,	24,	7,	3,	1,	19,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(355,	3,	13,	1,	25,	7,	1,	1,	70.15,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(356,	3,	14,	1,	22,	1,	1,	1,	40.1,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(357,	3,	15,	1,	25,	8,	4,	1,	2,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(358,	3,	16,	1,	22,	9,	1,	1,	37.65,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(359,	3,	17,	1,	25,	10,	1,	1,	70,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(360,	3,	18,	1,	25,	7,	1,	1,	50,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(361,	3,	19,	1,	25,	7,	1,	1,	30.1,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(362,	3,	20,	1,	19,	11,	1,	1,	40,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(363,	3,	21,	1,	24,	12,	5,	1,	85,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(364,	3,	22,	1,	25,	13,	1,	1,	8.5,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(365,	3,	23,	1,	22,	1,	6,	1,	0.33,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(366,	3,	24,	1,	25,	14,	1,	1,	68.98,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(367,	3,	25,	1,	25,	15,	1,	1,	15,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(368,	3,	26,	1,	25,	16,	1,	1,	7,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(369,	3,	28,	1,	24,	18,	1,	1,	11.7,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(370,	3,	29,	1,	25,	13,	1,	1,	26.45,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(371,	3,	30,	1,	23,	19,	1,	1,	37,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(372,	3,	31,	1,	25,	19,	1,	1,	13.35,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(373,	3,	32,	1,	25,	19,	1,	1,	18,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(374,	3,	33,	1,	25,	13,	1,	1,	8.97,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(375,	3,	34,	1,	25,	20,	1,	1,	40.1,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(376,	3,	35,	1,	23,	21,	1,	1,	14.6,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(377,	3,	36,	1,	25,	22,	1,	1,	33,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(378,	3,	37,	1,	25,	22,	1,	1,	59,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(379,	3,	38,	1,	23,	23,	1,	1,	1.8,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(380,	3,	39,	1,	23,	23,	1,	1,	2.4,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(381,	3,	40,	1,	23,	24,	1,	1,	19.92,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(382,	3,	41,	1,	25,	25,	7,	1,	12.1,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(383,	3,	42,	1,	23,	26,	3,	1,	23,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(384,	3,	43,	1,	23,	27,	1,	1,	63,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(385,	3,	44,	1,	23,	27,	1,	1,	37,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(386,	3,	45,	1,	22,	1,	1,	1,	35.6,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(387,	3,	46,	1,	22,	28,	8,	1,	123,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(388,	3,	47,	1,	16,	29,	9,	1,	519.5,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(389,	3,	48,	1,	25,	30,	1,	1,	42.3,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(390,	3,	49,	1,	25,	30,	1,	1,	12.6,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(391,	3,	50,	1,	25,	30,	1,	1,	7.2,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(392,	3,	51,	1,	25,	30,	1,	1,	13.7,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(393,	3,	52,	1,	20,	31,	2,	1,	2.1,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(394,	3,	53,	1,	25,	32,	10,	1,	67,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(395,	3,	54,	1,	25,	33,	5,	1,	2.3,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(396,	3,	55,	1,	25,	22,	1,	1,	20,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(397,	3,	58,	1,	25,	37,	1,	1,	56.59,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(398,	3,	59,	1,	25,	38,	1,	1,	47.42,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(399,	3,	60,	1,	25,	39,	1,	1,	22.48,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(400,	3,	61,	1,	23,	40,	1,	1,	12.2,	'2026-03-30 15:58:36',	'2026-03-30 15:58:36',	'en_attente',	NULL,	NULL,	'5'),
(401,	3,	62,	1,	19,	41,	1,	1,	30,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(402,	3,	63,	1,	22,	1,	1,	1,	52.6,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(403,	3,	64,	1,	23,	42,	1,	1,	19.5,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(404,	3,	65,	1,	22,	1,	1,	1,	10.1,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(405,	3,	66,	1,	25,	43,	1,	1,	74.2,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(406,	3,	67,	1,	25,	43,	1,	1,	49.69,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(407,	3,	68,	1,	25,	44,	1,	1,	4,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(408,	3,	69,	1,	21,	45,	1,	1,	0,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(409,	3,	70,	1,	23,	46,	1,	1,	43.9,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(410,	3,	71,	1,	24,	47,	1,	1,	11.05,	'2026-03-30 15:58:37',	'2026-03-30 15:58:37',	'en_attente',	NULL,	NULL,	'5'),
(411,	2,	25,	1,	26,	15,	1,	3,	51,	'2026-04-01 10:08:03',	'2026-04-01 10:08:03',	'en_attente',	NULL,	NULL,	'5'),
(412,	2,	25,	1,	27,	15,	1,	3,	23.4,	'2026-04-01 10:08:03',	'2026-04-01 10:08:03',	'en_attente',	NULL,	NULL,	'5'),
(413,	2,	39,	1,	26,	23,	1,	3,	41,	'2026-04-01 10:08:03',	'2026-04-01 10:08:03',	'en_attente',	NULL,	NULL,	'5'),
(414,	2,	39,	1,	27,	23,	1,	3,	42.8,	'2026-04-01 10:08:03',	'2026-04-01 10:08:03',	'en_attente',	NULL,	NULL,	'5'),
(415,	3,	20,	1,	26,	3,	1,	1,	15,	'2026-08-13 09:17:44',	'2026-08-13 09:17:44',	'en_attente',	NULL,	NULL,	'5'),
(416,	2,	20,	1,	26,	11,	1,	3,	12,	'2026-08-13 09:21:48',	'2026-08-13 09:21:48',	'en_attente',	NULL,	NULL,	'5'),
(417,	2,	20,	1,	27,	11,	1,	3,	13,	'2026-08-13 09:21:48',	'2026-08-13 09:21:48',	'en_attente',	NULL,	NULL,	'5'),
(418,	2,	20,	1,	26,	3,	1,	3,	14,	'2026-08-13 09:21:48',	'2026-08-13 09:21:48',	'en_attente',	NULL,	NULL,	'5'),
(419,	2,	20,	1,	27,	3,	1,	3,	15,	'2026-08-13 09:21:48',	'2026-08-13 09:21:48',	'en_attente',	NULL,	NULL,	'5');

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."donnee_indicateurs" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('donnee_indicateur_desagregation', 'donnee_indicateur_id');;

DELIMITER ;

DROP TABLE IF EXISTS "etudes";
DROP SEQUENCE IF EXISTS etudes_id_seq;
CREATE SEQUENCE etudes_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."etudes" (
    "id" bigint DEFAULT nextval('etudes_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "etudes_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "etudes_intitule_unique" ON "public"."etudes" USING btree ("intitule");

INSERT INTO "etudes" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Document d''identification de projet',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Etude pré-faisabilité',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Document d''evaluation de projet',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Etudes de faisabilité technique et financière',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'Etudes d’impact environnemental',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(6,	'Etudes d’analyse socioéconomique',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(7,	'Etudes géotechniques',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(8,	'Etudes architecturales et topographiques',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(9,	'Etudes bathymétriques',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(10,	'Etudes hydrauliques et hydro-morphiques',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(11,	'Etudes routières',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(12,	'Elaboration d’un plan d’affaires dans le cadre des PPP',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(13,	'Autres Etudes à préciser',	'2026-01-14 18:42:57.958402',	'2026-06-18 09:27:40',	'2026-06-18 09:27:40'),
(14,	'test',	'2026-06-18 09:55:52',	'2026-06-18 09:55:52',	NULL),
(15,	'test2',	'2026-06-18 10:00:51',	'2026-06-18 10:00:51',	NULL),
(16,	'nouvelle étude',	'2026-06-23 16:05:26',	'2026-06-23 16:05:26',	NULL),
(17,	'new',	'2026-06-23 16:06:18',	'2026-06-23 16:06:18',	NULL),
(18,	'etude2',	'2026-06-24 12:53:42',	'2026-06-24 12:53:42',	NULL),
(19,	'new etude',	'2026-06-25 10:30:47',	'2026-06-25 10:30:47',	NULL);

DROP TABLE IF EXISTS "failed_jobs";
DROP SEQUENCE IF EXISTS failed_jobs_id_seq;
CREATE SEQUENCE failed_jobs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."failed_jobs" (
    "id" bigint DEFAULT nextval('failed_jobs_id_seq') NOT NULL,
    "uuid" character varying(255) NOT NULL,
    "connection" text NOT NULL,
    "queue" text NOT NULL,
    "payload" text NOT NULL,
    "exception" text NOT NULL,
    "failed_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT "failed_jobs_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "failed_jobs_uuid_unique" UNIQUE ("uuid")
) WITH (oids = false);


DROP TABLE IF EXISTS "gouvernance_audits";
DROP SEQUENCE IF EXISTS gouvernance_audits_id_seq;
CREATE SEQUENCE gouvernance_audits_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."gouvernance_audits" (
    "id" bigint DEFAULT nextval('gouvernance_audits_id_seq') NOT NULL,
    "projet_gouvernance_id" bigint NOT NULL,
    "nombre_audits_realises" integer DEFAULT '0' NOT NULL,
    "exercice_comptable" character varying(255) NOT NULL,
    "comptes_certifies_sans_reserves" boolean DEFAULT false NOT NULL,
    "nb_recommandations_etablies" integer DEFAULT '0' NOT NULL,
    "nb_recommandations_realisees" integer DEFAULT '0' NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    CONSTRAINT "gouvernance_audits_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "gouvernance_problems";
DROP SEQUENCE IF EXISTS gouvernance_problems_id_seq;
CREATE SEQUENCE gouvernance_problems_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."gouvernance_problems" (
    "id" bigint DEFAULT nextval('gouvernance_problems_id_seq') NOT NULL,
    "projet_gouvernance_id" bigint NOT NULL,
    "probleme_rencontre" text NOT NULL,
    "solution_proposee" text,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    CONSTRAINT "gouvernance_problems_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "gouvernance_recommendations";
DROP SEQUENCE IF EXISTS gouvernance_recommendations_id_seq;
CREATE SEQUENCE gouvernance_recommendations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."gouvernance_recommendations" (
    "id" bigint DEFAULT nextval('gouvernance_recommendations_id_seq') NOT NULL,
    "projet_gouvernance_id" bigint NOT NULL,
    "destinataire" character varying(255) NOT NULL,
    "contenu" text NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    CONSTRAINT "gouvernance_recommendations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "gouvernance_sessions";
DROP SEQUENCE IF EXISTS gouvernance_sessions_id_seq;
CREATE SEQUENCE gouvernance_sessions_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."gouvernance_sessions" (
    "id" bigint DEFAULT nextval('gouvernance_sessions_id_seq') NOT NULL,
    "projet_gouvernance_id" bigint NOT NULL,
    "date_session" date NOT NULL,
    "nb_recommandations_etablies" integer DEFAULT '0' NOT NULL,
    "nb_recommandations_realisees" integer DEFAULT '0' NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    CONSTRAINT "gouvernance_sessions_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "governance_audit_exercices";
DROP SEQUENCE IF EXISTS governance_audit_exercices_id_seq;
CREATE SEQUENCE governance_audit_exercices_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_audit_exercices" (
    "id" bigint DEFAULT nextval('governance_audit_exercices_id_seq') NOT NULL,
    "governance_audit_id" bigint NOT NULL,
    "exercice_comptable" character varying(255) NOT NULL,
    "comptes_certifies_sans_reserves" boolean,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_audit_exercices_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "governance_audit_exercices" ("id", "governance_audit_id", "exercice_comptable", "comptes_certifies_sans_reserves", "created_at", "updated_at", "deleted_on") VALUES
(2,	2,	'Exercice 2025',	't',	'2026-08-13 10:24:53',	'2026-08-13 10:24:53',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."governance_audit_exercices" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('governance_audit_recommandations', 'governance_audit_exercice_id');;

DELIMITER ;

DROP TABLE IF EXISTS "governance_audit_recommandations";
DROP SEQUENCE IF EXISTS governance_audit_recommandations_id_seq;
CREATE SEQUENCE governance_audit_recommandations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_audit_recommandations" (
    "id" bigint DEFAULT nextval('governance_audit_recommandations_id_seq') NOT NULL,
    "governance_audit_exercice_id" bigint NOT NULL,
    "libelle" text NOT NULL,
    "est_realisee" boolean DEFAULT false NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_audit_recommandations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "governance_audit_recommandations" ("id", "governance_audit_exercice_id", "libelle", "est_realisee", "created_at", "updated_at", "deleted_on") VALUES
(2,	2,	'recommandation 1',	'f',	'2026-08-13 10:25:06',	'2026-08-13 10:25:06',	NULL),
(3,	2,	'recommandation 2',	't',	'2026-08-13 10:25:18',	'2026-08-13 10:26:55',	NULL);

DROP TABLE IF EXISTS "governance_audits";
DROP SEQUENCE IF EXISTS governance_audits_id_seq;
CREATE SEQUENCE governance_audits_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_audits" (
    "id" bigint DEFAULT nextval('governance_audits_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "comptes_audites" boolean,
    "nombre_audits_realises" integer,
    "commentaire" text,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_audits_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "governance_audits_projet_id_unique" ON "public"."governance_audits" USING btree ("projet_id");

INSERT INTO "governance_audits" ("id", "projet_id", "comptes_audites", "nombre_audits_realises", "commentaire", "created_at", "updated_at", "deleted_on") VALUES
(1,	1,	't',	2,	NULL,	'2026-08-13 00:00:08',	'2026-08-13 00:00:08',	NULL),
(2,	4,	't',	2,	NULL,	'2026-08-13 10:24:23',	'2026-08-13 10:24:23',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."governance_audits" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('governance_audit_exercices', 'governance_audit_id');;

DELIMITER ;

DROP TABLE IF EXISTS "governance_pilotage_recommandations";
DROP SEQUENCE IF EXISTS governance_pilotage_recommandations_id_seq;
CREATE SEQUENCE governance_pilotage_recommandations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_pilotage_recommandations" (
    "id" bigint DEFAULT nextval('governance_pilotage_recommandations_id_seq') NOT NULL,
    "governance_pilotage_session_id" bigint NOT NULL,
    "libelle" text NOT NULL,
    "est_realisee" boolean DEFAULT false NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_pilotage_recommandations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "governance_pilotage_recommandations" ("id", "governance_pilotage_session_id", "libelle", "est_realisee", "created_at", "updated_at", "deleted_on") VALUES
(4,	2,	'recommandation 2',	'f',	'2026-08-13 10:23:28',	'2026-08-13 10:23:28',	NULL);

DROP TABLE IF EXISTS "governance_pilotage_sessions";
DROP SEQUENCE IF EXISTS governance_pilotage_sessions_id_seq;
CREATE SEQUENCE governance_pilotage_sessions_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_pilotage_sessions" (
    "id" bigint DEFAULT nextval('governance_pilotage_sessions_id_seq') NOT NULL,
    "governance_pilotage_id" bigint NOT NULL,
    "date_session" date NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_pilotage_sessions_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "governance_pilotage_sessions" ("id", "governance_pilotage_id", "date_session", "created_at", "updated_at", "deleted_on") VALUES
(2,	2,	'2026-08-13',	'2026-08-13 10:22:36',	'2026-08-13 10:22:36',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."governance_pilotage_sessions" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('governance_pilotage_recommandations', 'governance_pilotage_session_id');;

DELIMITER ;

DROP TABLE IF EXISTS "governance_pilotages";
DROP SEQUENCE IF EXISTS governance_pilotages_id_seq;
CREATE SEQUENCE governance_pilotages_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_pilotages" (
    "id" bigint DEFAULT nextval('governance_pilotages_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "dispose_organe_pilotage" boolean,
    "nombre_sessions_prevues" integer,
    "nombre_sessions_tenues" integer,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_pilotages_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "governance_pilotages_projet_id_unique" ON "public"."governance_pilotages" USING btree ("projet_id");

INSERT INTO "governance_pilotages" ("id", "projet_id", "dispose_organe_pilotage", "nombre_sessions_prevues", "nombre_sessions_tenues", "created_at", "updated_at", "deleted_on") VALUES
(1,	1,	't',	2,	2,	'2026-08-12 23:45:40',	'2026-08-12 23:45:40',	NULL),
(2,	4,	't',	2,	2,	'2026-08-13 10:22:27',	'2026-08-13 10:22:27',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."governance_pilotages" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('governance_pilotage_sessions', 'governance_pilotage_id');;

DELIMITER ;

DROP TABLE IF EXISTS "governance_problemes";
DROP SEQUENCE IF EXISTS governance_problemes_id_seq;
CREATE SEQUENCE governance_problemes_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_problemes" (
    "id" bigint DEFAULT nextval('governance_problemes_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "libelle" text NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_problemes_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "governance_problemes" ("id", "projet_id", "libelle", "created_at", "updated_at", "deleted_on") VALUES
(3,	4,	'Retards de démarrage travaux de réhabilitation des PIP (Ibohamane, Boulangouri, Chétimari, Kirtachi) liés au changement du mode de contrat des travaux exigé par la banque à l’ONAHA notamment le passage à des travaux en régie;',	'2026-08-13 10:27:33',	'2026-08-13 10:27:33',	NULL),
(4,	4,	'Retards dans les études EIES/PAR pour réaliser les compênsations des PAP;',	'2026-08-13 10:28:40',	'2026-08-13 10:28:40',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."governance_problemes" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('governance_solutions', 'governance_probleme_id');;

DELIMITER ;

DROP TABLE IF EXISTS "governance_recommandations";
DROP SEQUENCE IF EXISTS governance_recommandations_id_seq;
CREATE SEQUENCE governance_recommandations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_recommandations" (
    "id" bigint DEFAULT nextval('governance_recommandations_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "destinataire" character varying(255) NOT NULL,
    "libelle" text NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_recommandations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "governance_recommandations" ("id", "projet_id", "destinataire", "libelle", "created_at", "updated_at", "deleted_on") VALUES
(2,	4,	'A l’attention des structures partenaires de mise en œuvre :',	'Accorder une attention particulière dans la planification et la mise en œuvre des activités du PACIPA ;
­	Fournir à temps les pièces justificatives des dépenses effectuées dans le cadre de la mise en œuvre des activités du PACIPA afin de permettre la tenue d’une comptabilité à jour.',	'2026-08-13 10:29:20',	'2026-08-13 10:29:20',	NULL),
(3,	4,	'A l’attention du MAGEL :',	'Désigner des points focaux avec un cahier des charges et un délai de traitement des dossiers du PACIPA.',	'2026-08-13 10:29:44',	'2026-08-13 10:29:44',	NULL);

DROP TABLE IF EXISTS "governance_solutions";
DROP SEQUENCE IF EXISTS governance_solutions_id_seq;
CREATE SEQUENCE governance_solutions_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."governance_solutions" (
    "id" bigint DEFAULT nextval('governance_solutions_id_seq') NOT NULL,
    "governance_probleme_id" bigint NOT NULL,
    "libelle" text NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "governance_solutions_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "governance_solutions" ("id", "governance_probleme_id", "libelle", "created_at", "updated_at", "deleted_on") VALUES
(3,	3,	'Accélérer la finalisation de la convention des travaux en régie avec l’ONAHA;',	'2026-08-13 10:28:01',	'2026-08-13 10:28:01',	NULL),
(4,	3,	'Finaliser intégralement les paiements PAP avant démarrage des travaux;',	'2026-08-13 10:28:19',	'2026-08-13 10:28:19',	NULL);

DROP TABLE IF EXISTS "hypothese_risques";
DROP SEQUENCE IF EXISTS hypothese_risques_id_seq;
CREATE SEQUENCE hypothese_risques_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."hypothese_risques" (
    "id" bigint DEFAULT nextval('hypothese_risques_id_seq') NOT NULL,
    "cadre_logique_id" integer NOT NULL,
    "hypothese" text,
    "risque" text,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "hypothese_risques_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "indicateurs";
DROP SEQUENCE IF EXISTS indicateurs_id_seq;
CREATE SEQUENCE indicateurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."indicateurs" (
    "id" bigint DEFAULT nextval('indicateurs_id_seq') NOT NULL,
    "code" character varying(255),
    "intitule" character varying(255) NOT NULL,
    "type_indicateur_id" bigint DEFAULT '1',
    "definition" character varying(255),
    "donnees_requises" character varying(255),
    "methode_calcul" character varying(255),
    "methode_collecte" character varying(255),
    "source" character varying(255),
    "commentaire_limite" character varying(255),
    "niveau_desagregation" character varying(255),
    "periodicite" character varying(255),
    "unite" character varying(255),
    "echelle" character varying(255),
    "lien_avec_cadre_developpement" character varying(255),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "indicateurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "intitule_unique" ON "public"."indicateurs" USING btree ("intitule");

INSERT INTO "indicateurs" ("id", "code", "intitule", "type_indicateur_id", "definition", "donnees_requises", "methode_calcul", "methode_collecte", "source", "commentaire_limite", "niveau_desagregation", "periodicite", "unite", "echelle", "lien_avec_cadre_developpement", "created_at", "updated_at", "deleted_on") VALUES
(1,	NULL,	'Proportion de la population vivant en dessous du seuil national de pauvreté',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(2,	NULL,	'Incidence de la pauvreté multidimensionnelle',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(3,	NULL,	'Espérance de vie à la naissance ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(4,	NULL,	'Taux de satisfaction des populations vis-à-vis des services des forces de défense et de sécurité',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(5,	NULL,	'Proportion des communes déclarées en état d’urgence',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(6,	NULL,	'Proportion des frontières du territoire délimités et abornées (en distance kilométrique)',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(7,	NULL,	'Taux de variation des conflits inter et intra-communautaires',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(8,	NULL,	'Proportion de comités de Paix opérationnels pour la prévention et la gestion des conflits communautaires',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(9,	NULL,	'Proportion de la population estimant que les informations fournies par les autorités centrales sur le budget et les politiques publiques sont suffisantes',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(10,	NULL,	'Proportion de la population ayant contribué à au moins une action de développement bénévolement',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(11,	NULL,	'Taux de satisfaction des usagers des services judiciaires',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(12,	NULL,	'Délai moyen de traitement des affaires pénales ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(13,	NULL,	'Taux de couverture juridictionnelle',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(14,	NULL,	'Proportion de la population estimant que leurs préoccupations/demandes sont prises en compte par les autorités politiques',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(15,	NULL,	'Ratio d''encadrement administratif',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(16,	NULL,	'Pourcentage des collectivités qui ont déposé leurs comptes de gestion dans les délais',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(17,	NULL,	'Proportion des communes ayant élaboré le rapport annuel sur l’état général de la commune',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(18,	NULL,	'Proportion des institutions opérationnelles prévues par la charte de la refondation de la République ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(19,	NULL,	'Degré de perception de la population sur le respect des droits humains',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(20,	NULL,	'Proportion de compétitions internationales auxquelles le Niger a obtenu de médailles et autres distinctions',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(21,	NULL,	'Nombre d’événements sportif régionaux et internationaux auxquels le Niger a participé',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(22,	NULL,	'Taux de croissance annuelle du PIB réel',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(23,	NULL,	'Indice de répartition des revenus (Indice de Gini)',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(24,	NULL,	'Taux d’exécution du budget de l’Etat',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(25,	NULL,	'Proportion des cadres stratégiques sectoriels conformes aux priorités nationales',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(26,	NULL,	'Taux de pression fiscale',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(27,	NULL,	'Part des ressources extérieures dans le budget national',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(28,	'*',	'Part de quantité de céréales importées par rapport aux besoins',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(29,	'*',	'Part de l''agriculture dans le PIB',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(30,	'*',	'Part de la production des cultures irriguées dans la production agricole',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(31,	'*',	'Taux d’accroissement des productions des cultures irriguées',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(32,	'*',	'Taux d’accroissement des productions des cultures pluviales',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(33,	'*',	'Part de l''élevage dans le PIB',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(34,	NULL,	'Indice d’accessibilité rurale',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(35,	NULL,	'Taux d’écoulement des produits agricoles entre le Niger et le reste du Monde',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(36,	NULL,	'Proportion des plateformes de commerces ayant une rubrique agricole',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(37,	NULL,	'Proportion d’unités agro-industrielles opérationnelles',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(38,	NULL,	'Part des activités minières dans le PIB (Uranate+Or)',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(39,	NULL,	'Part des activités extractives pétrolières dans le PIB ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(40,	NULL,	'Taux d’accès national à l’électricité (Toutes les sources)',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(41,	NULL,	'Densité routière',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(42,	NULL,	'Délai moyen d’acheminement des marchandises à partir des principaux ports de transit ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(43,	NULL,	'Taux de pénétration mobile',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(44,	NULL,	'Taux de pénétration internet haut débit',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(45,	NULL,	'Taux d''alphabétisation',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(46,	NULL,	'Taux de mortalité des enfants de moins de 5 ans',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(47,	NULL,	'Taux de mortalité maternelle',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(48,	NULL,	'Taux d’achèvement primaire (TAP) ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(49,	NULL,	'Taux d''achèvement Global au cycle de base 2',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(50,	NULL,	'Taux d''achèvement Global au cycle moyen',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(51,	NULL,	'Proportion (%) d’apprenants inscrits à l’EFTP formel par rapport à ceux de l''enseignement secondaire général',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(52,	NULL,	'Durée Moyenne de scolarisation ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(53,	NULL,	'Ratio étudiants/enseignants dans les Universités Publiques du Niger',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(54,	NULL,	'Nombre d’étudiants pour une place assise en amphithéâtre',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(55,	NULL,	'Taux de variation de brevets délivrés',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(56,	NULL,	'Dépense de recherche et développement en pourcentage du budget national',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(57,	NULL,	'Proportion de projets de recherche financés',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(58,	NULL,	'Taux de couverture sanitaire',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(59,	NULL,	'Taux d’accouchements assistés par un personnel qualifié',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(60,	NULL,	'Proportion d’établissements de santé utilisant un dispositif adéquat de gestion des déchets d’activités de soins (GDAS)',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(61,	NULL,	'Prévalence de la malnutrition aiguë globale chez les enfants de 6 à 59 mois',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(62,	NULL,	'Pourcentage de personnes affectées assistées en vivres et biens non alimentaires',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(63,	NULL,	'Pourcentage des ménages en insécurité alimentaire bénéficiaires de transferts sociaux prévisibles caractérisés des pauvres ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(64,	NULL,	'Taux de placement des jeunes ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(65,	NULL,	'Taux de chômage des jeunes (15 à 34 ans) ',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(66,	NULL,	'Taux de couverture géographique en eau potable en milieu rural',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(67,	NULL,	'Taux d’accès théorique à l’eau potable en milieu rural',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(68,	NULL,	'Taux des Communes Urbaines/ Villes ayant un plan de gestion des déchets (PGD)',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(69,	NULL,	'Taux de valorisation des déchets ménagers',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(70,	NULL,	'Proportion des centres urbains disposant d’un outil de planification urbaine (SDAU, PUR, CDU, SDEP)',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(71,	NULL,	'Taux de réalisation de logements sociaux',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-01-14 17:46:30',	'2026-01-14 17:46:30',	NULL),
(72,	NULL,	'Indicateur produit',	2,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2026-01-14 22:56:51',	'2026-01-14 22:56:51',	NULL),
(73,	NULL,	'Indicateur produit 2',	2,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2026-01-15 12:10:59',	'2026-01-15 12:10:59',	NULL),
(74,	NULL,	'indicateur test',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-03-30 15:00:06',	'2026-03-30 15:00:06',	NULL),
(75,	NULL,	'Indicateur INS',	1,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'',	NULL,	'2026-03-30 15:52:23',	'2026-03-30 15:52:23',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."indicateurs" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('cadre_mesure_resultats', 'indicateur_id', 'desagregation_indicateur', 'indicateur_id', 'donnee_indicateurs', 'indicateur_id');;

DELIMITER ;

DROP TABLE IF EXISTS "institution_tutelles";
DROP SEQUENCE IF EXISTS institution_tutelles_id_seq;
CREATE SEQUENCE institution_tutelles_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."institution_tutelles" (
    "id" bigint DEFAULT nextval('institution_tutelles_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "institution_tutelles_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "institution_tutelles_intitule_unique" ON "public"."institution_tutelles" USING btree ("intitule");

INSERT INTO "institution_tutelles" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Ministère de lEconomie et des Finances',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "job_batches";
CREATE TABLE "public"."job_batches" (
    "id" character varying(255) NOT NULL,
    "name" character varying(255) NOT NULL,
    "total_jobs" integer NOT NULL,
    "pending_jobs" integer NOT NULL,
    "failed_jobs" integer NOT NULL,
    "failed_job_ids" text NOT NULL,
    "options" text,
    "cancelled_at" integer,
    "created_at" integer NOT NULL,
    "finished_at" integer,
    CONSTRAINT "job_batches_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "jobs";
DROP SEQUENCE IF EXISTS jobs_id_seq;
CREATE SEQUENCE jobs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."jobs" (
    "id" bigint DEFAULT nextval('jobs_id_seq') NOT NULL,
    "queue" character varying(255) NOT NULL,
    "payload" text NOT NULL,
    "attempts" smallint NOT NULL,
    "reserved_at" integer,
    "available_at" integer NOT NULL,
    "created_at" integer NOT NULL,
    CONSTRAINT "jobs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "migrations";
DROP SEQUENCE IF EXISTS migrations_id_seq;
CREATE SEQUENCE migrations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."migrations" (
    "id" bigint DEFAULT nextval('migrations_id_seq') NOT NULL,
    "migration" character varying(255) NOT NULL,
    "batch" integer NOT NULL,
    CONSTRAINT "migrations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "migrations" ("id", "migration", "batch") VALUES
(1,	'2026_01_01_000001_create_governance_pilotages_table',	1),
(2,	'2026_01_01_000002_create_governance_pilotage_sessions_table',	1),
(3,	'2026_01_01_000003_create_governance_pilotage_recommandations_table',	1),
(4,	'2026_01_01_000004_create_governance_audits_table',	1),
(5,	'2026_01_01_000005_create_governance_audit_exercices_table',	1),
(6,	'2026_01_01_000006_create_governance_audit_recommandations_table',	1),
(7,	'2026_01_01_000007_create_governance_problemes_table',	1),
(8,	'2026_01_01_000008_create_governance_solutions_table',	1),
(9,	'2026_01_01_000009_create_governance_recommandations_table',	1);

DROP TABLE IF EXISTS "nature_donnees";
DROP SEQUENCE IF EXISTS nature_donnees_id_seq;
CREATE SEQUENCE nature_donnees_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."nature_donnees" (
    "id" bigint DEFAULT nextval('nature_donnees_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "nature_donnees_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "nature_donnees_intitule_unique" ON "public"."nature_donnees" USING btree ("intitule");

INSERT INTO "nature_donnees" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Prévision',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Réalisation',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Valeur de référence',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "nature_financements";
DROP SEQUENCE IF EXISTS nature_financements_id_seq;
CREATE SEQUENCE nature_financements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."nature_financements" (
    "id" bigint DEFAULT nextval('nature_financements_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "nature_financements_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "nature_financements_intitule_unique" ON "public"."nature_financements" USING btree ("intitule");

INSERT INTO "nature_financements" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'ANR',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'EMPRUNT',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'FONDS PROPRES',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'FONDS DE CONTREPARTIE',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'BENEFICIAIRES',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(6,	'PPP',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(7,	'COLLECTIVITES',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(8,	'AUTRES A PRECISER',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "orientation_cadre_developpements";
DROP SEQUENCE IF EXISTS orientation_cadre_developpements_id_seq;
CREATE SEQUENCE orientation_cadre_developpements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."orientation_cadre_developpements" (
    "id" bigint DEFAULT nextval('orientation_cadre_developpements_id_seq') NOT NULL,
    "intitule" character varying(255),
    "cadre_developpement_id" bigint NOT NULL,
    "cadre_logique_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "orientation_cadre_developpements_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "orientation_cadre_developpements" ("id", "intitule", "cadre_developpement_id", "cadre_logique_id", "created_at", "updated_at", "deleted_on") VALUES
(13,	'Impact',	14,	63,	'2026-02-14 11:14:55',	'2026-02-14 11:14:55',	NULL),
(16,	'Resultats',	15,	72,	'2026-03-30 14:58:17',	'2026-03-30 14:58:17',	NULL),
(17,	'CMR',	13,	95,	'2026-05-14 11:03:33',	'2026-05-14 11:03:33',	NULL),
(18,	'CMR',	16,	99,	'2026-06-23 07:58:20',	'2026-06-23 07:58:20',	NULL),
(19,	'Resultats',	1,	2,	'2026-06-24 12:40:23',	'2026-06-24 12:40:23',	NULL),
(22,	'CMR',	18,	112,	'2026-08-13 09:13:31',	'2026-08-13 09:13:31',	NULL),
(23,	'CMR',	19,	135,	'2026-08-13 10:12:24',	'2026-08-13 10:12:24',	NULL);

DROP TABLE IF EXISTS "password_reset_tokens";
CREATE TABLE "public"."password_reset_tokens" (
    "email" character varying(255) NOT NULL,
    "token" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT "password_reset_tokens_pkey" PRIMARY KEY ("email")
) WITH (oids = false);


DROP TABLE IF EXISTS "periodes";
DROP SEQUENCE IF EXISTS periodes_id_seq;
CREATE SEQUENCE periodes_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."periodes" (
    "id" bigint DEFAULT nextval('periodes_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "periodes_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "periodes_intitule_unique" ON "public"."periodes" USING btree ("intitule");

INSERT INTO "periodes" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'2000',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'2001',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'2002',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'2003',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'2004',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(6,	'2005',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(7,	'2006',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(8,	'2007',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(9,	'2008',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(10,	'2009',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(11,	'2010',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(12,	'2011',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(13,	'2012',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(14,	'2013',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(15,	'2014',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(16,	'2015',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(17,	'2016',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(18,	'2017',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(19,	'2018',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(20,	'2019',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(21,	'2020',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(22,	'2021',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(23,	'2022',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(24,	'2023',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(25,	'2024',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(26,	'2025',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(27,	'2026',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(28,	'2027',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(29,	'2028',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(30,	'2029',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(31,	'2030',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "permission_role";
CREATE TABLE "public"."permission_role" (
    "permission_id" bigint NOT NULL,
    "role_id" bigint NOT NULL,
    "deleted_on" timestamp(0),
    CONSTRAINT "permission_role_pkey" PRIMARY KEY ("permission_id", "role_id")
) WITH (oids = false);

INSERT INTO "permission_role" ("permission_id", "role_id", "deleted_on") VALUES
(1,	1,	NULL),
(276,	2,	NULL);

DROP TABLE IF EXISTS "permissions";
DROP SEQUENCE IF EXISTS permissions_id_seq;
CREATE SEQUENCE permissions_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."permissions" (
    "id" bigint DEFAULT nextval('permissions_id_seq') NOT NULL,
    "name" character varying(255) NOT NULL,
    "label" character varying(255),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "module" character varying(191),
    "description" text,
    "is_system" boolean DEFAULT false NOT NULL,
    "is_auto" boolean DEFAULT false NOT NULL,
    "deleted_on" timestamp(0),
    CONSTRAINT "permissions_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "permissions_module_index" ON "public"."permissions" USING btree ("module");

CREATE INDEX "permissions_name_unique" ON "public"."permissions" USING btree ("name");

INSERT INTO "permissions" ("id", "name", "label", "created_at", "updated_at", "module", "description", "is_system", "is_auto", "deleted_on") VALUES
(1,	'administration',	'Accès à l''espace d''administration',	NULL,	NULL,	'administration',	NULL,	't',	'f',	NULL),
(2,	'dashboard.export.projets.view',	'Dashboard › Export › Projets — Voir',	'2026-10-01 09:15:57',	'2026-10-01 09:15:57',	'dashboard.export.projets',	NULL,	'f',	't',	NULL),
(3,	'dashboard.export.cadres.view',	'Dashboard › Export › Cadres — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'dashboard.export.cadres',	NULL,	'f',	't',	NULL),
(4,	'projets.governance.view',	'Projets › Governance — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance',	NULL,	'f',	't',	NULL),
(5,	'projets.governance.pilotage.update',	'Projets › Governance › Pilotage — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.pilotage',	NULL,	'f',	't',	NULL),
(6,	'projets.governance.sessions.create',	'Projets › Governance › Sessions — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.sessions',	NULL,	'f',	't',	NULL),
(7,	'projets.governance.sessions.delete',	'Projets › Governance › Sessions — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.sessions',	NULL,	'f',	't',	NULL),
(8,	'projets.governance.sessions.recommandations.create',	'Projets › Governance › Sessions › Recommandations — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.sessions.recommandations',	NULL,	'f',	't',	NULL),
(9,	'projets.governance.sessions.recommandations.toggle.execute',	'Projets › Governance › Sessions › Recommandations › Toggle — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.sessions.recommandations.toggle',	NULL,	'f',	't',	NULL),
(10,	'projets.governance.sessions.recommandations.delete',	'Projets › Governance › Sessions › Recommandations — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.sessions.recommandations',	NULL,	'f',	't',	NULL),
(11,	'projets.governance.audit.update',	'Projets › Governance › Audit — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.audit',	NULL,	'f',	't',	NULL),
(12,	'projets.governance.audit.exercices.create',	'Projets › Governance › Audit › Exercices — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.audit.exercices',	NULL,	'f',	't',	NULL),
(13,	'projets.governance.audit.exercices.delete',	'Projets › Governance › Audit › Exercices — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.audit.exercices',	NULL,	'f',	't',	NULL),
(14,	'projets.governance.audit.recommandations.create',	'Projets › Governance › Audit › Recommandations — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.audit.recommandations',	NULL,	'f',	't',	NULL),
(15,	'projets.governance.audit.recommandations.toggle.execute',	'Projets › Governance › Audit › Recommandations › Toggle — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.audit.recommandations.toggle',	NULL,	'f',	't',	NULL),
(16,	'projets.governance.audit.recommandations.delete',	'Projets › Governance › Audit › Recommandations — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.audit.recommandations',	NULL,	'f',	't',	NULL),
(17,	'projets.governance.problemes.create',	'Projets › Governance › Problemes — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.problemes',	NULL,	'f',	't',	NULL),
(18,	'projets.governance.problemes.delete',	'Projets › Governance › Problemes — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.problemes',	NULL,	'f',	't',	NULL),
(19,	'projets.governance.problemes.solutions.create',	'Projets › Governance › Problemes › Solutions — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.problemes.solutions',	NULL,	'f',	't',	NULL),
(20,	'projets.governance.solutions.delete',	'Projets › Governance › Solutions — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.solutions',	NULL,	'f',	't',	NULL),
(21,	'projets.governance.recommandations.create',	'Projets › Governance › Recommandations — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.recommandations',	NULL,	'f',	't',	NULL),
(22,	'projets.governance.recommandations.delete',	'Projets › Governance › Recommandations — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.governance.recommandations',	NULL,	'f',	't',	NULL),
(23,	'zones.upload.execute',	'Zones › Upload — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'zones.upload',	NULL,	'f',	't',	NULL),
(24,	'zones.view',	'Zones — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'zones',	NULL,	'f',	't',	NULL),
(25,	'zones.create',	'Zones — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'zones',	NULL,	'f',	't',	NULL),
(26,	'zones.update',	'Zones — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'zones',	NULL,	'f',	't',	NULL),
(27,	'zones.delete',	'Zones — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'zones',	NULL,	'f',	't',	NULL),
(28,	'type_desagregations.view',	'Type desagregations — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_desagregations',	NULL,	'f',	't',	NULL),
(29,	'type_desagregations.create',	'Type desagregations — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_desagregations',	NULL,	'f',	't',	NULL),
(30,	'type_desagregations.update',	'Type desagregations — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_desagregations',	NULL,	'f',	't',	NULL),
(31,	'type_desagregations.delete',	'Type desagregations — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_desagregations',	NULL,	'f',	't',	NULL),
(32,	'desagregations.view',	'Desagregations — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'desagregations',	NULL,	'f',	't',	NULL),
(33,	'desagregations.create',	'Desagregations — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'desagregations',	NULL,	'f',	't',	NULL),
(34,	'desagregations.update',	'Desagregations — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'desagregations',	NULL,	'f',	't',	NULL),
(35,	'desagregations.delete',	'Desagregations — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'desagregations',	NULL,	'f',	't',	NULL),
(36,	'natureDonnees.upload.execute',	'Nature donnees › Upload — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'natureDonnees.upload',	NULL,	'f',	't',	NULL),
(37,	'nature_donnees.view',	'Nature donnees — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_donnees',	NULL,	'f',	't',	NULL),
(38,	'nature_donnees.create',	'Nature donnees — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_donnees',	NULL,	'f',	't',	NULL),
(39,	'nature_donnees.update',	'Nature donnees — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_donnees',	NULL,	'f',	't',	NULL),
(40,	'nature_donnees.delete',	'Nature donnees — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_donnees',	NULL,	'f',	't',	NULL),
(41,	'periodes.upload.execute',	'Periodes › Upload — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'periodes.upload',	NULL,	'f',	't',	NULL),
(42,	'periodes.view',	'Periodes — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'periodes',	NULL,	'f',	't',	NULL),
(43,	'periodes.create',	'Periodes — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'periodes',	NULL,	'f',	't',	NULL),
(44,	'periodes.update',	'Periodes — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'periodes',	NULL,	'f',	't',	NULL),
(45,	'periodes.delete',	'Periodes — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'periodes',	NULL,	'f',	't',	NULL),
(46,	'sourceIndicateurs.upload.execute',	'Source indicateurs › Upload — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'sourceIndicateurs.upload',	NULL,	'f',	't',	NULL),
(47,	'source_indicateurs.view',	'Source indicateurs — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_indicateurs',	NULL,	'f',	't',	NULL),
(48,	'source_indicateurs.create',	'Source indicateurs — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_indicateurs',	NULL,	'f',	't',	NULL),
(49,	'source_indicateurs.update',	'Source indicateurs — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_indicateurs',	NULL,	'f',	't',	NULL),
(50,	'source_indicateurs.delete',	'Source indicateurs — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_indicateurs',	NULL,	'f',	't',	NULL),
(51,	'uniteIndicateurs.upload.execute',	'Unite indicateurs › Upload — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'uniteIndicateurs.upload',	NULL,	'f',	't',	NULL),
(52,	'unite_indicateurs.view',	'Unite indicateurs — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'unite_indicateurs',	NULL,	'f',	't',	NULL),
(53,	'unite_indicateurs.create',	'Unite indicateurs — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'unite_indicateurs',	NULL,	'f',	't',	NULL),
(54,	'unite_indicateurs.update',	'Unite indicateurs — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'unite_indicateurs',	NULL,	'f',	't',	NULL),
(55,	'unite_indicateurs.delete',	'Unite indicateurs — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'unite_indicateurs',	NULL,	'f',	't',	NULL),
(56,	'commentaire_valeur_indicateurs.view',	'Commentaire valeur indicateurs — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'commentaire_valeur_indicateurs',	NULL,	'f',	't',	NULL),
(57,	'commentaire_valeur_indicateurs.create',	'Commentaire valeur indicateurs — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'commentaire_valeur_indicateurs',	NULL,	'f',	't',	NULL),
(58,	'commentaire_valeur_indicateurs.update',	'Commentaire valeur indicateurs — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'commentaire_valeur_indicateurs',	NULL,	'f',	't',	NULL),
(59,	'commentaire_valeur_indicateurs.delete',	'Commentaire valeur indicateurs — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'commentaire_valeur_indicateurs',	NULL,	'f',	't',	NULL),
(60,	'source_financements.view',	'Source financements — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_financements',	NULL,	'f',	't',	NULL),
(61,	'source_financements.create',	'Source financements — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_financements',	NULL,	'f',	't',	NULL),
(62,	'source_financements.update',	'Source financements — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_financements',	NULL,	'f',	't',	NULL),
(63,	'source_financements.delete',	'Source financements — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'source_financements',	NULL,	'f',	't',	NULL),
(64,	'nature_financements.view',	'Nature financements — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_financements',	NULL,	'f',	't',	NULL),
(65,	'nature_financements.create',	'Nature financements — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_financements',	NULL,	'f',	't',	NULL),
(66,	'nature_financements.update',	'Nature financements — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_financements',	NULL,	'f',	't',	NULL),
(67,	'nature_financements.delete',	'Nature financements — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'nature_financements',	NULL,	'f',	't',	NULL),
(68,	'statut_financements.view',	'Statut financements — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_financements',	NULL,	'f',	't',	NULL),
(69,	'statut_financements.create',	'Statut financements — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_financements',	NULL,	'f',	't',	NULL),
(70,	'statut_financements.update',	'Statut financements — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_financements',	NULL,	'f',	't',	NULL),
(71,	'statut_financements.delete',	'Statut financements — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_financements',	NULL,	'f',	't',	NULL),
(72,	'categorie_depenses.view',	'Categorie depenses — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'categorie_depenses',	NULL,	'f',	't',	NULL),
(73,	'categorie_depenses.create',	'Categorie depenses — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'categorie_depenses',	NULL,	'f',	't',	NULL),
(74,	'categorie_depenses.update',	'Categorie depenses — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'categorie_depenses',	NULL,	'f',	't',	NULL),
(75,	'categorie_depenses.delete',	'Categorie depenses — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'categorie_depenses',	NULL,	'f',	't',	NULL),
(76,	'bailleurs.view',	'Bailleurs — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'bailleurs',	NULL,	'f',	't',	NULL),
(77,	'bailleurs.create',	'Bailleurs — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'bailleurs',	NULL,	'f',	't',	NULL),
(78,	'bailleurs.update',	'Bailleurs — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'bailleurs',	NULL,	'f',	't',	NULL),
(79,	'bailleurs.delete',	'Bailleurs — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'bailleurs',	NULL,	'f',	't',	NULL),
(80,	'devises.view',	'Devises — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'devises',	NULL,	'f',	't',	NULL),
(81,	'devises.create',	'Devises — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'devises',	NULL,	'f',	't',	NULL),
(82,	'devises.update',	'Devises — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'devises',	NULL,	'f',	't',	NULL),
(83,	'devises.delete',	'Devises — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'devises',	NULL,	'f',	't',	NULL),
(84,	'secteurs.view',	'Secteurs — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'secteurs',	NULL,	'f',	't',	NULL),
(85,	'secteurs.create',	'Secteurs — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'secteurs',	NULL,	'f',	't',	NULL),
(86,	'secteurs.update',	'Secteurs — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'secteurs',	NULL,	'f',	't',	NULL),
(87,	'secteurs.delete',	'Secteurs — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'secteurs',	NULL,	'f',	't',	NULL),
(88,	'priorites.view',	'Priorites — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'priorites',	NULL,	'f',	't',	NULL),
(89,	'priorites.create',	'Priorites — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'priorites',	NULL,	'f',	't',	NULL),
(90,	'priorites.update',	'Priorites — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'priorites',	NULL,	'f',	't',	NULL),
(91,	'priorites.delete',	'Priorites — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'priorites',	NULL,	'f',	't',	NULL),
(92,	'institution_tutelles.view',	'Institution tutelles — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'institution_tutelles',	NULL,	'f',	't',	NULL),
(93,	'institution_tutelles.create',	'Institution tutelles — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'institution_tutelles',	NULL,	'f',	't',	NULL),
(94,	'institution_tutelles.update',	'Institution tutelles — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'institution_tutelles',	NULL,	'f',	't',	NULL),
(95,	'institution_tutelles.delete',	'Institution tutelles — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'institution_tutelles',	NULL,	'f',	't',	NULL),
(96,	'population_cibles.view',	'Population cibles — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'population_cibles',	NULL,	'f',	't',	NULL),
(97,	'population_cibles.create',	'Population cibles — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'population_cibles',	NULL,	'f',	't',	NULL),
(98,	'population_cibles.update',	'Population cibles — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'population_cibles',	NULL,	'f',	't',	NULL),
(99,	'population_cibles.delete',	'Population cibles — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'population_cibles',	NULL,	'f',	't',	NULL),
(100,	'statut_produits.view',	'Statut produits — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_produits',	NULL,	'f',	't',	NULL),
(101,	'statut_produits.create',	'Statut produits — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_produits',	NULL,	'f',	't',	NULL),
(102,	'statut_produits.update',	'Statut produits — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_produits',	NULL,	'f',	't',	NULL),
(103,	'statut_produits.delete',	'Statut produits — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_produits',	NULL,	'f',	't',	NULL),
(104,	'type_produits.view',	'Type produits — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_produits',	NULL,	'f',	't',	NULL),
(105,	'type_produits.create',	'Type produits — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_produits',	NULL,	'f',	't',	NULL),
(106,	'type_produits.update',	'Type produits — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_produits',	NULL,	'f',	't',	NULL),
(107,	'type_produits.delete',	'Type produits — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_produits',	NULL,	'f',	't',	NULL),
(108,	'statut_activites.view',	'Statut activites — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_activites',	NULL,	'f',	't',	NULL),
(109,	'statut_activites.create',	'Statut activites — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_activites',	NULL,	'f',	't',	NULL),
(110,	'statut_activites.update',	'Statut activites — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_activites',	NULL,	'f',	't',	NULL),
(111,	'statut_activites.delete',	'Statut activites — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_activites',	NULL,	'f',	't',	NULL),
(112,	'type_activites.view',	'Type activites — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_activites',	NULL,	'f',	't',	NULL),
(113,	'type_activites.create',	'Type activites — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_activites',	NULL,	'f',	't',	NULL),
(114,	'type_activites.update',	'Type activites — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_activites',	NULL,	'f',	't',	NULL),
(115,	'type_activites.delete',	'Type activites — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'type_activites',	NULL,	'f',	't',	NULL),
(116,	'statut_projets.view',	'Statut projets — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_projets',	NULL,	'f',	't',	NULL),
(117,	'statut_projets.create',	'Statut projets — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_projets',	NULL,	'f',	't',	NULL),
(118,	'statut_projets.update',	'Statut projets — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_projets',	NULL,	'f',	't',	NULL),
(119,	'statut_projets.delete',	'Statut projets — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'statut_projets',	NULL,	'f',	't',	NULL),
(120,	'etudes.view',	'Etudes — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'etudes',	NULL,	'f',	't',	NULL),
(121,	'etudes.create',	'Etudes — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'etudes',	NULL,	'f',	't',	NULL),
(122,	'etudes.update',	'Etudes — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'etudes',	NULL,	'f',	't',	NULL),
(123,	'etudes.delete',	'Etudes — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'etudes',	NULL,	'f',	't',	NULL),
(124,	'projets.view',	'Projets — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets',	NULL,	'f',	't',	NULL),
(125,	'projets.create',	'Projets — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets',	NULL,	'f',	't',	NULL),
(126,	'projets.update',	'Projets — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets',	NULL,	'f',	't',	NULL),
(127,	'projets.delete',	'Projets — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets',	NULL,	'f',	't',	NULL),
(128,	'projets.composantes.view',	'Projets › Composantes — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.composantes',	NULL,	'f',	't',	NULL),
(129,	'projets.composantes.upload.execute',	'Projets › Composantes › Upload — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.composantes.upload',	NULL,	'f',	't',	NULL),
(130,	'projets.associer.execute',	'Projets › Associer — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.associer',	NULL,	'f',	't',	NULL),
(131,	'projets.dissocier.execute',	'Projets › Dissocier — Exécuter',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.dissocier',	NULL,	'f',	't',	NULL),
(132,	'projets.prorogation.update',	'Projets › Prorogation — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.prorogation',	NULL,	'f',	't',	NULL),
(133,	'projets.prorogation.delete',	'Projets › Prorogation — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.prorogation',	NULL,	'f',	't',	NULL),
(134,	'projets.financement.update',	'Projets › Financement — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.financement',	NULL,	'f',	't',	NULL),
(135,	'projets.financement.delete',	'Projets › Financement — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.financement',	NULL,	'f',	't',	NULL),
(136,	'projets.prorogation.create',	'Projets › Prorogation — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.prorogation',	NULL,	'f',	't',	NULL),
(137,	'projets.financement.create',	'Projets › Financement — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.financement',	NULL,	'f',	't',	NULL),
(138,	'projets.piece_jointe_projets.create',	'Projets › Piece jointe projets — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.piece_jointe_projets',	NULL,	'f',	't',	NULL),
(139,	'projets.piece_jointe_projets.update',	'Projets › Piece jointe projets — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.piece_jointe_projets',	NULL,	'f',	't',	NULL),
(140,	'projets.piece_jointe_projets.delete',	'Projets › Piece jointe projets — Supprimer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.piece_jointe_projets',	NULL,	'f',	't',	NULL),
(141,	'projets.cadreProjet.view',	'Projets › Cadre projet — Voir',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.cadreProjet',	NULL,	'f',	't',	NULL),
(142,	'projets.cadreProjet.create',	'Projets › Cadre projet — Créer',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.cadreProjet',	NULL,	'f',	't',	NULL),
(143,	'projets.cadreProjet.update',	'Projets › Cadre projet — Modifier',	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	'projets.cadreProjet',	NULL,	'f',	't',	NULL),
(144,	'projets.populationCibles.view',	'Projets › Population cibles — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.populationCibles',	NULL,	'f',	't',	NULL),
(145,	'projets.populationCibles.create',	'Projets › Population cibles — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.populationCibles',	NULL,	'f',	't',	NULL),
(146,	'projets.populationCibles.update',	'Projets › Population cibles — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.populationCibles',	NULL,	'f',	't',	NULL),
(147,	'projets.populationCibles.delete',	'Projets › Population cibles — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.populationCibles',	NULL,	'f',	't',	NULL),
(148,	'projets.etudeDisponibles.view',	'Projets › Etude disponibles — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.etudeDisponibles',	NULL,	'f',	't',	NULL),
(149,	'projets.etudeDisponibles.create',	'Projets › Etude disponibles — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.etudeDisponibles',	NULL,	'f',	't',	NULL),
(150,	'projets.etudeDisponibles.delete',	'Projets › Etude disponibles — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.etudeDisponibles',	NULL,	'f',	't',	NULL),
(151,	'projets.etudeEnvisagees.view',	'Projets › Etude envisagees — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.etudeEnvisagees',	NULL,	'f',	't',	NULL),
(152,	'projets.etudeEnvisagees.create',	'Projets › Etude envisagees — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.etudeEnvisagees',	NULL,	'f',	't',	NULL),
(153,	'projets.etudeEnvisagees.update',	'Projets › Etude envisagees — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.etudeEnvisagees',	NULL,	'f',	't',	NULL),
(154,	'projets.etudeEnvisagees.delete',	'Projets › Etude envisagees — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.etudeEnvisagees',	NULL,	'f',	't',	NULL),
(155,	'projets.rechercheFinancements.view',	'Projets › Recherche financements — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.rechercheFinancements',	NULL,	'f',	't',	NULL),
(156,	'projets.rechercheFinancements.create',	'Projets › Recherche financements — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.rechercheFinancements',	NULL,	'f',	't',	NULL),
(157,	'projets.rechercheFinancements.update',	'Projets › Recherche financements — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.rechercheFinancements',	NULL,	'f',	't',	NULL),
(158,	'projets.rechercheFinancements.delete',	'Projets › Recherche financements — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.rechercheFinancements',	NULL,	'f',	't',	NULL),
(159,	'projets.planFinancements.view',	'Projets › Plan financements — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements',	NULL,	'f',	't',	NULL),
(160,	'projets.planFinancements.create',	'Projets › Plan financements — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements',	NULL,	'f',	't',	NULL),
(161,	'projets.planFinancements.update',	'Projets › Plan financements — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements',	NULL,	'f',	't',	NULL),
(162,	'projets.planFinancements.delete',	'Projets › Plan financements — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements',	NULL,	'f',	't',	NULL),
(163,	'projets.financementParComposante.view',	'Projets › Financement par composante — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParComposante',	NULL,	'f',	't',	NULL),
(164,	'projets.financementParComposante.create',	'Projets › Financement par composante — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParComposante',	NULL,	'f',	't',	NULL),
(165,	'projets.financementParComposante.update',	'Projets › Financement par composante — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParComposante',	NULL,	'f',	't',	NULL),
(166,	'projets.financementParComposante.delete',	'Projets › Financement par composante — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParComposante',	NULL,	'f',	't',	NULL),
(167,	'projets.financementParCategorieDepense.view',	'Projets › Financement par categorie depense — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParCategorieDepense',	NULL,	'f',	't',	NULL),
(168,	'projets.financementParCategorieDepense.create',	'Projets › Financement par categorie depense — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParCategorieDepense',	NULL,	'f',	't',	NULL),
(169,	'projets.financementParCategorieDepense.update',	'Projets › Financement par categorie depense — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParCategorieDepense',	NULL,	'f',	't',	NULL),
(170,	'projets.financementParCategorieDepense.delete',	'Projets › Financement par categorie depense — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParCategorieDepense',	NULL,	'f',	't',	NULL),
(171,	'projets.financementParBailleur.view',	'Projets › Financement par bailleur — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParBailleur',	NULL,	'f',	't',	NULL),
(172,	'projets.financementParBailleur.create',	'Projets › Financement par bailleur — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParBailleur',	NULL,	'f',	't',	NULL),
(173,	'projets.financementParBailleur.update',	'Projets › Financement par bailleur — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParBailleur',	NULL,	'f',	't',	NULL),
(174,	'projets.financementParBailleur.delete',	'Projets › Financement par bailleur — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParBailleur',	NULL,	'f',	't',	NULL),
(175,	'projets.financementParComposante.budgetAnnuelPrevu.view',	'Projets › Financement par composante › Budget annuel prevu — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParComposante.budgetAnnuelPrevu',	NULL,	'f',	't',	NULL),
(176,	'projets.planFinancements.budgetAnnuelPrevu.view',	'Projets › Plan financements › Budget annuel prevu — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelPrevu',	NULL,	'f',	't',	NULL),
(177,	'projets.planFinancements.budgetAnnuelPrevu.create',	'Projets › Plan financements › Budget annuel prevu — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelPrevu',	NULL,	'f',	't',	NULL),
(178,	'projets.planFinancements.budgetAnnuelPrevu.update',	'Projets › Plan financements › Budget annuel prevu — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelPrevu',	NULL,	'f',	't',	NULL),
(179,	'projets.planFinancements.budgetAnnuelPrevu.delete',	'Projets › Plan financements › Budget annuel prevu — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelPrevu',	NULL,	'f',	't',	NULL),
(180,	'projets.planFinancements.budgetAnnuelDepense.view',	'Projets › Plan financements › Budget annuel depense — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelDepense',	NULL,	'f',	't',	NULL),
(181,	'projets.planFinancements.budgetAnnuelDepense.create',	'Projets › Plan financements › Budget annuel depense — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelDepense',	NULL,	'f',	't',	NULL),
(182,	'projets.planFinancements.budgetAnnuelDepense.update',	'Projets › Plan financements › Budget annuel depense — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelDepense',	NULL,	'f',	't',	NULL),
(183,	'projets.planFinancements.budgetAnnuelDepense.delete',	'Projets › Plan financements › Budget annuel depense — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuelDepense',	NULL,	'f',	't',	NULL),
(184,	'projets.financementParComposante.budgetAnnuel.view',	'Projets › Financement par composante › Budget annuel — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.financementParComposante.budgetAnnuel',	NULL,	'f',	't',	NULL),
(185,	'projets.planFinancements.budgetAnnuel.view',	'Projets › Plan financements › Budget annuel — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuel',	NULL,	'f',	't',	NULL),
(186,	'projets.planFinancements.budgetAnnuel.create',	'Projets › Plan financements › Budget annuel — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuel',	NULL,	'f',	't',	NULL),
(187,	'projets.planFinancements.budgetAnnuel.update',	'Projets › Plan financements › Budget annuel — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuel',	NULL,	'f',	't',	NULL),
(188,	'projets.planFinancements.budgetAnnuel.delete',	'Projets › Plan financements › Budget annuel — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.planFinancements.budgetAnnuel',	NULL,	'f',	't',	NULL),
(189,	'projets.clotureProjets.view',	'Projets › Cloture projets — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.clotureProjets',	NULL,	'f',	't',	NULL),
(190,	'projets.clotureProjets.create',	'Projets › Cloture projets — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.clotureProjets',	NULL,	'f',	't',	NULL),
(191,	'projets.clotureProjets.update',	'Projets › Cloture projets — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.clotureProjets',	NULL,	'f',	't',	NULL),
(192,	'projets.clotureProjets.delete',	'Projets › Cloture projets — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.clotureProjets',	NULL,	'f',	't',	NULL),
(193,	'projets.associations.view',	'Projets › Associations — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.associations',	NULL,	'f',	't',	NULL),
(194,	'projets.association.view',	'Projets › Association — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'projets.association',	NULL,	'f',	't',	NULL),
(195,	'cadre_developpements.view',	'Cadre developpements — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements',	NULL,	'f',	't',	NULL),
(196,	'cadre_developpements.create',	'Cadre developpements — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements',	NULL,	'f',	't',	NULL),
(197,	'cadre_developpements.update',	'Cadre developpements — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements',	NULL,	'f',	't',	NULL),
(198,	'cadre_developpements.delete',	'Cadre developpements — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements',	NULL,	'f',	't',	NULL),
(199,	'cadre_developpements.piece_jointes.create',	'Cadre developpements › Piece jointes — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.piece_jointes',	NULL,	'f',	't',	NULL),
(200,	'cadre_developpements.piece_jointes.update',	'Cadre developpements › Piece jointes — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.piece_jointes',	NULL,	'f',	't',	NULL),
(201,	'cadre_developpements.piece_jointes.delete',	'Cadre developpements › Piece jointes — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.piece_jointes',	NULL,	'f',	't',	NULL),
(202,	'cadre_developpements.financementParResultat.view',	'Cadre developpements › Financement par resultat — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat',	NULL,	'f',	't',	NULL),
(203,	'cadre_developpements.financementParResultat.create',	'Cadre developpements › Financement par resultat — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat',	NULL,	'f',	't',	NULL),
(204,	'cadre_developpements.financementParBailleur.view',	'Cadre developpements › Financement par bailleur — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur',	NULL,	'f',	't',	NULL),
(205,	'cadre_developpements.financementParBailleur.create',	'Cadre developpements › Financement par bailleur — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur',	NULL,	'f',	't',	NULL),
(206,	'cadre_developpements.financementParBailleur.update',	'Cadre developpements › Financement par bailleur — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur',	NULL,	'f',	't',	NULL),
(207,	'cadre_developpements.financementParBailleur.delete',	'Cadre developpements › Financement par bailleur — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur',	NULL,	'f',	't',	NULL),
(208,	'cadre_developpements.financementParBailleur.montantMobilise.view',	'Cadre developpements › Financement par bailleur › Montant mobilise — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantMobilise',	NULL,	'f',	't',	NULL),
(209,	'cadre_developpements.financementParBailleur.montantMobilise.create',	'Cadre developpements › Financement par bailleur › Montant mobilise — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantMobilise',	NULL,	'f',	't',	NULL),
(210,	'cadre_developpements.financementParBailleur.montantMobilise.update',	'Cadre developpements › Financement par bailleur › Montant mobilise — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantMobilise',	NULL,	'f',	't',	NULL),
(211,	'cadre_developpements.financementParBailleur.montantMobilise.delete',	'Cadre developpements › Financement par bailleur › Montant mobilise — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantMobilise',	NULL,	'f',	't',	NULL),
(212,	'cadre_developpements.financementParBailleur.montantConsomme.view',	'Cadre developpements › Financement par bailleur › Montant consomme — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantConsomme',	NULL,	'f',	't',	NULL),
(213,	'cadre_developpements.financementParBailleur.montantConsomme.create',	'Cadre developpements › Financement par bailleur › Montant consomme — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantConsomme',	NULL,	'f',	't',	NULL),
(214,	'cadre_developpements.financementParBailleur.montantConsomme.update',	'Cadre developpements › Financement par bailleur › Montant consomme — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantConsomme',	NULL,	'f',	't',	NULL),
(215,	'cadre_developpements.financementParBailleur.montantConsomme.delete',	'Cadre developpements › Financement par bailleur › Montant consomme — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantConsomme',	NULL,	'f',	't',	NULL),
(216,	'cadre_developpements.financementParBailleur.montantRecherche.view',	'Cadre developpements › Financement par bailleur › Montant recherche — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantRecherche',	NULL,	'f',	't',	NULL),
(217,	'cadre_developpements.financementParBailleur.montantRecherche.create',	'Cadre developpements › Financement par bailleur › Montant recherche — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantRecherche',	NULL,	'f',	't',	NULL),
(218,	'cadre_developpements.financementParBailleur.montantRecherche.update',	'Cadre developpements › Financement par bailleur › Montant recherche — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantRecherche',	NULL,	'f',	't',	NULL),
(219,	'cadre_developpements.financementParBailleur.montantRecherche.delete',	'Cadre developpements › Financement par bailleur › Montant recherche — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParBailleur.montantRecherche',	NULL,	'f',	't',	NULL),
(220,	'cadre_developpements.financementParResultat.update',	'Cadre developpements › Financement par resultat — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat',	NULL,	'f',	't',	NULL),
(221,	'cadre_developpements.financementParResultat.delete',	'Cadre developpements › Financement par resultat — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat',	NULL,	'f',	't',	NULL),
(222,	'cadre_developpements.financementParResultat.montantMobilise.view',	'Cadre developpements › Financement par resultat › Montant mobilise — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantMobilise',	NULL,	'f',	't',	NULL),
(223,	'cadre_developpements.financementParResultat.montantMobilise.create',	'Cadre developpements › Financement par resultat › Montant mobilise — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantMobilise',	NULL,	'f',	't',	NULL),
(224,	'cadre_developpements.financementParResultat.montantMobilise.update',	'Cadre developpements › Financement par resultat › Montant mobilise — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantMobilise',	NULL,	'f',	't',	NULL),
(225,	'cadre_developpements.financementParResultat.montantMobilise.delete',	'Cadre developpements › Financement par resultat › Montant mobilise — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantMobilise',	NULL,	'f',	't',	NULL),
(226,	'cadre_developpements.financementParResultat.montantConsomme.view',	'Cadre developpements › Financement par resultat › Montant consomme — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantConsomme',	NULL,	'f',	't',	NULL),
(227,	'cadre_developpements.financementParResultat.montantConsomme.create',	'Cadre developpements › Financement par resultat › Montant consomme — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantConsomme',	NULL,	'f',	't',	NULL),
(228,	'cadre_developpements.financementParResultat.montantConsomme.update',	'Cadre developpements › Financement par resultat › Montant consomme — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantConsomme',	NULL,	'f',	't',	NULL),
(229,	'cadre_developpements.financementParResultat.montantConsomme.delete',	'Cadre developpements › Financement par resultat › Montant consomme — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantConsomme',	NULL,	'f',	't',	NULL),
(230,	'cadre_developpements.financementParResultat.montantRecherche.view',	'Cadre developpements › Financement par resultat › Montant recherche — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantRecherche',	NULL,	'f',	't',	NULL),
(231,	'cadre_developpements.financementParResultat.montantRecherche.create',	'Cadre developpements › Financement par resultat › Montant recherche — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantRecherche',	NULL,	'f',	't',	NULL),
(232,	'cadre_developpements.financementParResultat.montantRecherche.update',	'Cadre developpements › Financement par resultat › Montant recherche — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantRecherche',	NULL,	'f',	't',	NULL),
(233,	'cadre_developpements.financementParResultat.montantRecherche.delete',	'Cadre developpements › Financement par resultat › Montant recherche — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.financementParResultat.montantRecherche',	NULL,	'f',	't',	NULL),
(234,	'cadre_developpements.associations.view',	'Cadre developpements › Associations — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.associations',	NULL,	'f',	't',	NULL),
(235,	'cadre_developpements.association.view',	'Cadre developpements › Association — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.association',	NULL,	'f',	't',	NULL),
(236,	'cadre_developpements.cadres_logiques.view',	'Cadre developpements › Cadres logiques — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.cadres_logiques',	NULL,	'f',	't',	NULL),
(237,	'cadre_developpements.cadres_logiques.upload.execute',	'Cadre developpements › Cadres logiques › Upload — Exécuter',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.cadres_logiques.upload',	NULL,	'f',	't',	NULL),
(238,	'cadre_developpements.associer.execute',	'Cadre developpements › Associer — Exécuter',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.associer',	NULL,	'f',	't',	NULL),
(239,	'cadre_developpements.dissocier.execute',	'Cadre developpements › Dissocier — Exécuter',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_developpements.dissocier',	NULL,	'f',	't',	NULL),
(240,	'cadre_logiques.hypothese_risques.view',	'Cadre logiques › Hypothese risques — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_logiques.hypothese_risques',	NULL,	'f',	't',	NULL),
(241,	'cadre_logiques.hypothese_risques.create',	'Cadre logiques › Hypothese risques — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_logiques.hypothese_risques',	NULL,	'f',	't',	NULL),
(242,	'cadre_logiques.hypothese_risques.update',	'Cadre logiques › Hypothese risques — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_logiques.hypothese_risques',	NULL,	'f',	't',	NULL),
(243,	'cadre_logiques.hypothese_risques.delete',	'Cadre logiques › Hypothese risques — Supprimer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_logiques.hypothese_risques',	NULL,	'f',	't',	NULL),
(244,	'cadre_logiques.produits.view',	'Cadre logiques › Produits — Voir',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_logiques.produits',	NULL,	'f',	't',	NULL),
(245,	'cadre_logiques.produits.create',	'Cadre logiques › Produits — Créer',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_logiques.produits',	NULL,	'f',	't',	NULL),
(246,	'cadre_logiques.produits.update',	'Cadre logiques › Produits — Modifier',	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	'cadre_logiques.produits',	NULL,	'f',	't',	NULL),
(247,	'cadre_logiques.produits.delete',	'Cadre logiques › Produits — Supprimer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'cadre_logiques.produits',	NULL,	'f',	't',	NULL),
(248,	'produits.piece_jointe_produits.create',	'Produits › Piece jointe produits — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'produits.piece_jointe_produits',	NULL,	'f',	't',	NULL),
(249,	'produits.piece_jointe_produits.update',	'Produits › Piece jointe produits — Modifier',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'produits.piece_jointe_produits',	NULL,	'f',	't',	NULL),
(250,	'produits.piece_jointe_produits.delete',	'Produits › Piece jointe produits — Supprimer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'produits.piece_jointe_produits',	NULL,	'f',	't',	NULL),
(251,	'cadre_logiques.activites.view',	'Cadre logiques › Activites — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'cadre_logiques.activites',	NULL,	'f',	't',	NULL),
(252,	'cadre_logiques.activites.create',	'Cadre logiques › Activites — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'cadre_logiques.activites',	NULL,	'f',	't',	NULL),
(253,	'cadre_logiques.activites.update',	'Cadre logiques › Activites — Modifier',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'cadre_logiques.activites',	NULL,	'f',	't',	NULL),
(254,	'cadre_logiques.activites.delete',	'Cadre logiques › Activites — Supprimer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'cadre_logiques.activites',	NULL,	'f',	't',	NULL),
(255,	'activites.piece_jointe_activites.create',	'Activites › Piece jointe activites — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'activites.piece_jointe_activites',	NULL,	'f',	't',	NULL),
(256,	'activites.piece_jointe_activites.update',	'Activites › Piece jointe activites — Modifier',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'activites.piece_jointe_activites',	NULL,	'f',	't',	NULL),
(257,	'activites.piece_jointe_activites.delete',	'Activites › Piece jointe activites — Supprimer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'activites.piece_jointe_activites',	NULL,	'f',	't',	NULL),
(258,	'indicateurs.upload.execute',	'Indicateurs › Upload — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'indicateurs.upload',	NULL,	'f',	't',	NULL),
(259,	'indicateurs.desagregation.execute',	'Indicateurs › Desagregation — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'indicateurs.desagregation',	NULL,	'f',	't',	NULL),
(260,	'donnee_indicateurs.create.view',	'Donnee indicateurs › Create — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donnee_indicateurs.create',	NULL,	'f',	't',	NULL),
(261,	'donnee_indicateurs.create',	'Donnee indicateurs — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donnee_indicateurs',	NULL,	'f',	't',	NULL),
(262,	'donnee_indicateurs.uploadData.execute',	'Donnee indicateurs › Upload data — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donnee_indicateurs.uploadData',	NULL,	'f',	't',	NULL),
(263,	'donneeIndicateur.extractionDonnees.execute',	'Donnee indicateur › Extraction donnees — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.extractionDonnees',	NULL,	'f',	't',	NULL),
(264,	'donneeIndicateur.parametreSaisie.execute',	'Donnee indicateur › Parametre saisie — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.parametreSaisie',	NULL,	'f',	't',	NULL),
(265,	'donneeIndicateur.matriceSaisie.create',	'Donnee indicateur › Matrice saisie — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.matriceSaisie',	NULL,	'f',	't',	NULL),
(266,	'donneeIndicateur.validation.view',	'Donnee indicateur › Validation — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.validation',	NULL,	'f',	't',	NULL),
(267,	'donneeIndicateur.validees.view',	'Donnee indicateur › Validees — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.validees',	NULL,	'f',	't',	NULL),
(268,	'donneeIndicateur.rejetees.view',	'Donnee indicateur › Rejetees — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.rejetees',	NULL,	'f',	't',	NULL),
(269,	'donneeIndicateur.valider.execute',	'Donnee indicateur › Valider — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.valider',	NULL,	'f',	't',	NULL),
(270,	'donneeIndicateur.rejeter.execute',	'Donnee indicateur › Rejeter — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.rejeter',	NULL,	'f',	't',	NULL),
(271,	'donneeIndicateur.valider.global.execute',	'Donnee indicateur › Valider › Global — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.valider.global',	NULL,	'f',	't',	NULL),
(272,	'donneeIndicateur.valider.tout.execute',	'Donnee indicateur › Valider › Tout — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.valider.tout',	NULL,	'f',	't',	NULL),
(273,	'donneeIndicateur.rejeter.global.execute',	'Donnee indicateur › Rejeter › Global — Exécuter',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'donneeIndicateur.rejeter.global',	NULL,	'f',	't',	NULL),
(274,	'export_data_template.view',	'Export data template — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'export_data_template',	NULL,	'f',	't',	NULL),
(275,	'export_cadre_data_template.view',	'Export cadre data template — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'export_cadre_data_template',	NULL,	'f',	't',	NULL),
(276,	'afficher_cmr.view',	'Afficher cmr — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'afficher_cmr',	NULL,	'f',	't',	NULL),
(277,	'telecharger_cmr.view',	'Telecharger cmr — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'telecharger_cmr',	NULL,	'f',	't',	NULL),
(278,	'projets.pilotage.view',	'Projets › Pilotage — Voir',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.pilotage',	NULL,	'f',	't',	NULL),
(279,	'projets.pilotage.general.update',	'Projets › Pilotage › General — Modifier',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.pilotage.general',	NULL,	'f',	't',	NULL),
(280,	'projets.pilotage-annees.create',	'Projets › Pilotage annees — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.pilotage-annees',	NULL,	'f',	't',	NULL),
(281,	'projets.pilotage-annees.update',	'Projets › Pilotage annees — Modifier',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.pilotage-annees',	NULL,	'f',	't',	NULL),
(282,	'projets.pilotage-annees.delete',	'Projets › Pilotage annees — Supprimer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.pilotage-annees',	NULL,	'f',	't',	NULL),
(283,	'projets.audits-exercices.create',	'Projets › Audits exercices — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.audits-exercices',	NULL,	'f',	't',	NULL),
(284,	'projets.audits-exercices.update',	'Projets › Audits exercices — Modifier',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.audits-exercices',	NULL,	'f',	't',	NULL),
(285,	'projets.audits-exercices.delete',	'Projets › Audits exercices — Supprimer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.audits-exercices',	NULL,	'f',	't',	NULL),
(286,	'projets.rapports.create',	'Projets › Rapports — Créer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.rapports',	NULL,	'f',	't',	NULL),
(287,	'projets.rapports.delete',	'Projets › Rapports — Supprimer',	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	'projets.rapports',	NULL,	'f',	't',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."permissions" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('permission_role', 'permission_id');;

DELIMITER ;

DROP TABLE IF EXISTS "piece_jointe_activites";
DROP SEQUENCE IF EXISTS piece_jointe_activites_id_seq;
CREATE SEQUENCE piece_jointe_activites_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."piece_jointe_activites" (
    "id" bigint DEFAULT nextval('piece_jointe_activites_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "fichier" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "activite_id" bigint,
    "deleted_on" timestamp(0),
    CONSTRAINT "piece_jointe_activites_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "piece_jointe_produits";
DROP SEQUENCE IF EXISTS piece_jointe_produits_id_seq;
CREATE SEQUENCE piece_jointe_produits_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."piece_jointe_produits" (
    "id" bigint DEFAULT nextval('piece_jointe_produits_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "fichier" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "produit_id" bigint,
    "deleted_on" timestamp(0),
    CONSTRAINT "piece_jointe_produits_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "piece_jointe_projets";
DROP SEQUENCE IF EXISTS piece_jointe_projets_id_seq;
CREATE SEQUENCE piece_jointe_projets_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."piece_jointe_projets" (
    "id" bigint DEFAULT nextval('piece_jointe_projets_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "fichier" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "projet_id" bigint,
    "deleted_on" timestamp(0),
    CONSTRAINT "piece_jointe_projets_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "piece_jointes";
DROP SEQUENCE IF EXISTS piece_jointes_id_seq;
CREATE SEQUENCE piece_jointes_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."piece_jointes" (
    "id" bigint DEFAULT nextval('piece_jointes_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "fichier" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "cadre_developpement_id" bigint,
    "deleted_on" timestamp(0),
    CONSTRAINT "piece_jointes_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "piece_jointes" ("id", "intitule", "fichier", "created_at", "updated_at", "cadre_developpement_id", "deleted_on") VALUES
(1,	'document de la politique',	'pieces/tNPB45pTLNKW798wK5ClydkdK8BPUahfCApnVfcm.xlsx',	'2026-01-14 18:10:28',	'2026-01-14 18:10:28',	1,	NULL),
(3,	'document de la stratégie',	'pieces/X5OisrpFKrNuNnKNQ6qiZSGQJibrGsBeAzXRUaFA.pdf',	'2026-03-24 11:04:28',	'2026-03-24 11:04:28',	15,	NULL);

DROP TABLE IF EXISTS "population_cibles";
DROP SEQUENCE IF EXISTS population_cibles_id_seq;
CREATE SEQUENCE population_cibles_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."population_cibles" (
    "id" bigint DEFAULT nextval('population_cibles_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "population_cibles_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "population_cibles_intitule_unique" ON "public"."population_cibles" USING btree ("intitule");

INSERT INTO "population_cibles" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Rurale Sédentaire',	'2026-01-14 23:45:54.348644',	'2026-01-14 23:45:54.348644',	NULL),
(2,	'Rurale Nomade',	'2026-01-14 23:45:54.348644',	'2026-01-14 23:45:54.348644',	NULL),
(3,	'Urbaine',	'2026-01-14 23:45:54.348644',	'2026-01-14 23:45:54.348644',	NULL),
(4,	'Totale',	'2026-01-14 23:45:54.348644',	'2026-01-14 23:45:54.348644',	NULL),
(5,	'population test1',	'2026-06-18 10:04:59',	'2026-06-18 11:31:49',	NULL),
(6,	'refugié',	'2026-06-23 16:04:37',	'2026-06-23 16:04:37',	NULL),
(7,	'nouvelle cible',	'2026-06-25 10:30:03',	'2026-06-25 10:30:03',	NULL),
(8,	'nouvelle population cible',	'2026-08-13 10:09:39',	'2026-08-13 10:09:39',	NULL);

DROP TABLE IF EXISTS "priorites";
DROP SEQUENCE IF EXISTS priorites_id_seq;
CREATE SEQUENCE priorites_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."priorites" (
    "id" bigint DEFAULT nextval('priorites_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "priorites_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "priorites_intitule_unique" ON "public"."priorites" USING btree ("intitule");

INSERT INTO "priorites" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Non précisé',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Haute',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Moyenne',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Basse',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'A attribuer',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "produit_zone";
DROP SEQUENCE IF EXISTS produit_zone_id_seq;
CREATE SEQUENCE produit_zone_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."produit_zone" (
    "id" bigint DEFAULT nextval('produit_zone_id_seq') NOT NULL,
    "produit_id" bigint NOT NULL,
    "zone_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "produit_zone_pkey" PRIMARY KEY ("produit_id", "zone_id"),
    CONSTRAINT "produit_zone_unique" UNIQUE ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "produits";
DROP SEQUENCE IF EXISTS produits_id_seq;
CREATE SEQUENCE produits_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."produits" (
    "id" bigint DEFAULT nextval('produits_id_seq') NOT NULL,
    "cadre_logique_id" bigint NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "annee_debut_prevu" integer,
    "annee_fin_prevu" integer,
    "duree_travaux" integer,
    "cout_prevu" bigint,
    "responsable" character varying(255),
    "contact_responsable" character varying(255),
    "statut_produit_id" bigint,
    "description" character varying(255),
    "date_debut_realisation" date,
    "date_fin_realisation" date,
    "cout_realisation" bigint,
    "latitude" double precision,
    "longitude" double precision,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "type_produit_id" bigint,
    "deleted_on" timestamp(0),
    CONSTRAINT "produits_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."produits" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('piece_jointe_produits', 'produit_id', 'produit_zone', 'produit_id');;

DELIMITER ;

DROP TABLE IF EXISTS "projet_audits_exercices";
DROP SEQUENCE IF EXISTS projet_audits_exercices_id_seq;
CREATE SEQUENCE projet_audits_exercices_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_audits_exercices" (
    "id" bigint DEFAULT nextval('projet_audits_exercices_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "exercice" integer NOT NULL,
    "comptes_certifies" boolean,
    "nb_recommandations_formulees" integer DEFAULT '0' NOT NULL,
    "nb_recommandations_mises_oeuvre" integer DEFAULT '0' NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_audits_exercices_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "projet_audits_exercices_projet_id_exercice_unique" ON "public"."projet_audits_exercices" USING btree ("projet_id", "exercice");

INSERT INTO "projet_audits_exercices" ("id", "projet_id", "exercice", "comptes_certifies", "nb_recommandations_formulees", "nb_recommandations_mises_oeuvre", "created_at", "updated_at", "deleted_on") VALUES
(1,	6,	2025,	't',	2,	3,	'2026-04-01 13:24:20',	'2026-04-01 13:24:20',	NULL);

DROP TABLE IF EXISTS "projet_bailleur";
DROP SEQUENCE IF EXISTS projet_bailleur_id_seq;
CREATE SEQUENCE projet_bailleur_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_bailleur" (
    "id" bigint DEFAULT nextval('projet_bailleur_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "bailleur_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "projet_bailleur_pkey" PRIMARY KEY ("projet_id", "bailleur_id"),
    CONSTRAINT "projet_bailleur_unique" UNIQUE ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "projet_budget_annuels";
DROP SEQUENCE IF EXISTS projet_budget_annuels_id_seq;
CREATE SEQUENCE projet_budget_annuels_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_budget_annuels" (
    "id" bigint DEFAULT nextval('projet_budget_annuels_id_seq') NOT NULL,
    "plan_financement_id" bigint NOT NULL,
    "annee" integer NOT NULL,
    "statut_budget_id" integer NOT NULL,
    "montant" numeric(15,2),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "projet_budget_annuel_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "projet_budget_annuel_unique" ON "public"."projet_budget_annuels" USING btree ("plan_financement_id", "annee", "statut_budget_id");

CREATE INDEX "projet_budget_annuels_unique_active" ON "public"."projet_budget_annuels" USING btree ("plan_financement_id", "annee", "statut_budget_id");

INSERT INTO "projet_budget_annuels" ("id", "plan_financement_id", "annee", "statut_budget_id", "montant", "created_at", "updated_at", "deleted_on") VALUES
(15,	10,	2022,	3,	5000.00,	'2026-06-23 09:36:04',	'2026-06-23 09:36:15',	NULL),
(16,	11,	2025,	3,	800000.00,	'2026-06-23 11:26:53',	'2026-06-23 11:26:53',	NULL),
(17,	11,	2023,	1,	70000000.00,	'2026-06-23 11:30:52',	'2026-06-23 11:30:52',	NULL),
(18,	13,	2025,	3,	15.00,	'2026-06-25 10:59:28',	'2026-06-25 10:59:28',	NULL),
(19,	13,	2026,	3,	20.00,	'2026-06-25 10:59:34',	'2026-06-25 10:59:34',	NULL),
(20,	15,	2025,	1,	10.00,	'2026-08-13 10:14:46',	'2026-08-13 10:14:46',	NULL),
(21,	16,	2025,	1,	15.00,	'2026-08-13 10:16:20',	'2026-08-13 10:16:20',	NULL),
(22,	16,	2025,	3,	13.00,	'2026-08-13 10:16:40',	'2026-08-13 10:16:40',	NULL),
(23,	16,	2025,	2,	12.00,	'2026-08-13 10:16:54',	'2026-08-13 10:16:54',	NULL),
(25,	16,	2026,	3,	10.00,	'2026-08-13 10:17:54',	'2026-08-13 10:17:54',	NULL);

DROP TABLE IF EXISTS "projet_cadre_logique";
DROP SEQUENCE IF EXISTS projet_cadre_logique_id_seq;
CREATE SEQUENCE projet_cadre_logique_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_cadre_logique" (
    "id" bigint DEFAULT nextval('projet_cadre_logique_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "cadre_logique_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_cadre_logique_pkey" PRIMARY KEY ("projet_id", "cadre_logique_id"),
    CONSTRAINT "projet_cadre_logique_unique" UNIQUE ("id")
) WITH (oids = false);

INSERT INTO "projet_cadre_logique" ("id", "projet_id", "cadre_logique_id", "created_at", "updated_at", "deleted_on") VALUES
(11,	1,	10,	'2026-05-22 08:53:33',	'2026-05-22 08:53:33',	NULL),
(12,	4,	6,	'2026-08-13 10:08:03',	'2026-08-13 10:08:03',	NULL);

DROP TABLE IF EXISTS "projet_etude_disponible";
DROP SEQUENCE IF EXISTS projet_etude_disponible_id_seq;
CREATE SEQUENCE projet_etude_disponible_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_etude_disponible" (
    "id" bigint DEFAULT nextval('projet_etude_disponible_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "etude_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "fichier" character varying(255) NOT NULL,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_etude_disponible_pkey" PRIMARY KEY ("projet_id", "etude_id"),
    CONSTRAINT "projet_etude_disponible_unique" UNIQUE ("id")
) WITH (oids = false);

INSERT INTO "projet_etude_disponible" ("id", "projet_id", "etude_id", "created_at", "updated_at", "fichier", "deleted_on") VALUES
(5,	1,	16,	'2026-06-23 16:05:38',	'2026-06-23 16:05:38',	'pieces/ua2pAFqrz3oYlrGiM5NNc4jkzDJwYRL8D757HBHZ.xlsx',	NULL),
(6,	2,	19,	'2026-06-25 10:30:57',	'2026-06-25 10:30:57',	'pieces/7OdXdCGRz7szi3AAYcDUXTbwZ1gK4vXYkXszbIGN.xlsx',	NULL),
(7,	4,	2,	'2026-08-13 10:10:18',	'2026-08-13 10:10:18',	'pieces/057yfd3HgUSRgfHazVe0qs079mYSMGdjqiPeQR99.xlsx',	NULL);

DROP TABLE IF EXISTS "projet_etude_envisagee";
DROP SEQUENCE IF EXISTS projet_etude_envisagee_id_seq;
CREATE SEQUENCE projet_etude_envisagee_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_etude_envisagee" (
    "id" bigint DEFAULT nextval('projet_etude_envisagee_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "etude_id" bigint NOT NULL,
    "source_financement_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_etude_envisagee_pkey" PRIMARY KEY ("projet_id", "etude_id"),
    CONSTRAINT "projet_etude_envisagee_unique" UNIQUE ("id")
) WITH (oids = false);

INSERT INTO "projet_etude_envisagee" ("id", "projet_id", "etude_id", "source_financement_id", "created_at", "updated_at", "deleted_on") VALUES
(5,	1,	17,	1,	'2026-06-23 16:06:23',	'2026-06-23 16:06:23',	NULL),
(6,	1,	18,	5,	'2026-06-24 12:53:45',	'2026-06-24 12:53:45',	NULL);

DROP TABLE IF EXISTS "projet_financement_additionnels";
DROP SEQUENCE IF EXISTS projet_financement_additionnels_id_seq;
CREATE SEQUENCE projet_financement_additionnels_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_financement_additionnels" (
    "id" bigint DEFAULT nextval('projet_financement_additionnels_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "cout" numeric(15,2) NOT NULL,
    "cout_devise" numeric(15,2),
    "devise_id" bigint,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_financement_additionnels_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "projet_financement_additionnels" ("id", "projet_id", "cout", "cout_devise", "devise_id", "created_at", "updated_at", "deleted_on") VALUES
(1,	2,	800.00,	124.00,	1,	'2026-07-07 11:07:11',	'2026-07-07 11:11:40',	NULL),
(2,	2,	200.00,	12.00,	1,	'2026-07-07 13:29:58',	'2026-07-07 13:29:58',	NULL),
(3,	1,	15600.00,	120.00,	1,	'2026-07-08 10:24:27',	'2026-07-08 10:24:27',	NULL),
(4,	1,	200.00,	20.00,	2,	'2026-07-08 10:34:49',	'2026-07-08 10:34:49',	NULL);

DROP TABLE IF EXISTS "projet_gouvernances";
DROP SEQUENCE IF EXISTS projet_gouvernances_id_seq;
CREATE SEQUENCE projet_gouvernances_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_gouvernances" (
    "id" bigint DEFAULT nextval('projet_gouvernances_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "organe_pilotage_existe" boolean DEFAULT false NOT NULL,
    "nb_sessions_prevues" integer,
    "nb_sessions_tenues" integer,
    "comptes_audites_regulierement" boolean DEFAULT false NOT NULL,
    "commentaire_audit" text,
    "rempli_par" character varying(255),
    "date_remplissage" date,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    CONSTRAINT "projet_gouvernances_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "projet_gouvernances_projet_id_unique" UNIQUE ("projet_id")
) WITH (oids = false);


DROP TABLE IF EXISTS "projet_pilotage_annees";
DROP SEQUENCE IF EXISTS projet_pilotage_annees_id_seq;
CREATE SEQUENCE projet_pilotage_annees_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_pilotage_annees" (
    "id" bigint DEFAULT nextval('projet_pilotage_annees_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "annee" integer NOT NULL,
    "nb_sessions_prevues" integer DEFAULT '0' NOT NULL,
    "nb_sessions_tenues" integer DEFAULT '0' NOT NULL,
    "nb_recommandations_formulees" integer DEFAULT '0' NOT NULL,
    "nb_recommandations_mises_oeuvre" integer DEFAULT '0' NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_pilotage_annees_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "projet_pilotage_annees_projet_id_annee_unique" ON "public"."projet_pilotage_annees" USING btree ("projet_id", "annee");

INSERT INTO "projet_pilotage_annees" ("id", "projet_id", "annee", "nb_sessions_prevues", "nb_sessions_tenues", "nb_recommandations_formulees", "nb_recommandations_mises_oeuvre", "created_at", "updated_at", "deleted_on") VALUES
(1,	6,	2025,	2,	2,	2,	3,	'2026-04-01 13:23:45',	'2026-04-01 13:23:45',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."projet_pilotage_annees" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('projet_pilotage_sessions', 'projet_pilotage_annee_id');;

DELIMITER ;

DROP TABLE IF EXISTS "projet_pilotage_sessions";
DROP SEQUENCE IF EXISTS projet_pilotage_sessions_id_seq;
CREATE SEQUENCE projet_pilotage_sessions_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_pilotage_sessions" (
    "id" bigint DEFAULT nextval('projet_pilotage_sessions_id_seq') NOT NULL,
    "projet_pilotage_annee_id" bigint NOT NULL,
    "date_session" date NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_pilotage_sessions_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "projet_pilotage_sessions" ("id", "projet_pilotage_annee_id", "date_session", "created_at", "updated_at", "deleted_on") VALUES
(1,	1,	'2026-04-24',	'2026-04-01 13:23:45',	'2026-04-01 13:23:45',	NULL);

DROP TABLE IF EXISTS "projet_plan_financements";
DROP SEQUENCE IF EXISTS projet_plan_financements_id_seq;
CREATE SEQUENCE projet_plan_financements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_plan_financements" (
    "id" bigint DEFAULT nextval('projet_plan_financements_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "composante_id" bigint,
    "source_financement_id" bigint,
    "bailleur_id" bigint,
    "statut_financement_id" bigint,
    "nature_financement_id" bigint,
    "categorie_depense_id" bigint,
    "montant" numeric(15,2),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "projet_plan_financement_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "projet_plan_financement_unique" ON "public"."projet_plan_financements" USING btree ("projet_id", "composante_id", "source_financement_id", "bailleur_id", "statut_financement_id", "nature_financement_id", "categorie_depense_id");

CREATE INDEX "projet_plan_financements_unique_active" ON "public"."projet_plan_financements" USING btree ("projet_id", "composante_id", "source_financement_id", "bailleur_id", "statut_financement_id", "nature_financement_id", "categorie_depense_id");

INSERT INTO "projet_plan_financements" ("id", "projet_id", "composante_id", "source_financement_id", "bailleur_id", "statut_financement_id", "nature_financement_id", "categorie_depense_id", "montant", "created_at", "updated_at", "deleted_on") VALUES
(4,	6,	13,	NULL,	NULL,	NULL,	NULL,	NULL,	500.00,	'2026-05-14 11:05:37',	'2026-05-14 11:05:37',	NULL),
(5,	6,	NULL,	NULL,	NULL,	NULL,	NULL,	3,	500.00,	'2026-05-14 11:09:58',	'2026-05-14 11:09:58',	NULL),
(6,	6,	NULL,	NULL,	2,	NULL,	NULL,	NULL,	500.00,	'2026-05-14 11:10:40',	'2026-05-14 11:10:40',	NULL),
(7,	1,	NULL,	NULL,	4,	NULL,	NULL,	NULL,	85522.00,	'2026-06-18 10:21:30',	'2026-06-18 10:21:30',	NULL),
(8,	1,	NULL,	NULL,	NULL,	NULL,	NULL,	5,	654656.00,	'2026-06-18 10:35:55',	'2026-06-18 10:35:55',	NULL),
(10,	1,	NULL,	NULL,	NULL,	NULL,	NULL,	3,	756565.00,	'2026-06-23 09:01:27',	'2026-06-23 09:35:45',	NULL),
(11,	1,	NULL,	NULL,	3,	NULL,	NULL,	NULL,	987897.00,	'2026-06-23 11:16:38',	'2026-06-23 11:26:17',	NULL),
(13,	2,	NULL,	NULL,	2,	NULL,	NULL,	NULL,	50.00,	'2026-06-25 10:57:50',	'2026-06-25 10:57:50',	NULL),
(14,	1,	34,	NULL,	NULL,	NULL,	NULL,	NULL,	5000000.00,	'2026-07-08 11:31:24',	'2026-07-08 11:31:24',	NULL),
(15,	4,	40,	NULL,	NULL,	NULL,	NULL,	NULL,	30.00,	'2026-08-13 10:14:19',	'2026-08-13 10:14:19',	NULL),
(16,	4,	NULL,	NULL,	NULL,	NULL,	NULL,	1,	50.00,	'2026-08-13 10:15:59',	'2026-08-13 10:15:59',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."projet_plan_financements" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('projet_budget_annuels', 'plan_financement_id');;

DELIMITER ;

DROP TABLE IF EXISTS "projet_population_cible";
DROP SEQUENCE IF EXISTS projet_population_cible_id_seq;
CREATE SEQUENCE projet_population_cible_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_population_cible" (
    "id" bigint DEFAULT nextval('projet_population_cible_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "population_cible_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "effectif" bigint,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_population_cible_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "projet_population_cible" ("id", "projet_id", "population_cible_id", "created_at", "updated_at", "effectif", "deleted_on") VALUES
(7,	6,	1,	'2026-05-14 11:00:40',	'2026-05-14 11:00:40',	25,	NULL),
(8,	1,	6,	'2026-06-23 16:04:44',	'2026-06-23 16:04:44',	56,	NULL),
(9,	2,	7,	'2026-06-25 10:30:08',	'2026-06-25 10:30:08',	78,	NULL),
(10,	2,	2,	'2026-06-25 10:30:19',	'2026-06-25 10:30:19',	70,	NULL),
(11,	4,	1,	'2026-08-13 10:09:19',	'2026-08-13 10:09:19',	25,	NULL),
(12,	4,	8,	'2026-08-13 10:09:44',	'2026-08-13 10:09:44',	30,	NULL);

DROP TABLE IF EXISTS "projet_prorogations";
DROP SEQUENCE IF EXISTS projet_prorogations_id_seq;
CREATE SEQUENCE projet_prorogations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_prorogations" (
    "id" bigint DEFAULT nextval('projet_prorogations_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "date_prorogation" date NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_prorogations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "projet_prorogations" ("id", "projet_id", "date_prorogation", "created_at", "updated_at", "deleted_on") VALUES
(2,	2,	'2026-07-31',	'2026-07-07 10:10:38',	'2026-07-07 10:23:42',	NULL),
(5,	1,	'2026-07-23',	'2026-07-08 10:33:38',	'2026-07-08 10:33:38',	NULL),
(6,	1,	'2026-09-24',	'2026-07-08 10:34:01',	'2026-07-08 10:34:01',	NULL);

DROP TABLE IF EXISTS "projet_rapports";
DROP SEQUENCE IF EXISTS projet_rapports_id_seq;
CREATE SEQUENCE projet_rapports_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_rapports" (
    "id" bigint DEFAULT nextval('projet_rapports_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "type" character varying(255) NOT NULL,
    "fichier" character varying(255) NOT NULL,
    "date_rapport" date,
    "description" text,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_rapports_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "projet_rapports" ("id", "projet_id", "type", "fichier", "date_rapport", "description", "created_at", "updated_at", "deleted_on") VALUES
(1,	1,	'bilan',	'rapports/1/ELUYIYa5KzBDz0KLcH2p01oaWpjCQU36P4oaWYP6.xlsx',	'2026-06-11',	NULL,	'2026-06-23 16:51:29',	'2026-06-23 16:51:29',	NULL);

DROP TABLE IF EXISTS "projet_secteur";
DROP SEQUENCE IF EXISTS projet_secteur_id_seq;
CREATE SEQUENCE projet_secteur_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_secteur" (
    "id" bigint DEFAULT nextval('projet_secteur_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "secteur_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "projet_secteur_pkey" PRIMARY KEY ("projet_id", "secteur_id"),
    CONSTRAINT "projet_secteur_unique" UNIQUE ("id")
) WITH (oids = false);

INSERT INTO "projet_secteur" ("id", "projet_id", "secteur_id", "created_at", "updated_at", "deleted_on") VALUES
(3,	1,	1,	'2026-05-31 00:20:15',	'2026-05-31 00:20:15',	NULL),
(4,	1,	2,	'2026-05-31 00:20:15',	'2026-05-31 00:20:15',	NULL),
(5,	3,	2,	'2026-06-25 07:25:42',	'2026-06-25 07:25:42',	NULL),
(6,	3,	3,	'2026-06-25 07:25:42',	'2026-06-25 07:25:42',	NULL),
(7,	2,	2,	'2026-07-07 13:10:09',	'2026-07-07 13:10:09',	NULL),
(8,	4,	4,	'2026-08-13 10:08:02',	'2026-08-13 10:08:02',	NULL);

DROP TABLE IF EXISTS "projet_users";
DROP SEQUENCE IF EXISTS projet_users_id_seq;
CREATE SEQUENCE projet_users_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_users" (
    "id" bigint DEFAULT nextval('projet_users_id_seq') NOT NULL,
    "projet" bigint NOT NULL,
    "userr" bigint NOT NULL,
    "user_id" bigint NOT NULL,
    "created_at" timestamp,
    "updated_at" timestamp,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_user_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "projet_user_projet_user_key" ON "public"."projet_users" USING btree ("projet", "userr");


DROP TABLE IF EXISTS "projet_zone";
DROP SEQUENCE IF EXISTS projet_zone_id_seq;
CREATE SEQUENCE projet_zone_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projet_zone" (
    "id" bigint DEFAULT nextval('projet_zone_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "zone_id" bigint NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "projet_zone_pkey" PRIMARY KEY ("projet_id", "zone_id"),
    CONSTRAINT "projet_zone_unique" UNIQUE ("id")
) WITH (oids = false);

INSERT INTO "projet_zone" ("id", "projet_id", "zone_id", "created_at", "updated_at", "deleted_on") VALUES
(5,	6,	1,	'2026-01-15 22:18:51',	'2026-01-15 22:18:51',	NULL),
(18,	1,	3,	'2026-08-11 11:56:50',	'2026-08-11 11:56:50',	NULL),
(19,	1,	4,	'2026-08-11 11:56:50',	'2026-08-11 11:56:50',	NULL),
(20,	1,	6,	'2026-08-11 11:56:50',	'2026-08-11 11:56:50',	NULL),
(21,	3,	6,	'2026-08-11 11:57:17',	'2026-08-11 11:57:17',	NULL),
(22,	3,	200,	'2026-08-11 11:57:17',	'2026-08-11 11:57:17',	NULL),
(23,	3,	201,	'2026-08-11 11:57:17',	'2026-08-11 11:57:17',	NULL),
(24,	4,	1,	'2026-08-13 10:08:02',	'2026-08-13 10:08:02',	NULL);

DROP TABLE IF EXISTS "projets";
DROP SEQUENCE IF EXISTS projets_id_seq;
CREATE SEQUENCE projets_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."projets" (
    "id" bigint DEFAULT nextval('projets_id_seq') NOT NULL,
    "sigle" character varying(255) NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "statut_projet_id" bigint,
    "priorite_id" bigint,
    "institution_tutelle_id" bigint,
    "contact" character varying(255),
    "annee_demarrage" integer,
    "date_debut_prevue" date,
    "date_fin_prevue" date,
    "date_approbation" date,
    "date_signature" date,
    "date_mise_en_vigueur" date,
    "date_debut_effective" date,
    "date_fin_effective" date,
    "duree" integer,
    "cout" double precision,
    "cout_devise" double precision,
    "devise_id" bigint,
    "date_prorogation" date,
    "date_cloture_prorogation" date,
    "duree_prorogation" integer,
    "projet_id" bigint,
    "cadre_developpement_id" bigint,
    "user_id" bigint,
    "dispose_organe_pilotage" boolean,
    "a_audit_regulier" boolean,
    "problemes_rencontres" text,
    "solutions_proposees" text,
    "recommandations" text,
    "rapport_rempli_par" character varying(255),
    "rapport_date_remplissage" date,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "projets_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "projets" ("id", "sigle", "intitule", "statut_projet_id", "priorite_id", "institution_tutelle_id", "contact", "annee_demarrage", "date_debut_prevue", "date_fin_prevue", "date_approbation", "date_signature", "date_mise_en_vigueur", "date_debut_effective", "date_fin_effective", "duree", "cout", "cout_devise", "devise_id", "date_prorogation", "date_cloture_prorogation", "duree_prorogation", "projet_id", "cadre_developpement_id", "user_id", "dispose_organe_pilotage", "a_audit_regulier", "problemes_rencontres", "solutions_proposees", "recommandations", "rapport_rempli_par", "rapport_date_remplissage", "created_at", "updated_at", "deleted_on") VALUES
(2,	'test',	'test',	3,	2,	1,	NULL,	NULL,	NULL,	NULL,	'2026-07-24',	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	2,	17,	2,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2026-06-23 16:11:31',	'2026-07-07 13:10:38',	NULL),
(1,	'PCRSS',	'PCRSS',	3,	2,	1,	'90217087',	2022,	'2026-05-23',	'2026-08-29',	'2026-05-14',	'2027-01-15',	NULL,	'2026-05-04',	'2026-05-31',	55,	69589,	7945221,	1,	'2026-05-13',	'2026-05-22',	NULL,	1,	16,	2,	't',	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2026-05-22 08:53:32',	'2026-08-11 11:58:37',	NULL),
(3,	'test2',	'tes2',	3,	2,	1,	NULL,	NULL,	NULL,	NULL,	'2026-06-18',	'2026-11-19',	'2026-09-25',	'2026-09-09',	'2026-10-15',	NULL,	NULL,	96253,	1,	NULL,	NULL,	NULL,	3,	NULL,	2,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2026-06-25 07:25:40',	'2026-08-11 11:58:51',	NULL),
(4,	'PHASAOC',	'PHASAOC 2',	1,	3,	1,	'90217087',	2029,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	60,	7000000000,	5000,	1,	NULL,	NULL,	NULL,	NULL,	19,	2,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2026-08-13 10:08:02',	'2026-08-13 10:11:00',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."projets" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('composantes', 'projet_id', 'projet_plan_financements', 'projet_id', 'recherche_financements', 'projet_id', 'projet_bailleur', 'projet_id', 'projet_secteur', 'projet_id', 'projet_zone', 'projet_id', 'projet_cadre_logique', 'projet_id', 'projet_etude_disponible', 'projet_id', 'projet_etude_envisagee', 'projet_id', 'projet_population_cible', 'projet_id', 'projet_users', 'projet', 'projet_prorogations', 'projet_id', 'projet_financement_additionnels', 'projet_id', 'cloture_projets', 'projet_id', 'projet_rapports', 'projet_id', 'projet_audits_exercices', 'projet_id', 'projet_pilotage_annees', 'projet_id', 'piece_jointe_projets', 'projet_id', 'governance_audits', 'projet_id', 'governance_pilotages', 'projet_id', 'governance_problemes', 'projet_id', 'governance_recommandations', 'projet_id');;

DELIMITER ;

DROP TABLE IF EXISTS "recherche_financements";
DROP SEQUENCE IF EXISTS recherche_financements_id_seq;
CREATE SEQUENCE recherche_financements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."recherche_financements" (
    "id" bigint DEFAULT nextval('recherche_financements_id_seq') NOT NULL,
    "projet_id" bigint NOT NULL,
    "source_financement_id" bigint NOT NULL,
    "bailleur_id" bigint,
    "statut_financement_id" bigint,
    "nature_financement_id" bigint,
    "montant" numeric(15,2),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "recherche_financement_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


DROP TABLE IF EXISTS "role_user";
CREATE TABLE "public"."role_user" (
    "role_id" bigint NOT NULL,
    "user_id" bigint NOT NULL,
    "deleted_on" timestamp(0),
    CONSTRAINT "role_user_pkey" PRIMARY KEY ("role_id", "user_id")
) WITH (oids = false);

INSERT INTO "role_user" ("role_id", "user_id", "deleted_on") VALUES
(1,	2,	NULL);

DROP TABLE IF EXISTS "roles";
DROP SEQUENCE IF EXISTS roles_id_seq;
CREATE SEQUENCE roles_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."roles" (
    "id" bigint DEFAULT nextval('roles_id_seq') NOT NULL,
    "name" character varying(255) NOT NULL,
    "label" character varying(255),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "description" text,
    "is_system" boolean DEFAULT false NOT NULL,
    "deleted_on" timestamp(0),
    CONSTRAINT "roles_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "roles_name_unique" ON "public"."roles" USING btree ("name");

INSERT INTO "roles" ("id", "name", "label", "created_at", "updated_at", "description", "is_system", "deleted_on") VALUES
(1,	'admin',	'admin',	NULL,	NULL,	NULL,	't',	NULL),
(2,	'dep',	'dep',	'2026-11-02 14:15:44',	'2026-11-02 14:15:44',	NULL,	'f',	NULL);

DELIMITER ;;

CREATE TRIGGER "sn_cascade" AFTER UPDATE OF ON "public"."roles" FOR EACH ROW EXECUTE FUNCTION sn_suppression_en_cascade('role_user', 'role_id', 'permission_role', 'role_id');;

DELIMITER ;

DROP TABLE IF EXISTS "route_permissions";
DROP SEQUENCE IF EXISTS route_permissions_id_seq;
CREATE SEQUENCE route_permissions_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."route_permissions" (
    "id" bigint DEFAULT nextval('route_permissions_id_seq') NOT NULL,
    "route_key" character varying(255) NOT NULL,
    "permission_id" bigint,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "route_permissions_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "route_permissions_route_key_unique" ON "public"."route_permissions" USING btree ("route_key");

INSERT INTO "route_permissions" ("id", "route_key", "permission_id", "created_at", "updated_at", "deleted_on") VALUES
(1,	'dashboard.index',	NULL,	'2026-10-01 09:15:57',	'2026-10-01 09:15:57',	NULL),
(2,	'dashboard.export.projets',	2,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(3,	'dashboard.export.cadres',	3,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(4,	'projets.governance.index',	4,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(5,	'projets.governance.pilotage.update',	5,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(6,	'projets.governance.sessions.store',	6,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(7,	'projets.governance.sessions.destroy',	7,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(8,	'projets.governance.sessions.recommandations.store',	8,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(9,	'projets.governance.sessions.recommandations.toggle',	9,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(10,	'projets.governance.sessions.recommandations.destroy',	10,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(11,	'projets.governance.audit.update',	11,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(12,	'projets.governance.audit.exercices.store',	12,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(13,	'projets.governance.audit.exercices.destroy',	13,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(14,	'projets.governance.audit.recommandations.store',	14,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(15,	'projets.governance.audit.recommandations.toggle',	15,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(16,	'projets.governance.audit.recommandations.destroy',	16,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(17,	'projets.governance.problemes.store',	17,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(18,	'projets.governance.problemes.destroy',	18,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(19,	'projets.governance.problemes.solutions.store',	19,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(20,	'projets.governance.solutions.destroy',	20,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(21,	'projets.governance.recommandations.store',	21,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(22,	'projets.governance.recommandations.destroy',	22,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(23,	'zones.showUploadForm',	23,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(24,	'zones.upload',	23,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(25,	'zones.index',	24,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(26,	'zones.create',	25,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(27,	'zones.store',	25,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(28,	'zones.show',	24,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(29,	'zones.edit',	26,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(30,	'zones.update',	26,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(31,	'zones.destroy',	27,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(32,	'type_desagregations.index',	28,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(33,	'type_desagregations.create',	29,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(34,	'type_desagregations.store',	29,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(35,	'type_desagregations.show',	28,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(36,	'type_desagregations.edit',	30,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(37,	'type_desagregations.update',	30,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(38,	'type_desagregations.destroy',	31,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(39,	'desagregations.index',	32,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(40,	'desagregations.create',	33,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(41,	'desagregations.store',	33,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(42,	'desagregations.show',	32,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(43,	'desagregations.edit',	34,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(44,	'desagregations.update',	34,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(45,	'desagregations.destroy',	35,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(46,	'natureDonnees.showUploadForm',	36,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(47,	'natureDonnees.upload',	36,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(48,	'nature_donnees.index',	37,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(49,	'nature_donnees.create',	38,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(50,	'nature_donnees.store',	38,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(51,	'nature_donnees.show',	37,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(52,	'nature_donnees.edit',	39,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(53,	'nature_donnees.update',	39,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(54,	'nature_donnees.destroy',	40,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(55,	'periodes.showUploadForm',	41,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(56,	'periodes.upload',	41,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(57,	'periodes.index',	42,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(58,	'periodes.create',	43,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(59,	'periodes.store',	43,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(60,	'periodes.show',	42,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(61,	'periodes.edit',	44,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(62,	'periodes.update',	44,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(63,	'periodes.destroy',	45,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(64,	'sourceIndicateurs.showUploadForm',	46,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(65,	'sourceIndicateurs.upload',	46,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(66,	'source_indicateurs.index',	47,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(67,	'source_indicateurs.create',	48,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(68,	'source_indicateurs.store',	48,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(69,	'source_indicateurs.show',	47,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(70,	'source_indicateurs.edit',	49,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(71,	'source_indicateurs.update',	49,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(72,	'source_indicateurs.destroy',	50,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(73,	'uniteIndicateurs.showUploadForm',	51,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(74,	'uniteIndicateurs.upload',	51,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(75,	'unite_indicateurs.index',	52,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(76,	'unite_indicateurs.create',	53,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(77,	'unite_indicateurs.store',	53,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(78,	'unite_indicateurs.show',	52,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(79,	'unite_indicateurs.edit',	54,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(80,	'unite_indicateurs.update',	54,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(81,	'unite_indicateurs.destroy',	55,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(82,	'commentaire_valeur_indicateurs.index',	56,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(83,	'commentaire_valeur_indicateurs.create',	57,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(84,	'commentaire_valeur_indicateurs.store',	57,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(85,	'commentaire_valeur_indicateurs.show',	56,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(86,	'commentaire_valeur_indicateurs.edit',	58,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(87,	'commentaire_valeur_indicateurs.update',	58,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(88,	'commentaire_valeur_indicateurs.destroy',	59,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(89,	'source_financements.index',	60,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(90,	'source_financements.create',	61,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(91,	'source_financements.store',	61,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(92,	'source_financements.show',	60,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(93,	'source_financements.edit',	62,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(94,	'source_financements.update',	62,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(95,	'source_financements.destroy',	63,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(96,	'nature_financements.index',	64,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(97,	'nature_financements.create',	65,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(98,	'nature_financements.store',	65,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(99,	'nature_financements.show',	64,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(100,	'nature_financements.edit',	66,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(101,	'nature_financements.update',	66,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(102,	'nature_financements.destroy',	67,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(103,	'statut_financements.index',	68,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(104,	'statut_financements.create',	69,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(105,	'statut_financements.store',	69,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(106,	'statut_financements.show',	68,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(107,	'statut_financements.edit',	70,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(108,	'statut_financements.update',	70,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(109,	'statut_financements.destroy',	71,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(110,	'categorie_depenses.index',	72,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(111,	'categorie_depenses.create',	73,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(112,	'categorie_depenses.store',	73,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(113,	'categorie_depenses.show',	72,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(114,	'categorie_depenses.edit',	74,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(115,	'categorie_depenses.update',	74,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(116,	'categorie_depenses.destroy',	75,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(117,	'bailleurs.index',	76,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(118,	'bailleurs.create',	77,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(119,	'bailleurs.store',	77,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(120,	'bailleurs.show',	76,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(121,	'bailleurs.edit',	78,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(122,	'bailleurs.update',	78,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(123,	'bailleurs.destroy',	79,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(124,	'devises.index',	80,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(125,	'devises.create',	81,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(126,	'devises.store',	81,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(127,	'devises.show',	80,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(128,	'devises.edit',	82,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(129,	'devises.update',	82,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(130,	'devises.destroy',	83,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(131,	'secteurs.index',	84,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(132,	'secteurs.create',	85,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(133,	'secteurs.store',	85,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(134,	'secteurs.show',	84,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(135,	'secteurs.edit',	86,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(136,	'secteurs.update',	86,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(137,	'secteurs.destroy',	87,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(138,	'priorites.index',	88,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(139,	'priorites.create',	89,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(140,	'priorites.store',	89,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(141,	'priorites.show',	88,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(142,	'priorites.edit',	90,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(143,	'priorites.update',	90,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(144,	'priorites.destroy',	91,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(145,	'institution_tutelles.index',	92,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(146,	'institution_tutelles.create',	93,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(147,	'institution_tutelles.store',	93,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(148,	'institution_tutelles.show',	92,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(149,	'institution_tutelles.edit',	94,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(150,	'institution_tutelles.update',	94,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(151,	'institution_tutelles.destroy',	95,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(152,	'population_cibles.index',	96,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(153,	'population_cibles.create',	97,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(154,	'population_cibles.store',	97,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(155,	'population_cibles.show',	96,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(156,	'population_cibles.edit',	98,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(157,	'population_cibles.update',	98,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(158,	'population_cibles.destroy',	99,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(159,	'statut_produits.index',	100,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(160,	'statut_produits.create',	101,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(161,	'statut_produits.store',	101,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(162,	'statut_produits.show',	100,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(163,	'statut_produits.edit',	102,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(164,	'statut_produits.update',	102,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(165,	'statut_produits.destroy',	103,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(166,	'type_produits.index',	104,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(167,	'type_produits.create',	105,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(168,	'type_produits.store',	105,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(169,	'type_produits.show',	104,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(170,	'type_produits.edit',	106,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(171,	'type_produits.update',	106,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(172,	'type_produits.destroy',	107,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(173,	'statut_activites.index',	108,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(174,	'statut_activites.create',	109,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(175,	'statut_activites.store',	109,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(176,	'statut_activites.show',	108,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(177,	'statut_activites.edit',	110,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(178,	'statut_activites.update',	110,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(179,	'statut_activites.destroy',	111,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(180,	'type_activites.index',	112,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(181,	'type_activites.create',	113,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(182,	'type_activites.store',	113,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(183,	'type_activites.show',	112,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(184,	'type_activites.edit',	114,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(185,	'type_activites.update',	114,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(186,	'type_activites.destroy',	115,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(187,	'statut_projets.index',	116,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(188,	'statut_projets.create',	117,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(189,	'statut_projets.store',	117,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(190,	'statut_projets.show',	116,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(191,	'statut_projets.edit',	118,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(192,	'statut_projets.update',	118,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(193,	'statut_projets.destroy',	119,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(194,	'etudes.index',	120,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(195,	'etudes.create',	121,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(196,	'etudes.store',	121,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(197,	'etudes.show',	120,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(198,	'etudes.edit',	122,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(199,	'etudes.update',	122,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(200,	'etudes.destroy',	123,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(201,	'projets.index',	124,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(202,	'projets.create',	125,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(203,	'projets.store',	125,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(204,	'projets.show',	124,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(205,	'projets.edit',	126,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(206,	'projets.update',	126,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(207,	'projets.destroy',	127,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(208,	'projets.composantes.index',	128,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(209,	'projets.composantes.showUploadForm',	129,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(210,	'projets.composantes.upload',	129,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(211,	'projets.associer',	130,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(212,	'projets.dissocier',	131,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(213,	'projets.prorogation.update',	132,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(214,	'projets.prorogation.destroy',	133,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(215,	'projets.financement.update',	134,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(216,	'projets.financement.destroy',	135,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(217,	'projets.prorogation.store',	136,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(218,	'projets.financement.store',	137,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(219,	'projets.piece_jointe_projets.store',	138,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(220,	'projets.piece_jointe_projets.edit',	139,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(221,	'projets.piece_jointe_projets.update',	139,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(222,	'projets.piece_jointe_projets.destroy',	140,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(223,	'projets.cadreProjet',	141,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(224,	'projets.storeCadreProjet',	142,	'2026-10-01 09:15:58',	'2026-10-01 09:15:58',	NULL),
(225,	'projets.editCadreProjet',	143,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(226,	'projets.updateCadreProjet',	143,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(227,	'projets.populationCibles',	144,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(228,	'projets.populationCibles.store',	145,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(229,	'projets.populationCibles.edit',	146,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(230,	'projets.populationCibles.update',	146,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(231,	'projets.populationCibles.destroy',	147,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(232,	'projets.etudeDisponibles',	148,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(233,	'projets.etudeDisponibles.store',	149,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(234,	'projets.etudeDisponibles.destroy',	150,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(235,	'projets.etudeEnvisagees',	151,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(236,	'projets.etudeEnvisagees.store',	152,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(237,	'projets.etudeEnvisagees.edit',	153,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(238,	'projets.etudeEnvisagees.update',	153,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(239,	'projets.etudeEnvisagees.destroy',	154,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(240,	'projets.rechercheFinancements',	155,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(241,	'projets.rechercheFinancements.store',	156,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(242,	'projets.rechercheFinancements.edit',	157,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(243,	'projets.rechercheFinancements.update',	157,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(244,	'projets.rechercheFinancements.destroy',	158,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(245,	'projets.planFinancements',	159,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(246,	'projets.planFinancements.store',	160,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(247,	'projets.planFinancements.edit',	161,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(248,	'projets.planFinancements.update',	161,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(249,	'projets.planFinancements.destroy',	162,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(250,	'projets.financementParComposante',	163,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(251,	'projets.financementParComposante.store',	164,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(252,	'projets.financementParComposante.edit',	165,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(253,	'projets.financementParComposante.update',	165,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(254,	'projets.financementParComposante.destroy',	166,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(255,	'projets.financementParCategorieDepense',	167,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(256,	'projets.financementParCategorieDepense.store',	168,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(257,	'projets.financementParCategorieDepense.edit',	169,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(258,	'projets.financementParCategorieDepense.update',	169,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(259,	'projets.financementParCategorieDepense.destroy',	170,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(260,	'projets.financementParBailleur',	171,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(261,	'projets.financementParBailleur.store',	172,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(262,	'projets.financementParBailleur.edit',	173,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(263,	'projets.financementParBailleur.update',	173,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(264,	'projets.financementParBailleur.destroy',	174,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(265,	'projets.financementParComposante.budgetAnnuelPrevu',	175,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(266,	'projets.planFinancements.budgetAnnuelPrevu',	176,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(267,	'projets.planFinancements.budgetAnnuelPrevu.store',	177,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(268,	'projets.planFinancements.budgetAnnuelPrevu.edit',	178,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(269,	'projets.planFinancements.budgetAnnuelPrevu.update',	178,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(270,	'projets.planFinancements.budgetAnnuelPrevu.destroy',	179,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(271,	'projets.planFinancements.budgetAnnuelDepense',	180,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(272,	'projets.planFinancements.budgetAnnuelDepense.store',	181,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(273,	'projets.planFinancements.budgetAnnuelDepense.edit',	182,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(274,	'projets.planFinancements.budgetAnnuelDepense.update',	182,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(275,	'projets.planFinancements.budgetAnnuelDepense.destroy',	183,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(276,	'projets.financementParComposante.budgetAnnuel',	184,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(277,	'projets.planFinancements.budgetAnnuel',	185,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(278,	'projets.planFinancements.budgetAnnuel.store',	186,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(279,	'projets.planFinancements.budgetAnnuel.edit',	187,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(280,	'projets.planFinancements.budgetAnnuel.update',	187,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(281,	'projets.planFinancements.budgetAnnuel.destroy',	188,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(282,	'projets.clotureProjets',	189,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(283,	'projets.clotureProjets.store',	190,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(284,	'projets.clotureProjets.edit',	191,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(285,	'projets.clotureProjets.update',	191,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(286,	'projets.clotureProjets.destroy',	192,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(287,	'projets.viewAssociations',	193,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(288,	'projets.association',	194,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(289,	'cadre_developpements.index',	195,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(290,	'cadre_developpements.create',	196,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(291,	'cadre_developpements.store',	196,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(292,	'cadre_developpements.show',	195,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(293,	'cadre_developpements.edit',	197,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(294,	'cadre_developpements.update',	197,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(295,	'cadre_developpements.destroy',	198,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(296,	'cadre_developpements.piece_jointes.store',	199,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(297,	'cadre_developpements.piece_jointes.edit',	200,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(298,	'cadre_developpements.piece_jointes.update',	200,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(299,	'cadre_developpements.piece_jointes.destroy',	201,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(300,	'cadre_developpements.financementParResultat',	202,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(301,	'cadre_developpements.financementParResultat.store',	203,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(302,	'cadre_developpements.financementParBailleur',	204,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(303,	'cadre_developpements.financementParBailleur.store',	205,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(304,	'cadre_developpements.financementParBailleur.edit',	206,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(305,	'cadre_developpements.financementParBailleur.update',	206,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(306,	'cadre_developpements.financementParBailleur.destroy',	207,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(307,	'cadre_developpements.financementParBailleur.montantMobilise',	208,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(308,	'cadre_developpements.financementParBailleur.montantMobilise.store',	209,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(309,	'cadre_developpements.financementParBailleur.montantMobilise.edit',	210,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(310,	'cadre_developpements.financementParBailleur.montantMobilise.update',	210,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(311,	'cadre_developpements.financementParBailleur.montantMobilise.destroy',	211,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(312,	'cadre_developpements.financementParBailleur.montantConsomme',	212,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(313,	'cadre_developpements.financementParBailleur.montantConsomme.store',	213,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(314,	'cadre_developpements.financementParBailleur.montantConsomme.edit',	214,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(315,	'cadre_developpements.financementParBailleur.montantConsomme.update',	214,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(316,	'cadre_developpements.financementParBailleur.montantConsomme.destroy',	215,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(317,	'cadre_developpements.financementParBailleur.montantRecherche',	216,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(318,	'cadre_developpements.financementParBailleur.montantRecherche.store',	217,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(319,	'cadre_developpements.financementParBailleur.montantRecherche.edit',	218,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(320,	'cadre_developpements.financementParBailleur.montantRecherche.update',	218,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(321,	'cadre_developpements.financementParBailleur.montantRecherche.destroy',	219,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(322,	'cadre_developpements.financementParResultat.edit',	220,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(323,	'cadre_developpements.financementParResultat.update',	220,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(324,	'cadre_developpements.financementParResultat.destroy',	221,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(325,	'cadre_developpements.financementParResultat.montantMobilise',	222,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(326,	'cadre_developpements.financementParResultat.montantMobilise.store',	223,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(327,	'cadre_developpements.financementParResultat.montantMobilise.edit',	224,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(328,	'cadre_developpements.financementParResultat.montantMobilise.update',	224,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(329,	'cadre_developpements.financementParResultat.montantMobilise.destroy',	225,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(330,	'cadre_developpements.financementParResultat.montantConsomme',	226,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(331,	'cadre_developpements.financementParResultat.montantConsomme.store',	227,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(332,	'cadre_developpements.financementParResultat.montantConsomme.edit',	228,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(333,	'cadre_developpements.financementParResultat.montantConsomme.update',	228,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(334,	'cadre_developpements.financementParResultat.montantConsomme.destroy',	229,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(335,	'cadre_developpements.financementParResultat.montantRecherche',	230,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(336,	'cadre_developpements.financementParResultat.montantRecherche.store',	231,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(337,	'cadre_developpements.financementParResultat.montantRecherche.edit',	232,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(338,	'cadre_developpements.financementParResultat.montantRecherche.update',	232,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(339,	'cadre_developpements.financementParResultat.montantRecherche.destroy',	233,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(340,	'cadre_developpements.viewAssociations',	234,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(341,	'cadre_developpements.association',	235,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(342,	'cadre_developpements.cadres_logiques.index',	236,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(343,	'cadre_developpements.cadres_logiques.showUploadForm',	237,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(344,	'cadre_developpements.cadres_logiques.upload',	237,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(345,	'cadre_developpements.associer',	238,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(346,	'cadre_developpements.dissocier',	239,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(347,	'cadre_logiques.hypothese_risques.index',	240,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(348,	'cadre_logiques.hypothese_risques.create',	241,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(349,	'cadre_logiques.hypothese_risques.store',	241,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(350,	'cadre_logiques.hypothese_risques.show',	240,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(351,	'cadre_logiques.hypothese_risques.edit',	242,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(352,	'cadre_logiques.hypothese_risques.update',	242,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(353,	'cadre_logiques.hypothese_risques.destroy',	243,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(354,	'cadre_logiques.produits.index',	244,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(355,	'cadre_logiques.produits.create',	245,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(356,	'cadre_logiques.produits.store',	245,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(357,	'cadre_logiques.produits.show',	244,	'2026-10-01 09:15:59',	'2026-10-01 09:15:59',	NULL),
(358,	'cadre_logiques.produits.edit',	246,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(359,	'cadre_logiques.produits.update',	246,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(360,	'cadre_logiques.produits.destroy',	247,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(361,	'produits.piece_jointe_produits.store',	248,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(362,	'produits.piece_jointe_produits.edit',	249,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(363,	'produits.piece_jointe_produits.update',	249,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(364,	'produits.piece_jointe_produits.destroy',	250,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(365,	'cadre_logiques.activites.index',	251,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(366,	'cadre_logiques.activites.create',	252,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(367,	'cadre_logiques.activites.store',	252,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(368,	'cadre_logiques.activites.show',	251,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(369,	'cadre_logiques.activites.edit',	253,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(370,	'cadre_logiques.activites.update',	253,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(371,	'cadre_logiques.activites.destroy',	254,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(372,	'activites.piece_jointe_activites.store',	255,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(373,	'activites.piece_jointe_activites.edit',	256,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(374,	'activites.piece_jointe_activites.update',	256,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(375,	'activites.piece_jointe_activites.destroy',	257,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(376,	'indicateurs.upload.form',	258,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(377,	'indicateurs.upload',	258,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(378,	'indicateurs.desagregation.form',	259,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(380,	'donnee_indicateurs.store',	261,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(381,	'donnee_indicateurs.uploadData.form',	262,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(382,	'donnee_indicateurs.uploadData',	262,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(383,	'donneeIndicateur.extractionDonnees.form',	263,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(384,	'donneeIndicateur.extractionDonnees',	263,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(385,	'donneeIndicateur.parametreSaisie.form',	264,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(386,	'donneeIndicateur.parametreSaisie',	264,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(387,	'donneeIndicateur.matriceSaisie.store',	265,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(388,	'donneeIndicateur.validation.index',	266,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(389,	'donneeIndicateur.validees.index',	267,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(390,	'donneeIndicateur.rejetees.index',	268,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(391,	'donneeIndicateur.valider',	269,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(392,	'donneeIndicateur.rejeter',	270,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(393,	'donneeIndicateur.valider.global',	271,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(394,	'donneeIndicateur.valider.tout',	272,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(395,	'donneeIndicateur.rejeter.global',	273,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(397,	'export_cadre_data_template',	275,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(400,	'projets.pilotage.show',	278,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(401,	'projets.pilotage.updateGeneral',	279,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(402,	'projets.pilotage-annees.store',	280,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(403,	'projets.pilotage-annees.edit',	281,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(404,	'projets.pilotage-annees.update',	281,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(405,	'projets.pilotage-annees.destroy',	282,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(406,	'projets.audits-exercices.store',	283,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(407,	'projets.audits-exercices.edit',	284,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(408,	'projets.audits-exercices.update',	284,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(409,	'projets.audits-exercices.destroy',	285,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(410,	'projets.rapports.store',	286,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(411,	'projets.rapports.destroy',	287,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(379,	'donnee_indicateurs.create',	260,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(396,	'donnee_indicateurs.modele',	274,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(398,	'cadre_developpements.cmr.show',	276,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL),
(399,	'cadre_developpements.cmr.telecharger',	277,	'2026-10-01 09:16:00',	'2026-10-01 09:16:00',	NULL);

DROP TABLE IF EXISTS "secteurs";
DROP SEQUENCE IF EXISTS secteurs_id_seq;
CREATE SEQUENCE secteurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."secteurs" (
    "id" bigint DEFAULT nextval('secteurs_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "secteurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "secteurs_intitule_unique" ON "public"."secteurs" USING btree ("intitule");

INSERT INTO "secteurs" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Agriculture',	'2026-01-16 08:28:52.870096',	'2026-01-16 08:28:52.870096',	NULL),
(2,	'Elevage',	'2026-05-19 10:15:13',	'2026-05-19 10:15:13',	NULL),
(3,	'Santé',	'2026-05-19 10:15:18',	'2026-05-19 10:15:18',	NULL),
(4,	'Education',	'2026-05-19 10:15:25',	'2026-05-19 10:15:25',	NULL);

DROP TABLE IF EXISTS "sessions";
CREATE TABLE "public"."sessions" (
    "id" character varying(255) NOT NULL,
    "user_id" bigint,
    "ip_address" character varying(45),
    "user_agent" text,
    "payload" text NOT NULL,
    "last_activity" integer NOT NULL,
    CONSTRAINT "sessions_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "sessions" ("id", "user_id", "ip_address", "user_agent", "payload", "last_activity") VALUES
('6IPfGcrl771XUZVInSOnNhjiLrGdwAd80HBx67gE',	2,	'127.0.0.1',	'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36',	'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicFRNZHBaa3dtcDRJTll5Tm5PSnFHZEI4WDZKakFKSVlQTmhmWmZWbSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM2OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvbW9kdWxlcy9jYWRyZXMiO3M6NToicm91dGUiO3M6MTQ6Im1vZHVsZXMuY2FkcmVzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9',	1798730017);

DROP TABLE IF EXISTS "source_financements";
DROP SEQUENCE IF EXISTS source_financements_id_seq;
CREATE SEQUENCE source_financements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."source_financements" (
    "id" bigint DEFAULT nextval('source_financements_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "source_financements_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "source_financements_intitule_unique" ON "public"."source_financements" USING btree ("intitule");

INSERT INTO "source_financements" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'PTFs',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'ETAT',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Secteur/Promoteur Privé ',	'2026-06-23 18:09:53.811046',	'2026-06-23 18:09:53.811046',	NULL),
(4,	'Collectivité Territoriale ',	'2026-06-23 18:09:53.811046',	'2026-06-23 18:09:53.811046',	NULL),
(5,	'source2',	'2026-06-24 12:53:29',	'2026-06-24 12:53:29',	NULL),
(7,	'source 22',	'2026-06-25 10:31:53',	'2026-06-25 10:31:53',	NULL);

DROP TABLE IF EXISTS "source_indicateurs";
DROP SEQUENCE IF EXISTS source_indicateurs_id_seq;
CREATE SEQUENCE source_indicateurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."source_indicateurs" (
    "id" bigint DEFAULT nextval('source_indicateurs_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "source_indicateurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "source_indicateurs_intitule_unique" ON "public"."source_indicateurs" USING btree ("intitule");

INSERT INTO "source_indicateurs" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'INS, 2021, EHCVM',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'INS, 2019, Rapport sur les projections démographiques',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Rapport Ministère en charge de l''intérieur',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Rapport Ministère en charge de l''intérieur 2022',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'HACP',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(6,	'MJDH, 2022, Rapport d''enquête sur les besoins et la satisfaction en matière de justice',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(7,	'MJDH',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(8,	'RAP du ministère en charge de la fonction publique',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(9,	'Cour des comptes, 2021, Rapport d''activité',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(10,	'Ministère de l''intérieur',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(11,	'MJCAS',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(12,	'Annuaire MJCAS',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(13,	'INS, 2024, comptes nationaux annuels (CNA) révisés 2015-2022 et provisoires 2023-2024',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(14,	'MEF/DGPPD-DGB',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(15,	'MEF/DGPPD',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(16,	'MEF',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(17,	'DGB',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(18,	'Ministère de l''Agriculture et l''Elevage',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(19,	'Rapport DS/MAG/EL, RAP et RAC du MAG/EL',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(20,	'MEq, 2022, RAP',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(21,	'INS, 2023, Bulletin des statistiques du commerce extérieur',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(22,	'Ministère du Commerce et de l''Industrie',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(23,	'INS, 2022, CEN',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(24,	'ME/ER, RAP 2022',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(25,	'MEq, 2024, RAP',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(26,	'MT, 2022, RAP',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(27,	'ARCEP, Rapport d''activités 2022',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(28,	'INS, 2021, Enquête ENAFEME',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(29,	'INS, 2015, ENISED',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(30,	'Annuaire MEN/A/EP/PLN 2023-2024',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(31,	'INS-RNDH,2020',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(32,	'Annuaire MESR 2023-2024',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(33,	'Annuaire MESRIT 2023-2024',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(34,	'Ministère du Commerce et d''Industrie',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(35,	'Ministère de l''Economie et des Finances',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(36,	'MESRIT',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(37,	'Annuaire Statistique MSP, 2024',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(38,	'Annuaire Santé',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(39,	'Rapport d''évaluation, 2024, du PGDISS 2016-2020',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(40,	'INS, 2022, Enquête SMART',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(41,	'PAP/MAHGC',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(42,	'Rapport ANPE',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(43,	'Rapport sur les indicateurs MH/A',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(44,	'Rapport sur les indicateurs MHA/E',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(45,	'Rapport MELCD',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(46,	'MU/ L, Rapport Annuel de Performance 2022',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(47,	'MU/H RAP',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "statut_activites";
DROP SEQUENCE IF EXISTS statut_activites_id_seq;
CREATE SEQUENCE statut_activites_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."statut_activites" (
    "id" bigint DEFAULT nextval('statut_activites_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "statut_activites_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "statut_activites_intitule_unique" ON "public"."statut_activites" USING btree ("intitule");

INSERT INTO "statut_activites" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'En cours',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Non démarré',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Terminé',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "statut_budgets";
DROP SEQUENCE IF EXISTS statut_budgets_id_seq;
CREATE SEQUENCE statut_budgets_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."statut_budgets" (
    "id" bigint DEFAULT nextval('statut_budgets_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "statut_budgets_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "statut_budgets_intitule_unique" ON "public"."statut_budgets" USING btree ("intitule");

INSERT INTO "statut_budgets" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Prévu',	'2026-02-05 11:03:53.181115',	'2026-02-05 11:03:53.181115',	NULL),
(2,	'Dépensé',	'2026-02-05 11:03:53.181115',	'2026-02-05 11:03:53.181115',	NULL),
(3,	'Budgetisé',	'2026-02-05 11:03:53.181115',	'2026-02-05 11:03:53.181115',	NULL);

DROP TABLE IF EXISTS "statut_financements";
DROP SEQUENCE IF EXISTS statut_financements_id_seq;
CREATE SEQUENCE statut_financements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."statut_financements" (
    "id" bigint DEFAULT nextval('statut_financements_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "statut_financements_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "statut_financements_intitule_unique" ON "public"."statut_financements" USING btree ("intitule");

INSERT INTO "statut_financements" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'A rechercher',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Complément à rechercher',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'En négociation',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Accord de principe',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'Acquis',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(6,	'Signé',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(7,	'Demande transmise',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "statut_montant_financements";
DROP SEQUENCE IF EXISTS statut_montant_financements_id_seq;
CREATE SEQUENCE statut_montant_financements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."statut_montant_financements" (
    "id" bigint DEFAULT nextval('statut_montant_financements_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "statut_montant_financements_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "statut_montant_financements_intitule_unique" ON "public"."statut_montant_financements" USING btree ("intitule");

INSERT INTO "statut_montant_financements" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Mobilisé',	'2026-02-05 11:03:53.181115',	'2026-02-05 11:03:53.181115',	NULL),
(2,	'Consommé',	'2026-02-05 11:03:53.181115',	'2026-02-05 11:03:53.181115',	NULL),
(3,	'Recherché',	'2026-02-05 11:03:53.181115',	'2026-02-05 11:03:53.181115',	NULL);

DROP TABLE IF EXISTS "statut_produits";
DROP SEQUENCE IF EXISTS statut_produits_id_seq;
CREATE SEQUENCE statut_produits_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."statut_produits" (
    "id" bigint DEFAULT nextval('statut_produits_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "statut_produits_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "statut_produits_intitule_unique" ON "public"."statut_produits" USING btree ("intitule");

INSERT INTO "statut_produits" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Programmé',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'En cours d''exécution',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Terminé',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "statut_projets";
DROP SEQUENCE IF EXISTS statut_projets_id_seq;
CREATE SEQUENCE statut_projets_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."statut_projets" (
    "id" bigint DEFAULT nextval('statut_projets_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "statut_projets_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "statut_projets_intitule_unique" ON "public"."statut_projets" USING btree ("intitule");

INSERT INTO "statut_projets" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Identification',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Formulation',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Exécution',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Cloture',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "type_activites";
DROP SEQUENCE IF EXISTS type_activites_id_seq;
CREATE SEQUENCE type_activites_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."type_activites" (
    "id" bigint DEFAULT nextval('type_activites_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "type_activites_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "type_activites_intitule_unique" ON "public"."type_activites" USING btree ("intitule");

INSERT INTO "type_activites" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Atelier de formation',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Mission de sensibilisation',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "type_cadre_developpements";
DROP SEQUENCE IF EXISTS type_cadre_developpements_id_seq;
CREATE SEQUENCE type_cadre_developpements_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."type_cadre_developpements" (
    "id" bigint DEFAULT nextval('type_cadre_developpements_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "type_cadre_developpements_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "type_cadre_developpements_intitule_unique" ON "public"."type_cadre_developpements" USING btree ("intitule");

INSERT INTO "type_cadre_developpements" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'cadre de développement',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'projet et programme',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "type_desagregations";
DROP SEQUENCE IF EXISTS type_desagregations_id_seq;
CREATE SEQUENCE type_desagregations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."type_desagregations" (
    "id" bigint DEFAULT nextval('type_desagregations_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "type_desagregations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "type_desagregations_intitule_unique" ON "public"."type_desagregations" USING btree ("intitule");

INSERT INTO "type_desagregations" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Sexe',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Milieu de résidence',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Ensemble',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'NA',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "type_indicateurs";
DROP SEQUENCE IF EXISTS type_indicateurs_id_seq;
CREATE SEQUENCE type_indicateurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."type_indicateurs" (
    "id" bigint DEFAULT nextval('type_indicateurs_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp(0),
    CONSTRAINT "type_indicateurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "type_indicateurs_intitule_unique" ON "public"."type_indicateurs" USING btree ("intitule");

INSERT INTO "type_indicateurs" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Strategie',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Produit',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "type_produits";
DROP SEQUENCE IF EXISTS type_produits_id_seq;
CREATE SEQUENCE type_produits_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."type_produits" (
    "id" bigint DEFAULT nextval('type_produits_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "type_produits_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "type_produits_intitule_unique" ON "public"."type_produits" USING btree ("intitule");

INSERT INTO "type_produits" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'Salle de Classe',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Centre de santé',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "unite_indicateurs";
DROP SEQUENCE IF EXISTS unite_indicateurs_id_seq;
CREATE SEQUENCE unite_indicateurs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."unite_indicateurs" (
    "id" bigint DEFAULT nextval('unite_indicateurs_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "unite_indicateurs_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "unite_indicateurs_intitule_unique" ON "public"."unite_indicateurs" USING btree ("intitule");

INSERT INTO "unite_indicateurs" ("id", "intitule", "created_at", "updated_at", "deleted_on") VALUES
(1,	'%',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(2,	'Ans',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(3,	'Jour',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(4,	'Encadrants pour 1000hbts',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(5,	'Nombre',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(6,	'Indice',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(7,	'Km/1000hbts',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(8,	'‰',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(9,	'100 000 naissances',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL),
(10,	'Ratio',	'2026-01-14 18:42:57.958402',	'2026-01-14 18:42:57.958402',	NULL);

DROP TABLE IF EXISTS "users";
DROP SEQUENCE IF EXISTS users_id_seq;
CREATE SEQUENCE users_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."users" (
    "id" bigint DEFAULT nextval('users_id_seq') NOT NULL,
    "name" character varying(255) NOT NULL,
    "email" character varying(255) NOT NULL,
    "email_verified_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "password" character varying(255) NOT NULL,
    "remember_token" character varying(100),
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "institution_tutelle_id" bigint,
    "deleted_on" timestamp,
    CONSTRAINT "users_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

CREATE INDEX "users_email_unique" ON "public"."users" USING btree ("email");

INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at", "institution_tutelle_id", "deleted_on") VALUES
(1,	'abass',	'abass.atacorp@gmail.com',	NULL,	'$2y$12$zFB64bIUNXOLyTfE1qlkauOz30d6DnvcoXhBN0b//IqeVD7cb.X7W',	NULL,	NULL,	NULL,	1,	NULL),
(2,	'dev',	'dev@sysnise.ne',	'2026-02-04 11:45:18.080473',	'$2y$12$zFB64bIUNXOLyTfE1qlkauOz30d6DnvcoXhBN0b//IqeVD7cb.X7W',	NULL,	'2026-02-04 11:45:18.080473',	'2026-02-04 11:45:18.080473',	1,	NULL);

DROP VIEW IF EXISTS "view_cadre_logique";
CREATE TABLE "view_cadre_logique" ("id" text, "intitule" character varying(255), "parent_id" text, "niveau" integer, "cadre_developpement_id" bigint);


DROP VIEW IF EXISTS "view_cadre_logique2";
CREATE TABLE "view_cadre_logique2" ("id" bigint, "intitule" character varying(255), "parent_id" bigint, "niveau" integer);


DROP VIEW IF EXISTS "view_cadre_logique_des_cadres_strategiques";
CREATE TABLE "view_cadre_logique_des_cadres_strategiques" ("id" text, "intitule" character varying(255), "parent_id" text, "niveau" integer, "cadre_developpement_id" bigint);


DROP VIEW IF EXISTS "view_cadre_logique_des_projets";
CREATE TABLE "view_cadre_logique_des_projets" ("id" text, "intitule" character varying(255), "parent_id" text, "niveau" integer, "cadre_developpement_id" bigint);


DROP VIEW IF EXISTS "view_cadre_logique_nok";
CREATE TABLE "view_cadre_logique_nok" ("cadre_developpement_id" bigint, "id" text, "intitule" character varying(255), "parent_id" text, "niveau" integer);


DROP VIEW IF EXISTS "view_cmr";
CREATE TABLE "view_cmr" ("cadre_developpement_id" bigint, "cadre_id" bigint, "cadre_intitule" character varying(255), "parent_id" bigint, "niveau" integer, "indicateur_id" bigint, "indicateur_intitule" character varying(255), "valeur" double precision, "zone_intitule" character varying(255), "unite_intitule" character varying(255), "source_intitule" character varying(255), "nature_donnee_intitule" character varying(255), "periode_intitule" character varying(255), "desagregations" text);


DROP VIEW IF EXISTS "view_extraction_donnees";
CREATE TABLE "view_extraction_donnees" ("id" bigint, "nature_donnee_id" bigint, "nature_donnee_intitule" character varying(255), "indicateur_id" bigint, "indicateur_intitule" character varying(255), "zone_id" bigint, "zone_intitule" character varying(255), "source_indicateur_id" bigint, "source_indicateur_intitule" character varying(255), "unite_indicateur_id" bigint, "unite_indicateur_intitule" character varying(255), "commentaire_valeur_indicateur_id" bigint, "commentaire_intitule" character varying(255), "periode_id" bigint, "periode_intitule" character varying(255), "valeur" double precision, "desagregation_ids" text, "desagregations" text);


DROP TABLE IF EXISTS "zones";
DROP SEQUENCE IF EXISTS zones_id_seq;
CREATE SEQUENCE zones_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."zones" (
    "id" bigint DEFAULT nextval('zones_id_seq') NOT NULL,
    "intitule" character varying(255) NOT NULL,
    "code" character varying(255),
    "latitude" double precision,
    "longitude" double precision,
    "zone_id" bigint,
    "niveau" integer NOT NULL,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP,
    "deleted_on" timestamp,
    CONSTRAINT "zones_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "zones" ("id", "intitule", "code", "latitude", "longitude", "zone_id", "niveau", "created_at", "updated_at", "deleted_on") VALUES
(1,	'NIGER',	NULL,	NULL,	NULL,	NULL,	1,	NULL,	NULL,	NULL),
(2,	'NIAMEY',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(3,	'DOSSO',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(4,	'AGADEZ',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(5,	'TAHOUA',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(6,	'MARADI',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(7,	'DIFFA',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(8,	'VILLE DE NIAMEY',	NULL,	NULL,	NULL,	2,	3,	NULL,	NULL,	NULL),
(9,	'DOGONDOUTCHI',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(10,	'INGALL',	NULL,	NULL,	NULL,	4,	3,	NULL,	NULL,	NULL),
(11,	'TAHOUA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(13,	'BAGAROUA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(14,	'ILLELA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(15,	'MALBAZA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(16,	'MADAOUA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(17,	'KEITA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(18,	'BOUZA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(19,	'ABALAK',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(20,	'ARLIT',	NULL,	NULL,	NULL,	4,	3,	NULL,	NULL,	NULL),
(21,	'BOBOYE',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(22,	'FALMEY',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(23,	'DOSSO',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(24,	'GAYA',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(25,	'DIOUNDIOU',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(26,	'TIBIRI (DOUTCHI)',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(27,	'LOGA',	NULL,	NULL,	NULL,	3,	3,	NULL,	NULL,	NULL),
(28,	'GAZAOUA',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(29,	'AGUIE',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(30,	'MADAROUNFA',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(31,	'GUIDAN-ROUMDJI',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(32,	'TESSAOUA',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(33,	'DAKORO',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(34,	'MAYAHI',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(35,	'MAINE-SOROA',	NULL,	NULL,	NULL,	7,	3,	NULL,	NULL,	NULL),
(36,	'DIFFA',	NULL,	NULL,	NULL,	7,	3,	NULL,	NULL,	NULL),
(37,	'GOUDOUMARIA',	NULL,	NULL,	NULL,	7,	3,	NULL,	NULL,	NULL),
(38,	'BOSSO',	NULL,	NULL,	NULL,	7,	3,	NULL,	NULL,	NULL),
(41,	'BERMO',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(42,	'ADERBISSINAT',	NULL,	NULL,	NULL,	4,	3,	NULL,	NULL,	NULL),
(43,	'TCHIROZERINE',	NULL,	NULL,	NULL,	4,	3,	NULL,	NULL,	NULL),
(44,	'IFEROUANE',	NULL,	NULL,	NULL,	4,	3,	NULL,	NULL,	NULL),
(45,	'BILMA',	NULL,	NULL,	NULL,	4,	3,	NULL,	NULL,	NULL),
(46,	'MARADI VILLE',	NULL,	NULL,	NULL,	6,	3,	NULL,	NULL,	NULL),
(47,	'NIAMEY ARRONDISSEMENT 3',	NULL,	NULL,	NULL,	8,	4,	NULL,	NULL,	NULL),
(48,	'NIAMEY ARRONDISSEMENT 2',	NULL,	NULL,	NULL,	8,	4,	NULL,	NULL,	NULL),
(49,	'NIAMEY ARRONDISSEMENT 1',	NULL,	NULL,	NULL,	8,	4,	NULL,	NULL,	NULL),
(50,	'NIAMEY ARRONDISSEMENT 5',	NULL,	NULL,	NULL,	8,	4,	NULL,	NULL,	NULL),
(51,	'NIAMEY ARRONDISSEMENT 4',	NULL,	NULL,	NULL,	8,	4,	NULL,	NULL,	NULL),
(52,	'DOGONKIRIA',	NULL,	NULL,	NULL,	9,	4,	NULL,	NULL,	NULL),
(53,	'MATANKARI',	NULL,	NULL,	NULL,	9,	4,	NULL,	NULL,	NULL),
(54,	'INGALL',	NULL,	NULL,	NULL,	10,	4,	NULL,	NULL,	NULL),
(57,	'BAGAROUA',	NULL,	NULL,	NULL,	13,	4,	NULL,	NULL,	NULL),
(58,	'ILLELA',	NULL,	NULL,	NULL,	14,	4,	NULL,	NULL,	NULL),
(59,	'BAMBEYE',	NULL,	NULL,	NULL,	11,	4,	NULL,	NULL,	NULL),
(60,	'TAJAE',	NULL,	NULL,	NULL,	14,	4,	NULL,	NULL,	NULL),
(61,	'MALBAZA',	NULL,	NULL,	NULL,	15,	4,	NULL,	NULL,	NULL),
(64,	'DOGUERAWA',	NULL,	NULL,	NULL,	15,	4,	NULL,	NULL,	NULL),
(65,	'SABON GUIDA',	NULL,	NULL,	NULL,	16,	4,	NULL,	NULL,	NULL),
(66,	'GALMA KOUDAWATCHE',	NULL,	NULL,	NULL,	16,	4,	NULL,	NULL,	NULL),
(67,	'TAMASKE',	NULL,	NULL,	NULL,	17,	4,	NULL,	NULL,	NULL),
(68,	'BADAGUICHIRI',	NULL,	NULL,	NULL,	14,	4,	NULL,	NULL,	NULL),
(69,	'ALLAKAYE',	NULL,	NULL,	NULL,	18,	4,	NULL,	NULL,	NULL),
(70,	'TABOTAKI',	NULL,	NULL,	NULL,	18,	4,	NULL,	NULL,	NULL),
(71,	'AZARORI',	NULL,	NULL,	NULL,	16,	4,	NULL,	NULL,	NULL),
(72,	'GARHANGA',	NULL,	NULL,	NULL,	17,	4,	NULL,	NULL,	NULL),
(73,	'DEOULE',	NULL,	NULL,	NULL,	18,	4,	NULL,	NULL,	NULL),
(74,	'AFFALA',	NULL,	NULL,	NULL,	11,	4,	NULL,	NULL,	NULL),
(75,	'TABALAK',	NULL,	NULL,	NULL,	19,	4,	NULL,	NULL,	NULL),
(76,	'BARMOU',	NULL,	NULL,	NULL,	11,	4,	NULL,	NULL,	NULL),
(77,	'ABALAK',	NULL,	NULL,	NULL,	19,	4,	NULL,	NULL,	NULL),
(78,	'IBOHAMANE',	NULL,	NULL,	NULL,	17,	4,	NULL,	NULL,	NULL),
(79,	'KEITA',	NULL,	NULL,	NULL,	17,	4,	NULL,	NULL,	NULL),
(80,	'AKOUBOUNOU',	NULL,	NULL,	NULL,	19,	4,	NULL,	NULL,	NULL),
(81,	'BANGUI',	NULL,	NULL,	NULL,	16,	4,	NULL,	NULL,	NULL),
(82,	'OURNO',	NULL,	NULL,	NULL,	16,	4,	NULL,	NULL,	NULL),
(83,	'MADAOUA',	NULL,	NULL,	NULL,	16,	4,	NULL,	NULL,	NULL),
(84,	'KAROFANE',	NULL,	NULL,	NULL,	18,	4,	NULL,	NULL,	NULL),
(85,	'BOUZA',	NULL,	NULL,	NULL,	18,	4,	NULL,	NULL,	NULL),
(86,	'BABANKATAMI',	NULL,	NULL,	NULL,	18,	4,	NULL,	NULL,	NULL),
(87,	'AZEYE',	NULL,	NULL,	NULL,	19,	4,	NULL,	NULL,	NULL),
(88,	'TAMAYA',	NULL,	NULL,	NULL,	19,	4,	NULL,	NULL,	NULL),
(89,	'GOUGARAM',	NULL,	NULL,	NULL,	20,	4,	NULL,	NULL,	NULL),
(91,	'FAKARA',	NULL,	NULL,	NULL,	21,	4,	NULL,	NULL,	NULL),
(92,	'FALMEY',	NULL,	NULL,	NULL,	22,	4,	NULL,	NULL,	NULL),
(93,	'FABIDJI',	NULL,	NULL,	NULL,	21,	4,	NULL,	NULL,	NULL),
(95,	'KANKANDI',	NULL,	NULL,	NULL,	21,	4,	NULL,	NULL,	NULL),
(96,	'TESSA',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(97,	'SAMBERA',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(98,	'TANDA',	NULL,	NULL,	NULL,	24,	4,	NULL,	NULL,	NULL),
(99,	'GAYA',	NULL,	NULL,	NULL,	24,	4,	NULL,	NULL,	NULL),
(100,	'YELOU',	NULL,	NULL,	NULL,	24,	4,	NULL,	NULL,	NULL),
(101,	'GOLLE',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(102,	'GUILLADJE',	NULL,	NULL,	NULL,	22,	4,	NULL,	NULL,	NULL),
(103,	'FAREY',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(104,	'BANA',	NULL,	NULL,	NULL,	24,	4,	NULL,	NULL,	NULL),
(105,	'BENGOU',	NULL,	NULL,	NULL,	24,	4,	NULL,	NULL,	NULL),
(106,	'TOUNOUGA',	NULL,	NULL,	NULL,	24,	4,	NULL,	NULL,	NULL),
(107,	'KARGUIBANGOU',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(108,	'DIOUNDIOU',	NULL,	NULL,	NULL,	25,	4,	NULL,	NULL,	NULL),
(109,	'ZABORI',	NULL,	NULL,	NULL,	25,	4,	NULL,	NULL,	NULL),
(110,	'KARAKARA',	NULL,	NULL,	NULL,	25,	4,	NULL,	NULL,	NULL),
(111,	'GUECHEME',	NULL,	NULL,	NULL,	26,	4,	NULL,	NULL,	NULL),
(112,	'MOKKO',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(113,	'KIOTA',	NULL,	NULL,	NULL,	21,	4,	NULL,	NULL,	NULL),
(114,	'GARANKEDEY',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(115,	'GOROUBANKASSAM',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(116,	'DOSSO',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(117,	'KOYGOLO',	NULL,	NULL,	NULL,	21,	4,	NULL,	NULL,	NULL),
(118,	'HARIKANASSOU',	NULL,	NULL,	NULL,	21,	4,	NULL,	NULL,	NULL),
(119,	'SOKORBE',	NULL,	NULL,	NULL,	27,	4,	NULL,	NULL,	NULL),
(120,	'LOGA',	NULL,	NULL,	NULL,	27,	4,	NULL,	NULL,	NULL),
(121,	'KORE MAIROUA',	NULL,	NULL,	NULL,	26,	4,	NULL,	NULL,	NULL),
(122,	'TOMBOKOIREY II',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(239,	'KOLLO',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(123,	'TOMBOKOIREY I',	NULL,	NULL,	NULL,	23,	4,	NULL,	NULL,	NULL),
(124,	'DOUMEGA',	NULL,	NULL,	NULL,	26,	4,	NULL,	NULL,	NULL),
(125,	'TIBIRI (DOUTCHI)',	NULL,	NULL,	NULL,	26,	4,	NULL,	NULL,	NULL),
(126,	'DOGONDOUTCHI',	NULL,	NULL,	NULL,	9,	4,	NULL,	NULL,	NULL),
(127,	'FALWEL',	NULL,	NULL,	NULL,	27,	4,	NULL,	NULL,	NULL),
(128,	'KIECHE',	NULL,	NULL,	NULL,	9,	4,	NULL,	NULL,	NULL),
(129,	'DAN-KASSARI',	NULL,	NULL,	NULL,	9,	4,	NULL,	NULL,	NULL),
(130,	'SOUCOUCOUTANE',	NULL,	NULL,	NULL,	9,	4,	NULL,	NULL,	NULL),
(131,	'DANNET',	NULL,	NULL,	NULL,	20,	4,	NULL,	NULL,	NULL),
(132,	'GANGARA (AGUIE)',	NULL,	NULL,	NULL,	28,	4,	NULL,	NULL,	NULL),
(133,	'AGUIE',	NULL,	NULL,	NULL,	29,	4,	NULL,	NULL,	NULL),
(134,	'GABI',	NULL,	NULL,	NULL,	30,	4,	NULL,	NULL,	NULL),
(135,	'SAFO',	NULL,	NULL,	NULL,	30,	4,	NULL,	NULL,	NULL),
(136,	'TIBIRI (MARADI)',	NULL,	NULL,	NULL,	31,	4,	NULL,	NULL,	NULL),
(137,	'MADAROUNFA',	NULL,	NULL,	NULL,	30,	4,	NULL,	NULL,	NULL),
(138,	'DAN-ISSA',	NULL,	NULL,	NULL,	30,	4,	NULL,	NULL,	NULL),
(139,	'SARKIN YAMMA',	NULL,	NULL,	NULL,	30,	4,	NULL,	NULL,	NULL),
(140,	'GUIDAN SORI',	NULL,	NULL,	NULL,	31,	4,	NULL,	NULL,	NULL),
(141,	'DJIRATAWA',	NULL,	NULL,	NULL,	30,	4,	NULL,	NULL,	NULL),
(142,	'TCHADOUA',	NULL,	NULL,	NULL,	29,	4,	NULL,	NULL,	NULL),
(143,	'HAWANDAWAKI',	NULL,	NULL,	NULL,	32,	4,	NULL,	NULL,	NULL),
(144,	'KORGOM',	NULL,	NULL,	NULL,	32,	4,	NULL,	NULL,	NULL),
(145,	'GAZAOUA',	NULL,	NULL,	NULL,	28,	4,	NULL,	NULL,	NULL),
(146,	'SAE SABOUA',	NULL,	NULL,	NULL,	31,	4,	NULL,	NULL,	NULL),
(147,	'MAIYARA',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(148,	'GUIDAN ROUMDJI',	NULL,	NULL,	NULL,	31,	4,	NULL,	NULL,	NULL),
(149,	'CHADAKORI',	NULL,	NULL,	NULL,	31,	4,	NULL,	NULL,	NULL),
(150,	'DAN-GOULBI',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(151,	'SABON MACHI',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(152,	'KORNAKA',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(153,	'SARKIN HAOUSSA',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(154,	'BAOUDETTA',	NULL,	NULL,	NULL,	32,	4,	NULL,	NULL,	NULL),
(155,	'MAIJIRGUI',	NULL,	NULL,	NULL,	32,	4,	NULL,	NULL,	NULL),
(156,	'KOONA',	NULL,	NULL,	NULL,	32,	4,	NULL,	NULL,	NULL),
(157,	'TESSAOUA',	NULL,	NULL,	NULL,	32,	4,	NULL,	NULL,	NULL),
(158,	'MAYAHI',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(159,	'ATTANTANE',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(160,	'OURAFANE',	NULL,	NULL,	NULL,	32,	4,	NULL,	NULL,	NULL),
(161,	'KANAN-BAKACHE',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(162,	'ISSAWANE',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(163,	'FOULATARI',	NULL,	NULL,	NULL,	35,	4,	NULL,	NULL,	NULL),
(164,	'MAINE SOROA',	NULL,	NULL,	NULL,	35,	4,	NULL,	NULL,	NULL),
(165,	'CHETIMARI',	NULL,	NULL,	NULL,	36,	4,	NULL,	NULL,	NULL),
(166,	'GOUDOUMARIA',	NULL,	NULL,	NULL,	37,	4,	NULL,	NULL,	NULL),
(167,	'DIFFA',	NULL,	NULL,	NULL,	36,	4,	NULL,	NULL,	NULL),
(168,	'GUESKEROU',	NULL,	NULL,	NULL,	36,	4,	NULL,	NULL,	NULL),
(169,	'TOUMOUR',	NULL,	NULL,	NULL,	38,	4,	NULL,	NULL,	NULL),
(170,	'BOSSO',	NULL,	NULL,	NULL,	38,	4,	NULL,	NULL,	NULL),
(175,	'EL ALLASSANE MAIREYREY',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(176,	'GADABEDJI',	NULL,	NULL,	NULL,	41,	4,	NULL,	NULL,	NULL),
(177,	'BERMO',	NULL,	NULL,	NULL,	41,	4,	NULL,	NULL,	NULL),
(178,	'BIRNI LALLE',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(179,	'ADJEKORIA',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(180,	'KORAHANE',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(181,	'TAGRISS',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(182,	'GUIDAN AMOUMOUNE',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(183,	'TCHAKE',	NULL,	NULL,	NULL,	34,	4,	NULL,	NULL,	NULL),
(184,	'ROUMBOU I',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(185,	'DAKORO',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(186,	'AZAGOR',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(187,	'BADER GOULA',	NULL,	NULL,	NULL,	33,	4,	NULL,	NULL,	NULL),
(188,	'ARLIT',	NULL,	NULL,	NULL,	20,	4,	NULL,	NULL,	NULL),
(189,	'ADERBISSINAT',	NULL,	NULL,	NULL,	42,	4,	NULL,	NULL,	NULL),
(190,	'DABAGA',	NULL,	NULL,	NULL,	43,	4,	NULL,	NULL,	NULL),
(191,	'TCHIROZERINE',	NULL,	NULL,	NULL,	43,	4,	NULL,	NULL,	NULL),
(192,	'TABELOT',	NULL,	NULL,	NULL,	43,	4,	NULL,	NULL,	NULL),
(193,	'TIMIA',	NULL,	NULL,	NULL,	44,	4,	NULL,	NULL,	NULL),
(194,	'AGADEZ',	NULL,	NULL,	NULL,	43,	4,	NULL,	NULL,	NULL),
(195,	'IFEROUANE',	NULL,	NULL,	NULL,	44,	4,	NULL,	NULL,	NULL),
(196,	'DIRKOU',	NULL,	NULL,	NULL,	45,	4,	NULL,	NULL,	NULL),
(197,	'FACHI',	NULL,	NULL,	NULL,	45,	4,	NULL,	NULL,	NULL),
(198,	'BILMA',	NULL,	NULL,	NULL,	45,	4,	NULL,	NULL,	NULL),
(199,	'DJADO',	NULL,	NULL,	NULL,	45,	4,	NULL,	NULL,	NULL),
(200,	'TILLABERI',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(201,	'ZINDER',	NULL,	NULL,	NULL,	1,	2,	NULL,	NULL,	NULL),
(202,	'SAY',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(203,	'KOLLO',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(204,	'GOTHEYE',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(205,	'TERA',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(206,	'BALLEYARA',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(207,	'ABALA',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(208,	'OUALLAM',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(209,	'TILLABERI',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(210,	'FILINGUE',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(211,	'AYEROU',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(212,	'BANIBANGOU',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(213,	'BANKILARE',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(214,	'KANTCHE',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(215,	'MAGARIA',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(216,	'MIRRIAH',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(217,	'TAKEITA',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(218,	'GOURE',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(219,	'DUNGASS',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(220,	'DAMAGARAM TAKAYA',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(221,	'BELBEDJI',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(222,	'TANOUT',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(223,	'TESKER',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(224,	'TILLIA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(225,	'TCHINTABARADEN',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(226,	'TASSARA',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(227,	'ZINDER VILLE',	NULL,	NULL,	NULL,	201,	3,	NULL,	NULL,	NULL),
(228,	'TAHOUA VILLE',	NULL,	NULL,	NULL,	5,	3,	NULL,	NULL,	NULL),
(229,	'TORODI',	NULL,	NULL,	NULL,	200,	3,	NULL,	NULL,	NULL),
(230,	'SAY',	NULL,	NULL,	NULL,	202,	4,	NULL,	NULL,	NULL),
(231,	'TAMOU',	NULL,	NULL,	NULL,	202,	4,	NULL,	NULL,	NULL),
(232,	'OURO GUELADJO',	NULL,	NULL,	NULL,	202,	4,	NULL,	NULL,	NULL),
(233,	'KIRTACHI',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(234,	'DARGOL',	NULL,	NULL,	NULL,	204,	4,	NULL,	NULL,	NULL),
(235,	'NAMARO',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(236,	'DIAGOUROU',	NULL,	NULL,	NULL,	205,	4,	NULL,	NULL,	NULL),
(237,	'GOTHEYE',	NULL,	NULL,	NULL,	204,	4,	NULL,	NULL,	NULL),
(238,	'KOURE',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(240,	'DIANTCHANDOU',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(241,	'TAGAZAR',	NULL,	NULL,	NULL,	206,	4,	NULL,	NULL,	NULL),
(242,	'ABALA',	NULL,	NULL,	NULL,	207,	4,	NULL,	NULL,	NULL),
(243,	'SIMIRI',	NULL,	NULL,	NULL,	208,	4,	NULL,	NULL,	NULL),
(244,	'KOKOROU',	NULL,	NULL,	NULL,	205,	4,	NULL,	NULL,	NULL),
(245,	'TERA',	NULL,	NULL,	NULL,	205,	4,	NULL,	NULL,	NULL),
(246,	'KOURTEYE',	NULL,	NULL,	NULL,	209,	4,	NULL,	NULL,	NULL),
(247,	'SAKOIRA',	NULL,	NULL,	NULL,	209,	4,	NULL,	NULL,	NULL),
(248,	'OUALLAM',	NULL,	NULL,	NULL,	208,	4,	NULL,	NULL,	NULL),
(249,	'TILLABERI',	NULL,	NULL,	NULL,	209,	4,	NULL,	NULL,	NULL),
(250,	'IMANAN',	NULL,	NULL,	NULL,	210,	4,	NULL,	NULL,	NULL),
(251,	'TONDIKANDIA',	NULL,	NULL,	NULL,	210,	4,	NULL,	NULL,	NULL),
(252,	'KOURFEYE CENTRE',	NULL,	NULL,	NULL,	210,	4,	NULL,	NULL,	NULL),
(253,	'DINGAZI',	NULL,	NULL,	NULL,	208,	4,	NULL,	NULL,	NULL),
(254,	'FILINGUE',	NULL,	NULL,	NULL,	210,	4,	NULL,	NULL,	NULL),
(255,	'DESSA',	NULL,	NULL,	NULL,	209,	4,	NULL,	NULL,	NULL),
(256,	'MEHANA',	NULL,	NULL,	NULL,	205,	4,	NULL,	NULL,	NULL),
(257,	'SINDER',	NULL,	NULL,	NULL,	209,	4,	NULL,	NULL,	NULL),
(258,	'ANZOUROU',	NULL,	NULL,	NULL,	209,	4,	NULL,	NULL,	NULL),
(259,	'AYEROU',	NULL,	NULL,	NULL,	211,	4,	NULL,	NULL,	NULL),
(260,	'INATES',	NULL,	NULL,	NULL,	211,	4,	NULL,	NULL,	NULL),
(261,	'TONDIKIWINDI',	NULL,	NULL,	NULL,	208,	4,	NULL,	NULL,	NULL),
(262,	'BIBIYERGOU',	NULL,	NULL,	NULL,	209,	4,	NULL,	NULL,	NULL),
(263,	'BANIBANGOU',	NULL,	NULL,	NULL,	212,	4,	NULL,	NULL,	NULL),
(264,	'KARMA',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(265,	'HAMDALLAYE',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(267,	'BITINKODJI',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(268,	'YOURI',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(269,	'LIBORE',	NULL,	NULL,	NULL,	203,	4,	NULL,	NULL,	NULL),
(270,	'GOROUOL',	NULL,	NULL,	NULL,	205,	4,	NULL,	NULL,	NULL),
(271,	'BANKILARE',	NULL,	NULL,	NULL,	213,	4,	NULL,	NULL,	NULL),
(272,	'MATAMEY',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(273,	'MAGARIA',	NULL,	NULL,	NULL,	215,	4,	NULL,	NULL,	NULL),
(274,	'DROUM',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(275,	'DAN BARTO',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(276,	'SASSOUMBROUM',	NULL,	NULL,	NULL,	215,	4,	NULL,	NULL,	NULL),
(277,	'YEKOUA',	NULL,	NULL,	NULL,	215,	4,	NULL,	NULL,	NULL),
(278,	'KWAYA',	NULL,	NULL,	NULL,	215,	4,	NULL,	NULL,	NULL),
(279,	'DAOUCHE',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(280,	'TSAOUNI',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(281,	'YAOURI',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(282,	'KOURNI',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(283,	'DOUNGOU',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(284,	'ICHIRNAWA',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(285,	'GARAGOUMSA',	NULL,	NULL,	NULL,	217,	4,	NULL,	NULL,	NULL),
(286,	'TIRMINI',	NULL,	NULL,	NULL,	217,	4,	NULL,	NULL,	NULL),
(287,	'BOUNE',	NULL,	NULL,	NULL,	218,	4,	NULL,	NULL,	NULL),
(288,	'BANDE',	NULL,	NULL,	NULL,	215,	4,	NULL,	NULL,	NULL),
(289,	'DOGO-DOGO',	NULL,	NULL,	NULL,	219,	4,	NULL,	NULL,	NULL),
(290,	'DANTCHIAO',	NULL,	NULL,	NULL,	215,	4,	NULL,	NULL,	NULL),
(291,	'DUNGASS',	NULL,	NULL,	NULL,	219,	4,	NULL,	NULL,	NULL),
(292,	'MALAWA',	NULL,	NULL,	NULL,	219,	4,	NULL,	NULL,	NULL),
(293,	'WACHA',	NULL,	NULL,	NULL,	215,	4,	NULL,	NULL,	NULL),
(294,	'DOGO',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(295,	'GOUNA',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(296,	'GOUCHI',	NULL,	NULL,	NULL,	219,	4,	NULL,	NULL,	NULL),
(297,	'GUIDIGUIR',	NULL,	NULL,	NULL,	218,	4,	NULL,	NULL,	NULL),
(298,	'KELLE',	NULL,	NULL,	NULL,	218,	4,	NULL,	NULL,	NULL),
(299,	'GAFFATI',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(300,	'HAMDARA',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(301,	'KOLLERAM',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(302,	'MIRRIAH',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(303,	'ZERMOU',	NULL,	NULL,	NULL,	216,	4,	NULL,	NULL,	NULL),
(304,	'GOURE',	NULL,	NULL,	NULL,	218,	4,	NULL,	NULL,	NULL),
(305,	'GUIDIMOUNI',	NULL,	NULL,	NULL,	220,	4,	NULL,	NULL,	NULL),
(306,	'ALBARKARAM',	NULL,	NULL,	NULL,	220,	4,	NULL,	NULL,	NULL),
(307,	'DAKOUSSA',	NULL,	NULL,	NULL,	217,	4,	NULL,	NULL,	NULL),
(308,	'WAME',	NULL,	NULL,	NULL,	220,	4,	NULL,	NULL,	NULL),
(309,	'DAMAGARAM TAKAYA',	NULL,	NULL,	NULL,	220,	4,	NULL,	NULL,	NULL),
(310,	'MAZAMNI',	NULL,	NULL,	NULL,	220,	4,	NULL,	NULL,	NULL),
(311,	'MOA',	NULL,	NULL,	NULL,	220,	4,	NULL,	NULL,	NULL),
(312,	'TARKA',	NULL,	NULL,	NULL,	221,	4,	NULL,	NULL,	NULL),
(313,	'TANOUT',	NULL,	NULL,	NULL,	222,	4,	NULL,	NULL,	NULL),
(314,	'FALENKO',	NULL,	NULL,	NULL,	222,	4,	NULL,	NULL,	NULL),
(315,	'OLLELEWA',	NULL,	NULL,	NULL,	222,	4,	NULL,	NULL,	NULL),
(316,	'TENHYA',	NULL,	NULL,	NULL,	222,	4,	NULL,	NULL,	NULL),
(317,	'GANGARA (TANOUT)',	NULL,	NULL,	NULL,	222,	4,	NULL,	NULL,	NULL),
(318,	'GAMOU',	NULL,	NULL,	NULL,	218,	4,	NULL,	NULL,	NULL),
(319,	'TESKER',	NULL,	NULL,	NULL,	223,	4,	NULL,	NULL,	NULL),
(320,	'ALAKOSS',	NULL,	NULL,	NULL,	218,	4,	NULL,	NULL,	NULL),
(321,	'KANTCHE',	NULL,	NULL,	NULL,	214,	4,	NULL,	NULL,	NULL),
(322,	'KALFOU',	NULL,	NULL,	NULL,	11,	4,	NULL,	NULL,	NULL),
(323,	'TILLIA',	NULL,	NULL,	NULL,	224,	4,	NULL,	NULL,	NULL),
(324,	'TEBARAM',	NULL,	NULL,	NULL,	11,	4,	NULL,	NULL,	NULL),
(325,	'TCHINTABARADEN',	NULL,	NULL,	NULL,	225,	4,	NULL,	NULL,	NULL),
(326,	'TASSARA',	NULL,	NULL,	NULL,	226,	4,	NULL,	NULL,	NULL),
(327,	'KAO',	NULL,	NULL,	NULL,	225,	4,	NULL,	NULL,	NULL),
(328,	'TAKANAMAT',	NULL,	NULL,	NULL,	11,	4,	NULL,	NULL,	NULL),
(329,	'PARC W',	NULL,	NULL,	NULL,	202,	4,	NULL,	NULL,	NULL),
(330,	'ZINDER I,II,III,IV,V',	NULL,	NULL,	NULL,	227,	4,	NULL,	NULL,	NULL),
(331,	'TAHOUA I,II',	NULL,	NULL,	NULL,	228,	4,	NULL,	NULL,	NULL),
(332,	'TORODI',	NULL,	NULL,	NULL,	229,	4,	NULL,	NULL,	NULL),
(333,	'MAKALONDI',	NULL,	NULL,	NULL,	229,	4,	NULL,	NULL,	NULL);

ALTER TABLE ONLY "public"."activite_zone" ADD CONSTRAINT "activite_zone_activite_id_fkey" FOREIGN KEY (activite_id) REFERENCES activites(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."activite_zone" ADD CONSTRAINT "activite_zone_zone_id_fkey" FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."activites" ADD CONSTRAINT "activites_cadre_logique_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."activites" ADD CONSTRAINT "activites_statut_activite_fkey" FOREIGN KEY (statut_activite_id) REFERENCES statut_activites(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."activites" ADD CONSTRAINT "activites_type_activite_fkey" FOREIGN KEY (type_activite_id) REFERENCES type_activites(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."alignement_strategiques" ADD CONSTRAINT "alignement_strategiques_cadre_developpement_id_fkey" FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."alignement_strategiques" ADD CONSTRAINT "alignement_strategiques_cadre_logique_id_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."api_tokens" ADD CONSTRAINT "api_tokens_user_id_fkey" FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."cadre_developpement_users" ADD CONSTRAINT "cadre_developpement_user_cadre_developpement_fkey" FOREIGN KEY (cadre_developpement) REFERENCES cadre_developpements(id) NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cadre_developpement_users" ADD CONSTRAINT "cadre_developpement_user_user_fkey" FOREIGN KEY (userr) REFERENCES users(id) NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cadre_developpement_users" ADD CONSTRAINT "cadre_developpement_user_user_id_fkey" FOREIGN KEY (user_id) REFERENCES users(id) NOT DEFERRABLE;

ALTER TABLE ONLY "public"."cadre_developpements" ADD CONSTRAINT "cadre_developpements_type_cadre_developpement_id_fkey" FOREIGN KEY (type_cadre_developpement_id) REFERENCES type_cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cadre_developpements" ADD CONSTRAINT "fk_cadre_developpement_user" FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cadre_developpements" ADD CONSTRAINT "fk_institution_tutelle_id_cadre_developpements" FOREIGN KEY (institution_tutelle_id) REFERENCES institution_tutelles(id) ON DELETE SET NULL NOT DEFERRABLE;

ALTER TABLE ONLY "public"."cadre_mesure_resultats" ADD CONSTRAINT "cadre_mesure_resultat_cadre_logique_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cadre_mesure_resultats" ADD CONSTRAINT "cadre_mesure_resultat_indicateur_fkey" FOREIGN KEY (indicateur_id) REFERENCES indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."cd_financement_annuel_par_bailleurs" ADD CONSTRAINT "cd_financement_annuel_par_bailleurs_plan_financement_id_fkey" FOREIGN KEY (plan_financement_id) REFERENCES cd_financement_par_bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cd_financement_annuel_par_bailleurs" ADD CONSTRAINT "cd_financement_annuel_par_bailleurs_statut_montant_financement_" FOREIGN KEY (statut_montant_financement_id) REFERENCES statut_montant_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."cd_financement_annuel_par_resultats" ADD CONSTRAINT "cd_financement_annuel_par_resultats_plan_financement_id_fkey" FOREIGN KEY (plan_financement_id) REFERENCES cd_financement_par_resultats(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cd_financement_annuel_par_resultats" ADD CONSTRAINT "cd_financement_annuel_par_resultats_statut_montant_financement_" FOREIGN KEY (statut_montant_financement_id) REFERENCES statut_montant_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."cd_financement_par_bailleurs" ADD CONSTRAINT "cd_financement_par_bailleur_bailleur_id_fkey" FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cd_financement_par_bailleurs" ADD CONSTRAINT "cd_financement_par_bailleur_cadre_developpement_id_fkey" FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."cd_financement_par_resultats" ADD CONSTRAINT "cd_financement_par_resultat_cadre_developpement_id_fkey" FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."cd_financement_par_resultats" ADD CONSTRAINT "cd_financement_par_resultat_cadre_logique_id_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."composante_produits" ADD CONSTRAINT "composante_produit_composante_fkey" FOREIGN KEY (composante_id) REFERENCES composantes(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."composante_produits" ADD CONSTRAINT "composante_produit_produit_fkey" FOREIGN KEY (produit_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."desagregation_indicateur" ADD CONSTRAINT "desagregation_fkey" FOREIGN KEY (desagregation_id) REFERENCES desagregations(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."desagregation_indicateur" ADD CONSTRAINT "indicateur_fkey" FOREIGN KEY (indicateur_id) REFERENCES indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."desagregations" ADD CONSTRAINT "desagregations_type_desagregation_fkey" FOREIGN KEY (type_desagregation_id) REFERENCES type_desagregations(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."donnee_indicateur_desagregation" ADD CONSTRAINT "did_desagregation_fkey" FOREIGN KEY (desagregation_id) REFERENCES desagregations(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."donnee_indicateur_desagregation" ADD CONSTRAINT "did_donnee_indicateur_fkey" FOREIGN KEY (donnee_indicateur_id) REFERENCES donnee_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."donnee_indicateurs" ADD CONSTRAINT "donnee_indicateurs_commentaire_fkey" FOREIGN KEY (commentaire_valeur_indicateur_id) REFERENCES commentaire_valeur_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."donnee_indicateurs" ADD CONSTRAINT "donnee_indicateurs_indicateur_fkey" FOREIGN KEY (indicateur_id) REFERENCES indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."donnee_indicateurs" ADD CONSTRAINT "donnee_indicateurs_nature_donnee_fkey" FOREIGN KEY (nature_donnee_id) REFERENCES nature_donnees(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."donnee_indicateurs" ADD CONSTRAINT "donnee_indicateurs_periode_fkey" FOREIGN KEY (periode_id) REFERENCES periodes(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."donnee_indicateurs" ADD CONSTRAINT "donnee_indicateurs_source_fkey" FOREIGN KEY (source_indicateur_id) REFERENCES source_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."donnee_indicateurs" ADD CONSTRAINT "donnee_indicateurs_unite_fkey" FOREIGN KEY (unite_indicateur_id) REFERENCES unite_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."donnee_indicateurs" ADD CONSTRAINT "donnee_indicateurs_zone_fkey" FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."gouvernance_audits" ADD CONSTRAINT "gouvernance_audits_projet_gouvernance_id_foreign" FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."gouvernance_problems" ADD CONSTRAINT "gouvernance_problems_projet_gouvernance_id_foreign" FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."gouvernance_recommendations" ADD CONSTRAINT "gouvernance_recommendations_projet_gouvernance_id_foreign" FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."gouvernance_sessions" ADD CONSTRAINT "gouvernance_sessions_projet_gouvernance_id_foreign" FOREIGN KEY (projet_gouvernance_id) REFERENCES projet_gouvernances(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_audit_exercices" ADD CONSTRAINT "governance_audit_exercices_governance_audit_id_foreign" FOREIGN KEY (governance_audit_id) REFERENCES governance_audits(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_audit_recommandations" ADD CONSTRAINT "governance_audit_recommandations_governance_audit_exercice_id_f" FOREIGN KEY (governance_audit_exercice_id) REFERENCES governance_audit_exercices(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_audits" ADD CONSTRAINT "governance_audits_projet_id_foreign" FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_pilotage_recommandations" ADD CONSTRAINT "governance_pilotage_recommandations_governance_pilotage_session" FOREIGN KEY (governance_pilotage_session_id) REFERENCES governance_pilotage_sessions(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_pilotage_sessions" ADD CONSTRAINT "governance_pilotage_sessions_governance_pilotage_id_foreign" FOREIGN KEY (governance_pilotage_id) REFERENCES governance_pilotages(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_pilotages" ADD CONSTRAINT "governance_pilotages_projet_id_foreign" FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_problemes" ADD CONSTRAINT "governance_problemes_projet_id_foreign" FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_recommandations" ADD CONSTRAINT "governance_recommandations_projet_id_foreign" FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."governance_solutions" ADD CONSTRAINT "governance_solutions_governance_probleme_id_foreign" FOREIGN KEY (governance_probleme_id) REFERENCES governance_problemes(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."hypothese_risques" ADD CONSTRAINT "hypothese_risque_cadre_logique_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."indicateurs" ADD CONSTRAINT "indicateur_type_indicateur_id_fkey" FOREIGN KEY (type_indicateur_id) REFERENCES type_indicateurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."orientation_cadre_developpements" ADD CONSTRAINT "orientation_cadre_developpements_cadre_developpement_id_fkey" FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."orientation_cadre_developpements" ADD CONSTRAINT "orientation_cadre_developpements_cadre_logique_id_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."permission_role" ADD CONSTRAINT "permission_role_permission_id_foreign" FOREIGN KEY (permission_id) REFERENCES permissions(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."permission_role" ADD CONSTRAINT "permission_role_role_id_foreign" FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."piece_jointe_activites" ADD CONSTRAINT "piece_jointes_activite_fkey" FOREIGN KEY (activite_id) REFERENCES activites(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."piece_jointe_produits" ADD CONSTRAINT "piece_jointes_produit_fkey" FOREIGN KEY (produit_id) REFERENCES produits(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."piece_jointes" ADD CONSTRAINT "fk_piece_jointes_cadre" FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."produit_zone" ADD CONSTRAINT "produit_zone_produit_id_fkey" FOREIGN KEY (produit_id) REFERENCES produits(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."produit_zone" ADD CONSTRAINT "produit_zone_zone_id_fkey" FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."produits" ADD CONSTRAINT "produits_cadre_logique_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."produits" ADD CONSTRAINT "produits_statut_produit_fkey" FOREIGN KEY (statut_produit_id) REFERENCES statut_produits(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."produits" ADD CONSTRAINT "produits_type_produit_fkey" FOREIGN KEY (type_produit_id) REFERENCES type_produits(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_bailleur" ADD CONSTRAINT "projet_bailleur_bailleur_id_fkey" FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_budget_annuels" ADD CONSTRAINT "projet_budget_annuel_plan_financement_id_fkey" FOREIGN KEY (plan_financement_id) REFERENCES projet_plan_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_cadre_logique" ADD CONSTRAINT "projet_cadre_logique_cadre_logique_id_fkey" FOREIGN KEY (cadre_logique_id) REFERENCES cadre_logiques(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_etude_disponible" ADD CONSTRAINT "projet_etude_disponible_etude_id_fkey" FOREIGN KEY (etude_id) REFERENCES etudes(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_etude_envisagee" ADD CONSTRAINT "projet_etude_envisagee_etude_id_fkey" FOREIGN KEY (etude_id) REFERENCES etudes(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_etude_envisagee" ADD CONSTRAINT "projet_etude_envisagee_source_financement_id_fkey" FOREIGN KEY (source_financement_id) REFERENCES source_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_financement_additionnels" ADD CONSTRAINT "fk_financement_additionnel_devise" FOREIGN KEY (devise_id) REFERENCES devises(id) ON DELETE SET NULL NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_financement_additionnels" ADD CONSTRAINT "fk_financement_additionnel_projet" FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_gouvernances" ADD CONSTRAINT "projet_gouvernances_projet_id_foreign" FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_pilotage_sessions" ADD CONSTRAINT "projet_pilotage_sessions_projet_pilotage_annee_id_foreign" FOREIGN KEY (projet_pilotage_annee_id) REFERENCES projet_pilotage_annees(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_plan_financements" ADD CONSTRAINT "projet_plan_financement_bailleur_id_fkey" FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_plan_financements" ADD CONSTRAINT "projet_plan_financement_categorie_depense_id_fkey" FOREIGN KEY (categorie_depense_id) REFERENCES categorie_depenses(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_plan_financements" ADD CONSTRAINT "projet_plan_financement_composante_id_fkey" FOREIGN KEY (composante_id) REFERENCES composantes(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_plan_financements" ADD CONSTRAINT "projet_plan_financement_nature_financement_id_fkey" FOREIGN KEY (nature_financement_id) REFERENCES nature_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_plan_financements" ADD CONSTRAINT "projet_plan_financement_source_financement_id_fkey" FOREIGN KEY (source_financement_id) REFERENCES source_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_plan_financements" ADD CONSTRAINT "projet_plan_financement_statut_financement_id_fkey" FOREIGN KEY (statut_financement_id) REFERENCES statut_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_population_cible" ADD CONSTRAINT "projet_population_population_cible_id_fkey" FOREIGN KEY (population_cible_id) REFERENCES population_cibles(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_prorogations" ADD CONSTRAINT "fk_projet_prorogations_projet" FOREIGN KEY (projet_id) REFERENCES projets(id) ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_secteur" ADD CONSTRAINT "projet_secteur_secteur_id_fkey" FOREIGN KEY (secteur_id) REFERENCES secteurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_users" ADD CONSTRAINT "projet_user_user_fkey" FOREIGN KEY (userr) REFERENCES users(id) NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projet_users" ADD CONSTRAINT "projet_user_user_id_fkey" FOREIGN KEY (user_id) REFERENCES users(id) NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projet_zone" ADD CONSTRAINT "projet_zone_zone_id_fkey" FOREIGN KEY (zone_id) REFERENCES zones(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."projets" ADD CONSTRAINT "projet_devise_id_fkey" FOREIGN KEY (devise_id) REFERENCES devises(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projets" ADD CONSTRAINT "projet_user_id_fkey" FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projets" ADD CONSTRAINT "projets_cadre_developpement_fkey" FOREIGN KEY (cadre_developpement_id) REFERENCES cadre_developpements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projets" ADD CONSTRAINT "projets_institution_tutelle_fkey" FOREIGN KEY (institution_tutelle_id) REFERENCES institution_tutelles(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projets" ADD CONSTRAINT "projets_priorite_fkey" FOREIGN KEY (priorite_id) REFERENCES priorites(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."projets" ADD CONSTRAINT "projets_statut_projet_fkey" FOREIGN KEY (statut_projet_id) REFERENCES statut_projets(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."recherche_financements" ADD CONSTRAINT "recherche_financement_bailleur_id_fkey" FOREIGN KEY (bailleur_id) REFERENCES bailleurs(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."recherche_financements" ADD CONSTRAINT "recherche_financement_nature_financement_id_fkey" FOREIGN KEY (nature_financement_id) REFERENCES nature_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."recherche_financements" ADD CONSTRAINT "recherche_financement_source_financement_id_fkey" FOREIGN KEY (source_financement_id) REFERENCES source_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."recherche_financements" ADD CONSTRAINT "recherche_financement_statut_financement_id_fkey" FOREIGN KEY (statut_financement_id) REFERENCES statut_financements(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."role_user" ADD CONSTRAINT "role_user_role_id_foreign" FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;
ALTER TABLE ONLY "public"."role_user" ADD CONSTRAINT "role_user_user_id_foreign" FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."route_permissions" ADD CONSTRAINT "route_permissions_permission_id_foreign" FOREIGN KEY (permission_id) REFERENCES permissions(id) ON UPDATE CASCADE ON DELETE CASCADE NOT DEFERRABLE;

ALTER TABLE ONLY "public"."users" ADD CONSTRAINT "fk_institution_tutelle_id_user" FOREIGN KEY (institution_tutelle_id) REFERENCES institution_tutelles(id) ON DELETE SET NULL NOT DEFERRABLE;

DROP TABLE IF EXISTS "view_cadre_logique";
CREATE VIEW "view_cadre_logique" AS WITH RECURSIVE arborescence AS (
         SELECT ('cd_'::text || cd.id) AS id,
            cd.intitule,
            NULL::text AS parent_id,
            0 AS niveau,
            cd.id AS cadre_developpement_id
           FROM cadre_developpements cd
          WHERE (cd.deleted_on IS NULL)
        UNION ALL
         SELECT (cl.id)::text AS id,
            cl.intitule,
            ('cd_'::text || ocd.cadre_developpement_id),
            1,
            ocd.cadre_developpement_id
           FROM ((orientation_cadre_developpements ocd
             JOIN cadre_logiques cl ON (((cl.id = ocd.cadre_logique_id) AND (cl.deleted_on IS NULL))))
             JOIN cadre_developpements cd ON (((cd.id = ocd.cadre_developpement_id) AND (cd.deleted_on IS NULL))))
          WHERE (ocd.deleted_on IS NULL)
        UNION ALL
         SELECT (cl.id)::text AS id,
            cl.intitule,
            (cl.cadre_logique_id)::text AS cadre_logique_id,
            (a.niveau + 1),
            a.cadre_developpement_id
           FROM (cadre_logiques cl
             JOIN arborescence a ON (((cl.cadre_logique_id)::text = a.id)))
          WHERE ((a.niveau >= 1) AND (cl.deleted_on IS NULL))
        )
 SELECT id,
    intitule,
    parent_id,
    niveau,
    cadre_developpement_id
   FROM arborescence
  ORDER BY niveau, id;

DROP TABLE IF EXISTS "view_cadre_logique2";
CREATE VIEW "view_cadre_logique2" AS WITH RECURSIVE hierarchy AS (
         SELECT cl.id,
            cl.intitule,
            cl.cadre_logique_id AS parent_id,
            1 AS niveau
           FROM cadre_logiques cl
          WHERE (cl.id IN ( SELECT ocd.cadre_logique_id
                   FROM orientation_cadre_developpements ocd))
        UNION ALL
         SELECT child.id,
            child.intitule,
            child.cadre_logique_id AS parent_id,
            (h.niveau + 1) AS niveau
           FROM (cadre_logiques child
             JOIN hierarchy h ON ((child.cadre_logique_id = h.id)))
        )
 SELECT id,
    intitule,
    parent_id,
    niveau
   FROM hierarchy
  ORDER BY niveau, parent_id NULLS FIRST, id;

DROP TABLE IF EXISTS "view_cadre_logique_des_cadres_strategiques";
CREATE VIEW "view_cadre_logique_des_cadres_strategiques" AS WITH RECURSIVE arborescence AS (
         SELECT ('cd_'::text || cd.id) AS id,
            cd.intitule,
            NULL::text AS parent_id,
            0 AS niveau,
            cd.id AS cadre_developpement_id
           FROM cadre_developpements cd
          WHERE ((cd.type_cadre_developpement_id = 1) AND (cd.deleted_on IS NULL))
        UNION ALL
         SELECT (cl.id)::text AS id,
            cl.intitule,
            ('cd_'::text || ocd.cadre_developpement_id),
            1,
            ocd.cadre_developpement_id
           FROM ((orientation_cadre_developpements ocd
             JOIN cadre_logiques cl ON (((cl.id = ocd.cadre_logique_id) AND (cl.deleted_on IS NULL))))
             JOIN cadre_developpements cd ON (((cd.id = ocd.cadre_developpement_id) AND (cd.deleted_on IS NULL))))
          WHERE (ocd.deleted_on IS NULL)
        UNION ALL
         SELECT (cl.id)::text AS id,
            cl.intitule,
            (cl.cadre_logique_id)::text AS cadre_logique_id,
            (a.niveau + 1),
            a.cadre_developpement_id
           FROM (cadre_logiques cl
             JOIN arborescence a ON (((cl.cadre_logique_id)::text = a.id)))
          WHERE ((a.niveau >= 1) AND (cl.deleted_on IS NULL))
        )
 SELECT id,
    intitule,
    parent_id,
    niveau,
    cadre_developpement_id
   FROM arborescence
  ORDER BY niveau, id;

DROP TABLE IF EXISTS "view_cadre_logique_des_projets";
CREATE VIEW "view_cadre_logique_des_projets" AS WITH RECURSIVE arborescence AS (
         SELECT ('cd_'::text || cd.id) AS id,
            cd.intitule,
            NULL::text AS parent_id,
            0 AS niveau,
            cd.id AS cadre_developpement_id
           FROM cadre_developpements cd
          WHERE (cd.type_cadre_developpement_id = 2)
        UNION ALL
         SELECT (cl.id)::text AS id,
            cl.intitule,
            ('cd_'::text || ocd.cadre_developpement_id) AS parent_id,
            1 AS niveau,
            ocd.cadre_developpement_id
           FROM ((orientation_cadre_developpements ocd
             JOIN cadre_logiques cl ON ((cl.id = ocd.cadre_logique_id)))
             JOIN cadre_developpements cd ON ((cd.id = ocd.cadre_developpement_id)))
          WHERE (cd.type_cadre_developpement_id = 2)
        UNION ALL
         SELECT (cl.id)::text AS id,
            cl.intitule,
            (cl.cadre_logique_id)::text AS parent_id,
            (a.niveau + 1) AS niveau,
            a.cadre_developpement_id
           FROM (cadre_logiques cl
             JOIN arborescence a ON (((cl.cadre_logique_id)::text = a.id)))
          WHERE (a.niveau >= 1)
        )
 SELECT id,
    intitule,
    parent_id,
    niveau,
    cadre_developpement_id
   FROM arborescence
  ORDER BY cadre_developpement_id, niveau, id;

DROP TABLE IF EXISTS "view_cadre_logique_nok";
CREATE VIEW "view_cadre_logique_nok" AS WITH RECURSIVE hierarchy AS (
         SELECT cd.id AS cadre_developpement_id,
            (''::text || (cd.id)::text) AS id,
            cd.intitule,
            NULL::text AS parent_id,
            0 AS niveau,
            NULL::bigint AS cadre_logique_pk
           FROM cadre_developpements cd
        UNION ALL
         SELECT h.cadre_developpement_id,
            ((h.id || ''::text) || (cl.id)::text) AS id,
            cl.intitule,
            h.id AS parent_id,
            (h.niveau + 1) AS niveau,
            cl.id AS cadre_logique_pk
           FROM (hierarchy h
             JOIN cadre_logiques cl ON ((((h.niveau = 0) AND (cl.id IN ( SELECT ocd.cadre_logique_id
                   FROM orientation_cadre_developpements ocd
                  WHERE (ocd.cadre_developpement_id = h.cadre_developpement_id)))) OR ((h.cadre_logique_pk IS NOT NULL) AND (cl.cadre_logique_id = h.cadre_logique_pk)))))
        )
 SELECT cadre_developpement_id,
    id,
    intitule,
    parent_id,
    niveau
   FROM hierarchy
  ORDER BY cadre_developpement_id, niveau, id;

DROP TABLE IF EXISTS "view_cmr";
CREATE VIEW "view_cmr" AS WITH RECURSIVE nodes AS (
         SELECT cd.id AS cadre_id,
            cd.intitule,
            NULL::bigint AS parent_id,
            1 AS niveau,
            cd.id AS cadre_developpement_id
           FROM cadre_developpements cd
          WHERE (cd.deleted_on IS NULL)
        UNION ALL
         SELECT cl.id,
            cl.intitule,
            ocd.cadre_developpement_id,
            2,
            ocd.cadre_developpement_id
           FROM ((orientation_cadre_developpements ocd
             JOIN cadre_logiques cl ON (((cl.id = ocd.cadre_logique_id) AND (cl.deleted_on IS NULL))))
             JOIN cadre_developpements cd ON (((cd.id = ocd.cadre_developpement_id) AND (cd.deleted_on IS NULL))))
          WHERE (ocd.deleted_on IS NULL)
        UNION ALL
         SELECT c.id,
            c.intitule,
            c.cadre_logique_id,
            (n_1.niveau + 1),
            n_1.cadre_developpement_id
           FROM (cadre_logiques c
             JOIN nodes n_1 ON (((c.cadre_logique_id = n_1.cadre_id) AND (n_1.niveau >= 2))))
          WHERE (c.deleted_on IS NULL)
        )
 SELECT n.cadre_developpement_id,
    n.cadre_id,
    n.intitule AS cadre_intitule,
    n.parent_id,
    n.niveau,
    i.id AS indicateur_id,
    i.intitule AS indicateur_intitule,
    di.valeur,
    z.intitule AS zone_intitule,
    u.intitule AS unite_intitule,
    s.intitule AS source_intitule,
    nd.intitule AS nature_donnee_intitule,
    p.intitule AS periode_intitule,
    string_agg(DISTINCT (dsg.intitule)::text, ', '::text) AS desagregations
   FROM ((((((((((nodes n
     LEFT JOIN cadre_mesure_resultats cmr ON (((cmr.cadre_logique_id = n.cadre_id) AND (cmr.deleted_on IS NULL))))
     LEFT JOIN indicateurs i ON (((i.id = cmr.indicateur_id) AND (i.deleted_on IS NULL))))
     LEFT JOIN donnee_indicateurs di ON (((di.indicateur_id = i.id) AND (di.deleted_on IS NULL))))
     LEFT JOIN zones z ON ((z.id = di.zone_id)))
     LEFT JOIN unite_indicateurs u ON ((u.id = di.unite_indicateur_id)))
     LEFT JOIN source_indicateurs s ON ((s.id = di.source_indicateur_id)))
     LEFT JOIN nature_donnees nd ON ((nd.id = di.nature_donnee_id)))
     LEFT JOIN periodes p ON ((p.id = di.periode_id)))
     LEFT JOIN donnee_indicateur_desagregation did ON (((did.donnee_indicateur_id = di.id) AND (did.deleted_on IS NULL))))
     LEFT JOIN desagregations dsg ON ((dsg.id = did.desagregation_id)))
  WHERE (n.niveau >= 2)
  GROUP BY n.cadre_developpement_id, n.cadre_id, n.intitule, n.parent_id, n.niveau, i.id, i.intitule, di.id, di.valeur, z.intitule, u.intitule, s.intitule, nd.intitule, p.intitule
  ORDER BY n.cadre_developpement_id, n.parent_id NULLS FIRST, n.cadre_id, i.id;

DROP TABLE IF EXISTS "view_extraction_donnees";
CREATE VIEW "view_extraction_donnees" AS SELECT di.id,
    di.nature_donnee_id,
    nd.intitule AS nature_donnee_intitule,
    di.indicateur_id,
    i.intitule AS indicateur_intitule,
    di.zone_id,
    z.intitule AS zone_intitule,
    di.source_indicateur_id,
    si.intitule AS source_indicateur_intitule,
    di.unite_indicateur_id,
    ui.intitule AS unite_indicateur_intitule,
    di.commentaire_valeur_indicateur_id,
    cvi.intitule AS commentaire_intitule,
    di.periode_id,
    p.intitule AS periode_intitule,
    di.valeur,
    string_agg(DISTINCT (d.id)::text, ', '::text) AS desagregation_ids,
    string_agg(DISTINCT (d.intitule)::text, ', '::text) AS desagregations
   FROM (((((((((donnee_indicateurs di
     LEFT JOIN nature_donnees nd ON ((di.nature_donnee_id = nd.id)))
     LEFT JOIN indicateurs i ON ((di.indicateur_id = i.id)))
     LEFT JOIN zones z ON ((di.zone_id = z.id)))
     LEFT JOIN periodes p ON ((di.periode_id = p.id)))
     LEFT JOIN source_indicateurs si ON ((di.source_indicateur_id = si.id)))
     LEFT JOIN unite_indicateurs ui ON ((di.unite_indicateur_id = ui.id)))
     LEFT JOIN commentaire_valeur_indicateurs cvi ON ((di.commentaire_valeur_indicateur_id = cvi.id)))
     LEFT JOIN donnee_indicateur_desagregation did ON (((di.id = did.donnee_indicateur_id) AND (did.deleted_on IS NULL))))
     LEFT JOIN desagregations d ON ((did.desagregation_id = d.id)))
  WHERE (di.deleted_on IS NULL)
  GROUP BY di.id, nd.intitule, i.intitule, z.intitule, si.intitule, ui.intitule, cvi.intitule, p.intitule
  ORDER BY i.intitule, z.intitule, p.intitule;

-- 2026-12-31 16:14:44.878592+01
