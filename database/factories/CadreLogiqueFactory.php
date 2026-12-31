<?php

namespace Database\Factories;

use App\Models\CadreLogique;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<CadreLogique> */
class CadreLogiqueFactory extends Factory
{
    protected $model = CadreLogique::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'niveau' => 1,
            'cadre_logique_id' => null,
        ];
    }
}
