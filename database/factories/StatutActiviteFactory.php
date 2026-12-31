<?php

namespace Database\Factories;

use App\Models\StatutActivite;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<StatutActivite> */
class StatutActiviteFactory extends Factory
{
    protected $model = StatutActivite::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
