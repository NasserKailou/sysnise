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
        if (Schema::hasTable('desagregation_indicateur')) {
            return;
        }

        Schema::create('desagregation_indicateur', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('desagregation_id');
            $table->bigInteger('indicateur_id');
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('desagregation_indicateur');
    }
};
