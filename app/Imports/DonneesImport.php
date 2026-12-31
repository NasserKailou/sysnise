<?php

namespace App\Imports;

use App\Services\DonneeIndicateurService;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DonneesImport implements WithMultipleSheets
{
    public readonly DonneesIndicateursImport $feuille;

    public function __construct(DonneeIndicateurService $service)
    {
        $this->feuille = new DonneesIndicateursImport($service);
    }

    public function sheets(): array
    {
        return ['Data' => $this->feuille];
    }
}
