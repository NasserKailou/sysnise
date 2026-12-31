<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\StatutActivite;

class StatutActiviteController extends ReferentielController
{
    protected string $modele = StatutActivite::class;
    protected string $route = 'statut_activites';
    protected string $titre = 'Statuts d’activité';
}
