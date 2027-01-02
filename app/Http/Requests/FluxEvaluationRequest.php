<?php

namespace App\Http\Requests;

use App\Support\Evaluation\AnalyseFinanciere;
use App\Support\Nombre;

class FluxEvaluationRequest extends BaseRequest
{
    protected array $nombres = ['taux_financier', 'taux_economique'];

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        if (is_array($this->input('flux'))) {
            $this->merge(['flux' => array_map(function ($l) {
                foreach (AnalyseFinanciere::COLONNES as $c) {
                    if (is_array($l) && isset($l[$c])) {
                        $l[$c] = $l[$c] === '' ? 0 : Nombre::lire($l[$c]);
                    }
                }

                return $l;
            }, $this->input('flux'))]);
        }
    }

    public function rules(): array
    {
        $regles = [
            'taux_financier' => ['required', 'numeric', 'min:0', 'max:100'],
            'taux_economique' => ['required', 'numeric', 'min:0', 'max:100'],
            'flux' => ['present', 'array', 'max:61'],
            'flux.*.annee' => ['required', 'integer', 'min:0', 'max:60', 'distinct'],
        ];
        foreach (AnalyseFinanciere::COLONNES as $c) {
            $regles["flux.*.$c"] = ['nullable', 'numeric', 'between:-999999999999999,999999999999999'];
        }

        return $regles;
    }
}
