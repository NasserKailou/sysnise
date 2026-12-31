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
        if (Schema::hasTable('hypothese_risques')) {
            return;
        }

        Schema::create('hypothese_risques', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('cadre_logique_id');
            $table->text('hypothese')->nullable();
            $table->text('risque')->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('hypothese_risques');
    }
};
