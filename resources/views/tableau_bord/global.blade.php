@extends('layouts.app')
@php($P = \App\Support\Performance::class)
@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-evaluation.css') }}?v={{ @filemtime(public_path('css/sysnise-evaluation.css')) }}">
@endpush
@section('content')
<div class="sn-page">
  <div class="sn-controle">
    <span><b>Profil connecté :</b> {{ $perimetre->libelle() }}</span>
    <nav class="sn-onglets" aria-label="Vue">
      <a class="on" href="{{ route('tableau_bord.global') }}">Vue globale</a>
      @if($projets->first())<a href="{{ route('tableau_bord.projet', $projets->first()->id) }}">Vue projet</a>@endif
    </nav>
  </div>

  <x-sn.echelle texte="Réalisé rapporté à l'attendu. Pour le décaissement d'un projet, l'attendu est le temps consommé." />

  <x-sn.bandeau surtitre="SysNISE · Tableau de bord global" :titre="$perimetre->voitTout() ? 'Portefeuille national' : ($perimetre->profil() === 'dep' ? 'Portefeuille du ministère' : 'Mes projets')"
    :pastilles="[$perimetre->droit(), 'Situation au ' . now()->format('d/m/Y'), 'Exercice ' . date('Y')]" :drapeau="true">
    {{ $perimetre->description() }}
  </x-sn.bandeau>

  <div class="sn-cadrans">
    <x-sn.cadran lab="Projets" :val="$s['nb']" :sub="'dont ' . $s['nb_execution'] . ' en exécution'" />
    <x-sn.cadran lab="Coût total" :val="$P::milliards($s['cout'], 0)" unite="Mds FCFA" :sub="$s['nb_tutelles'] . ' ministère(s) et institution(s)'" />
    <x-sn.cadran lab="Taux de décaissement" :val="$P::nombre($s['decaissement'])" unite="%" :perf="$s['decaissement']" :barre="$s['decaissement']" sub="dépensé / coût total" />
    <x-sn.cadran lab="Exécution du budget" :val="$P::nombre($s['execution_budget'])" unite="%" :perf="$s['execution_budget']" :barre="$s['execution_budget']" sub="dépensé / budgétisé" />
    <x-sn.cadran lab="Projets en alerte" :val="$s['nb_alertes']" sub="retard, écart temps et décaissement" />
  </div>

  <div class="sn-grille2">
    @if($aTraiter)
    <section class="sn-panneau">
      <h2>À traiter par vous</h2>
      <ul class="sn-liste">
        @foreach($aTraiter as [$niv, $tag, $txt])
          <li><span class="sn-tag {{ $niv }}">{{ $tag }}</span><span>{{ $txt }}</span></li>
        @endforeach
      </ul>
    </section>
    @endif
    <section class="sn-panneau">
      <h2>Financement par nature</h2>
      <p class="sn-aide">Plans de financement du périmètre, en millions de FCFA</p>
      @php($parts = $nature->map(fn($n) => [$n->intitule, (float) $n->montant])->all())
      @php($reste = max(0, $s['cout'] - collect($parts)->sum(fn($p) => $p[1])))
      @if($reste > 0) @php($parts[] = ['À rechercher', $reste, 'var(--sn-piste)']) @endif
      <x-sn.pile :parts="$parts" />
      <span class="sn-soustitre">Projets par statut</span>
      <x-sn.pile unite="nombre" :parts="$s['par_statut']->filter(fn($x) => $x->nb > 0)->map(fn($x) => [$x->intitule, $x->nb])->values()->all()" />
    </section>
  </div>

  @includeWhen($evaluations !== null, 'tableau_bord._evaluations_global')

  @if($qualite)
  <section class="sn-panneau">
    <h2>Qualité des données par ministère</h2>
    <p class="sn-aide">Réservé à la DGPPD · complétude moyenne des fiches (plan de financement, cadre de résultats, suivi de l'année)</p>
    <div class="sn-lignes">
      @foreach($qualite as $q)
        <div><div class="nom"><b>{{ $q->tutelle }}</b><span>{{ $q->nb }} projet(s) · {{ $q->completude }} %</span></div>
          <x-sn.barre :pct="$q->completude" :perf="$q->completude" /></div>
      @endforeach
    </div>
  </section>
  @endif

  <section class="sn-panneau">
    <div class="sn-ligne">
      <h2>Projets du périmètre</h2>
      @if(app(\App\Support\Access\AccessManager::class)->peutOuvrir(auth()->user(), 'projets.export_tous') && $projets->count())
        <a class="btn btn-sm btn-outline-primary" href="{{ route('projets.export_tous') }}"><i class="bi bi-file-earmark-excel"></i> Exporter en Excel</a>
      @endif
    </div>
    <p class="sn-aide">Cliquer sur un projet ouvre son tableau de bord</p>
    <div class="sn-tableau"><table>
      <thead><tr><th>Projet</th><th>Tutelle</th><th>Statut</th><th class="r">Coût (Mds)</th><th>Décaissement</th><th>Temps consommé</th>@if($evaluations !== null)<th>Évaluation ex ante</th>@endif<th>Alerte</th></tr></thead>
      <tbody>
      @forelse($projets as $p)
        <tr>
          <td><a href="{{ route('tableau_bord.projet', $p->id) }}"><b>{{ $p->sigle ?: \Illuminate\Support\Str::limit($p->intitule, 40) }}</b></a></td>
          <td>{{ $p->tutelle }}</td>
          <td>{{ $p->statut }}</td>
          <td class="r num">{{ $P::milliards($p->cout) }}</td>
          <td><div class="sn-prog"><x-sn.barre :pct="$p->decaissement" :perf="$p->perf" /><span class="num">{{ $P::nombre($p->decaissement) }} %</span></div></td>
          <td><div class="sn-prog"><x-sn.barre :pct="$p->temps" :neutre="true" /><span class="num">{{ $p->temps === null ? '—' : $P::nombre($p->temps) . ' %' }}</span></div></td>
          @if($evaluations !== null)
            @php($e = $evaluations['par_projet'][$p->id] ?? null)
            <td>
              @if(!$e)<span class="sn-tag">Non évalué</span>
              @elseif($e->statut === 'validee')<span class="ev-classe" style="--c: {{ $e->classe?->couleur ?? '#8c99b3' }}" title="{{ $e->classe?->libelle }}">{{ $P::nombre($e->pourcentage) }} %</span>
              @else<span class="ev-statut {{ $e->statut }}">{{ \App\Models\Evaluation::STATUTS[$e->statut] }}</span>@endif
            </td>
          @endif
          <td>@if($p->alerte)<span class="sn-tag {{ $p->alerte[0] }}">{{ $p->alerte[1] }}</span>@else <span class="sn-tag">Aucune</span> @endif</td>
        </tr>
      @empty
        <tr><td colspan="{{ $evaluations !== null ? 8 : 7 }}">Aucun projet dans votre périmètre.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </section>
</div>
@endsection
