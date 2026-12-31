<?php

namespace Database\Factories;

use App\Models\PieceJointe;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<PieceJointe> */
class PieceJointeFactory extends Factory
{
    protected $model = PieceJointe::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'fichier' => Str::limit(fake()->sentence(3), 255, ''),
            'cadre_developpement_id' => \App\Models\CadreDeveloppement::factory(),
        ];
    }
}
