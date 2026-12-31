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
        if (Schema::hasTable('donnee_indicateur_desagregation')) {
            return;
        }

        Schema::create('donnee_indicateur_desagregation', function (Blueprint $table) {
            $table->bigInteger('id')->generatedAs();
            $table->bigInteger('donnee_indicateur_id');
            $table->bigInteger('desagregation_id');
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 0)->nullable();
            $table->primary(['donnee_indicateur_id', 'desagregation_id'], 'donnee_indicateur_desagregation_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('donnee_indicateur_desagregation');
    }
};
