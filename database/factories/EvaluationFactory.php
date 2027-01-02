<?php

namespace Database\Factories;

use App\Models\Evaluation;
use App\Models\EvaluationGrille;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Evaluation> */
class EvaluationFactory extends Factory
{
    protected $model = Evaluation::class;

    public function definition(): array
    {
        return [
            'grille_id' => EvaluationGrille::factory(),
            'projet_id' => Projet::factory(),
            'intitule' => ucfirst(fake()->words(4, true)),
            'date_evaluation' => now()->toDateString(),
            'statut' => 'brouillon',
        ];
    }
}
