<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Charge les fichiers database/seeders/donnees/<table>.json.
 * Une table qui contient déjà des données n'est pas modifiée.
 */
abstract class JsonSeeder extends Seeder
{
    /** @var list<string> dans l'ordre des dépendances */
    protected array $tables = [];

    public function run(): void
    {
        DB::transaction(function () {
            foreach ($this->tables as $table) {
                if (DB::table($table)->exists()) {
                    $this->command?->line("  $table : déjà renseignée, inchangée");

                    continue;
                }
                $lignes = json_decode(file_get_contents(__DIR__."/donnees/$table.json"), true, flags: JSON_THROW_ON_ERROR);
                foreach (array_chunk($this->ordonner($table, $lignes), 200) as $lot) {
                    DB::table($table)->insert($lot);
                }
                $this->recalerSequence($table);
            }
        });
    }

    /** Les zones parentes doivent être insérées avant leurs enfants. */
    private function ordonner(string $table, array $lignes): array
    {
        if ($table !== 'zones') {
            return $lignes;
        }
        $triees = [];
        $presentes = [];
        while ($lignes !== []) {
            $avant = count($lignes);
            foreach ($lignes as $cle => $ligne) {
                if ($ligne['zone_id'] === null || isset($presentes[$ligne['zone_id']])) {
                    $triees[] = $ligne;
                    $presentes[$ligne['id']] = true;
                    unset($lignes[$cle]);
                }
            }
            if (count($lignes) === $avant) {
                throw new \RuntimeException('zones.json : zone parente introuvable.');
            }
        }

        return $triees;
    }

    private function recalerSequence(string $table): void
    {
        $colonne = DB::selectOne("SELECT column_default AS d FROM information_schema.columns
            WHERE table_schema = current_schema() AND table_name = ? AND column_name = 'id'", [$table]);
        if (! $colonne) {
            return;
        }
        $sequence = preg_match("/nextval\('([^']+)'/", (string) $colonne->d, $m)
            ? $m[1]
            : DB::selectOne("SELECT pg_get_serial_sequence(?, 'id') AS s", [$table])->s;
        if ($sequence && ($max = DB::table($table)->max('id'))) {
            DB::statement('SELECT setval(?::regclass, ?)', [$sequence, $max]);
        }
    }
}
