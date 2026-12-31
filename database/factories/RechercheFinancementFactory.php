<?php

namespace Database\Factories;

use App\Models\RechercheFinancement;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<RechercheFinancement> */
class RechercheFinancementFactory extends Factory
{
    protected $model = RechercheFinancement::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'source_financement_id' => \App\Models\SourceFinancement::factory(),
            'bailleur_id' => \App\Models\Bailleur::factory(),
            'statut_financement_id' => \App\Models\StatutFinancement::factory(),
            'nature_financement_id' => \App\Models\NatureFinancement::factory(),
            'montant' => fake()->randomFloat(2, 0, 1000000),
        ];
    }
}
