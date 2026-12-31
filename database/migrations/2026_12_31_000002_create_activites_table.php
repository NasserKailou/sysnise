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
        if (Schema::hasTable('activites')) {
            return;
        }

        Schema::create('activites', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('cadre_logique_id');
            $table->string('intitule', 255);
            $table->integer('annee_debut_prevu')->nullable();
            $table->integer('annee_fin_prevu')->nullable();
            $table->integer('duree_travaux')->nullable();
            $table->bigInteger('cout_prevu')->nullable();
            $table->string('responsable', 255)->nullable();
            $table->string('contact_responsable', 255)->nullable();
            $table->bigInteger('statut_activite_id')->nullable();
            $table->string('description', 255)->nullable();
            $table->date('date_debut_realisation')->nullable();
            $table->date('date_fin_realisation')->nullable();
            $table->bigInteger('cout_realisation')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->bigInteger('activite_id')->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->bigInteger('type_activite_id')->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('activites');
    }
};
