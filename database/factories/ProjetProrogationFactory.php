<?php

namespace Database\Factories;

use App\Models\ProjetProrogation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProjetProrogation> */
class ProjetProrogationFactory extends Factory
{
    protected $model = ProjetProrogation::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'date_prorogation' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
        ];
    }
}
