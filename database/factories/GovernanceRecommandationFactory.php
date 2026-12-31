<?php

namespace Database\Factories;

use App\Models\GovernanceRecommandation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<GovernanceRecommandation> */
class GovernanceRecommandationFactory extends Factory
{
    protected $model = GovernanceRecommandation::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'destinataire' => Str::limit(fake()->sentence(3), 255, ''),
            'libelle' => fake()->sentence(10),
        ];
    }
}
