<?php

namespace Database\Factories;

use App\Models\ApiToken;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<ApiToken> */
class ApiTokenFactory extends Factory
{
    protected $model = ApiToken::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'appareil' => Str::limit(fake()->sentence(3), 120, ''),
            'empreinte' => Str::limit(fake()->sentence(3), 64, ''),
            'dernier_usage' => fake()->dateTimeBetween('-1 year'),
            'expire_le' => fake()->dateTimeBetween('-1 year'),
        ];
    }
}
