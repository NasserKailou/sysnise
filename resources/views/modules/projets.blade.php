@extends('layouts.app')
@php($P = \App\Support\Performance::class)
@section('content')
<div class="sn-page">
  <div class="sn-fil"><span>Accueil › Module 2</span><span class="sn-pastille demo">{{ $perimetre->libelle() }}</span></div>

  <x-sn.bandeau surtitre="Module 2" titre="Projets et programmes"
    :pastilles="[$s['nb'] . ' projets', $s['nb_tutelles'] . ' tutelle(s)', $P::milliards($s['cout'], 0) . ' Mds FCFA']">
    Le projet saisit, la DEP de la tutelle valide, puis la DGPPD valide. Les informations demandées dépendent du niveau de maturation.
  </x-sn.bandeau>

  <div class="sn-cadrans">
    <x-sn.cadran lab="Projets" :val="$s['nb']" :sub="'dont ' . $s['nb_execution'] . ' en exécution'" />
    <x-sn.cadran lab="Projets en alerte" :val="$s['nb_alertes']" sub="retard, écart temps et décaissement" />
    <x-sn.cadran lab="Complétude des fiches" :val="$P::nombre($s['completude'])" unite="%" :perf="$s['completude']" :barre="$s['completude']" sub="plan de financement, cadre de résultats, suivi de l'année" />
    <x-sn.cadran lab="Suivi de l'année" :val="$P::nombre($s['suivi_annee'])" unite="%" :perf="$s['suivi_annee']" :barre="$s['suivi_annee']" :sub="'projets en exécution avec dépense saisie en ' . date('Y')" />
  </div>

  <nav class="sn-actions" aria-label="Actions du module">
    <a class="sn-action principale" href="{{ route('projets.create') }}"><x-sn.icone nom="plus" />Nouveau projet</a>
    <a class="sn-action" href="{{ route('projets.index') }}"><x-sn.icone nom="liste" />Liste des projets</a>
    <a class="sn-action" href="/donnee_indicateurs/parametreSaisie"><x-sn.icone nom="crayon" />Saisir le suivi</a>
    <a class="sn-action" href="{{ route('tableau_bord.global') }}"><x-sn.icone nom="barres" />Tableaux de bord</a>
  </nav>

  <div class="sn-grille2">
    <section class="sn-panneau">
      <h2>Projets par niveau de maturation</h2>
      <p class="sn-aide">Le niveau fixe les informations à renseigner</p>
      <div class="sn-chaine">
        @foreach($s['par_statut'] as $i => $st)
          <div class="sn-etape {{ $st->id == 3 ? 'on' : '' }}"><em>Niveau {{ $i + 1 }}</em><b>{{ $st->nb }}</b><span>{{ $st->intitule }}</span></div>
        @endforeach
      </div>
    </section>
    <section class="sn-panneau">
      <h2>À traiter par vous</h2>
      @if($aTraiter)
        <ul class="sn-liste">
          @foreach($aTraiter as [$niv, $tag, $txt])
            <li><span class="sn-tag {{ $niv }}">{{ $tag }}</span><span>{{ $txt }}</span></li>
          @endforeach
        </ul>
      @else
        <p class="sn-note">Rien en attente.</p>
      @endif
    </section>
  </div>

  <section class="sn-panneau">
    <h2>Derniers projets modifiés</h2>
    <p class="sn-aide">Cliquer sur un projet ouvre son tableau de bord</p>
    <div class="sn-tableau"><table>
      <thead><tr><th>Projet</th><th>Tutelle</th><th>Niveau</th><th>Complétude</th><th>Décaissement / temps</th><th>Alerte</th></tr></thead>
      <tbody>
      @forelse($recents as $p)
        <tr>
          <td><a href="{{ route('tableau_bord.projet', $p->id) }}"><b>{{ $p->sigle ?: $p->intitule }}</b></a></td>
          <td>{{ $p->tutelle }}</td>
          <td>{{ $p->statut }}</td>
          <td><div class="sn-prog"><x-sn.barre :pct="$p->completude" :perf="$p->completude" /><span>{{ $p->completude }} %</span></div></td>
          <td><div class="sn-prog"><x-sn.barre :pct="$p->perf" :perf="$p->perf" /><span>{{ $p->perf === null ? '—' : $P::nombre($p->perf) . ' %' }}</span></div></td>
          <td>@if($p->alerte)<span class="sn-tag {{ $p->alerte[0] }}">{{ $p->alerte[1] }}</span>@else — @endif</td>
        </tr>
      @empty
        <tr><td colspan="6">Aucun projet dans votre périmètre.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </section>

  <x-sn.echelle texte="Décaissement / temps : part du coût dépensée, rapportée à la part de la durée écoulée." />
</div>
@endsection
