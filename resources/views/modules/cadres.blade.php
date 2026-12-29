@extends('layouts.app')
@php($P = \App\Support\Performance::class)
@section('content')
<div class="sn-page">
  <div class="sn-fil"><span>Accueil › Module 1</span><span class="sn-pastille demo">{{ $perimetre->libelle() }}</span></div>

  <x-sn.bandeau surtitre="Module 1" titre="Cadres stratégiques de développement"
    :pastilles="[$c['nb_cadres'] . ' cadre(s) en vigueur', $c['nb_indicateurs'] . ' indicateurs', 'Période ' . date('Y')]">
    Définir les cadres et leurs indicateurs, saisir les valeurs, les faire valider, puis les publier.
  </x-sn.bandeau>

  <div class="sn-cadrans">
    <x-sn.cadran lab="Cadres en vigueur" :val="$c['nb_cadres']" :sub="$c['nb_cadres_total'] . ' cadre(s) enregistré(s)'" />
    <x-sn.cadran lab="Indicateurs" :val="$c['nb_indicateurs']" :sub="'dont ' . $c['nb_avec_cible'] . ' avec une cible'" />
    <x-sn.cadran lab="Taux de renseignement" :val="$P::nombre($c['renseignement'])" unite="%" :perf="$c['renseignement']" :barre="$c['renseignement']" sub="indicateurs avec une réalisation validée" />
    <x-sn.cadran lab="Cibles atteintes" :val="$P::nombre($c['cibles_atteintes'])" unite="%" :perf="$c['cibles_atteintes']" :barre="$c['cibles_atteintes']" sub="indicateurs à 75 % ou plus de leur cible" />
  </div>

  <nav class="sn-actions" aria-label="Actions du module">
    <a class="sn-action principale" href="/cadre_developpements/create"><x-sn.icone nom="plus" />Nouveau cadre</a>
    <a class="sn-action" href="/donnee_indicateurs/create"><x-sn.icone nom="crayon" />Saisir des valeurs</a>
    <a class="sn-action" href="/donnee_indicateurs/uploadData"><x-sn.icone nom="importer" />Importer un fichier</a>
    @if($perimetre->peutValider())
      <a class="sn-action" href="/donnee_indicateurs/validation"><x-sn.icone nom="valider" />Valider les données</a>
    @endif
    <a class="sn-action" href="/donnee_indicateurs/extractionDonnees"><x-sn.icone nom="extraire" />Extraire</a>
  </nav>

  <div class="sn-grille2">
    <section class="sn-panneau">
      <h2>Cadres et taux de renseignement</h2>
      <p class="sn-aide">Part des indicateurs du cadre qui ont une réalisation validée</p>
      <div class="sn-lignes">
        @forelse($c['par_cadre'] as $cd)
          <div><div class="nom"><b>{{ $cd->intitule }}@if($cd->periode) · {{ $cd->periode }}@endif</b><span>{{ $cd->nb }} indicateurs · {{ $P::nombre($cd->renseignement) }} %</span></div>
            <x-sn.barre :pct="$cd->renseignement" :perf="$cd->renseignement" /></div>
        @empty
          <p class="sn-note">Aucun cadre stratégique enregistré.</p>
        @endforelse
      </div>
    </section>

    <section class="sn-panneau">
      <h2>Circuit des valeurs</h2>
      <div class="sn-chaine">
        <a class="sn-etape on" href="/donnee_indicateurs/validation"><em>Étape 1</em><b>{{ $P::nombre($c['circuit']['en_attente']) }}</b><span>à valider</span></a>
        <a class="sn-etape" href="/donnee_indicateurs/validees"><em>Étape 2</em><b>{{ $P::nombre($c['circuit']['valide']) }}</b><span>validées</span></a>
        <a class="sn-etape" href="/donnee_indicateurs/rejetees"><em>Retour</em><b>{{ $P::nombre($c['circuit']['rejete']) }}</b><span>rejetées</span></a>
      </div>
      <p class="sn-note">Le statut « brouillon » n'existe pas encore dans la base : une valeur saisie part directement en validation.</p>
    </section>
  </div>

  <x-sn.echelle />
</div>
@endsection
