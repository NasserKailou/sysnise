<?php

namespace App\Http\Requests;

use App\Support\Regle;

class EtudeEnvisageeRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'etude_id' => ['required', 'integer', Regle::existe('etudes')],
            'source_financement_id' => ['required', 'integer', Regle::existe('source_financements')],
        ];
    }
}
