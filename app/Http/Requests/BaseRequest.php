<?php

namespace App\Http\Requests;

use App\Support\Nombre;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Base des FormRequest SysNISE.
 *
 * L'autorisation est gérée par le middleware « route.permission » : authorize()
 * n'a donc pas à être répété dans chaque classe. Les champs listés dans $nombres
 * acceptent « 1 250 000,5 » et sont convertis avant validation.
 */
abstract class BaseRequest extends FormRequest
{
    /** @var list<string> */
    protected array $nombres = [];

    public function authorize(): bool
    {
        return true;
    }

    abstract public function rules(): array;

    protected function prepareForValidation(): void
    {
        foreach ($this->nombres as $champ) {
            if ($this->has($champ)) {
                $this->merge([$champ => Nombre::lire($this->input($champ))]);
            }
        }
    }
}
