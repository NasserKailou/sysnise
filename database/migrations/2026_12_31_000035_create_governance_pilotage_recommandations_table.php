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
        if (Schema::hasTable('governance_pilotage_recommandations')) {
            return;
        }

        Schema::create('governance_pilotage_recommandations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('governance_pilotage_session_id');
            $table->text('libelle');
            $table->boolean('est_realisee')->default(false);
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('governance_pilotage_recommandations');
    }
};
