<?php

namespace Database\Factories;

use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Projet> */
class ProjetFactory extends Factory
{
    protected $model = Projet::class;

    public function definition(): array
    {
        return [
            'sigle' => Str::limit(fake()->sentence(3), 255, ''),
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'statut_projet_id' => \App\Models\StatutProjet::factory(),
            'priorite_id' => \App\Models\Priorite::factory(),
            'institution_tutelle_id' => \App\Models\InstitutionTutelle::factory(),
            'contact' => Str::limit(fake()->sentence(3), 255, ''),
            'annee_demarrage' => fake()->numberBetween(2022, 2030),
            'date_debut_prevue' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_fin_prevue' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_approbation' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_signature' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_mise_en_vigueur' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_debut_effective' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_fin_effective' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'duree' => fake()->numberBetween(1, 100),
            'cout' => fake()->randomFloat(2, 0, 1000),
            'cout_devise' => fake()->randomFloat(2, 0, 1000),
            'devise_id' => \App\Models\Devise::factory(),
            'date_prorogation' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'date_cloture_prorogation' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
            'duree_prorogation' => fake()->numberBetween(1, 100),
            'projet_id' => null,
            'cadre_developpement_id' => \App\Models\CadreDeveloppement::factory(),
            'user_id' => \App\Models\User::factory(),
            'dispose_organe_pilotage' => fake()->boolean(),
            'a_audit_regulier' => fake()->boolean(),
            'problemes_rencontres' => fake()->sentence(10),
            'solutions_proposees' => fake()->sentence(10),
            'recommandations' => fake()->sentence(10),
            'rapport_rempli_par' => Str::limit(fake()->sentence(3), 255, ''),
            'rapport_date_remplissage' => fake()->dateTimeBetween('-2 years', '+2 years')->format('Y-m-d'),
        ];
    }
}
