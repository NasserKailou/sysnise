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
        if (Schema::hasTable('projet_rapports')) {
            return;
        }

        Schema::create('projet_rapports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('projet_id');
            $table->string('type', 255);
            $table->string('fichier', 255);
            $table->date('date_rapport')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('projet_rapports');
    }
};
