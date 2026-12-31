<?php

namespace Database\Factories;

use App\Models\UniteIndicateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<UniteIndicateur> */
class UniteIndicateurFactory extends Factory
{
    protected $model = UniteIndicateur::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
