<?php

namespace App\Http\Requests;

use App\Support\Regle;

class PopulationCibleProjetRequest extends BaseRequest
{
    protected array $nombres = ['effectif'];

    public function rules(): array
    {
        return [
            'population_cible_id' => ['required', 'integer', Regle::existe('population_cibles')],
            'effectif' => ['required', 'integer', 'min:0'],
        ];
    }
}
