<?php

namespace Database\Factories;

use App\Models\InstitutionTutelle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<InstitutionTutelle> */
class InstitutionTutelleFactory extends Factory
{
    protected $model = InstitutionTutelle::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
