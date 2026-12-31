<?php

namespace App\Http\Requests;

use App\Support\Regle;

class ProduitRequest extends BaseRequest
{
    protected array $nombres = ['cout_prevu', 'cout_realisation', 'duree_travaux'];

    public function rules(): array
    {
        return [
            'intitule' => ['required', 'string', 'max:255'],
            'annee_debut_prevu' => ['nullable', 'integer', 'between:1960,2100'],
            'annee_fin_prevu' => ['nullable', 'integer', 'between:1960,2100', 'gte:annee_debut_prevu'],
            'duree_travaux' => ['nullable', 'integer', 'min:0'],
            'cout_prevu' => ['nullable', 'integer', 'min:0'],
            'cout_realisation' => ['nullable', 'integer', 'min:0'],
            'responsable' => ['nullable', 'string', 'max:255'],
            'contact_responsable' => ['nullable', 'string', 'max:255'],
            'statut_produit_id' => ['nullable', 'integer', Regle::existe('statut_produits')],
            'type_produit_id' => ['nullable', 'integer', Regle::existe('type_produits')],
            'description' => ['nullable', 'string', 'max:255'],
            'date_debut_realisation' => ['nullable', 'date'],
            'date_fin_realisation' => ['nullable', 'date', 'after_or_equal:date_debut_realisation'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'zone_ids' => ['nullable', 'string', 'regex:/^\d*(,\d+)*,?$/'],
        ];
    }
}
