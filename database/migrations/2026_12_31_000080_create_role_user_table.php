<?php

use App\Support\Protection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Base existante : la table est déjà là, on ne touche à rien
        if (Schema::hasTable('role_user')) {
            return;
        }

        Schema::create('role_user', function (Blueprint $table) {
            $table->bigInteger('role_id');
            $table->bigInteger('user_id');
            $table->timestamp('deleted_on', 0)->nullable();
            $table->primary(['role_id', 'user_id'], 'role_user_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('role_user');
    }
};
