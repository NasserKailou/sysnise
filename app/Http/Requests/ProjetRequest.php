<?php

namespace App\Http\Requests;

use App\Support\Regle;

class ProjetRequest extends BaseRequest
{
    protected array $nombres = ['cout', 'cout_devise'];

    public function rules(): array
    {
        return [
            'sigle' => ['required', 'string', 'max:255'],
            'intitule' => ['required', 'string', 'max:255'],
            'statut_projet_id' => ['nullable', 'integer', Regle::existe('statut_projets')],
            'priorite_id' => ['nullable', 'integer', Regle::existe('priorites')],
            'institution_tutelle_id' => ['nullable', 'integer', Regle::existe('institution_tutelles')],
            'contact' => ['nullable', 'string', 'max:255'],
            'annee_demarrage' => ['nullable', 'integer', 'between:1960,2100'],
            'date_debut_prevue' => ['nullable', 'date'],
            'date_fin_prevue' => ['nullable', 'date', 'after_or_equal:date_debut_prevue'],
            'date_approbation' => ['nullable', 'date'],
            'date_signature' => ['nullable', 'date'],
            'date_mise_en_vigueur' => ['nullable', 'date'],
            'date_debut_effective' => ['nullable', 'date'],
            'date_fin_effective' => ['nullable', 'date', 'after_or_equal:date_debut_effective'],
            'duree' => ['nullable', 'integer', 'min:0', 'max:600'],
            'cout' => ['nullable', 'numeric', 'min:0', 'max:999999999999999'],
            'cout_devise' => ['nullable', 'numeric', 'min:0', 'max:999999999999999'],
            'devise_id' => ['nullable', 'integer', Regle::existe('devises')],
            'date_prorogation' => ['nullable', 'date'],
            'date_cloture_prorogation' => ['nullable', 'date'],
            'duree_prorogation' => ['nullable', 'integer', 'min:0', 'max:600'],
            'projet_id' => ['nullable', 'integer', Regle::existe('projets')],
            'zone_ids' => ['nullable', 'string', 'regex:/^\d*(,\d+)*,?$/'],
            'secteur_ids' => ['nullable', 'string', 'regex:/^\d*(,\d+)*,?$/'],
            'bailleur_ids' => ['nullable', 'string', 'regex:/^\d*(,\d+)*,?$/'],
            'chaine_logique_ids' => ['nullable', 'string', 'regex:/^\d*(,\d+)*,?$/'],
        ];
    }
}
