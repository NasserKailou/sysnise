<?php

namespace App\Http\Requests;

use App\Support\Regle;

class CadreDeveloppementRequest extends BaseRequest
{
    protected array $nombres = ['cout_total_financement'];

    public function rules(): array
    {
        return [
            'intitule' => ['required', 'string', 'max:255'],
            'structure_responsable' => ['nullable', 'string', 'max:255'],
            'annee_debut' => ['nullable', 'integer', 'between:1960,2100'],
            'annee_fin' => ['nullable', 'integer', 'between:1960,2100', 'gte:annee_debut'],
            'description' => ['nullable', 'string', 'max:5000'],
            'cout_total_financement' => ['nullable', 'numeric', 'min:0'],
            'cadre_developpement_id' => ['nullable', 'integer', Regle::existe('cadre_developpements')],
            'chaine_logique_ids' => ['nullable', 'string', 'regex:/^\d*(,\d+)*,?$/'],
        ];
    }
}
