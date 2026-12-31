<?php

namespace Database\Factories;

use App\Models\ProjetPlanFinancement;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProjetPlanFinancement> */
class ProjetPlanFinancementFactory extends Factory
{
    protected $model = ProjetPlanFinancement::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'composante_id' => \App\Models\Composante::factory(),
            'source_financement_id' => \App\Models\SourceFinancement::factory(),
            'bailleur_id' => \App\Models\Bailleur::factory(),
            'statut_financement_id' => \App\Models\StatutFinancement::factory(),
            'nature_financement_id' => \App\Models\NatureFinancement::factory(),
            'categorie_depense_id' => \App\Models\CategorieDepense::factory(),
            'montant' => fake()->randomFloat(2, 0, 1000000),
        ];
    }
}
