<?php

namespace App\Support\Export;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\Date;

/** Une feuille : en-tête figé et filtrable, montants et dates au format Excel. */
final class Feuille extends DefaultValueBinder implements FromArray, WithColumnWidths, WithCustomValueBinder, WithEvents, WithHeadings, WithStrictNullComparison, WithTitle
{
    private const FORMATS = ['int' => '0', 'montant' => '#,##0', 'nombre' => '#,##0.00', 'date' => 'dd/mm/yyyy'];

    private array $entetes = [];

    private array $types = [];

    private array $lignes = [];

    public function __construct(private string $titre, array $colonnes, iterable $lignes)
    {
        foreach ($colonnes as $colonne) {
            [$entete, $type] = array_pad(explode(':', $colonne, 2), 2, 'texte');
            $this->entetes[] = $entete;
            $this->types[] = $type;
        }
        foreach ($lignes as $ligne) {
            $this->lignes[] = array_map($this->valeur(...), array_values($ligne), $this->types);
        }
    }

    private function valeur(mixed $v, string $type): mixed
    {
        if ($v === null || $v === '') {
            return null;
        }
        if (is_bool($v)) {
            return $v ? 'Oui' : 'Non';
        }
        if ($type === 'date') {
            try {
                return Date::PHPToExcel(Carbon::parse($v)->startOfDay());
            } catch (\Throwable) {
                return (string) $v;
            }
        }
        if ($type !== 'texte' && is_numeric($v)) {
            return $type === 'int' ? (int) $v : (float) $v;
        }

        // Caractères interdits dans un fichier XLSX, et longueur maximale d'une cellule
        return mb_substr(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $v), 0, 32000);
    }

    /** Un texte reste un texte : « =… » saisi dans une fiche ne devient jamais une formule. */
    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function array(): array
    {
        return $this->lignes;
    }

    public function headings(): array
    {
        return $this->entetes;
    }

    public function title(): string
    {
        return mb_substr(str_replace(['\\', '/', '?', '*', ':', '[', ']'], ' ', $this->titre), 0, 31);
    }

    public function columnWidths(): array
    {
        $largeurs = [];
        foreach ($this->entetes as $i => $entete) {
            $max = mb_strlen($entete);
            foreach (array_slice($this->lignes, 0, 200) as $l) {
                $max = max($max, in_array($this->types[$i], ['date', 'montant'], true) ? 14 : mb_strlen((string) ($l[$i] ?? '')));
            }
            $largeurs[Coordinate::stringFromColumnIndex($i + 1)] = min(60, $max + 3);
        }

        return $largeurs;
    }

    public function registerEvents(): array
    {
        return [AfterSheet::class => function (AfterSheet $e) {
            $s = $e->sheet->getDelegate();
            $fin = Coordinate::stringFromColumnIndex(count($this->entetes));
            $n = count($this->lignes) + 1;
            $s->getStyle("A1:{$fin}1")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '10235E']],
                'alignment' => ['vertical' => 'center', 'wrapText' => true],
            ]);
            $s->getRowDimension(1)->setRowHeight(30);
            $s->freezePane('A2');
            $s->setAutoFilter("A1:{$fin}{$n}");
            foreach ($this->types as $i => $type) {
                if ($n > 1 && isset(self::FORMATS[$type])) {
                    $col = Coordinate::stringFromColumnIndex($i + 1);
                    $s->getStyle("{$col}2:{$col}{$n}")->getNumberFormat()->setFormatCode(self::FORMATS[$type]);
                }
            }
        }];
    }
}
