<?php

namespace Database\Factories;

use App\Models\GovernanceAuditExercice;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<GovernanceAuditExercice> */
class GovernanceAuditExerciceFactory extends Factory
{
    protected $model = GovernanceAuditExercice::class;

    public function definition(): array
    {
        return [
            'governance_audit_id' => \App\Models\GovernanceAudit::factory(),
            'exercice_comptable' => Str::limit(fake()->sentence(3), 255, ''),
            'comptes_certifies_sans_reserves' => fake()->boolean(),
        ];
    }
}
