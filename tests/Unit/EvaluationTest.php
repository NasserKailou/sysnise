<?php

namespace Tests\Unit;

use App\Support\Evaluation\AnalyseFinanciere;
use App\Support\Evaluation\Notation;
use PHPUnit\Framework\TestCase;

class EvaluationTest extends TestCase
{
    private function lignes(array $flux): array
    {
        return array_map(fn ($n, $v) => ['annee' => $n] + ($v < 0 ? ['investissement' => -$v] : ['recettes' => $v]), array_keys($flux), $flux);
    }

    /** Guide Tome 2, tableaux n°2 à 5. */
    public function test_exemples_du_guide(): void
    {
        $intrinseque = [-1600, 550, 550, 550, 550, 1150];
        $financier = [-1600, 338, 352, 367, 381, 996];

        $this->assertEqualsWithDelta(857, AnalyseFinanciere::van($intrinseque, 0.10), 2);
        $this->assertEqualsWithDelta(151, AnalyseFinanciere::van($financier, 0.10), 2);
        // Le guide donne 27,17 % et 13,19 % par interpolation linéaire ; le calcul exact est un peu plus bas
        $this->assertEqualsWithDelta(27.0, AnalyseFinanciere::tri($intrinseque), 0.3);
        $this->assertEqualsWithDelta(13.0, AnalyseFinanciere::tri($financier), 0.25);
    }

    public function test_analyse_complete(): void
    {
        $lignes = $this->lignes([-1000, 600, 600]);
        $lignes[1]['frais_financiers'] = 100;
        $lignes[1]['effets_externes'] = -50;
        $r = AnalyseFinanciere::analyser($lignes, 10, 10);

        $this->assertEquals(41.32, $r['intrinseque']['van']);
        $this->assertEquals(-49.59, $r['financier']['van']);
        $this->assertEquals(-4.13, $r['economique']['van']);
        $this->assertCount(4, $r['sensibilite']);
        $this->assertNull(AnalyseFinanciere::analyser([], 10, 10));
        $this->assertNull(AnalyseFinanciere::tri([100, 200]));
    }

    public function test_notation(): void
    {
        $choix = fn (int $id, array $extra = []) => $extra + ['id' => $id, 'type_reponse' => 'choix', 'points_max' => 2.0, 'eliminatoire' => false,
            'justification_obligatoire' => false, 'modalites' => [
                ['id' => $id * 10 + 1, 'points' => 2.0, 'non_concerne' => false],
                ['id' => $id * 10 + 2, 'points' => 0.0, 'non_concerne' => false],
                ['id' => $id * 10 + 3, 'points' => 0.0, 'non_concerne' => true]]];
        $arbre = [['id' => 1, 'criteres' => [$choix(1), $choix(2)], 'sous' => [['id' => 2, 'criteres' => [$choix(3)], 'sous' => []]]]];
        $classes = collect([(object) ['code' => 'TS', 'seuil_min' => 85], (object) ['code' => 'SI', 'seuil_min' => 0]]);
        $rep = fn (int $m) => ['modalite_id' => $m, 'note' => null, 'justification' => null];

        // Le critère non concerné sort du calcul : 2 points sur 2, et non sur 4
        $b = Notation::calculer($arbre, [1 => $rep(11), 2 => $rep(23)], $classes);
        $this->assertSame(100.0 * 2 / 4, $b['pourcentage']);   // le critère 3, sans réponse, compte pour zéro
        $this->assertSame([3], $b['manquants']);
        $b = Notation::calculer($arbre, [1 => $rep(11), 2 => $rep(23), 3 => $rep(31)], $classes);
        $this->assertSame(100.0, $b['pourcentage']);
        $this->assertSame('TS', $b['classe']->code);

        // Un éliminatoire à zéro impose la classe la plus basse
        $arbre[0]['criteres'][1]['eliminatoire'] = true;
        $b = Notation::calculer($arbre, [1 => $rep(11), 2 => $rep(22), 3 => $rep(31)], $classes);
        $this->assertSame('SI', $b['classe']->code);
        $this->assertSame([2], $b['eliminatoires']);
    }
}
