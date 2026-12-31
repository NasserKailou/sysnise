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
        if (Schema::hasTable('governance_audit_exercices')) {
            return;
        }

        Schema::create('governance_audit_exercices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('governance_audit_id');
            $table->string('exercice_comptable', 255);
            $table->boolean('comptes_certifies_sans_reserves')->nullable();
            $table->timestamp('created_at', 0)->nullable();
            $table->timestamp('updated_at', 0)->nullable();
            $table->timestamp('deleted_on', 0)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('governance_audit_exercices');
    }
};
