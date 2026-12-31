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
        if (Schema::hasTable('gouvernance_recommendations')) {
            return;
        }

        Schema::create('gouvernance_recommendations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_gouvernance_id');
            $table->string('destinataire', 255);
            $table->text('contenu');
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('gouvernance_recommendations');
    }
};
