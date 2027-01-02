<?php

namespace Database\Factories;

use App\Models\EvaluationClasse;
use App\Models\EvaluationGrille;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EvaluationClasse> */
class EvaluationClasseFactory extends Factory
{
    protected $model = EvaluationClasse::class;

    public function definition(): array
    {
        return [
            'grille_id' => EvaluationGrille::factory(),
            'code' => 'TS',
            'libelle' => 'Très satisfaisante',
            'seuil_min' => 85,
            'couleur' => '#0a8a22',
        ];
    }
}
