<?php

namespace Database\Factories;

use App\Models\Evaluation;
use App\Models\EvaluationFlux;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvaluationFlux> */
class EvaluationFluxFactory extends Factory
{
    protected $model = EvaluationFlux::class;

    public function definition(): array
    {
        return [
            'evaluation_id' => Evaluation::factory(),
            'annee' => 0,
            'investissement' => fake()->numberBetween(1000, 100000),
        ];
    }
}
