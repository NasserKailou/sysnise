@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-evaluation.css') }}?v={{ @filemtime(public_path('css/sysnise-evaluation.css')) }}">
@endpush

@section('content')
@php
    $acces = app(\App\Support\Access\AccessManager::class);
    $peut = fn (string $route) => $acces->peutOuvrir(auth()->user(), $route);
    $N = \App\Support\Nombre::class;
    $grille = $evaluation->grille;
    $ouverte = $evaluation->modifiable();
    $projet = $evaluation->projet;
    $config = [
        'arbre' => $arbre,
        'reponses' => (object) $reponses,
        'bilan' => $bilan,
        'analyse' => $analyse,
        'flux' => $evaluation->flux->map(fn ($f) => $f->only(array_merge(['annee'], \App\Support\Evaluation\AnalyseFinanciere::COLONNES)))->values(),
        'corrections' => \App\Support\Evaluation\AnalyseFinanciere::CORRECTIONS,
        'urls' => [
            'reponses' => url("evaluations/{$evaluation->id}/reponses"),
            'analyse' => route('evaluations.analyse.update', $evaluation),
        ],
        'droits' => [
            'repondre' => $ouverte && $peut('evaluations.reponses.update'),
            'analyser' => $ouverte && $peut('evaluations.analyse.update'),
        ],
    ];
