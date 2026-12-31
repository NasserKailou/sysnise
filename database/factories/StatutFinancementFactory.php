<?php

namespace Database\Factories;

use App\Models\StatutFinancement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<StatutFinancement> */
class StatutFinancementFactory extends Factory
{
    protected $model = StatutFinancement::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
