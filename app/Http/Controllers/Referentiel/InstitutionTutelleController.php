<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\InstitutionTutelle;

class InstitutionTutelleController extends ReferentielController
{
    protected string $modele = InstitutionTutelle::class;
    protected string $route = 'institution_tutelles';
    protected string $titre = 'Institutions de tutelle';
}
