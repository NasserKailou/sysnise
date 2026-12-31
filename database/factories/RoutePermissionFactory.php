<?php

namespace Database\Factories;

use App\Models\RoutePermission;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<RoutePermission> */
class RoutePermissionFactory extends Factory
{
    protected $model = RoutePermission::class;

    public function definition(): array
    {
        return [
            'route_key' => Str::limit(fake()->sentence(3), 255, ''),
            'permission_id' => \App\Models\Permission::factory(),
        ];
    }
}
