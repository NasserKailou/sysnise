# SysNISE : audit et nettoyage du code

Comparaison entre l'export `sysnise_v2.sql` et le code du dépôt (commit 5b50e60).

## 1. Tables de la base

### Jamais utilisées par le code (toutes vides)
`gouvernance_audits`, `gouvernance_problems`, `gouvernance_recommendations`, `gouvernance_sessions`, `projet_gouvernances`.

Ne pas les confondre avec les tables `governance_*` (orthographe anglaise), qui sont utilisées.
La suppression est proposée, commentée, à la fin de `mise_a_jour.sql`.

### Sans écran de gestion (utilisées seulement comme clés étrangères)
`statut_montant_financements`, `type_cadre_developpements`, `type_indicateurs`. À conserver.

### Lues par le tableau de bord mais alimentées par aucun écran
`projet_pilotage_annees`, `projet_pilotage_sessions`, `projet_audits_exercices`, `projet_rapports`.
Il faut soit développer les écrans de saisie, soit retirer ces indicateurs du tableau de bord.

### Tables techniques de Laravel (normales)
`cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`, `password_reset_tokens`, `sessions`.

### Vues inutilisées
`view_cadre_logique2`, `view_cadre_logique_nok`, `view_cadre_logique_des_projets`.

### Tables attendues par d'anciens modèles mais absentes de la base
`etude_identifications`, `budget_annuels`, `budget_annuel_prevus`, `budget_annuel_depenses`,
`cadre_developpement_institutions`, `zone_interventions`.

## 2. Contrôleurs inutilisés (supprimés)

Sans aucune route : `DBC_1`, `DBC_v1`, `CadreMesureResultatController`, `CadreDeveloppementInstitutionController`,
`CadreDeveloppementUserController`, `ProjetAuditsExerciceController`, `ProjetUserController`,
`ProjetRapportController`, `ProjetPilotageAnneeController`, `ProjetPilotageSessionController`,
`ZoneInterventionController`.

Module mort : `ProjetPilotageController`. `OrientationCadreDeveloppementController` était routé vers des méthodes absentes.
Plusieurs routes (zones, pièces jointes, pages « create ») pointaient aussi vers des méthodes inexistantes : elles sont retirées.

Les autres contrôleurs disparus de la racine ont été **remplacés**, pas abandonnés.

## 3. Modèles inutilisés (supprimés)

- Table absente : `EtudeIdentification`, `BudgetAnnuel`, `BudgetAnnuelPrevu`, `BudgetAnnuelDepense`, `CadreDeveloppementInstitution`, `ZoneIntervention`.
- Copies et restes : `Produit - Copie`, `ProjetPlanFinancement - Copie`, `Permission_old`, `Role_old`, `EtudeEnvisagee_del`, `PopulationCibleProjet_del`, `Project-governance-relations-snippet`.
- Dossiers `del/` et `old_gouvernance/`.

## 4. FormRequest : de 100 à 15 classes

Problème : deux classes (Store et Update) par entité, presque identiques, avec `authorize()` répété.

Organisation retenue dans `app/Http/Requests` :

| Classe | Rôle |
|---|---|
| `BaseRequest` | `authorize()` unique (les droits sont vérifiés par middleware) ; lit « 1 250 000,5 » |
| `ReferentielRequest` | tous les référentiels, selon les champs déclarés par le contrôleur |
| `ProjetRequest`, `ActiviteRequest`, etc. | une classe par formulaire métier, création et modification |

Règles communes : `Regle::existe()` et `Regle::unique()` ignorent les lignes supprimées.
La saisie des valeurs d'indicateurs (formulaire, matrice, Excel, API) passe par les mêmes règles
(`DonneeIndicateurService`).

## 5. Organisation du code

- Contrôleurs par domaine : `Referentiel/`, `Cadre/`, `Projet/`, `Donnees/`, `Ajax/`, `Api/V1/`, `Admin/`.
- Un contrôleur générique pour les référentiels et des vues communes.
- Routes découpées : `routes/web/*.php` et `routes/api.php` (`/api/v1`, voir `API.md`).
- Droits dynamiques : le middleware `route.permission` associe chaque route à une fonctionnalité,
  attribuée aux rôles dans Administration > Matrice.
- Suppression logique : trait `SuppressionLogique` (colonne `deleted_on`), cascade par déclencheurs en base, vues filtrées.

## 6. Défauts graves constatés et corrigés

1. Supprimer un montant annuel prévu supprimait **le projet entier**.
2. L'API n'exigeait aucune connexion.
3. Deux saisies ne différant que par la désagrégation s'écrasaient.
4. L'écran de saisie matricielle avait une erreur de syntaxe.
5. Les écrans de modification d'un montant annuel et d'une clôture étaient cassés.
6. La page plan de financement pouvait planter.
7. Compteurs d'identifiants désynchronisés (erreurs « duplicate key »).
8. Impossible de créer un utilisateur sans institution de tutelle.
9. Import d'un référentiel : un seul doublon annulait tout l'import.
10. Boutons d'export des tableaux : extension incompatible avec la version de DataTables.

## 7. Reste à faire (non traité)

- Saisie des modules pilotage, audits et rapports (voir 1).
- Boutons hérités qui appellent des adresses inexistantes : écran des composantes (`/api/produits`),
  extraction (`/ajoutSectionFrame`).
- Le cache du tableau de bord est commun à tous les périmètres : à revoir avant d'ouvrir des comptes restreints.
- Les valeurs d'indicateurs ne sont pas filtrées par périmètre dans l'API.
- Pas de tests automatisés dans le dépôt : en ajouter (PHPUnit).
- Changer le mot de passe du compte administrateur publié dans `db/script_ok.sql` et passer le dépôt en privé.
