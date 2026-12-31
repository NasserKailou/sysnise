<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/** Empêche « migrate:rollback » d'effacer des données. */
final class Protection
{
    public static function supprimerSiVide(string $table): void
    {
        $technique = in_array($table, ['cache', 'cache_locks', 'sessions', 'jobs', 'job_batches', 'failed_jobs'], true);
        if (! $technique && Schema::hasTable($table) && DB::table($table)->exists()) {
            throw new RuntimeException("Retour arrière refusé : la table « $table » contient des données.");
        }
        Schema::dropIfExists($table);
    }
}
