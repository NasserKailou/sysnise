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
        if (Schema::hasTable('cd_financement_par_resultats')) {
            return;
        }

        Schema::create('cd_financement_par_resultats', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('cadre_developpement_id');
            $table->bigInteger('cadre_logique_id')->nullable();
            $table->decimal('montant', 15, 2)->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 6)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('cd_financement_par_resultats');
    }
};
