<?php

namespace App\Http\Requests;

use App\Support\Regle;

class RechercheFinancementRequest extends BaseRequest
{
    protected array $nombres = ['montant'];

    public function rules(): array
    {
        return [
            'bailleur_id' => ['required', 'integer', Regle::existe('bailleurs')],
            'source_financement_id' => ['required', 'integer', Regle::existe('source_financements')],
            'statut_financement_id' => ['required', 'integer', Regle::existe('statut_financements')],
            'nature_financement_id' => ['required', 'integer', Regle::existe('nature_financements')],
            'montant' => ['required', 'numeric', 'min:0', 'max:999999999999999'],
        ];
    }
}
