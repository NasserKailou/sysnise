@extends('layouts.entree')
@section('titre', 'Choix du module')
@php($P = \App\Support\Performance::class)
@section('contenu')
<x-sn.bandeau surtitre="Bonjour {{ auth()->user()->name }}" titre="Choisissez votre module"
  :pastilles="['Profil : ' . $perimetre->libelle(), now()->format('d/m/Y'), '3 modules']">
  Chaque carte montre l'état du module avant de l'ouvrir : volumes et niveau de remplissage.
</x-sn.bandeau>

<div class="sn-plateformes">
  <a class="sn-plat m1" href="{{ route('modules.cadres') }}">
    <div class="sn-plat-haut"><span class="sn-plat-ico"><x-sn.icone nom="cible" /></span><div><b>Cadres stratégiques</b><small>Module 1</small></div></div>
    <div class="sn-plat-milieu">
      <div class="sn-duo"><div><b>{{ $cadres['nb_cadres'] }}</b><span>cadres en vigueur</span></div><div><b>{{ $cadres['nb_indicateurs'] }}</b><span>indicateurs</span></div></div>
      <div class="sn-jauge"><div><span>Indicateurs renseignés</span><b>{{ $P::nombre($cadres['renseignement']) }} %</b></div><x-sn.barre :pct="$cadres['renseignement']" :perf="$cadres['renseignement']" /></div>
    </div>
    <div class="sn-plat-pied"><span class="sn-role">{{ $perimetre->droit() }}</span><span>Ouvrir →</span></div>
  </a>

  <a class="sn-plat m2" href="{{ route('modules.projets') }}">
    <div class="sn-plat-haut"><span class="sn-plat-ico"><x-sn.icone nom="dossier" /></span><div><b>Projets et programmes</b><small>Module 2</small></div></div>
    <div class="sn-plat-milieu">
      <div class="sn-duo"><div><b>{{ $s['nb'] }}</b><span>projets</span></div><div><b>{{ $P::milliards($s['cout'], 0) }} Mds</b><span>FCFA</span></div></div>
      <div class="sn-jauge"><div><span>Complétude des fiches</span><b>{{ $P::nombre($s['completude']) }} %</b></div><x-sn.barre :pct="$s['completude']" :perf="$s['completude']" /></div>
    </div>
    <div class="sn-plat-pied"><span class="sn-role">{{ $perimetre->droit() }}</span><span>Ouvrir →</span></div>
  </a>

  <a class="sn-plat m3" href="{{ route('modules.apd') }}">
    <div class="sn-plat-haut"><span class="sn-plat-ico"><x-sn.icone nom="globe" /></span><div><b>Aide publique au développement</b><small>Module 3</small></div></div>
    <div class="sn-plat-milieu">
      <div class="sn-duo"><div><b>{{ $apd['nb_partenaires'] }}</b><span>partenaires</span></div><div><b>{{ $P::milliards($apd['total'], 0) }} Mds</b><span>FCFA des PTF</span></div></div>
      <div class="sn-jauge"><div><span>Décaissement des financements PTF</span><b>{{ $P::nombre($apd['decaissement']) }} %</b></div><x-sn.barre :pct="$apd['decaissement']" :perf="$apd['decaissement']" /></div>
    </div>
    <div class="sn-plat-pied"><span class="sn-role">En construction</span><span>Ouvrir →</span></div>
  </a>
</div>

<x-sn.echelle texte="La couleur d'une jauge suit son niveau." />
@endsection
