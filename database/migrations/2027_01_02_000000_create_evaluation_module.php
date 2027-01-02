<?php

use App\Support\Protection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Module d'évaluation : la source unique est database/sql/evaluation.sql (rejouable). */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(file_get_contents(database_path('sql/evaluation.sql')));
    }

    public function down(): void
    {
        // Refusé tant que des évaluations ont été saisies ; les grilles sont rechargées au prochain « migrate ».
        Protection::supprimerSiVide('evaluations');
        foreach (['evaluation_flux', 'evaluation_reponses', 'evaluation_modalites', 'evaluation_criteres',
            'evaluation_rubriques', 'evaluation_classes', 'evaluation_grilles'] as $table) {
            DB::statement("DROP TABLE IF EXISTS $table CASCADE");
        }
        DB::statement('DROP TRIGGER IF EXISTS sn_cascade_evaluations ON projets');
        DB::statement('DROP TRIGGER IF EXISTS sn_cascade_evaluations ON cadre_developpements');
    }
};
