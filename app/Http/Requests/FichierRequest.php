<?php

namespace App\Http\Requests;



class FichierRequest extends BaseRequest
{
    /** Pièces jointes : types de fichiers autorisés et taille maximale (20 Mo). */
    public function rules(): array
    {
        return [
            'intitule' => ['required', 'string', 'max:255'],
            'fichier' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,odt,ods,csv,jpg,jpeg,png', 'max:20480'],
        ];
    }
}
