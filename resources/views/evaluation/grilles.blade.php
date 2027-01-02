@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-evaluation.css') }}?v={{ @filemtime(public_path('css/sysnise-evaluation.css')) }}">
@endpush

@section('content')
@php
    $acces = app(\App\Support\Access\AccessManager::class);
    $peut = fn (string $route) => $acces->peutOuvrir(auth()->user(), $route);
@endphp
<div class="sn-page ev">
    <x-sn.bandeau surtitre="Évaluation" titre="Grilles d’évaluation" :drapeau="true" :pastilles="[$grilles->count() . ' grille(s)', $grilles->where('statut', 'active')->count() . ' active(s)']">
        Composez vos grilles : rubriques, critères, points, modalités de réponse et classes de performance.
    </x-sn.bandeau>

    @if ($peut('grilles_evaluation.store'))
    <div class="ev-barre">
        <button type="button" class="btn btn-sm btn-primary ms-auto" data-bs-toggle="collapse" data-bs-target="#grNouvelle"><i class="bi bi-plus-lg"></i> Nouvelle grille</button>
    </div>
    <div class="collapse {{ $errors->hasAny(['intitule', 'type_objet', 'phase']) ? 'show' : '' }}" id="grNouvelle">
        <form method="post" action="{{ route('grilles_evaluation.store') }}" class="sn-panneau ev-formulaire">
            @csrf
            <label>Intitulé <input type="text" name="intitule" class="form-control" maxlength="255" required value="{{ old('intitule') }}"></label>
            <label>S’applique aux
                <select name="type_objet" class="form-select">@foreach (\App\Models\EvaluationGrille::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('type_objet') === $k)>{{ $v }}</option>@endforeach</select>
            </label>
            <label>Nature
                <select name="phase" class="form-select">@foreach (\App\Models\EvaluationGrille::PHASES as $k => $v)<option value="{{ $k }}" @selected(old('phase') === $k)>{{ $v }}</option>@endforeach</select>
            </label>
            <button class="btn btn-primary">Créer</button>
        </form>
    </div>
    @endif

    <div class="ev-cartes">
        @foreach ($grilles as $g)
            @php
                $criteres = $g->rubriques->flatMap->criteres;
            @endphp
            <article class="ev-grille {{ $g->statut }}">
                <header>
                    <span class="ev-statut {{ $g->statut }}">{{ \App\Models\EvaluationGrille::STATUTS[$g->statut] }}</span>
                    <span class="ev-statut">{{ \App\Models\EvaluationGrille::PHASES[$g->phase] ?? $g->phase }}</span>
                    @if ($g->version > 1)<span class="ev-statut">v{{ $g->version }}</span>@endif
                </header>
                <h2><a href="{{ route('grilles_evaluation.show', $g) }}">{{ $g->intitule }}</a></h2>
                <p>{{ \Illuminate\Support\Str::limit($g->description, 160) }}</p>
                <small>{{ $g->rubriques->whereNull('rubrique_id')->count() }} rubrique(s) · {{ $criteres->count() }} critère(s) · {{ \App\Support\Nombre::format($criteres->sum('points_max')) }} points · {{ $g->evaluations_count }} évaluation(s)</small>
                <footer>
                    <a class="btn btn-sm btn-primary" href="{{ route('grilles_evaluation.show', $g) }}">{{ $g->evaluations_count ? 'Consulter' : 'Modifier' }}</a>
                    @if ($peut('grilles_evaluation.dupliquer'))
                        <form method="post" action="{{ route('grilles_evaluation.dupliquer', $g) }}">@csrf<button class="btn btn-sm btn-outline-primary"><i class="bi bi-copy"></i> Copier</button></form>
                    @endif
                    @if ($peut('grilles_evaluation.statut.update'))
                        <form method="post" action="{{ route('grilles_evaluation.statut.update', $g) }}">@csrf @method('PUT')
                            <input type="hidden" name="statut" value="{{ $g->statut === 'active' ? 'archivee' : 'active' }}">
                            <button class="btn btn-sm btn-outline-secondary">{{ $g->statut === 'active' ? 'Archiver' : 'Activer' }}</button>
                        </form>
                    @endif
                    @if ($g->evaluations_count === 0 && $peut('grilles_evaluation.destroy'))
                        <form method="post" action="{{ route('grilles_evaluation.destroy', $g) }}" data-confirmer="Supprimer cette grille ?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" aria-label="Supprimer la grille"><i class="bi bi-trash"></i></button></form>
                    @endif
                </footer>
            </article>
        @endforeach
    </div>
</div>
@endsection
