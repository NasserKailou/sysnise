<?php

namespace Database\Factories;

use App\Models\GovernanceAudit;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GovernanceAudit> */
class GovernanceAuditFactory extends Factory
{
    protected $model = GovernanceAudit::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'comptes_audites' => fake()->boolean(),
            'nombre_audits_realises' => fake()->numberBetween(1, 100),
            'commentaire' => fake()->sentence(10),
        ];
    }
}
