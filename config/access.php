<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Rôle « super administrateur »
    |--------------------------------------------------------------------------
    | Les utilisateurs qui possèdent ce rôle passent TOUS les contrôles d'accès
    | (comme le Super Admin de WordPress). Ce rôle ne peut ni être supprimé,
    | ni renommé, ni voir ses droits modifiés depuis l'interface.
    */
    'super_admin_role' => env('ACCESS_SUPER_ADMIN_ROLE', 'admin'),

    /*
    |--------------------------------------------------------------------------
    | Permission d'accès à l'espace d'administration (/admin)
    |--------------------------------------------------------------------------
    */
    'admin_permission' => 'administration',

    /*
    |--------------------------------------------------------------------------
    | Middleware qui protège les routes « métier »
    |--------------------------------------------------------------------------
    | Seules les routes portant ce middleware sont analysées par la
    | synchronisation (php artisan access:sync) et contrôlées à l'exécution.
    */
    'route_middleware' => 'route.permission',

    /*
    |--------------------------------------------------------------------------
    | Route non référencée (ajoutée au code mais pas encore synchronisée)
    |--------------------------------------------------------------------------
    | 'deny'  : accès refusé (recommandé, plus sûr)
    | 'allow' : accès autorisé à tout utilisateur connecté
    */
    'unmapped_routes' => env('ACCESS_UNMAPPED_ROUTES', 'deny'),

    /*
    |--------------------------------------------------------------------------
    | Routes « libres » : accessibles à tout utilisateur connecté
    |--------------------------------------------------------------------------
    | Motifs au format Str::is() (le joker * est accepté). Appliqué uniquement
    | lors de la synchronisation, pour les routes pas encore référencées.
    | Ensuite, tout se modifie depuis Administration > Routes.
    */
    'public_routes' => [
        'dashboard.index',
    ],

    /*
    |--------------------------------------------------------------------------
    | Libellés des actions
    |--------------------------------------------------------------------------
    */
    'ability_labels' => [
        'view'    => 'Voir',
        'create'  => 'Créer',
        'update'  => 'Modifier',
        'delete'  => 'Supprimer',
        'execute' => 'Exécuter',
    ],

    /*
    |--------------------------------------------------------------------------
    | Libellés des groupes (premier segment du nom de module)
    |--------------------------------------------------------------------------
    | Facultatif : sinon le nom est « humanisé » automatiquement.
    | Exemple : 'projets' => 'Gestion des projets',
    */
    'module_labels' => [
        'general'        => 'Général',
        'administration' => 'Administration',
    ],

];
