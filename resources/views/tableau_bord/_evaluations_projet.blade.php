{{-- Dernière évaluation du projet sur chaque grille. --}}
@php
  $acces = app(\App\Support\Access\AccessManager::class);
  $peut = fn (string $route) => $acces->peutOuvrir(auth()->user(), $route);
@endphp
<section class="sn-panneau">
  <div class="sn-ligne">
    <h2>Évaluation du projet</h2>
    @if($peut('evaluations.store'))
      <a class="btn btn-sm btn-outline-primary" href="{{ route('evaluations.index', ['projet' => $p->id]) }}">Nouvelle évaluation</a>
    @endif
  </div>
  @if($evaluations->isEmpty())
    <p class="sn-note">{{ $interne ? 'Ce projet n’a pas encore été évalué.' : 'Aucune évaluation validée pour ce projet.' }}</p>
  @else
    <p class="sn-aide">Dernière évaluation sur chaque grille, avec la note par rubrique</p>
    <div class="sn-grille2">
      @foreach($evaluations as $x)
        @php($e = $x->evaluation)
        <article class="ev-grille">
          <div class="ev-corps-tb">
            <span class="ev-note" style="--c: {{ $e->classe?->couleur ?? '#8c99b3' }}; --p: {{ (float) $e->pourcentage }}">
              <b>{{ $e->pourcentage === null ? '—' : $P::nombre($e->pourcentage) }}</b>@if($e->pourcentage !== null)<small>%</small>@endif
            </span>
            <div class="ev-corps">
              <h2>{{ $e->grille->intitule }}</h2>
              <small>{{ $e->date_evaluation?->format('d/m/Y') }} · {{ $e->auteur?->name }} · {{ $x->repondus }} / {{ $x->criteres }} critères</small>
              <span class="ev-pastilles">
                <span class="ev-statut {{ $e->statut }}">{{ \App\Models\Evaluation::STATUTS[$e->statut] }}</span>
                @if($e->classe)<span class="ev-classe" style="--c: {{ $e->classe->couleur }}">{{ $e->classe->libelle }}</span>@endif
              </span>
              @if($x->precedente && $e->pourcentage !== null && round($e->pourcentage - $x->precedente->pourcentage, 1) != 0)
                @php($ecartNote = round($e->pourcentage - $x->precedente->pourcentage, 1))
                <small>{{ $ecartNote > 0 ? '+' : '' }}{{ $P::nombre($ecartNote, 1) }} point(s) depuis l’évaluation du {{ $x->precedente->date_evaluation?->format('d/m/Y') }}</small>
              @endif
            </div>
          </div>
          <div class="sn-lignes">
            @foreach($x->rubriques as $r)
              <div><div class="nom"><b>{{ $r->intitule }}</b><span>{{ $P::nombre($r->score, 1) }} / {{ $P::nombre($r->max, 1) }}</span></div>
                <x-sn.barre :pct="$r->pourcentage" couleur="neutre" /></div>
            @endforeach
          </div>
          @if($x->analyse)
            <div class="sn-faits">
              @foreach(['financier' => ['VAN financière', 'TRI financier'], 'economique' => ['VAN économique', 'TRI économique']] as $cle => [$van, $tri])
                <div class="sn-fait {{ $x->analyse[$cle]['van'] >= 0 ? 'lv4' : 'lv1' }}"><b>{{ $P::nombre($x->analyse[$cle]['van']) }}</b><span>{{ $van }}</span></div>
                <div class="sn-fait"><b>{{ $x->analyse[$cle]['tri'] === null ? '—' : $P::nombre($x->analyse[$cle]['tri'], 1) . ' %' }}</b><span>{{ $tri }}</span></div>
              @endforeach
            </div>
          @endif
          @if($peut('evaluations.show'))
            <footer><a class="btn btn-sm btn-primary" href="{{ route('evaluations.show', $e) }}">Ouvrir l’évaluation</a></footer>
          @endif
        </article>
      @endforeach
    </div>
  @endif
</section>
