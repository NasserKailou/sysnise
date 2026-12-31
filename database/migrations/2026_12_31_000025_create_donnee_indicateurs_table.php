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
        if (Schema::hasTable('donnee_indicateurs')) {
            return;
        }

        Schema::create('donnee_indicateurs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('nature_donnee_id');
            $table->bigInteger('indicateur_id');
            $table->bigInteger('zone_id');
            $table->bigInteger('periode_id');
            $table->bigInteger('source_indicateur_id');
            $table->bigInteger('unite_indicateur_id');
            $table->bigInteger('commentaire_valeur_indicateur_id');
            $table->double('valeur');
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->string('statut', 50)->nullable();
            $table->text('commentaire_rejet')->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
            $table->text('desagregation_cle')->default('');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('donnee_indicateurs');
    }
};
