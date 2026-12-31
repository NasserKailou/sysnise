<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\Desagregation;
use App\Models\TypeDesagregation;
use App\Support\Regle;

class DesagregationController extends ReferentielController
{
    protected string $modele = Desagregation::class;
    protected string $route = 'desagregations';
    protected string $titre = 'Désagrégations';

    public function champs(): array
    {
        return parent::champs() + ['type_desagregation_id' => [
            'libelle' => 'Type de désagrégation',
            'regles' => ['required', 'integer', Regle::existe('type_desagregations')],
            'options' => fn () => TypeDesagregation::orderBy('intitule')->pluck('intitule', 'id'),
        ]];
    }
}
