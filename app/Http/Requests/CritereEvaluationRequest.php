<?php

namespace App\Http\Requests;

use App\Models\EvaluationCritere;
use App\Support\Nombre;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CritereEvaluationRequest extends BaseRequest
{
    protected array $nombres = ['points_max'];

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        if (is_array($this->input('modalites'))) {
            $this->merge(['modalites' => array_map(fn ($m) => is_array($m) && isset($m['points'])
                ? ['points' => Nombre::lire($m['points'])] + $m : $m, $this->input('modalites'))]);
        }
    }

    public function rules(): array
    {
        return [
            'intitule' => ['required', 'string', 'max:500'],
            'aide' => ['nullable', 'string', 'max:3000'],
            'type_reponse' => ['required', Rule::in(['choix', 'note'])],
            'points_max' => ['required', 'numeric', 'min:0', 'max:1000'],
            'eliminatoire' => ['boolean'],
            'justification_obligatoire' => ['boolean'],
            'regle_auto' => ['nullable', Rule::in(array_keys(EvaluationCritere::REGLES))],
            'modalites' => ['array', 'max:12', 'required_if:type_reponse,choix'],
            'modalites.*.id' => ['nullable', 'integer'],
            'modalites.*.libelle' => ['required', 'string', 'max:255'],
            'modalites.*.points' => ['required', 'numeric', 'min:0'],
            'modalites.*.non_concerne' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($this->input('type_reponse') !== 'choix') {
                return;
            }
            $modalites = (array) $this->input('modalites');
            if (count(array_filter($modalites, fn ($m) => empty($m['non_concerne']))) < 2) {
                $v->errors()->add('modalites', 'Prévoyez au moins deux modalités de réponse notées.');
            }
            foreach ($modalites as $m) {
                if (is_numeric($m['points'] ?? null) && (float) $m['points'] > (float) $this->input('points_max')) {
                    $v->errors()->add('modalites', 'Une modalité ne peut pas valoir plus que le maximum du critère.');

                    return;
                }
            }
        });
    }

    public function messages(): array
    {
        return ['modalites.required_if' => 'Ajoutez les modalités de réponse.'];
    }
}
