<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Role> */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition(): array
    {
        return [
            'name' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'label' => Str::limit(fake()->sentence(3), 255, ''),
            'description' => fake()->sentence(10),
            'is_system' => fake()->boolean(),
        ];
    }
}
