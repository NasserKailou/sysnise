<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Bailleur;

class BailleurController extends ReferentielController
{
    protected string $modele = Bailleur::class;
    protected string $route = 'bailleurs';
    protected string $titre = 'Bailleurs';
}
