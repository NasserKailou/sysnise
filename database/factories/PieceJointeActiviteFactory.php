<?php

namespace Database\Factories;

use App\Models\PieceJointeActivite;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<PieceJointeActivite> */
class PieceJointeActiviteFactory extends Factory
{
    protected $model = PieceJointeActivite::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'fichier' => Str::limit(fake()->sentence(3), 255, ''),
            'activite_id' => \App\Models\Activite::factory(),
        ];
    }
}
