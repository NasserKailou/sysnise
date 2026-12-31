<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Devise;

class DeviseController extends ReferentielController
{
    protected string $modele = Devise::class;
    protected string $route = 'devises';
    protected string $titre = 'Devises';
}
