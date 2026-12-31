<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\PopulationCible;

class PopulationCibleController extends ReferentielController
{
    protected string $modele = PopulationCible::class;
    protected string $route = 'population_cibles';
    protected string $titre = 'Populations cibles';
}
