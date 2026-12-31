<?php

namespace Database\Factories;

use App\Models\Composante;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Composante> */
class ComposanteFactory extends Factory
{
    protected $model = Composante::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'composante_id' => null,
            'projet_id' => \App\Models\Projet::factory(),
            'niveau' => 1,
        ];
    }
}
