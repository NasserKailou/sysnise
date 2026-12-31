<?php

namespace Database\Factories;

use App\Models\StatutProjet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<StatutProjet> */
class StatutProjetFactory extends Factory
{
    protected $model = StatutProjet::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
