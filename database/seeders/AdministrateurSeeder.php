<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Premier compte administrateur. Aucun mot de passe n'est écrit dans le code :
 * il est lu dans .env (ADMIN_EMAIL, ADMIN_PASSWORD) ou tiré au hasard et affiché une fois.
 */
class AdministrateurSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->exists()) {
            $this->command?->line('  Des utilisateurs existent déjà : aucun compte créé.');

            return;
        }

        $email = env('ADMIN_EMAIL', 'admin@sysnise.ne');
        $motDePasse = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        $admin = new User;
        $admin->forceFill(['name' => 'Administrateur', 'email' => $email, 'password' => Hash::make($motDePasse)])->save();
        $admin->assignRole(Role::firstOrCreate(['name' => config('access.super_admin_role', 'admin')]));

        $this->command?->warn("  Compte administrateur : $email");
        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("  Mot de passe (affiché une seule fois) : $motDePasse");
        }
    }
}
