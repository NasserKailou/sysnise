<?php

return [
    /*
     | Afficher des chiffres du portefeuille sur la page de connexion, avant authentification.
     | Désactivé par défaut : ces chiffres ne sont pas tous validés et seraient visibles de tous.
     | À activer seulement sur décision de la DGPPD, avec des chiffres validés.
     */
    /*
     | Dossier « bin » de PostgreSQL (pg_dump, pg_restore) pour la sauvegarde depuis l'application.
     | Inutile sous Windows avec une installation standard. Exemple : C:/Program Files/PostgreSQL/18/bin
     */
    'pg_bin' => env('SYSNISE_PG_BIN'),

    /*
     | Lecture de l'API sans compte, pour les applications mobiles : cadres, indicateurs,
     | projets (financement, exécution, gouvernance). Toute personne qui atteint le serveur
     | voit ces données. La saisie, la validation et la suppression exigent toujours un compte.
     | SYSNISE_API_PUBLIQUE=false pour fermer.
     */
    'api_lecture_publique' => env('SYSNISE_API_PUBLIQUE', true),

    'chiffres_publics' => env('SYSNISE_CHIFFRES_PUBLICS', false),
];
