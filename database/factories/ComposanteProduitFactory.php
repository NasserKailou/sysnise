<?php

namespace Database\Factories;

use App\Models\ComposanteProduit;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ComposanteProduit> */
class ComposanteProduitFactory extends Factory
{
    protected $model = ComposanteProduit::class;

    public function definition(): array
    {
        return [
            'produit_id' => \App\Models\CadreLogique::factory(),
            'composante_id' => \App\Models\Composante::factory(),
        ];
    }
}
