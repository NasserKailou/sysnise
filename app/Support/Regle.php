<?php

namespace App\Support;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

/** Règles de validation qui ignorent les lignes supprimées logiquement. */
final class Regle
{
    public static function existe(string $table, string $colonne = 'id'): Exists
    {
        return Rule::exists($table, $colonne)->whereNull('deleted_on');
    }

    public static function unique(string $table, string $colonne = 'intitule', mixed $sauf = null): Unique
    {
        return Rule::unique($table, $colonne)->whereNull('deleted_on')->ignore($sauf);
    }
}
