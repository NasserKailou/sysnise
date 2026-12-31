<?php

namespace Database\Factories;

use App\Models\EtudeEnvisagee;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EtudeEnvisagee> */
class EtudeEnvisageeFactory extends Factory
{
    protected $model = EtudeEnvisagee::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'etude_id' => \App\Models\Etude::factory(),
            'source_financement_id' => \App\Models\SourceFinancement::factory(),
        ];
    }
}
