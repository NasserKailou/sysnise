<?php

namespace Database\Factories;

use App\Models\EtudeDisponible;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<EtudeDisponible> */
class EtudeDisponibleFactory extends Factory
{
    protected $model = EtudeDisponible::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'etude_id' => \App\Models\Etude::factory(),
            'fichier' => Str::limit(fake()->sentence(3), 255, ''),
        ];
    }
}
