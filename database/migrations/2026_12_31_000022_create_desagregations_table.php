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
        if (Schema::hasTable('desagregations')) {
            return;
        }

        Schema::create('desagregations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('intitule', 255);
            $table->bigInteger('type_desagregation_id');
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 6)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('desagregations');
    }
};
