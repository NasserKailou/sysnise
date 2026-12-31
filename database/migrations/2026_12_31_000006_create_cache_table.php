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
        if (Schema::hasTable('cache')) {
            return;
        }

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key', 255);
            $table->text('value');
            $table->integer('expiration');
            $table->primary(['key'], 'cache_pkey');
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('cache');
    }
};
