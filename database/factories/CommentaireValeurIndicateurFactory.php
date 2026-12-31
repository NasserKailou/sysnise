<?php

namespace Database\Factories;

use App\Models\CommentaireValeurIndicateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<CommentaireValeurIndicateur> */
class CommentaireValeurIndicateurFactory extends Factory
{
    protected $model = CommentaireValeurIndicateur::class;

    public function definition(): array
    {
        return [
            'intitule' => Str::limit(ucfirst(fake()->words(3, true)).' '.fake()->unique()->numberBetween(1, 999999), 255, ''),
        ];
    }
}
