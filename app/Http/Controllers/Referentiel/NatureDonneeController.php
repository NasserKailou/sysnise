<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\NatureDonnee;

class NatureDonneeController extends ReferentielController
{
    protected string $modele = NatureDonnee::class;
    protected string $route = 'nature_donnees';
    protected string $titre = 'Natures de données';
}
