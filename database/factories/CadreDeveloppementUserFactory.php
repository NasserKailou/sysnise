<?php

namespace Database\Factories;

use App\Models\CadreDeveloppementUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CadreDeveloppementUser> */
class CadreDeveloppementUserFactory extends Factory
{
    protected $model = CadreDeveloppementUser::class;

    public function definition(): array
    {
        return [
            'cadre_developpement' => \App\Models\CadreDeveloppement::factory(),
            'userr' => \App\Models\User::factory(),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
