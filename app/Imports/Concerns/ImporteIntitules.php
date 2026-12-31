<?php

namespace App\Imports\Concerns;

use App\Support\Regle;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

/**
 * Import d'un référentiel à une colonne « intitule ».
 *
 * Les doublons sont écartés avant l'insertion : sous PostgreSQL, une insertion
 * en échec annulerait toute la transaction d'import.
 */
trait ImporteIntitules
{
    protected array $failedRows = [];

    /** @param class-string<\Illuminate\Database\Eloquent\Model> $modele */
    protected function importer(Collection $lignes, string $modele): void
    {
        $table = (new $modele)->getTable();

        foreach ($lignes as $ligne) {
            $intitule = trim((string) ($ligne['intitule'] ?? ''));
            if ($intitule === '') {
                continue;
            }

            $controle = Validator::make(
                ['intitule' => $intitule],
                ['intitule' => ['max:255', Regle::unique($table, 'intitule')]]
            );
            if ($controle->fails()) {
                $this->failedRows[] = ['intitule' => $intitule, 'raison' => $controle->errors()->first()];

                continue;
            }

            $modele::create(['intitule' => $intitule]);
        }
    }

    public function getFailedRows(): array
    {
        return $this->failedRows;
    }
}
