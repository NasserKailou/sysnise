@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-evaluation.css') }}?v={{ @filemtime(public_path('css/sysnise-evaluation.css')) }}">
@endpush

@section('content')
@php
    $acces = app(\App\Support\Access\AccessManager::class);
    $peut = fn (string $route) => $acces->peutOuvrir(auth()->user(), $route);
    $libre = ! $verrouillee;
    $config = [
        'arbre' => $arbre,
        'regles' => \App\Models\EvaluationCritere::REGLES,
        'urls' => [
            'rubriques' => route('grilles_evaluation.rubriques.store', $grille),
            'criteres' => url("grilles_evaluation/{$grille->id}/criteres"),
            'ordre' => route('grilles_evaluation.ordre.update', $grille),
        ],
        'droits' => [
            'rAjouter' => $libre && $peut('grilles_evaluation.rubriques.store'),
            'rModifier' => $libre && $peut('grilles_evaluation.rubriques.update'),
            'rSupprimer' => $libre && $peut('grilles_evaluation.rubriques.destroy'),
            'cAjouter' => $libre && $peut('grilles_evaluation.criteres.store'),
            'cModifier' => $libre && $peut('grilles_evaluation.criteres.update'),
            'cSupprimer' => $libre && $peut('grilles_evaluation.criteres.destroy'),
            'deplacer' => $libre && $peut('grilles_evaluation.ordre.update'),
        ],
    ];
