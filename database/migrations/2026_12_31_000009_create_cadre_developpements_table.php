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
        if (Schema::hasTable('cadre_developpements')) {
            return;
        }

        Schema::create('cadre_developpements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('intitule', 255);
            $table->string('structure_responsable', 255)->nullable();
            $table->integer('annee_debut')->nullable();
            $table->integer('annee_fin')->nullable();
            $table->text('description')->nullable();
            $table->bigInteger('cadre_developpement_id')->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->bigInteger('type_cadre_developpement_id')->nullable()->default(1);
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('institution_tutelle_id');
            $table->bigInteger('cout_total_financement')->nullable();
            $table->timestamp('deleted_on', 6)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('cadre_developpements');
    }
};
