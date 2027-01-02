<?php

namespace Database\Factories;

use App\Models\EvaluationGrille;
use App\Models\EvaluationRubrique;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvaluationRubrique> */
class EvaluationRubriqueFactory extends Factory
{
    protected $model = EvaluationRubrique::class;

    public function definition(): array
    {
        return [
            'grille_id' => EvaluationGrille::factory(),
            'intitule' => ucfirst(fake()->words(3, true)),
            'ordre' => 1,
        ];
    }
}
