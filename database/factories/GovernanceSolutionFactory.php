<?php

namespace Database\Factories;

use App\Models\GovernanceSolution;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GovernanceSolution> */
class GovernanceSolutionFactory extends Factory
{
    protected $model = GovernanceSolution::class;

    public function definition(): array
    {
        return [
            'governance_probleme_id' => \App\Models\GovernanceProbleme::factory(),
            'libelle' => fake()->sentence(10),
        ];
    }
}
