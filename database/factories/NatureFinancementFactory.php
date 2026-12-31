<?php

namespace Database\Factories;

use App\Models\NatureFinancement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<NatureFinancement> */
class NatureFinancementFactory extends Factory
{
    protected $model = NatureFinancement::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
