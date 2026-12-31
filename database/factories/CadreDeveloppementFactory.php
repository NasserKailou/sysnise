<?php

namespace Database\Factories;

use App\Models\CadreDeveloppement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** @extends Factory<CadreDeveloppement> */
class CadreDeveloppementFactory extends Factory
{
    protected $model = CadreDeveloppement::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'structure_responsable' => Str::limit(fake()->sentence(3), 255, ''),
            'annee_debut' => fake()->numberBetween(2022, 2030),
            'annee_fin' => fake()->numberBetween(2022, 2030),
            'description' => fake()->sentence(10),
            'cadre_developpement_id' => null,
            'type_cadre_developpement_id' => fn () => DB::table('type_cadre_developpements')->value('id') ?? DB::table('type_cadre_developpements')->insertGetId(['intitule' => 'Test']),
            'user_id' => \App\Models\User::factory(),
            'institution_tutelle_id' => \App\Models\InstitutionTutelle::factory(),
            'cout_total_financement' => fake()->numberBetween(1000, 1000000),
        ];
    }
}
