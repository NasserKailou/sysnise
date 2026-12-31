<?php

namespace Database\Factories;

use App\Models\ProduitLivrable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<ProduitLivrable> */
class ProduitLivrableFactory extends Factory
{
    protected $model = ProduitLivrable::class;

    public function definition(): array
    {
        return [
            'cadre_logique_id' => \App\Models\CadreLogique::factory(),
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'annee_debut_prevu' => fake()->numberBetween(2022, 2030),
            'annee_fin_prevu' => fake()->numberBetween(2022, 2030),
            'duree_travaux' => fake()->numberBetween(1, 100),
            'cout_prevu' => fake()->numberBetween(1000, 1000000),
            'responsable' => Str::limit(fake()->sentence(3), 255, ''),
            'contact_responsable' => Str::limit(fake()->sentence(3), 255, ''),
            'statut_produit_id' => \App\Models\StatutProduit::factory(),
            'description' => Str::limit(fake()->sentence(3), 255, ''),
            'date_debut_realisation' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_fin_realisation' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'cout_realisation' => fake()->numberBetween(1000, 1000000),
            'latitude' => fake()->latitude(11, 23),
            'longitude' => fake()->longitude(0, 16),
            'type_produit_id' => \App\Models\TypeProduit::factory(),
        ];
    }
}
