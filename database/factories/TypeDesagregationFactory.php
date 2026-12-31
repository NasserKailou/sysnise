<?php

namespace Database\Factories;

use App\Models\TypeDesagregation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<TypeDesagregation> */
class TypeDesagregationFactory extends Factory
{
    protected $model = TypeDesagregation::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
