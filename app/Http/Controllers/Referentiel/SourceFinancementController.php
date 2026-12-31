<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\SourceFinancement;

class SourceFinancementController extends ReferentielController
{
    protected string $modele = SourceFinancement::class;
    protected string $route = 'source_financements';
    protected string $titre = 'Sources de financement';
}
