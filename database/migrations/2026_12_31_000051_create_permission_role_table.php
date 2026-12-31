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
        if (Schema::hasTable('permission_role')) {
            return;
        }

        Schema::create('permission_role', function (Blueprint $table) {
            $table->bigInteger('permission_id');
            $table->bigInteger('role_id');
            $table->timestamp('deleted_on', 0)->nullable();
            $table->primary(['permission_id', 'role_id'], 'permission_role_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('permission_role');
    }
};
