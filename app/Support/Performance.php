<?php

namespace App\Support;

/**
 * Niveau de performance d'un indicateur (charte SysNISE).
 *
 * Performance = réalisé rapporté à l'attendu, en %.
 * Seuils retenus (décision du 10/11/2026) : 25, 50 et 75 %.
 *   niveau 1 Faible       : moins de 25 %   (rouge)
 *   niveau 2 Insuffisant  : 25 à 49 %       (orange)
 *   niveau 3 Moyen        : 50 à 74 %       (jaune)
 *   niveau 4 Bon          : 75 % et plus    (vert)
 *
 * Toute couleur d'indicateur dans l'interface passe par cette classe :
 * ne jamais coder un seuil ailleurs.
 */
class Performance
{
    public const SEUILS = [25, 50, 75];

    public const LIBELLES = [1 => 'Faible', 2 => 'Insuffisant', 3 => 'Moyen', 4 => 'Bon'];

    /** Rapport réalisé / attendu en %, ou null si l'attendu est nul ou inconnu. */
    public static function ratio(?float $realise, ?float $attendu): ?float
    {
        if ($realise === null || $attendu === null || $attendu <= 0) {
            return null;
        }
        return round($realise * 100 / $attendu, 1);
    }

    /** Niveau 1 à 4, ou null si la valeur est inconnue. */
    public static function niveau(?float $perf): ?int
    {
        if ($perf === null) {
            return null;
        }
        [$s1, $s2, $s3] = self::SEUILS;
        return $perf < $s1 ? 1 : ($perf < $s2 ? 2 : ($perf < $s3 ? 3 : 4));
    }

    /** Classe CSS (lv1 à lv4) à poser sur un cadran, une barre ou une étiquette. */
    public static function classe(?float $perf): string
    {
        $n = self::niveau($perf);
        return $n ? 'lv' . $n : '';
    }

    public static function libelle(?float $perf): string
    {
        $n = self::niveau($perf);
        return $n ? self::LIBELLES[$n] : 'Non renseigné';
    }

    /** Pourcentage borné entre 0 et 100, pour la largeur d'une barre. */
    public static function largeur(?float $pct): float
    {
        return max(0, min(100, (float) ($pct ?? 0)));
    }

    /** Format français : 1 234,5 */
    public static function nombre(?float $v, int $decimales = 0): string
    {
        if ($v === null) {
            return '—';
        }
        return number_format($v, $decimales, ',', "\u{202F}");
    }

    /** Montant en milliards de FCFA (les montants de la base sont en FCFA). */
    public static function milliards(?float $fcfa, int $decimales = 2): string
    {
        return self::nombre($fcfa === null ? null : $fcfa / 1e9, $decimales);
    }

    /** Montant en millions de FCFA. */
    public static function millions(?float $fcfa, int $decimales = 0): string
    {
        return self::nombre($fcfa === null ? null : $fcfa / 1e6, $decimales);
    }
}
