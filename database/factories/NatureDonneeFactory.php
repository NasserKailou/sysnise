<?php

namespace Database\Factories;

use App\Models\NatureDonnee;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<NatureDonnee> */
class NatureDonneeFactory extends Factory
{
    protected $model = NatureDonnee::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
