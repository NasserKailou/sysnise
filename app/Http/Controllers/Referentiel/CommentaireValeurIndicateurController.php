<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\CommentaireValeurIndicateur;

class CommentaireValeurIndicateurController extends ReferentielController
{
    protected string $modele = CommentaireValeurIndicateur::class;
    protected string $route = 'commentaire_valeur_indicateurs';
    protected string $titre = 'Commentaires de valeur';
}
