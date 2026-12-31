<?php

namespace Database\Factories;

use App\Models\PopulationCible;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<PopulationCible> */
class PopulationCibleFactory extends Factory
{
    protected $model = PopulationCible::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
