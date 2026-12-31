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
        if (Schema::hasTable('recherche_financements')) {
            return;
        }

        Schema::create('recherche_financements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_id');
            $table->bigInteger('source_financement_id');
            $table->bigInteger('bailleur_id')->nullable();
            $table->bigInteger('statut_financement_id')->nullable();
            $table->bigInteger('nature_financement_id')->nullable();
            $table->decimal('montant', 15, 2)->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('recherche_financements');
    }
};
