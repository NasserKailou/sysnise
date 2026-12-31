<?php

namespace App\Imports;

use App\Services\DonneeIndicateurService;
use App\Support\Nombre;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DonneesIndicateursImport implements ToCollection, WithHeadingRow
{
    public int $importees = 0;

    /** Numéros des lignes Excel refusées. */
    public array $rejetees = [];

    public function __construct(private DonneeIndicateurService $service)
    {
    }

    public function collection(Collection $lignes): void
    {
        foreach ($lignes as $i => $ligne) {
            if (empty($ligne['code']) || ! isset($ligne['valeur']) || $ligne['valeur'] === '') {
                continue;
            }

            // code = indicateur-zone-désagrégations-unité-source-commentaire-nature-période
            $code = explode('-', (string) $ligne['code']);
            $donnee = count($code) < 8 ? [] : [
                'indicateur_id' => $code[0],
                'zone_id' => $code[1],
                'unite_indicateur_id' => $code[3],
                'source_indicateur_id' => $code[4],
                'commentaire_valeur_indicateur_id' => $code[5],
                'nature_donnee_id' => $code[6],
                'periode_id' => $code[7],
                'valeur' => Nombre::lire($ligne['valeur']),
                'desagregations' => array_values(array_filter(explode('_', $code[2]), fn ($d) => (int) $d > 0)),
            ];

            if (Validator::make($donnee, DonneeIndicateurService::regles())->fails()) {
                $this->rejetees[] = $i + 2;
                continue;
            }
            $this->service->enregistrer($donnee, $donnee['desagregations']);
            $this->importees++;
        }
    }
}
