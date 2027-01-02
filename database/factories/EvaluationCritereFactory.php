<?php

namespace Database\Factories;

use App\Models\EvaluationCritere;
use App\Models\EvaluationRubrique;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvaluationCritere> */
class EvaluationCritereFactory extends Factory
{
    protected $model = EvaluationCritere::class;

    public function definition(): array
    {
        return [
            'rubrique_id' => EvaluationRubrique::factory(),
            'intitule' => ucfirst(fake()->sentence()),
            'type_reponse' => 'note',
            'points_max' => 2,
            'ordre' => 1,
        ];
    }
}
