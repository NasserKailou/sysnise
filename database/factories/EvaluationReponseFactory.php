<?php

namespace Database\Factories;

use App\Models\Evaluation;
use App\Models\EvaluationCritere;
use App\Models\EvaluationReponse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvaluationReponse> */
class EvaluationReponseFactory extends Factory
{
    protected $model = EvaluationReponse::class;

    public function definition(): array
    {
        return [
            'evaluation_id' => Evaluation::factory(),
            'critere_id' => EvaluationCritere::factory(),
            'note' => 1,
        ];
    }
}
