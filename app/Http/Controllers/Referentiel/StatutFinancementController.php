<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\StatutFinancement;

class StatutFinancementController extends ReferentielController
{
    protected string $modele = StatutFinancement::class;
    protected string $route = 'statut_financements';
    protected string $titre = 'Statuts de financement';
}
