<?php

namespace Database\Factories;

use App\Models\TypeActivite;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<TypeActivite> */
class TypeActiviteFactory extends Factory
{
    protected $model = TypeActivite::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
