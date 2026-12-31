<?php

namespace Database\Factories;

use App\Models\Secteur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Secteur> */
class SecteurFactory extends Factory
{
    protected $model = Secteur::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
