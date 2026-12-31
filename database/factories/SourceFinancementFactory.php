<?php

namespace Database\Factories;

use App\Models\SourceFinancement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<SourceFinancement> */
class SourceFinancementFactory extends Factory
{
    protected $model = SourceFinancement::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
