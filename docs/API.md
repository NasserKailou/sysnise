# API SysNISE pour les applications mobiles

**Lecture sans compte.** Avec `SYSNISE_API_PUBLIQUE=true` (défaut), les routes de lecture (et `sync/lignes`)
répondent sans jeton : tout le portefeuille, sans valeurs rejetées, réalisations non validées, motifs de rejet
ni contacts. La saisie, la validation et la suppression exigent toujours un jeton.

Base : `https://<serveur>/api/v1` — JSON. Envoyer `Accept: application/json`.

## Authentification

`POST /auth/login` (5 essais par minute)

```json
{ "email": "agent@exemple.ne", "password": "…", "appareil": "Tecno de l'agent" }
```

Réponse : `token`, `expire_dans_jours` (90), `utilisateur` (rôles, permissions, profil, périmètre).

Ensuite : `Authorization: Bearer <token>`. Limite : 120 requêtes par minute.

| Méthode | Adresse | Effet |
|---|---|---|
| GET | `/auth/me` | profil et permissions du compte |
| POST | `/auth/logout` | fait expirer le jeton |

## Consultation

| Adresse | Contenu |
|---|---|
| `/referentiels` | toutes les listes de référence (à garder hors ligne) |
| `/cadres` | cadres de résultats visibles |
| `/cadres/{id}` | un cadre |
| `/cadres/{id}/arbre` | arbre : `id`, `intitule`, `indicateurs`, `enfants` |
| `/cadres/{id}/cmr` | cadre de mesure des résultats |
| `/indicateurs?q=&par_page=` | liste paginée |
| `/indicateurs/{id}` | détail et désagrégations |
| `/donnees?indicateur_id=&zone_id=&periode_id=&nature_donnee_id=&statut=&par_page=` | valeurs paginées |
| `/projets`, `/projets/{id}` | projets du périmètre |
| `/tableau-de-bord`, `/tableau-de-bord/projets/{id}` | synthèses |

## Collecte et validation

`POST /donnees` : envoi groupé (500 lignes au plus), tout ou rien.

```json
{ "lignes": [ {
  "nature_donnee_id": 2, "indicateur_id": 19, "zone_id": 1, "periode_id": 1,
  "source_indicateur_id": 1, "unite_indicateur_id": 1,
  "commentaire_valeur_indicateur_id": 1,
  "valeur": 12.5, "desagregations": [1]
} ] }
```

Réponse `201` : `{ "ids": [424] }`. Une valeur de même clé est mise à jour et repasse « en attente ».

| Méthode | Adresse | Effet |
|---|---|---|
| POST | `/donnees/{id}/valider` | valider |
| POST | `/donnees/{id}/rejeter` | rejeter (`commentaire_rejet` facultatif) |
| DELETE | `/donnees/{id}` | suppression logique (refusée si la valeur est validée) |

## Codes de réponse

`401` jeton absent ou expiré · `403` droit manquant ou hors périmètre · `404` introuvable ·
`422` données invalides (détail dans `errors`) · `429` trop de requêtes.

## Synchronisation hors ligne (application mobile)

Collections : `cadres`, `resultats`, `indicateurs`, `valeurs`, `projets`, `fiches`.
Chacune est filtrée selon les permissions et le périmètre du compte.

1. `GET /sync/etat` renvoie pour chaque collection `empreinte` et `nombre`.
2. Pour chaque collection dont l'empreinte a changé :
   `POST /sync/lignes` avec `{"collection": "projets", "connues": {"<id>": "<hash>"}}`.
   La réponse contient `modifiees` (`id`, `hash`, `data`), `supprimees` (identifiants) et `empreinte`.

Une collection pour laquelle le droit a été retiré revient vide : le mobile l'efface.
