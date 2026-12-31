<?php

namespace Database\Seeders;

use App\Models\Indicateur;
use App\Models\Projet;
use Illuminate\Database\Seeder;
use RuntimeException;

/** Données FICTIVES pour les essais : php artisan db:seed --class=DemoSeeder */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('DemoSeeder est interdit en production.');
        }
        Indicateur::factory()->count(20)->create();
        Projet::factory()->count(10)->create();
    }
}
