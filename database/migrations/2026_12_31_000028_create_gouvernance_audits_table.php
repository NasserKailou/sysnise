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
        if (Schema::hasTable('gouvernance_audits')) {
            return;
        }

        Schema::create('gouvernance_audits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_gouvernance_id');
            $table->integer('nombre_audits_realises')->default(0);
            $table->string('exercice_comptable', 255);
            $table->boolean('comptes_certifies_sans_reserves')->default(false);
            $table->integer('nb_recommandations_etablies')->default(0);
            $table->integer('nb_recommandations_realisees')->default(0);
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('gouvernance_audits');
    }
};
