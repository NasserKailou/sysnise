<?php

namespace Database\Factories;

use App\Models\CD_FinancementParBailleur;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CD_FinancementParBailleur> */
class CD_FinancementParBailleurFactory extends Factory
{
    protected $model = CD_FinancementParBailleur::class;

    public function definition(): array
    {
        return [
            'cadre_developpement_id' => \App\Models\CadreDeveloppement::factory(),
            'bailleur_id' => \App\Models\Bailleur::factory(),
            'montant' => fake()->randomFloat(2, 0, 1000000),
        ];
    }
}
