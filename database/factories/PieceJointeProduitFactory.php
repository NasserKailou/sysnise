<?php

namespace Database\Factories;

use App\Models\PieceJointeProduit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<PieceJointeProduit> */
class PieceJointeProduitFactory extends Factory
{
    protected $model = PieceJointeProduit::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'fichier' => Str::limit(fake()->sentence(3), 255, ''),
            'produit_id' => \App\Models\ProduitLivrable::factory(),
        ];
    }
}
