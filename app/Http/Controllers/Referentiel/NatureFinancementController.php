<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\NatureFinancement;

class NatureFinancementController extends ReferentielController
{
    protected string $modele = NatureFinancement::class;
    protected string $route = 'nature_financements';
    protected string $titre = 'Natures de financement';
}
