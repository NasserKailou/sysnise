<?php

namespace Database\Factories;

use App\Models\StatutProduit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<StatutProduit> */
class StatutProduitFactory extends Factory
{
    protected $model = StatutProduit::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
