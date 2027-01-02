{{-- Évaluations des projets du périmètre et des cadres stratégiques. --}}
@php
  $ev = $evaluations;
  $interne = $perimetre->profil() !== 'lecteur';
  $acces = app(\App\Support\Access\AccessManager::class);
  $ouvrir = $acces->peutOuvrir(auth()->user(), 'evaluations.show');
@endphp
<section class="sn-panneau">
  <div class="sn-ligne">
    <h2>Évaluation des projets et programmes</h2>
    <a class="btn btn-sm btn-outline-primary" href="{{ route('evaluations.index') }}">Toutes les évaluations</a>
  </div>
  <p class="sn-aide">Dernière évaluation validée de chaque projet. Les notes de grilles différentes ne sont pas mélangées.</p>
  <div class="sn-cadrans">
    <x-sn.cadran lab="Projets évalués" :val="$ev['evalues']" :unite="'sur ' . $ev['nb_projets']" :barre="$P::ratio($ev['evalues'], $ev['nb_projets'])" :neutre="true" sub="au moins une évaluation validée" />
    <x-sn.cadran lab="Note moyenne ex ante" :val="$P::nombre($ev['moyenne'], 1)" unite="%" :sub="$ev['nb_reference'] . ' projet(s) noté(s)'" />
    @if($interne)
      <x-sn.cadran lab="À valider" :val="$ev['a_valider']" sub="soumises à la DEP ou à la DGPPD" />
      <x-sn.cadran lab="En cours de saisie" :val="$ev['en_cours']" sub="brouillons et dossiers renvoyés" />
    @endif
  </div>

  <div class="sn-grille2">
    <div>
      <span class="sn-soustitre">Appréciation ex ante des projets</span>
      <x-sn.pile unite="nombre" :parts="$ev['appreciations']" />
    </div>
    <div>
      <span class="sn-soustitre">Note moyenne par grille</span>
      <div class="sn-lignes">
        @forelse($ev['grilles'] as $g)
          <div><div class="nom"><b>{{ $g->intitule }}</b><span>{{ $g->nb }} projet(s) · {{ $P::nombre($g->moyenne, 1) }} %</span></div>
            <x-sn.barre :pct="$g->moyenne" couleur="neutre" /></div>
        @empty
          <p class="sn-note">Aucune évaluation validée.</p>
        @endforelse
      </div>
    </div>
  </div>

  @if($ev['cadres']->isNotEmpty())
    <span class="sn-soustitre">Cadres stratégiques évalués</span>
    <div class="sn-tableau"><table>
      <thead><tr><th>Cadre</th><th>Grille</th><th>Date</th><th class="r">Note</th><th>Appréciation</th><th>Statut</th></tr></thead>
      <tbody>
      @foreach($ev['cadres'] as $e)
        <tr>
          <td>@if($ouvrir)<a href="{{ route('evaluations.show', $e) }}"><b>{{ $e->cadre->intitule }}</b></a>@else<b>{{ $e->cadre->intitule }}</b>@endif</td>
          <td>{{ $e->grille?->intitule }}</td>
          <td>{{ $e->date_evaluation?->format('d/m/Y') }}</td>
          <td class="r num">{{ $e->pourcentage === null ? '—' : $P::nombre($e->pourcentage) . ' %' }}</td>
          <td>@if($e->classe)<span class="ev-classe" style="--c: {{ $e->classe->couleur }}">{{ $e->classe->libelle }}</span>@else — @endif</td>
          <td><span class="ev-statut {{ $e->statut }}">{{ \App\Models\Evaluation::STATUTS[$e->statut] }}</span></td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  @endif
</section>
