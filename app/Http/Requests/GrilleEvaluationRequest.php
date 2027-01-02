<?php

namespace App\Http\Requests;

use App\Models\EvaluationGrille;
use Illuminate\Validation\Rule;

class GrilleEvaluationRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'intitule' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'type_objet' => ['required', Rule::in(array_keys(EvaluationGrille::TYPES))],
            'phase' => ['required', Rule::in(array_keys(EvaluationGrille::PHASES))],
            'source' => ['nullable', 'string', 'max:255'],
            'analyse_financiere' => ['boolean'],
        ];
    }
}
