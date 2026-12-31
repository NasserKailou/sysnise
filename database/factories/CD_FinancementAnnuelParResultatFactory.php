<?php

namespace Database\Factories;

use App\Models\CD_FinancementAnnuelParResultat;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/** @extends Factory<CD_FinancementAnnuelParResultat> */
class CD_FinancementAnnuelParResultatFactory extends Factory
{
    protected $model = CD_FinancementAnnuelParResultat::class;

    public function definition(): array
    {
        return [
            'plan_financement_id' => \App\Models\CD_FinancementParResultat::factory(),
            'annee' => fake()->numberBetween(2022, 2030),
            'statut_montant_financement_id' => fn () => DB::table('statut_montant_financements')->value('id') ?? DB::table('statut_montant_financements')->insertGetId(['intitule' => 'Test']),
            'montant' => fake()->randomFloat(2, 0, 1000000),
        ];
    }
}
