<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\SourceIndicateur;

class SourceIndicateurController extends ReferentielController
{
    protected string $modele = SourceIndicateur::class;
    protected string $route = 'source_indicateurs';
    protected string $titre = 'Sources de données';
}
