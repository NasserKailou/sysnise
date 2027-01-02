<?php

namespace App\Support\Evaluation;

use App\Support\Nombre;

/**
 * Rentabilité financière et économique (guide Tome 2).
 *
 *  flux intrinsèque = recettes + valeur résiduelle − investissement − charges
 *  flux financier   = flux intrinsèque − frais financiers − impôt sur le bénéfice
 *  flux économique  = flux intrinsèque + corrections (saisies avec leur signe)
 *
 * L'année 0 n'est pas actualisée.
 */
final class AnalyseFinanciere
{
    public const CORRECTIONS = [
        'effets_indirects' => 'Effets indirects',
        'effets_externes' => 'Effets externes',
        'sans_projet' => 'Situation sans projet',
        'correction_salaire' => 'Taux de salaire de référence',
        'correction_change' => 'Taux de change de référence',
        'impots_subventions' => 'Impôts et subventions',
    ];

    public const COLONNES = ['investissement', 'recettes', 'charges', 'valeur_residuelle', 'frais_financiers', 'impot_benefice',
        'effets_indirects', 'effets_externes', 'sans_projet', 'correction_salaire', 'correction_change', 'impots_subventions'];

    /** @param  array<int,float>  $flux  indexé par année */
    public static function van(array $flux, float $taux): float
    {
        $somme = 0.0;
        foreach ($flux as $annee => $montant) {
            $somme += $montant / (1 + $taux) ** $annee;
        }

        return $somme;
    }

    /** Taux qui annule la VAN (en %), ou null si les flux ne changent pas de signe. */
    public static function tri(array $flux): ?float
    {
        if ($flux === [] || min($flux) >= 0 || max($flux) <= 0) {
            return null;
        }
        $bas = -0.9;
        $haut = 10.0;
        $vBas = self::van($flux, $bas);
        if ($vBas * self::van($flux, $haut) > 0) {
            return null;
        }
        for ($i = 0; $i < 200; $i++) {
            $milieu = ($bas + $haut) / 2;
            $v = self::van($flux, $milieu);
            if ($vBas * $v <= 0) {
                $haut = $milieu;
            } else {
                $bas = $milieu;
                $vBas = $v;
            }
        }

        return round(($bas + $haut) / 2 * 100, 2);
    }

    /** @param  list<array<string,mixed>>  $lignes  lignes annuelles (annee, investissement, ...) */
    public static function analyser(array $lignes, float $tauxFinancier, float $tauxEconomique): ?array
    {
        $annuel = [];
        foreach ($lignes as $l) {
            $annuel[(int) $l['annee']] = array_map(fn ($c) => (float) ($l[$c] ?? 0), array_combine(self::COLONNES, self::COLONNES));
        }
        if ($annuel === []) {
            return null;
        }
        ksort($annuel);
        $tf = $tauxFinancier / 100;
        $te = $tauxEconomique / 100;

        $intrinseque = array_map(fn ($a) => $a['recettes'] + $a['valeur_residuelle'] - $a['investissement'] - $a['charges'], $annuel);
        $financier = [];
        $economique = [];
        foreach ($annuel as $n => $a) {
            $financier[$n] = $intrinseque[$n] - $a['frais_financiers'] - $a['impot_benefice'];
            $economique[$n] = $intrinseque[$n] + array_sum(array_intersect_key($a, self::CORRECTIONS));
        }

        $investi = self::van(array_map(fn ($a) => $a['investissement'], $annuel), $tf);

        return [
            'intrinseque' => self::indicateurs($intrinseque, $tf),
            'financier' => self::indicateurs($financier, $tf),
            'economique' => self::indicateurs($economique, $te),
            'rcb_financier' => self::ratio($annuel, $tf, false),
            'rcb_economique' => self::ratio($annuel, $te, true),
            'van_sur_investissement' => $investi > 0 ? round(self::van($financier, $tf) / $investi, 3) : null,
            'autonomie' => collect($annuel)->filter(fn ($a) => $a['investissement'] == 0.0)->every(fn ($a) => $a['recettes'] >= $a['charges']),
            'sensibilite' => self::sensibilite($annuel, $tf, $te),
            'annees' => array_map(fn ($n) => [
                'annee' => $n, 'intrinseque' => round($intrinseque[$n], 2), 'financier' => round($financier[$n], 2), 'economique' => round($economique[$n], 2),
            ], array_keys($annuel)),
        ];
    }