@endphp
<div class="sn-page ev ev-large" id="saisie">
    <div class="sn-fil">
        <a href="{{ route('evaluations.index') }}">‹ Toutes les évaluations</a>
        <span class="ev-enreg" id="evEnreg" role="status"></span>
    </div>

    <x-sn.bandeau surtitre="{{ $grille->intitule }}" titre="{{ $evaluation->objet() }}" :drapeau="true"
        :pastilles="[\App\Models\Evaluation::STATUTS[$evaluation->statut], $evaluation->date_evaluation?->format('d/m/Y'), $evaluation->auteur?->name ?? '—']">
        {{ $evaluation->intitule }}
        @if ($projet) · Coût : {{ $N::format($projet->cout) }} FCFA @if ($projet->statutProjet) · {{ $projet->statutProjet->intitule }} @endif @endif
    </x-sn.bandeau>

    @if ($evaluation->statut === 'rejetee' && $evaluation->motif_rejet)
        <div class="alert alert-warning mb-0"><strong>Renvoyée par {{ $evaluation->validateur?->name }} :</strong> {{ $evaluation->motif_rejet }}</div>
    @endif
    @if ($evaluation->statut === 'validee')
        <div class="alert alert-success mb-0">Validée par {{ $evaluation->validateur?->name }} le {{ $evaluation->validee_le?->format('d/m/Y') }}.</div>
    @endif

    <div class="ev-onglets" role="tablist">
        <button type="button" role="tab" data-onglet="grille" class="actif"><i class="bi bi-ui-checks"></i> Grille</button>
        @if ($grille->analyse_financiere)
            <button type="button" role="tab" data-onglet="analyse"><i class="bi bi-graph-up-arrow"></i> Analyse financière</button>
        @endif
        <button type="button" role="tab" data-onglet="conclusion"><i class="bi bi-clipboard-check"></i> Conclusion</button>
        <button type="button" class="ms-auto" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
    </div>

    <div class="ev-corps-saisie">
        <div class="ev-principal">
            <div data-panneau="grille">
                <nav class="ev-sommaire" id="evSommaire" aria-label="Rubriques"></nav>
                <label class="ev-coche mb-2"><input type="checkbox" id="evRestants"> N’afficher que les critères sans réponse</label>
                <div id="evCriteres"></div>
            </div>

            @if ($grille->analyse_financiere)
            <div data-panneau="analyse" hidden>
                <section class="sn-panneau">
                    <h2>Flux annuels (FCFA)</h2>
                    <p class="sn-note">Année 0 : non actualisée. Les corrections économiques se saisissent avec leur signe (− pour un coût). Vous pouvez coller un bloc copié depuis un tableur.</p>
                    <div class="ev-taux">
                        <label>Taux d’actualisation financier (%) <input type="text" inputmode="decimal" class="form-control form-control-sm" id="tauxF" value="{{ $N::format($evaluation->taux_financier ?? 10) }}" @disabled(! $config['droits']['analyser'])></label>
                        <label>Taux d’actualisation économique (%) <input type="text" inputmode="decimal" class="form-control form-control-sm" id="tauxE" value="{{ $N::format($evaluation->taux_economique ?? 10) }}" @disabled(! $config['droits']['analyser'])><small>8 à 15 % recommandés (guide, Tome 2)</small></label>
                        <label class="ev-coche"><input type="checkbox" id="evCorrections"> Corrections économiques</label>
                    </div>
                    <div class="sn-defilement ev-flux"><table id="evFlux"></table></div>
                    @if ($config['droits']['analyser'])
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" id="evPlusAnnee"><i class="bi bi-plus-lg"></i> Année</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="evMoinsAnnee">Retirer la dernière</button>
                            <button type="button" class="btn btn-sm btn-primary" id="evCalculer"><i class="bi bi-calculator"></i> Enregistrer et calculer</button>
                        </div>
                    @endif
                </section>
                <div id="evResultats"></div>
            </div>
            @endif

            <div data-panneau="conclusion" hidden>
                <form method="post" action="{{ route('evaluations.update', $evaluation) }}" class="sn-panneau ev-formulaire">
                    @csrf @method('PUT')
                    <label>Intitulé <input type="text" name="intitule" class="form-control" value="{{ old('intitule', $evaluation->intitule) }}" maxlength="255" required @disabled(! $ouverte)></label>
                    <label>Date <input type="date" name="date_evaluation" class="form-control" value="{{ old('date_evaluation', $evaluation->date_evaluation?->toDateString()) }}" max="{{ now()->toDateString() }}" required @disabled(! $ouverte)></label>
                    <label>Structure évaluatrice <input type="text" name="structure" class="form-control" value="{{ old('structure', $evaluation->structure) }}" maxlength="255" @disabled(! $ouverte)></label>
                    <label class="large">Avis de synthèse <textarea name="avis" class="form-control" rows="4" maxlength="5000" @disabled(! $ouverte)>{{ old('avis', $evaluation->avis) }}</textarea></label>
                    <label class="large">Recommandations <textarea name="recommandations" class="form-control" rows="4" maxlength="5000" @disabled(! $ouverte)>{{ old('recommandations', $evaluation->recommandations) }}</textarea></label>
                    @if ($ouverte && $peut('evaluations.update'))<button class="btn btn-primary">Enregistrer la fiche</button>@endif
                </form>
            </div>
        </div>

        <aside class="ev-bilan">
            <section class="sn-panneau">
                <div class="ev-jauge" id="evJauge"></div>
                <div id="evAlertes"></div>
                <svg id="evRadar" viewBox="-130 -105 260 210" role="img" aria-label="Profil par rubrique"></svg>
                <ul class="ev-parts" id="evParts"></ul>
            </section>
            <section class="sn-panneau ev-decisions">
                @if ($ouverte && $peut('evaluations.soumettre'))
                    <form method="post" action="{{ route('evaluations.soumettre', $evaluation) }}" data-confirmer="Soumettre l’évaluation ? Elle ne sera plus modifiable.">@csrf<button class="btn btn-primary w-100"><i class="bi bi-send"></i> Soumettre à validation</button></form>
                @endif
                @if ($evaluation->statut === 'soumise' && $peutDecider)
                    @if ($peut('evaluations.valider'))
                        <form method="post" action="{{ route('evaluations.valider', $evaluation) }}" data-confirmer="Valider cette évaluation ?">@csrf<button class="btn btn-success w-100"><i class="bi bi-check-lg"></i> Valider</button></form>
                    @endif
                    @if ($peut('evaluations.rejeter'))
                        <form method="post" action="{{ route('evaluations.rejeter', $evaluation) }}">@csrf
                            <textarea name="motif_rejet" class="form-control form-control-sm mb-1" rows="2" maxlength="2000" required placeholder="Motif du renvoi" aria-label="Motif du renvoi"></textarea>
                            <button class="btn btn-outline-danger w-100">Renvoyer à l’auteur</button>
                        </form>
                    @endif
                @endif
                @if (($ouverte || auth()->user()->isSuperAdmin()) && $peut('evaluations.destroy'))
                    <form method="post" action="{{ route('evaluations.destroy', $evaluation) }}" data-confirmer="Supprimer cette évaluation ?">@csrf @method('DELETE')<button class="btn btn-sm btn-link text-danger w-100">Supprimer l’évaluation</button></form>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection

@section('scripts')
<script>window.EVALUATION = @json($config);</script>
<script src="{{ asset('js/sysnise-evaluation.js') }}?v={{ @filemtime(public_path('js/sysnise-evaluation.js')) }}"></script>
@endsection
