<?php

namespace App\Support;

/** Affichage et lecture des nombres à la française (séparateur des milliers). */
final class Nombre
{
    public static function format(mixed $valeur, int $decimales = 2, string $vide = '—'): string
    {
        if ($valeur === null || $valeur === '') {
            return $vide;
        }
        if (! is_numeric($valeur)) {
            return (string) $valeur;
        }
        // Les zéros inutiles ne sont pas affichés : 1 500 et non 1 500,00
        $precision = 0;
        while ($precision < $decimales && round((float) $valeur, $precision) != round((float) $valeur, $decimales)) {
            $precision++;
        }

        return number_format((float) $valeur, $precision, ',', "\u{202F}");
    }

    /** « 1 250 000,5 » saisi par l'utilisateur devient « 1250000.5 ». */
    public static function lire(mixed $saisie): mixed
    {
        if (! is_string($saisie)) {
            return $saisie;
        }
        $propre = preg_replace('/[\s\x{00A0}\x{202F}]+/u', '', $saisie);
        $propre = str_replace(',', '.', $propre ?? $saisie);

        return is_numeric($propre) ? $propre : $saisie;
    }
}
