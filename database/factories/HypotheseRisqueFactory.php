<?php

namespace Database\Factories;

use App\Models\HypotheseRisque;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<HypotheseRisque> */
class HypotheseRisqueFactory extends Factory
{
    protected $model = HypotheseRisque::class;

    public function definition(): array
    {
        return [
            'cadre_logique_id' => \App\Models\CadreLogique::factory(),
            'hypothese' => fake()->sentence(10),
            'risque' => fake()->sentence(10),
        ];
    }
}
