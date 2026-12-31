<?php

namespace Database\Factories;

use App\Models\Indicateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** @extends Factory<Indicateur> */
class IndicateurFactory extends Factory
{
    protected $model = Indicateur::class;

    public function definition(): array
    {
        return [
            'code' => Str::limit(fake()->unique()->bothify('??-####'), 255, ''),
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'type_indicateur_id' => fn () => DB::table('type_indicateurs')->value('id') ?? DB::table('type_indicateurs')->insertGetId(['intitule' => 'Test']),
            'definition' => Str::limit(fake()->sentence(3), 255, ''),
            'donnees_requises' => Str::limit(fake()->sentence(3), 255, ''),
            'methode_calcul' => Str::limit(fake()->sentence(3), 255, ''),
            'methode_collecte' => Str::limit(fake()->sentence(3), 255, ''),
            'source' => Str::limit(fake()->sentence(3), 255, ''),
            'commentaire_limite' => Str::limit(fake()->sentence(3), 255, ''),
            'niveau_desagregation' => Str::limit(fake()->sentence(3), 255, ''),
            'periodicite' => Str::limit(fake()->sentence(3), 255, ''),
            'unite' => Str::limit(fake()->sentence(3), 255, ''),
            'echelle' => Str::limit(fake()->sentence(3), 255, ''),
            'lien_avec_cadre_developpement' => Str::limit(fake()->sentence(3), 255, ''),
        ];
    }
}
