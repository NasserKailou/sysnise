<?php

namespace Database\Factories;

use App\Models\CadreMesureResultat;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CadreMesureResultat> */
class CadreMesureResultatFactory extends Factory
{
    protected $model = CadreMesureResultat::class;

    public function definition(): array
    {
        return [
            'indicateur_id' => \App\Models\Indicateur::factory(),
            'cadre_logique_id' => \App\Models\CadreLogique::factory(),
        ];
    }
}
