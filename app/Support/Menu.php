<?php

namespace App\Support;

use App\Support\Access\AccessManager;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Menu latéral : une seule définition, filtrée selon les droits de l'utilisateur.
 *
 * Une seule entrée est mise en évidence : celle dont un motif correspond le plus précisément
 * à la route courante (« projets.create » l'emporte sur « projets.* »).
 */
final class Menu
{
    private const REFERENTIELS = [
        'nature_donnees' => 'Natures de données', 'source_indicateurs' => 'Sources',
        'type_desagregations' => 'Types de désagrégation', 'desagregations' => 'Désagrégations',
        'periodes' => 'Périodes', 'unite_indicateurs' => 'Unités', 'zones' => 'Zones géographiques',
        'commentaire_valeur_indicateurs' => 'Commentaires de valeur', 'institution_tutelles' => 'Institutions de tutelle',
        'secteurs' => 'Secteurs', 'statut_projets' => 'Statuts de projet', 'statut_activites' => 'Statuts d’activité',
        'type_activites' => 'Types d’activité', 'statut_produits' => 'Statuts de produit', 'type_produits' => 'Types de produit',
        'population_cibles' => 'Populations cibles', 'etudes' => 'Études', 'bailleurs' => 'Bailleurs', 'devises' => 'Devises',
        'source_financements' => 'Sources de financement', 'statut_financements' => 'Statuts de financement',
        'nature_financements' => 'Natures de financement', 'categorie_depenses' => 'Catégories de dépense',
    ];

    /** @return array<int,array{titre:?string,entrees:array,groupes:array}> */
    public static function definition(): array
    {
        return [
            ['titre' => 'Espace de travail', 'entrees' => [
                self::entree('Choix du module', 'grille', 'modules.choix'),
                self::entree('Tableau de bord', 'barres', 'tableau_bord.global', ['tableau_bord.*']),
                //self::entree('Ancien tableau de bord', 'horloge', 'dashboard.index', ['dashboard.*']),
            ]],
            ['titre' => 'Modules', 'entrees' => [
                self::entree('1. Cadres stratégiques', 'cible', 'modules.cadres'),
                self::entree('2. Projets et programmes', 'dossier', 'modules.projets'),
                self::entree('3. Aide publique', 'globe', 'modules.apd'),
            ]],
            ['titre' => 'Gestion', 'groupes' => [
                ['libelle' => 'Cadres stratégiques', 'icone' => 'cible', 'entrees' => [
                    self::entree('Liste des cadres', 'liste', 'cadre_developpements.index', ['cadre_developpements.*', 'cadre_logiques.*', 'activites.*', 'produits.*', 'hypothese_risques.*']),
                    self::entree('Nouveau cadre', 'plus', 'cadre_developpements.create'),
                    self::fichier('Fiche cadre de résultats', 'storage/modele/cadre_resultat_PRR.xlsx'),
                    self::fichier('Fiche indicateurs', 'storage/modele/Indicateur_PRR.xlsx'),
                ]],
                ['libelle' => 'Projets', 'icone' => 'dossier', 'entrees' => [
                    self::entree('Liste des projets', 'liste', 'projets.index', ['projets.*']),
                    self::entree('Nouveau projet', 'plus', 'projets.create'),
                ]],
                ['libelle' => 'Évaluation', 'icone' => 'valider', 'entrees' => [
                    self::entree('Évaluations', 'liste', 'evaluations.index', ['evaluations.*']),
                    self::entree('Classement', 'barres', 'evaluations.classement.index', ['evaluations.classement.*']),
                    self::entree('Grilles d’évaluation', 'grille', 'grilles_evaluation.index', ['grilles_evaluation.*']),
                ]],
                ['libelle' => 'Données', 'icone' => 'importer', 'entrees' => [
                    self::entree('Saisie de données', 'crayon', 'donnee_indicateurs.create'),
                    self::entree('Saisie des réalisations', 'grille', 'donneeIndicateur.parametreSaisie.form', ['donneeIndicateur.parametreSaisie*', 'donneeIndicateur.matriceSaisie*']),
                    self::entree('Chargement de données', 'importer', 'donnee_indicateurs.uploadData.form', ['donnee_indicateurs.uploadData*']),
                    self::entree('Modèle de chargement', 'extraire', 'donnee_indicateurs.modele'),
                    self::entree('Extraction de données', 'chercher', 'donneeIndicateur.extractionDonnees.form', ['donneeIndicateur.extractionDonnees*', 'cadre_developpements.cmr.*']),
                ]],
                ['libelle' => 'Validation', 'icone' => 'valider', 'entrees' => [
                    self::entree('Données en attente', 'horloge', 'donneeIndicateur.validation.index'),
                    self::entree('Données validées', 'valider', 'donneeIndicateur.validees.index'),
                    self::entree('Données rejetées', 'cadenas', 'donneeIndicateur.rejetees.index'),
                ]],
                ['libelle' => 'Référentiels', 'icone' => 'liste', 'entrees' => array_map(
                    fn (string $uri, string $libelle) => self::entree($libelle, null, "$uri.index", ["$uri.*"]),
                    array_keys(self::REFERENTIELS),
                    self::REFERENTIELS,
                )],
                ['libelle' => 'Administration', 'icone' => 'personne', 'permission' => 'administration', 'entrees' => [
                    self::entree('Utilisateurs et droits', 'personne', 'admin.users.index', ['admin.*'], libre: true),
                    self::entree('Base de données', 'liste', 'admin.base.index', ['admin.base.*'], libre: true, superAdmin: true),
                ]],
            ]],
        ];
    }

    /** Menu visible par l'utilisateur, avec l'entrée active marquée. */
    public static function pour($utilisateur, ?string $routeCourante): array
    {
        $acces = app(AccessManager::class);
        $visible = fn (array $e) => $e['fichier'] !== null
            || ((! $e['super'] || $utilisateur->isSuperAdmin()) && Route::has($e['route']) && ($e['libre'] || $acces->peutOuvrir($utilisateur, $e['route'])));

        $sections = [];
        foreach (self::definition() as $section) {
            $entrees = array_values(array_filter($section['entrees'] ?? [], $visible));
            $groupes = [];
            foreach ($section['groupes'] ?? [] as $groupe) {
                if (isset($groupe['permission']) && ! $utilisateur->hasPermission($groupe['permission'])) {
                    continue;
                }
                $groupe['entrees'] = array_values(array_filter($groupe['entrees'], $visible));
                if ($groupe['entrees'] !== []) {
                    $groupes[] = $groupe;
                }
            }
            if ($entrees !== [] || $groupes !== []) {
                $sections[] = ['titre' => $section['titre'], 'entrees' => $entrees, 'groupes' => $groupes];
            }
        }

        return self::marquer($sections, (string) $routeCourante);
    }

    private static function marquer(array $sections, string $route): array
    {
        $meilleur = [0, null];
        $toutes = [];
        foreach ($sections as &$section) {
            foreach ($section['entrees'] as &$entree) {
                $toutes[] = &$entree;
            }
            unset($entree);
            foreach ($section['groupes'] as &$groupe) {
                foreach ($groupe['entrees'] as &$entree) {
                    $toutes[] = &$entree;
                }
                unset($entree);
            }
            unset($groupe);
        }
        unset($section);

        foreach ($toutes as $i => $entree) {
            foreach ($entree['motifs'] as $motif) {
                // Un nom exact est toujours plus précis qu'un motif avec « * »
                $poids = strlen(str_replace('*', '', $motif)) + (str_contains($motif, '*') ? 0 : 100);
                if (Str::is($motif, $route) && $poids > $meilleur[0]) {
                    $meilleur = [$poids, $i];
                }
            }
        }
        if ($meilleur[1] !== null) {
            $toutes[$meilleur[1]]['active'] = true;
        }

        return $sections;
    }

    private static function entree(string $libelle, ?string $icone, string $route, ?array $motifs = null, bool $libre = false, bool $superAdmin = false): array
    {
        return ['libelle' => $libelle, 'icone' => $icone, 'route' => $route, 'motifs' => $motifs ?? [$route],
            'fichier' => null, 'libre' => $libre, 'super' => $superAdmin, 'active' => false];
    }

    private static function fichier(string $libelle, string $chemin): array
    {
        return ['libelle' => $libelle, 'icone' => 'extraire', 'route' => null, 'motifs' => [], 'fichier' => $chemin,
            'libre' => true, 'super' => false, 'active' => false];
    }
}
