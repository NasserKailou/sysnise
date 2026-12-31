<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\TypeDesagregation;

class TypeDesagregationController extends ReferentielController
{
    protected string $modele = TypeDesagregation::class;
    protected string $route = 'type_desagregations';
    protected string $titre = 'Types de désagrégation';
}
