<?php

namespace Database\Factories;

use App\Models\DonneeIndicateurDesagregation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DonneeIndicateurDesagregation> */
class DonneeIndicateurDesagregationFactory extends Factory
{
    protected $model = DonneeIndicateurDesagregation::class;

    public function definition(): array
    {
        return [
            'donnee_indicateur_id' => \App\Models\DonneeIndicateur::factory(),
            'desagregation_id' => \App\Models\Desagregation::factory(),
        ];
    }
}
