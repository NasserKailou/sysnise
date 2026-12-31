<?php

namespace Database\Factories;

use App\Models\GovernanceProbleme;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GovernanceProbleme> */
class GovernanceProblemeFactory extends Factory
{
    protected $model = GovernanceProbleme::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'libelle' => fake()->sentence(10),
        ];
    }
}
