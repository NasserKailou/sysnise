<?php

namespace Database\Factories;

use App\Models\OrientationCadreDeveloppement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<OrientationCadreDeveloppement> */
class OrientationCadreDeveloppementFactory extends Factory
{
    protected $model = OrientationCadreDeveloppement::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'cadre_developpement_id' => \App\Models\CadreDeveloppement::factory(),
            'cadre_logique_id' => \App\Models\CadreLogique::factory(),
        ];
    }
}
