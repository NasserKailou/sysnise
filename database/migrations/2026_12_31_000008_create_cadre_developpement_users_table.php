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
        if (Schema::hasTable('cadre_developpement_users')) {
            return;
        }

        Schema::create('cadre_developpement_users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('cadre_developpement');
            $table->bigInteger('userr');
            $table->bigInteger('user_id');
            $table->timestamp('created_at', 6)->nullable();
            $table->timestamp('updated_at', 6)->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('cadre_developpement_users');
    }
};
