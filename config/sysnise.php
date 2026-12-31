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

    'chiffres_publics' => env('SYSNISE_CHIFFRES_PUBLICS', false),
];
