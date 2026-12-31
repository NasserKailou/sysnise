<?php

namespace Database\Factories;

use App\Models\ProjetBudgetAnnuel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/** @extends Factory<ProjetBudgetAnnuel> */
class ProjetBudgetAnnuelFactory extends Factory
{
    protected $model = ProjetBudgetAnnuel::class;

    public function definition(): array
    {
        return [
            'plan_financement_id' => \App\Models\ProjetPlanFinancement::factory(),
            'annee' => fake()->numberBetween(2022, 2030),
            'statut_budget_id' => fn () => DB::table('statut_budgets')->value('id') ?? DB::table('statut_budgets')->insertGetId(['intitule' => 'Test']),
            'montant' => fake()->randomFloat(2, 0, 1000000),
        ];
    }
}