    private static function indicateurs(array $flux, float $taux): array
    {
        $cumul = 0.0;
        $delai = null;
        foreach ($flux as $annee => $montant) {
            $cumul += $montant / (1 + $taux) ** $annee;
            if ($cumul < 0) {
                $delai = null;
            } elseif ($delai === null && $annee > 0) {
                $delai = $annee;
            }
        }

        return ['van' => round(self::van($flux, $taux), 2), 'tri' => self::tri($flux), 'delai' => $delai];
    }

    private static function ratio(array $annuel, float $taux, bool $economique): ?float
    {
        $avantages = [];
        $couts = [];
        foreach ($annuel as $n => $a) {
            $avantages[$n] = $a['recettes'] + $a['valeur_residuelle'];
            $couts[$n] = $a['investissement'] + $a['charges'];
            if ($economique) {
                foreach (array_intersect_key($a, self::CORRECTIONS) as $v) {
                    $v >= 0 ? $avantages[$n] += $v : $couts[$n] -= $v;
                }
            } else {
                $couts[$n] += $a['frais_financiers'] + $a['impot_benefice'];
            }
        }
        $c = self::van($couts, $taux);

        return $c > 0 ? round(self::van($avantages, $taux) / $c, 3) : null;
    }

    /** Scénarios du guide : prix de vente, coûts, investissement, retard. */
    private static function sensibilite(array $annuel, float $tf, float $te): array
    {
        $scenarios = [
            'Recettes −10 %' => fn ($a) => ['recettes' => $a['recettes'] * 0.9] + $a,
            'Charges +10 %' => fn ($a) => ['charges' => $a['charges'] * 1.1] + $a,
            'Investissement +10 %' => fn ($a) => ['investissement' => $a['investissement'] * 1.1] + $a,
        ];
        $flux = fn (array $s, bool $eco) => array_map(fn ($a) => $a['recettes'] + $a['valeur_residuelle'] - $a['investissement'] - $a['charges']
            + ($eco ? array_sum(array_intersect_key($a, self::CORRECTIONS)) : -$a['frais_financiers'] - $a['impot_benefice']), $s);

        $resultats = [];
        foreach ($scenarios as $nom => $degrader) {
            $s = array_map($degrader, $annuel);
            $resultats[] = ['nom' => $nom, 'van_financiere' => round(self::van($flux($s, false), $tf), 2), 'van_economique' => round(self::van($flux($s, true), $te), 2)];
        }

        // Retard d'un an : les avantages et les charges d'exploitation arrivent une année plus tard
        $retard = $annuel;
        $precedente = null;
        foreach ($annuel as $n => $a) {
            foreach (array_diff(self::COLONNES, ['investissement']) as $col) {
                $retard[$n][$col] = $precedente[$col] ?? 0.0;
            }
            $precedente = $a;
        }
        $resultats[] = ['nom' => 'Retard d’un an', 'van_financiere' => round(self::van($flux($retard, false), $tf), 2), 'van_economique' => round(self::van($flux($retard, true), $te), 2)];

        return $resultats;
    }

    /** Proposition de réponse pour un critère rattaché à un calcul. */
    public static function suggestion(string $regle, ?array $r, float $tauxFinancier, float $tauxEconomique): ?array
    {
        if ($r === null) {
            return null;
        }
        $n = fn ($v, $d = 2) => Nombre::format($v, $d);
        $tri = fn (?float $t, float $seuil) => $t === null ? null : ['ok' => $t >= $seuil, 'texte' => 'TRI '.$n($t).' % pour un taux de '.$n($seuil).' %'];

        return match ($regle) {
            'van_financiere' => ['ok' => $r['financier']['van'] >= 0, 'texte' => 'VAN financière '.$n($r['financier']['van'])],
            'tri_financier' => $tri($r['financier']['tri'], $tauxFinancier),
            'autonomie' => ['ok' => $r['autonomie'], 'texte' => $r['autonomie'] ? 'Les recettes couvrent les charges' : 'Au moins une année déficitaire'],
            'sensibilite' => ['ok' => collect($r['sensibilite'])->every(fn ($s) => $s['van_financiere'] >= 0), 'texte' => collect($r['sensibilite'])->where('van_financiere', '<', 0)->count().' scénario(s) à VAN négative'],
            'van_economique' => ['ok' => $r['economique']['van'] > 0, 'texte' => 'VAN économique '.$n($r['economique']['van'])],
            'tri_economique' => $tri($r['economique']['tri'], $tauxEconomique),
            'rcb_economique' => $r['rcb_economique'] === null ? null : ['ok' => $r['rcb_economique'] > 1, 'texte' => 'Ratio coût-bénéfice '.$n($r['rcb_economique'], 3)],
            default => null,
        };
    }
}
