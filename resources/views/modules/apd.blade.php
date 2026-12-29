@extends('layouts.app')
@php($P = \App\Support\Performance::class)
@section('content')
<div class="sn-page">
  <div class="sn-fil"><span>Accueil › Module 3</span><span class="sn-pastille demo">{{ $perimetre->libelle() }}</span></div>

  <x-sn.bandeau surtitre="Module 3" titre="Aide publique au développement"
    :pastilles="[$a['nb_partenaires'] . ' partenaires', $a['nb_projets'] . ' projets financés', $P::milliards($a['total'], 0) . ' Mds FCFA']">
    Suivre le financement extérieur, du partenaire jusqu'au décaissement. L'accord de financement sera saisi ici une seule fois et repris dans la fiche du projet.
  </x-sn.bandeau>

  <div class="sn-cible">Ce module n'existe pas encore dans l'application. En attendant, les chiffres ci-dessous viennent des plans de financement des projets (sources PTF et cofinancement). Les accords, requêtes et conventions restent à construire.</div>

  <div class="sn-cadrans">
    <x-sn.cadran lab="Partenaires" :val="$a['nb_partenaires']" sub="présents dans les plans de financement" />
    <x-sn.cadran lab="Financement PTF" :val="$P::milliards($a['total'])" unite="Mds" sub="plans de financement des projets" />
    <x-sn.cadran lab="Dont acquis ou signé" :val="$P::milliards($a['signe'])" unite="Mds" :sub="$P::nombre($P::ratio($a['signe'], $a['total'])) . ' % du financement PTF'" />
    <x-sn.cadran lab="Taux de décaissement" :val="$P::nombre($a['decaissement'])" unite="%" :perf="$a['decaissement']" :barre="$a['decaissement']" sub="dépensé / financement PTF" />
  </div>

  <div class="sn-grille2">
    <section class="sn-panneau">
      <h2>Décaissement par partenaire</h2>
      <div class="sn-lignes">
        @forelse($a['par_bailleur'] as $b)
          <div><div class="nom"><b>{{ $b->intitule }}</b><span>{{ $P::milliards($b->montant) }} Mds · {{ $P::nombre($b->decaissement) }} %</span></div>
            <x-sn.barre :pct="$b->decaissement" :perf="$b->decaissement" /></div>
        @empty
          <p class="sn-note">Aucun financement PTF saisi.</p>
        @endforelse
      </div>
    </section>
    <section class="sn-panneau">
      <h2>Par nature de financement</h2>
      <x-sn.pile :parts="$a['par_nature']->map(fn($n) => [$n->intitule, (float) $n->montant])->all()" />
      <h2>À construire dans ce module</h2>
      <div class="sn-chaine mots">
        <div class="sn-etape"><em>1</em><b>Partenaires</b><span>fiche partenaire</span></div>
        <div class="sn-etape"><em>2</em><b>Accords</b><span>de coopération</span></div>
        <div class="sn-etape"><em>3</em><b>Requêtes</b><span>de financement</span></div>
        <div class="sn-etape on"><em>4</em><b>Conventions</b><span>de financement</span></div>
        <div class="sn-etape"><em>5</em><b>Décaissements</b><span>par convention</span></div>
      </div>
    </section>
  </div>
  <x-sn.echelle />
</div>
@endsection
