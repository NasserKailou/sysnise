<?php

namespace Database\Factories;

use App\Models\Etude;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Etude> */
class EtudeFactory extends Factory
{
    protected $model = Etude::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
