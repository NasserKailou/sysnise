<?php

namespace Database\Factories;

use App\Models\PieceJointeProjet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<PieceJointeProjet> */
class PieceJointeProjetFactory extends Factory
{
    protected $model = PieceJointeProjet::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'fichier' => Str::limit(fake()->sentence(3), 255, ''),
            'projet_id' => \App\Models\Projet::factory(),
        ];
    }
}
