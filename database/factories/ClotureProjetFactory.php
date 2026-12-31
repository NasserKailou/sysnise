<?php

namespace Database\Factories;

use App\Models\ClotureProjet;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ClotureProjet> */
class ClotureProjetFactory extends Factory
{
    protected $model = ClotureProjet::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'cout_effectif' => fake()->randomFloat(2, 0, 1000),
            'date_debut_effectif' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_fin_effectif' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'duree_effectif' => fake()->numberBetween(1, 100),
            'rapport_achevement' => fake()->sentence(10),
            'conclusion_rapport_achevement' => fake()->sentence(10),
            'date_rapport_achevement' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'rapport_cloture' => fake()->sentence(10),
            'conclusion_rapport_cloture' => fake()->sentence(10),
            'date_rapport_cloture' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_fermeture_comptes' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'reference_document_fermeture_comptes' => fake()->sentence(10),
        ];
    }
}
