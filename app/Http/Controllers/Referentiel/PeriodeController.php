<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Periode;

class PeriodeController extends ReferentielController
{
    protected string $modele = Periode::class;
    protected string $route = 'periodes';
    protected string $titre = 'Périodes';
}
