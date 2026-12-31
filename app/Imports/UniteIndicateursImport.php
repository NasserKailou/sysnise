<?php

namespace App\Imports;

use App\Imports\Concerns\ImporteIntitules;
use App\Models\UniteIndicateur;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UniteIndicateursImport implements ToCollection, WithHeadingRow
{
    use ImporteIntitules;

    public function collection(Collection $rows): void
    {
        $this->importer($rows, UniteIndicateur::class);
    }
}
