<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Periode;
use App\Imports\PeriodesImport;

class PeriodeController extends ReferentielController
{
    protected string $modele = Periode::class;
    protected string $route = 'periodes';
    protected string $titre = 'Périodes';
    protected ?string $import = PeriodesImport::class;
}
