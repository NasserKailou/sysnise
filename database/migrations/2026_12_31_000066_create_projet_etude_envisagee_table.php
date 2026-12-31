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
        if (Schema::hasTable('projet_etude_envisagee')) {
            return;
        }

        Schema::create('projet_etude_envisagee', function (Blueprint $table) {
            $table->bigInteger('id')->generatedAs();
            $table->bigInteger('projet_id');
            $table->bigInteger('etude_id');
            $table->bigInteger('source_financement_id');
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 0)->nullable();
            $table->primary(['projet_id', 'etude_id'], 'projet_etude_envisagee_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('projet_etude_envisagee');
    }
};
