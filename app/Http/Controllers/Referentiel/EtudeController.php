<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Etude;

class EtudeController extends ReferentielController
{
    protected string $modele = Etude::class;
    protected string $route = 'etudes';
    protected string $titre = 'Études';
}
