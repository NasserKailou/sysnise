<?php

namespace Database\Factories;

use App\Models\GovernancePilotageSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GovernancePilotageSession> */
class GovernancePilotageSessionFactory extends Factory
{
    protected $model = GovernancePilotageSession::class;

    public function definition(): array
    {
        return [
            'governance_pilotage_id' => \App\Models\GovernancePilotage::factory(),
            'date_session' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
        ];
    }
}
