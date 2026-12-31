<?php

namespace Database\Factories;

use App\Models\SourceIndicateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<SourceIndicateur> */
class SourceIndicateurFactory extends Factory
{
    protected $model = SourceIndicateur::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
