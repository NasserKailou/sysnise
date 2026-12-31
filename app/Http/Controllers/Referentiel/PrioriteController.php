<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Priorite;

class PrioriteController extends ReferentielController
{
    protected string $modele = Priorite::class;
    protected string $route = 'priorites';
    protected string $titre = 'Priorités';
}
