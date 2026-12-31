<?php

namespace Database\Factories;

use App\Models\GovernancePilotageRecommandation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GovernancePilotageRecommandation> */
class GovernancePilotageRecommandationFactory extends Factory
{
    protected $model = GovernancePilotageRecommandation::class;

    public function definition(): array
    {
        return [
            'governance_pilotage_session_id' => \App\Models\GovernancePilotageSession::factory(),
            'libelle' => fake()->sentence(10),
            'est_realisee' => fake()->boolean(),
        ];
    }
}
