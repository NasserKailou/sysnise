<?php

namespace Database\Factories;

use App\Models\TypeProduit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<TypeProduit> */
class TypeProduitFactory extends Factory
{
    protected $model = TypeProduit::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
