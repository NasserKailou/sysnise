<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\UniteIndicateur;
use App\Imports\UniteIndicateursImport;

class UniteIndicateurController extends ReferentielController
{
    protected string $modele = UniteIndicateur::class;
    protected string $route = 'unite_indicateurs';
    protected string $titre = 'Unités d’indicateur';
    protected ?string $import = UniteIndicateursImport::class;
}
