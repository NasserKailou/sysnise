<?php

namespace Database\Factories;

use App\Models\ProjetFinancementAdditionnel;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProjetFinancementAdditionnel> */
class ProjetFinancementAdditionnelFactory extends Factory
{
    protected $model = ProjetFinancementAdditionnel::class;

    public function definition(): array
    {
        return [
            'projet_id' => \App\Models\Projet::factory(),
            'cout' => fake()->randomFloat(2, 0, 1000000),
            'cout_devise' => fake()->randomFloat(2, 0, 1000000),
            'devise_id' => \App\Models\Devise::factory(),
        ];
    }
}
