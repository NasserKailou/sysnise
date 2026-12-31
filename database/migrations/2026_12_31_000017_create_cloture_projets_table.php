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
        if (Schema::hasTable('cloture_projets')) {
            return;
        }

        Schema::create('cloture_projets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_id');
            $table->double('cout_effectif')->nullable();
            $table->date('date_debut_effectif')->nullable();
            $table->date('date_fin_effectif')->nullable();
            $table->integer('duree_effectif')->nullable();
            $table->text('rapport_achevement')->nullable();
            $table->text('conclusion_rapport_achevement')->nullable();
            $table->date('date_rapport_achevement')->nullable();
            $table->text('rapport_cloture')->nullable();
            $table->text('conclusion_rapport_cloture')->nullable();
            $table->date('date_rapport_cloture')->nullable();
            $table->date('date_fermeture_comptes')->nullable();
            $table->text('reference_document_fermeture_comptes')->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('cloture_projets');
    }
};
