<?php

namespace App\Http\Requests;



class HypotheseRisqueRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'hypothese' => ['required_without:risque', 'nullable', 'string', 'max:255'],
            'risque' => ['nullable', 'string', 'max:255'],
        ];
    }
}
