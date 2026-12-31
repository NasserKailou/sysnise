<?php

namespace Database\Factories;

use App\Models\GovernanceAuditRecommandation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GovernanceAuditRecommandation> */
class GovernanceAuditRecommandationFactory extends Factory
{
    protected $model = GovernanceAuditRecommandation::class;

    public function definition(): array
    {
        return [
            'governance_audit_exercice_id' => \App\Models\GovernanceAuditExercice::factory(),
            'libelle' => fake()->sentence(10),
            'est_realisee' => fake()->boolean(),
        ];
    }
}
