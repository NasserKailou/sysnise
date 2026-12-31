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
        if (Schema::hasTable('activite_zone')) {
            return;
        }

        Schema::create('activite_zone', function (Blueprint $table) {
            $table->bigInteger('id')->generatedAs();
            $table->bigInteger('activite_id');
            $table->bigInteger('zone_id');
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 0)->nullable();
            $table->primary(['activite_id', 'zone_id'], 'activite_zone_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('activite_zone');
    }
};
