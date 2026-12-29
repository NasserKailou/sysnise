<?php

return [
    /*
     | Afficher des chiffres du portefeuille sur la page de connexion, avant authentification.
     | Désactivé par défaut : ces chiffres ne sont pas tous validés et seraient visibles de tous.
     | À activer seulement sur décision de la DGPPD, avec des chiffres validés.
     */
    'chiffres_publics' => env('SYSNISE_CHIFFRES_PUBLICS', false),
];
