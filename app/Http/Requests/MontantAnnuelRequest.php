<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class MontantAnnuelRequest extends BaseRequest
{
    protected array $nombres = ['montant'];

    /** « annee » et « montant » : budgets des projets et montants des cadres. */
    public function rules(): array
    {
        return [
            'annee' => ['required', 'integer', 'between:1960,2100'],
            'montant' => ['required', 'numeric', 'min:0', 'max:999999999999999'],
        ];
    }
}
