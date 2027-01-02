<?php

namespace Database\Factories;

use App\Models\EvaluationGrille;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvaluationGrille> */
class EvaluationGrilleFactory extends Factory
{
    protected $model = EvaluationGrille::class;

    public function definition(): array
    {
        return [
            'code' => 'TEST-'.fake()->unique()->numberBetween(1, 999999),
            'intitule' => ucfirst(fake()->words(3, true)),
            'type_objet' => 'projet',
            'phase' => 'ex_ante',
            'statut' => 'brouillon',
        ];
    }
}
