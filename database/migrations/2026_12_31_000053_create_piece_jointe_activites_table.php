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
        if (Schema::hasTable('piece_jointe_activites')) {
            return;
        }

        Schema::create('piece_jointe_activites', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('intitule', 255);
            $table->string('fichier', 255);
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->bigInteger('activite_id')->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('piece_jointe_activites');
    }
};
