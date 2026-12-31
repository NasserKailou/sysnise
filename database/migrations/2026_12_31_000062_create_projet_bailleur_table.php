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
        if (Schema::hasTable('projet_bailleur')) {
            return;
        }

        Schema::create('projet_bailleur', function (Blueprint $table) {
            $table->bigInteger('id')->generatedAs();
            $table->bigInteger('projet_id');
            $table->bigInteger('bailleur_id');
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 6)->nullable();
            $table->primary(['projet_id', 'bailleur_id'], 'projet_bailleur_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('projet_bailleur');
    }
};
