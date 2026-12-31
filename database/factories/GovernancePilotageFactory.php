<?php

namespace Database\Factories;

use App\Models\GovernancePilotage;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GovernancePilotage> */
class GovernancePilotageFactory extends Factory
{
    protected $model = GovernancePilotage::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'dispose_organe_pilotage' => fake()->boolean(),
            'nombre_sessions_prevues' => fake()->numberBetween(1, 100),
            'nombre_sessions_tenues' => fake()->numberBetween(1, 100),
        ];
    }
}
