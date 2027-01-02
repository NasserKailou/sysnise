@extends('layouts.app')
@php
  $P = \App\Support\Performance::class;
  $l = $ligne; $p = $projet;
  $interne = $perimetre->profil() !== 'lecteur';
  $fmtDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
  $maxAn = max(1, (float) $annees->max(fn($a) => max($a->budgetise, $a->depense)));
@endphp
@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-evaluation.css') }}?v={{ @filemtime(public_path('css/sysnise-evaluation.css')) }}">
@endpush
@section('content')
<div class="sn-page">
  <div class="sn-controle">
    <span><b>Profil connecté :</b> {{ $perimetre->libelle() }}</span>
    <nav class="sn-onglets" aria-label="Vue">
      <a href="{{ route('tableau_bord.global') }}">Vue globale</a>
      <a class="on" href="{{ route('tableau_bord.projet', $p->id) }}">Vue projet</a>
    </nav>
  </div>

  <x-sn.echelle texte="Pour le décaissement, les activités et les indicateurs d'un projet, l'attendu est le temps consommé." />

  <x-sn.bandeau :surtitre="($p->sigle ?: 'Projet') . ' · Projet n° ' . $p->id" :titre="$p->intitule" :drapeau="true"
    :pastilles="['Statut : ' . ($l->statut ?? '—'), 'Priorité : ' . ($p->priorite ?? '—'), 'Situation au ' . now()->format('d/m/Y')]">
    <x-slot:apres>
      <dl class="sn-meta" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px 18px;border-top:1px solid rgba(255,255,255,.2);padding-top:14px;margin:0">
        <div><dt class="sn-surtitre" style="font-size:11px">Institution de tutelle</dt><dd style="margin:2px 0 0">{{ $l->tutelle ?? '—' }}</dd></div>
        <div><dt class="sn-surtitre" style="font-size:11px">Secteur</dt><dd style="margin:2px 0 0">{{ $l->secteur ?? '—' }}</dd></div>
        <div><dt class="sn-surtitre" style="font-size:11px">Zones d'intervention</dt><dd style="margin:2px 0 0">{{ $zones->count() ? $zones->count() . ' zone(s)' : '—' }}</dd></div>
        <div><dt class="sn-surtitre" style="font-size:11px">Cadre de résultats</dt><dd style="margin:2px 0 0">{{ $p->cadre ?? 'Non initialisé' }}</dd></div>
      </dl>
      <div style="display:flex;flex-wrap:wrap;gap:8px">
        <a class="btn btn-light btn-sm" href="{{ route('projets.show', $p->id) }}">Ouvrir la fiche projet</a>
        @if($interne)<a class="btn btn-light btn-sm" href="/donnee_indicateurs/parametreSaisie">Saisir le suivi</a>@endif
        @if(app(\App\Support\Access\AccessManager::class)->peutOuvrir(auth()->user(), 'projets.export'))<a class="btn btn-light btn-sm" href="{{ route('projets.export', $p->id) }}"><i class="bi bi-file-earmark-excel"></i> Exporter en Excel</a>@endif
      </div>
    </x-slot:apres>
  </x-sn.bandeau>

  <div class="sn-cadrans">
    <x-sn.cadran lab="Coût total" :val="$P::milliards($l->cout)" unite="Mds FCFA" :sub="$P::milliards($l->plan) . ' Mds au plan de financement'" />
    <x-sn.cadran lab="Taux de décaissement" :val="$P::nombre($l->decaissement)" unite="%" :perf="$l->perf" :barre="$l->decaissement"
      :sub="$P::milliards($l->depense) . ' Mds dépensés sur ' . $P::milliards($l->cout)" />
    <x-sn.cadran lab="Exécution du budget" :val="$P::nombre($l->execution_budget)" unite="%" :perf="$l->execution_budget" :barre="$l->execution_budget"
      :sub="$P::milliards($l->depense) . ' Mds sur ' . $P::milliards($l->budgetise) . ' budgétisés'" />
    @php($perfAct = ($l->temps && $pct_terminees !== null) ? round($pct_terminees * 100 / $l->temps, 1) : null)
    <x-sn.cadran lab="Activités terminées" :val="$nb_terminees" :unite="'sur ' . $nb_activites" :perf="$perfAct" :barre="$pct_terminees"
      :sub="$P::nombre($pct_terminees) . ' % des activités'" />
    <x-sn.cadran lab="Temps consommé" :val="$P::nombre($l->temps)" unite="%" :barre="$l->temps" :neutre="true"
      :sub="'Fin prévue le ' . ($l->fin ? $l->fin->format('d/m/Y') : '—')" />
  </div>

  <div class="sn-grille2">
    <section class="sn-panneau">
      <h2>Type et nature du financement</h2>
      <p class="sn-aide">Plan de financement, en millions de FCFA</p>
      @php($src = $source->map(fn($x) => [$x->intitule, (float) $x->montant])->all())
      @if($reste > 0) @php($src[] = ['À rechercher', $reste, 'var(--sn-piste)']) @endif
      <span class="sn-soustitre">Par type (source)</span>
      <x-sn.pile :parts="$src" />
      @php($nat = $nature->map(fn($x) => [$x->intitule, (float) $x->montant])->all())
      @if($reste > 0) @php($nat[] = ['À rechercher', $reste, 'var(--sn-piste)']) @endif
      <span class="sn-soustitre">Par nature</span>
      <x-sn.pile :parts="$nat" />
      <span class="sn-soustitre">Par bailleur</span>
      <div class="sn-lignes">
        @foreach($bailleur as $b)
          <div><div class="nom"><b>{{ $b->intitule }}</b><span>{{ $P::millions($b->montant) }} · {{ $b->statuts ?? '—' }}</span></div>
            <x-sn.barre :pct="$P::ratio((float) $b->montant, (float) $l->cout)" couleur="neutre" /></div>
        @endforeach
      </div>
    </section>

    <section class="sn-panneau">
      @php($ecart = ($l->temps !== null && $l->decaissement !== null) ? round($l->temps - $l->decaissement) : null)
      <h2>{{ $ecart !== null && $ecart > 10 ? "Le temps avance plus vite que l'argent" : 'Temps et décaissement' }}</h2>
      <p class="sn-aide">Trois mesures sur la même échelle de 0 à 100 %</p>
      <div class="sn-lignes">
        <div><div class="nom"><b>Temps consommé</b><span>{{ $P::nombre($l->temps) }} %</span></div><x-sn.barre :pct="$l->temps" :neutre="true" :grande="true" /></div>
        <div><div class="nom"><b>Décaissement</b><span>{{ $P::nombre($l->decaissement) }} %</span></div><x-sn.barre :pct="$l->decaissement" :perf="$l->perf" :grande="true" /></div>
        <div><div class="nom"><b>Activités terminées</b><span>{{ $P::nombre($pct_terminees) }} %</span></div><x-sn.barre :pct="$pct_terminees" :perf="$perfAct" :grande="true" /></div>
      </div>
      @if($ecart !== null)
        @php($nv = $P::niveau($l->perf))
        <div class="sn-verdict {{ $nv >= 4 ? 'ok' : ($nv == 3 ? 'moyen' : '') }}">
          @if($ecart > 10) Écart de {{ $ecart }} points entre le temps consommé et le décaissement.
            {{ $nv <= 2 ? 'Au rythme actuel, le projet ne sera pas achevé à la date prévue.' : 'Le rythme de décaissement doit accélérer pour tenir la date prévue.' }}
          @else Le décaissement suit le calendrier. @endif
        </div>
      @endif
      <span class="sn-soustitre">Jalons</span>
      <ol class="sn-jalons">
        <li><span>Approbation</span><span class="d">{{ $fmtDate($p->date_approbation) }}</span></li>
        <li><span>Signature de la convention</span><span class="d">{{ $fmtDate($p->date_signature) }}</span></li>
        <li><span>Mise en vigueur</span><span class="d">{{ $fmtDate($p->date_mise_en_vigueur) }}</span></li>
        <li><span>Démarrage effectif</span><span class="d">{{ $fmtDate($p->date_demarrage_effectif ?? $p->date_debut_effective) }}</span></li>
        <li class="avenir"><span>Fin prévue{{ !empty($p->date_prorogation) ? ', avec prorogation' : ', sans prorogation' }}</span><span class="d">{{ $l->fin ? $l->fin->format('d/m/Y') : '—' }}</span></li>
      </ol>
    </section>
  </div>

  <div class="sn-grille2">
    <section class="sn-panneau">
      <h2>Budget par année</h2>
      <p class="sn-aide">Millions de FCFA · la couleur du dépensé suit la part du budget de l'année dépensée</p>
      @if($annees->count())
        <div style="display:grid;grid-template-columns:repeat({{ $annees->count() }},1fr);gap:14px;align-items:end;height:190px;border-bottom:1px solid var(--sn-trait);padding:18px 4px 0">
          @foreach($annees as $a)
            @php($pa = $P::ratio((float) $a->depense, (float) $a->budgetise))
            <div style="display:flex;gap:5px;align-items:flex-end;justify-content:center;height:100%">
              <i title="Budgétisé {{ $P::millions($a->budgetise) }}" style="display:block;width:38%;max-width:34px;border-radius:5px 5px 0 0;background:var(--sn-ciel);height:{{ 100 * $a->budgetise / $maxAn }}%;position:relative"><span style="position:absolute;top:-17px;left:50%;transform:translateX(-50%);font-style:normal;font-size:11px;color:var(--sn-gris);white-space:nowrap">{{ $P::millions($a->budgetise) }}</span></i>
              <i title="Dépensé {{ $P::millions($a->depense) }}" class="{{ $P::classe($pa) }}" style="display:block;width:38%;max-width:34px;border-radius:5px 5px 0 0;background:var(--sn-p{{ $P::niveau($pa) ?? 1 }});height:{{ 100 * $a->depense / $maxAn }}%;position:relative"><span style="position:absolute;top:-17px;left:50%;transform:translateX(-50%);font-style:normal;font-size:11px;color:var(--sn-gris);white-space:nowrap">{{ $P::millions($a->depense) }}</span></i>
            </div>
          @endforeach
        </div>
        <div style="display:grid;grid-template-columns:repeat({{ $annees->count() }},1fr);gap:14px;text-align:center;font-size:12px;color:var(--sn-gris)">
          @foreach($annees as $a)<span>{{ $a->annee }}</span>@endforeach
        </div>
        <div class="sn-legende"><span><i style="background:var(--sn-ciel)"></i>Budgétisé</span><span>Dépensé : couleur du niveau</span></div>
      @else
        <p class="sn-note">Aucun budget annuel saisi.</p>
      @endif
    </section>

    <section class="sn-panneau">
      <h2>Exécution par composante</h2>
      <p class="sn-aide">Dépensé sur prévu, en millions de FCFA</p>
      <div class="sn-lignes">
        @forelse($composantes as $c)
          @php($pc = $P::ratio((float) $c->depense, (float) $c->prevu))
          @php($pcPerf = ($l->temps && $pc !== null) ? $pc * 100 / $l->temps : null)
          <div><div class="nom"><b>{{ $c->intitule }}</b><span>{{ $P::millions($c->depense) }} / {{ $P::millions($c->prevu) }} · {{ $P::nombre($pc) }} %</span></div>
            <x-sn.barre :pct="$pc" :perf="$pcPerf" /></div>
        @empty
          <p class="sn-note">Aucune composante au plan de financement.</p>
        @endforelse
      </div>
      @if($nb_activites)
        <span class="sn-soustitre">Activités par statut · {{ $nb_activites }} au total</span>
        <x-sn.pile unite="nombre" :parts="$activites->map(fn($a) => [$a->statut, (int) $a->nb])->all()" />
      @endif
    </section>
  </div>

  <section class="sn-panneau">
    <h2>Indicateurs du cadre de résultats</h2>
    <p class="sn-aide">Progression = (réalisé − référence) / (cible − référence) · valeurs validées uniquement · niveau = progression rapportée au temps consommé</p>
    <div class="sn-tableau"><table>
      <thead><tr><th>Indicateur</th><th>Unité</th><th class="r">Référence</th><th class="r">Cible</th><th class="r">Réalisé</th><th>Progression</th><th>Niveau</th></tr></thead>
      <tbody>
      @forelse($indicateurs as $i)
        @php($pi = ($i->progression !== null && $l->temps) ? $i->progression * 100 / $l->temps : null)
        <tr>
          <td>{{ $i->intitule }}</td><td>{{ $i->unite ?? '—' }}</td>
          <td class="r num">{{ $P::nombre($i->reference, 1) }}</td><td class="r num">{{ $P::nombre($i->cible, 1) }}</td>
          <td class="r num">{{ $P::nombre($i->realise, 1) }}</td>
          <td><div class="sn-prog"><x-sn.barre :pct="$i->progression" :perf="$pi" /><span class="num">{{ $i->progression === null ? '—' : $P::nombre($i->progression) . ' %' }}</span></div></td>
          <td><x-sn.niveau :perf="$pi" /></td>
        </tr>
      @empty
        <tr><td colspan="7">Aucun indicateur rattaché au cadre de résultats du projet.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </section>

  @includeWhen($evaluations !== null, 'tableau_bord._evaluations_projet')

  @if($interne)
  <div class="sn-grille2">
    <section class="sn-panneau">
      <h2>Gouvernance</h2>
      <div class="sn-faits">
        @php($pa = $pilotage_annee)
        <div class="sn-fait {{ $pa ? $P::classe($P::ratio($pa->nb_sessions_tenues, $pa->nb_sessions_prevues)) : '' }}"><b>{{ $pa ? $pa->nb_sessions_tenues . ' / ' . $pa->nb_sessions_prevues : '—' }}</b><span>sessions de pilotage tenues en {{ date('Y') }}</span></div>
        <div class="sn-fait {{ $P::classe($P::ratio($pilotage_cumul['tenues'], $pilotage_cumul['prevues'])) }}"><b>{{ $pilotage_cumul['prevues'] ? $pilotage_cumul['tenues'] . ' / ' . $pilotage_cumul['prevues'] : '—' }}</b><span>sessions tenues depuis le démarrage</span></div>
        <div class="sn-fait {{ $audit ? ($audit->comptes_certifies ? 'lv4' : 'lv1') : '' }}"><b>{{ $audit ? ($audit->comptes_certifies ? 'Oui' : 'Non') : '—' }}</b><span>comptes {{ $audit->exercice ?? '' }} certifiés</span></div>
        <div class="sn-fait {{ $audit ? $P::classe($P::ratio($audit->nb_recommandations_mises_oeuvre, $audit->nb_recommandations_formulees)) : '' }}"><b>{{ $audit ? $audit->nb_recommandations_mises_oeuvre . ' / ' . $audit->nb_recommandations_formulees : '—' }}</b><span>recommandations d'audit mises en œuvre</span></div>
      </div>
      <p class="sn-note">Dernier rapport déposé : {{ $rapport ? (($rapport->type ?? 'rapport') . ', ' . $fmtDate($rapport->date_rapport)) : 'aucun' }}.</p>
    </section>
    <section class="sn-panneau">
      <h2>Alertes</h2>
      @if($alertes)
        <ul class="sn-liste">
          @foreach($alertes as [$niv, $txt])
            <li><span class="sn-tag {{ $niv }}">{{ ['critique' => 'Critique', 'attention' => 'Attention', 'info' => 'À suivre'][$niv] }}</span><span>{{ $txt }}</span></li>
          @endforeach
        </ul>
      @else
        <p class="sn-note">Aucune alerte.</p>
      @endif
    </section>
  </div>
  @else
    <p class="sn-note">Profil en lecture : seules les données validées sont affichées. La gouvernance et les alertes internes ne sont pas visibles.</p>
  @endif
</div>
@endsection
