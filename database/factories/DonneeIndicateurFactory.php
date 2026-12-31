<?php

namespace Database\Factories;

use App\Models\DonneeIndicateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<DonneeIndicateur> */
class DonneeIndicateurFactory extends Factory
{
    protected $model = DonneeIndicateur::class;

    public function definition(): array
    {
        return [
            'nature_donnee_id' => \App\Models\NatureDonnee::factory(),
            'indicateur_id' => \App\Models\Indicateur::factory(),
            'zone_id' => \App\Models\Zone::factory(),
            'periode_id' => \App\Models\Periode::factory(),
            'source_indicateur_id' => \App\Models\SourceIndicateur::factory(),
            'unite_indicateur_id' => \App\Models\UniteIndicateur::factory(),
            'commentaire_valeur_indicateur_id' => \App\Models\CommentaireValeurIndicateur::factory(),
            'valeur' => fake()->randomFloat(2, 0, 1000),
            'statut' => Str::limit(fake()->sentence(3), 50, ''),
            'commentaire_rejet' => fake()->sentence(10),
        ];
    }
}
