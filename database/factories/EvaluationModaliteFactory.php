<?php

namespace Database\Factories;

use App\Models\EvaluationCritere;
use App\Models\EvaluationModalite;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvaluationModalite> */
class EvaluationModaliteFactory extends Factory
{
    protected $model = EvaluationModalite::class;

    public function definition(): array
    {
        return [
            'critere_id' => EvaluationCritere::factory(),
            'libelle' => 'Oui',
            'points' => 1,
            'ordre' => 1,
        ];
    }
}
