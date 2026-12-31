<?php

namespace Database\Factories;

use App\Models\ProjetUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProjetUser> */
class ProjetUserFactory extends Factory
{
    protected $model = ProjetUser::class;

    public function definition(): array
    {
        return [
            'projet' => \App\Models\Projet::factory(),
            'userr' => \App\Models\User::factory(),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
