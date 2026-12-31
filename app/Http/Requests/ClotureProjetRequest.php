<?php

namespace App\Http\Requests;



class ClotureProjetRequest extends BaseRequest
{
    protected array $nombres = ['cout_effectif'];

    public function rules(): array
    {
        // Les rapports sont obligatoires à la création, facultatifs en modification
        $fichier = [$this->route('clotureProjet') ? 'nullable' : 'required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt', 'max:20480'];

        return [
            'cout_effectif' => ['required', 'numeric', 'min:0', 'max:999999999999999'],
            'date_debut_effectif' => ['required', 'date'],
            'date_fin_effectif' => ['required', 'date', 'after_or_equal:date_debut_effectif'],
            'duree_effectif' => ['required', 'integer', 'min:0'],
            'rapport_achevement' => $fichier,
            'conclusion_rapport_achevement' => ['nullable', 'string', 'max:5000'],
            'date_rapport_achevement' => ['nullable', 'date'],
            'rapport_cloture' => $fichier,
            'conclusion_rapport_cloture' => ['nullable', 'string', 'max:5000'],
            'date_rapport_cloture' => ['required', 'date'],
            'date_fermeture_comptes' => ['required', 'date'],
            'reference_document_fermeture_comptes' => ['required', 'string', 'max:255'],
        ];
    }
}
