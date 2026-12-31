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
        if (Schema::hasTable('indicateurs')) {
            return;
        }

        Schema::create('indicateurs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code', 255)->nullable();
            $table->string('intitule', 255);
            $table->bigInteger('type_indicateur_id')->nullable()->default(1);
            $table->string('definition', 255)->nullable();
            $table->string('donnees_requises', 255)->nullable();
            $table->string('methode_calcul', 255)->nullable();
            $table->string('methode_collecte', 255)->nullable();
            $table->string('source', 255)->nullable();
            $table->string('commentaire_limite', 255)->nullable();
            $table->string('niveau_desagregation', 255)->nullable();
            $table->string('periodicite', 255)->nullable();
            $table->string('unite', 255)->nullable();
            $table->string('echelle', 255)->nullable();
            $table->string('lien_avec_cadre_developpement', 255)->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('indicateurs');
    }
};
