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
        if (Schema::hasTable('projet_gouvernances')) {
            return;
        }

        Schema::create('projet_gouvernances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_id');
            $table->boolean('organe_pilotage_existe')->default(false);
            $table->integer('nb_sessions_prevues')->nullable();
            $table->integer('nb_sessions_tenues')->nullable();
            $table->boolean('comptes_audites_regulierement')->default(false);
            $table->text('commentaire_audit')->nullable();
            $table->string('rempli_par', 255)->nullable();
            $table->date('date_remplissage')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('projet_gouvernances');
    }
};
