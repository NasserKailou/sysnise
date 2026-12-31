<?php

namespace Database\Factories;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Permission> */
class PermissionFactory extends Factory
{
    protected $model = Permission::class;

    public function definition(): array
    {
        return [
            'name' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'label' => Str::limit(fake()->sentence(3), 255, ''),
            'module' => Str::limit(fake()->sentence(3), 191, ''),
            'description' => fake()->sentence(10),
            'is_system' => fake()->boolean(),
            'is_auto' => fake()->boolean(),
        ];
    }
}
