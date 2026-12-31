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
        if (Schema::hasTable('projet_secteur')) {
            return;
        }

        Schema::create('projet_secteur', function (Blueprint $table) {
            $table->bigInteger('id')->generatedAs();
            $table->bigInteger('projet_id');
            $table->bigInteger('secteur_id');
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 6)->nullable();
            $table->primary(['projet_id', 'secteur_id'], 'projet_secteur_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('projet_secteur');
    }
};
