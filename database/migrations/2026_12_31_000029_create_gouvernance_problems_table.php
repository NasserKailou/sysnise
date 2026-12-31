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
        if (Schema::hasTable('gouvernance_problems')) {
            return;
        }

        Schema::create('gouvernance_problems', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_gouvernance_id');
            $table->text('probleme_rencontre');
            $table->text('solution_proposee')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('gouvernance_problems');
    }
};
