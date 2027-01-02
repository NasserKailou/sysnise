<?php

namespace App\Support\Export;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/** Classeur Excel à plusieurs feuilles. */
final class Classeur implements WithMultipleSheets
{
    /** @var list<Feuille> */
    private array $feuilles = [];

    /**
     * @param  list<string>  $colonnes  « Libellé » ou « Libellé:type » (int, montant, nombre, date)
     * @param  iterable<array<int,mixed>>  $lignes  valeurs dans l'ordre des colonnes
     */
    public function ajouter(string $titre, array $colonnes, iterable $lignes): void
    {
        $this->feuilles[] = new Feuille($titre, $colonnes, $lignes);
    }

    public function sheets(): array
    {
        return $this->feuilles;
    }
}
