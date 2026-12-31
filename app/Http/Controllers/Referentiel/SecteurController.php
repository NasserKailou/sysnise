<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Secteur;

class SecteurController extends ReferentielController
{
    protected string $modele = Secteur::class;
    protected string $route = 'secteurs';
    protected string $titre = 'Secteurs';
}
