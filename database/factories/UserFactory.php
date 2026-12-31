<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make(Str::random(32)),
            'institution_tutelle_id' => \App\Models\InstitutionTutelle::factory(),
        ];
    }
}
