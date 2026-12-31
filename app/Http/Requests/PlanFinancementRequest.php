<?php

namespace App\Http\Requests;

use App\Support\Regle;

class PlanFinancementRequest extends BaseRequest
{
    protected array $nombres = ['montant'];

    public function rules(): array
    {
        return [
            'composante_ids' => ['required', 'integer', Regle::existe('composantes')],
            'bailleur_id' => ['required', 'integer', Regle::existe('bailleurs')],
            'source_financement_id' => ['required', 'integer', Regle::existe('source_financements')],
            'statut_financement_id' => ['required', 'integer', Regle::existe('statut_financements')],
            'nature_financement_id' => ['required', 'integer', Regle::existe('nature_financements')],
            'categorie_depense_id' => ['required', 'integer', Regle::existe('categorie_depenses')],
            'montant' => ['required', 'numeric', 'min:0', 'max:999999999999999'],
        ];
    }

    public function messages(): array
    {
        return ['composante_ids.integer' => 'Choisissez une seule composante.'];
    }
}
