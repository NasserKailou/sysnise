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
        if (Schema::hasTable('projet_audits_exercices')) {
            return;
        }

        Schema::create('projet_audits_exercices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_id');
            $table->integer('exercice');
            $table->boolean('comptes_certifies')->nullable();
            $table->integer('nb_recommandations_formulees')->default(0);
            $table->integer('nb_recommandations_mises_oeuvre')->default(0);
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('projet_audits_exercices');
    }
};
