<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\TypeActivite;

class TypeActiviteController extends ReferentielController
{
    protected string $modele = TypeActivite::class;
    protected string $route = 'type_activites';
    protected string $titre = 'Types d’activité';
}