@endphp
<div class="sn-page ev" id="concepteur">
    <div class="sn-fil"><a href="{{ route('grilles_evaluation.index') }}">‹ Toutes les grilles</a></div>
    <x-sn.bandeau surtitre="{{ \App\Models\EvaluationGrille::PHASES[$grille->phase] ?? $grille->phase }}" titre="{{ $grille->intitule }}" :drapeau="true"
        :pastilles="[\App\Models\EvaluationGrille::STATUTS[$grille->statut], 'Version ' . $grille->version, \App\Models\EvaluationGrille::TYPES[$grille->type_objet]]">
        {{ $grille->description }}
        @if ($grille->source) <em>Source : {{ $grille->source }}.</em>@endif
    </x-sn.bandeau>

    @if ($verrouillee)
        <div class="alert alert-warning d-flex flex-wrap gap-2 align-items-center justify-content-between mb-0">
            <span><i class="bi bi-lock"></i> Cette grille porte des évaluations : elle est figée pour que les notes restent explicables.</span>
            @if ($peut('grilles_evaluation.dupliquer'))
                <form method="post" action="{{ route('grilles_evaluation.dupliquer', $grille) }}">@csrf<input type="hidden" name="version" value="1"><button class="btn btn-sm btn-primary">Créer une nouvelle version</button></form>
            @endif
        </div>
    @endif

    <div class="ev-barre">
        <input type="search" class="form-control form-control-sm" id="grRecherche" placeholder="Rechercher un critère…" aria-label="Rechercher un critère">
        <button type="button" class="btn btn-sm btn-outline-secondary" id="grPlier">Tout replier</button>
        @if ($peut('grilles_evaluation.statut.update'))
            <form method="post" action="{{ route('grilles_evaluation.statut.update', $grille) }}" class="ms-auto">@csrf @method('PUT')
                <input type="hidden" name="statut" value="{{ $grille->statut === 'active' ? 'brouillon' : 'active' }}">
                <button class="btn btn-sm {{ $grille->statut === 'active' ? 'btn-outline-secondary' : 'btn-success' }}">{{ $grille->statut === 'active' ? 'Désactiver' : 'Activer la grille' }}</button>
            </form>
        @endif
        @if ($libre && $peut('grilles_evaluation.update'))
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#grInfos"><i class="bi bi-pencil"></i> Informations</button>
        @endif
        @if ($config['droits']['rAjouter'])
            <button type="button" class="btn btn-sm btn-primary" id="grNouvelleRubrique"><i class="bi bi-plus-lg"></i> Rubrique</button>
        @endif
    </div>

    @if ($libre && $peut('grilles_evaluation.update'))
    <div class="collapse" id="grInfos">
        <form method="post" action="{{ route('grilles_evaluation.update', $grille) }}" class="sn-panneau ev-formulaire">
            @csrf @method('PUT')
            <label>Intitulé <input type="text" name="intitule" class="form-control" maxlength="255" required value="{{ $grille->intitule }}"></label>
            <label>S’applique aux
                <select name="type_objet" class="form-select">@foreach (\App\Models\EvaluationGrille::TYPES as $k => $v)<option value="{{ $k }}" @selected($grille->type_objet === $k)>{{ $v }}</option>@endforeach</select>
            </label>
            <label>Nature
                <select name="phase" class="form-select">@foreach (\App\Models\EvaluationGrille::PHASES as $k => $v)<option value="{{ $k }}" @selected($grille->phase === $k)>{{ $v }}</option>@endforeach</select>
            </label>
            <label>Source <input type="text" name="source" class="form-control" maxlength="255" value="{{ $grille->source }}"></label>
            <label class="large">Description <textarea name="description" class="form-control" rows="2" maxlength="3000">{{ $grille->description }}</textarea></label>
            <label class="ev-coche"><input type="checkbox" name="analyse_financiere" value="1" @checked($grille->analyse_financiere)> Avec l’analyse financière (VAN, TRI)</label>
            <button class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
    @endif

    <div class="gr-poids" id="grPoids" aria-label="Poids des rubriques"></div>

    <div class="gr-corps">
        <div id="grArbre"></div>
        <aside class="sn-panneau gr-editeur" id="grEditeur" aria-live="polite" hidden></aside>
    </div>

    <section class="sn-panneau">
        <h2>Classes de performance</h2>
        <p class="sn-note">La classe attribuée est la plus haute dont le seuil est atteint. La plus basse commence à 0 %.</p>
        <form method="post" action="{{ route('grilles_evaluation.classes.update', $grille) }}">
            @csrf @method('PUT')
            <div id="grClasses">
                @foreach ($grille->classes as $i => $c)
                    <div class="gr-classe">
                        <input type="color" name="classes[{{ $i }}][couleur]" value="{{ $c->couleur }}" class="form-control form-control-color" aria-label="Couleur" @disabled(! $libre)>
                        <input type="text" name="classes[{{ $i }}][code]" value="{{ $c->code }}" class="form-control gr-code" maxlength="10" required aria-label="Code" @disabled(! $libre)>
                        <input type="text" name="classes[{{ $i }}][libelle]" value="{{ $c->libelle }}" class="form-control" maxlength="100" required aria-label="Libellé" @disabled(! $libre)>
                        <label class="gr-seuil">à partir de <input type="number" name="classes[{{ $i }}][seuil_min]" value="{{ (float) $c->seuil_min }}" class="form-control" min="0" max="100" step="0.01" required @disabled(! $libre)> %</label>
                        @if ($libre)<button type="button" class="btn btn-sm btn-outline-danger" data-retirer aria-label="Retirer la classe"><i class="bi bi-x-lg"></i></button>@endif
                    </div>
                @endforeach
            </div>
            @if ($libre && $peut('grilles_evaluation.classes.update'))
                <button type="button" class="btn btn-sm btn-outline-primary" id="grAjouterClasse"><i class="bi bi-plus-lg"></i> Classe</button>
                <button class="btn btn-sm btn-primary">Enregistrer les classes</button>
            @endif
        </form>
    </section>
</div>
@endsection

@section('scripts')
<script>window.GRILLE = @json($config);</script>
<script src="{{ asset('js/sysnise-grille.js') }}?v={{ @filemtime(public_path('js/sysnise-grille.js')) }}"></script>
@endsection
