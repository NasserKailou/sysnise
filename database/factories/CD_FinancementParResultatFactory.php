<?php

namespace Database\Factories;

use App\Models\CD_FinancementParResultat;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CD_FinancementParResultat> */
class CD_FinancementParResultatFactory extends Factory
{
    protected $model = CD_FinancementParResultat::class;

    public function definition(): array
    {
        return [
            'cadre_developpement_id' => \App\Models\CadreDeveloppement::factory(),
            'cadre_logique_id' => \App\Models\CadreLogique::factory(),
            'montant' => fake()->randomFloat(2, 0, 1000000),
        ];
    }
}
