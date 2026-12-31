<?php

namespace Database\Factories;

use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Zone> */
class ZoneFactory extends Factory
{
    protected $model = Zone::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
            'code' => Str::limit(fake()->unique()->bothify('??-####'), 255, ''),
            'latitude' => fake()->latitude(11, 23),
            'longitude' => fake()->longitude(0, 16),
            'zone_id' => null,
            'niveau' => 1,
        ];
    }
}
