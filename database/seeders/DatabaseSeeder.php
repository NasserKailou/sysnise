<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([ReferentielSeeder::class, AccesSeeder::class, AdministrateurSeeder::class]);

        Artisan::call('access:sync');
    }
}
