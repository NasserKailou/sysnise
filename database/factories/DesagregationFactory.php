<?php

namespace Database\Factories;

use App\Models\Desagregation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Desagregation> */
class DesagregationFactory extends Factory
{
    protected $model = Desagregation::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'type_desagregation_id' => \App\Models\TypeDesagregation::factory(),
        ];
    }
}
