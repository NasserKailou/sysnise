@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-evaluation.css') }}?v={{ @filemtime(public_path('css/sysnise-evaluation.css')) }}">
@endpush

@section('content')
@php
    $acces = app(\App\Support\Access\AccessManager::class);
    $peut = fn (string $route) => $acces->peutOuvrir(auth()->user(), $route);
    $notees = $evaluations->whereNotNull('pourcentage');
    $ouvrir = $errors->hasAny(['grille_id', 'projet_id', 'cadre_developpement_id', 'date_evaluation']) || $preselection['projet'] || $preselection['cadre'];
    $typeInitial = $preselection['cadre'] ? 'cadre' : 'projet';
@endphp
<div class="sn-page ev">
    <x-sn.bandeau surtitre="Évaluation" titre="Évaluations des projets, programmes et cadres" :drapeau="true"
        :pastilles="[$evaluations->count() . ' évaluation(s)', $evaluations->where('statut', 'validee')->count() . ' validée(s)', $grilles->count() . ' grille(s) active(s)']">
        Notez un projet ou un cadre sur une grille, mesurez sa rentabilité, puis faites valider le résultat.
    </x-sn.bandeau>

    <div class="sn-cadrans">
        <x-sn.cadran lab="Note moyenne" :val="$notees->count() ? \App\Support\Nombre::format($notees->avg('pourcentage'), 1) : '—'" unite="%" :sub="$notees->count() . ' évaluation(s) notée(s)'" />
        <x-sn.cadran lab="En cours de saisie" :val="$evaluations->whereIn('statut', ['brouillon', 'rejetee'])->count()" sub="brouillons et dossiers renvoyés" />
        <x-sn.cadran lab="À valider" :val="$evaluations->where('statut', 'soumise')->count()" sub="soumises à la DEP ou à la DGPPD" />
    </div>

    <div class="ev-barre">
        <input type="search" class="form-control form-control-sm" id="evFiltre" placeholder="Rechercher un projet, une grille, un évaluateur…" aria-label="Rechercher">
        <select class="form-select form-select-sm" id="evStatut" aria-label="Filtrer par statut">
            <option value="">Tous les statuts</option>
            @foreach (\App\Models\Evaluation::STATUTS as $cle => $libelle)
                <option value="{{ $cle }}">{{ $libelle }}</option>
            @endforeach
        </select>
        @if ($peut('evaluations.store'))
            <button type="button" class="btn btn-sm btn-primary ms-auto" data-bs-toggle="collapse" data-bs-target="#evNouvelle" aria-expanded="{{ $ouvrir ? 'true' : 'false' }}"><i class="bi bi-plus-lg"></i> Nouvelle évaluation</button>
        @endif
    </div>

    @if ($peut('evaluations.store'))
    <div class="collapse {{ $ouvrir ? 'show' : '' }}" id="evNouvelle">
        <form method="post" action="{{ route('evaluations.store') }}" class="sn-panneau ev-formulaire">
            @csrf
            <label>Grille d’évaluation
                <select name="grille_id" id="evGrille" class="form-select" required>
                    @forelse ($grilles as $g)
                        <option value="{{ $g->id }}" data-type="{{ $g->type_objet }}" @selected(old('grille_id') == $g->id || (! old('grille_id') && $g->type_objet === $typeInitial && $loop->first))>{{ $g->intitule }}{{ $g->version > 1 ? ' (v' . $g->version . ')' : '' }}</option>
                    @empty
                        <option value="">Aucune grille active : activez-en une d’abord</option>
                    @endforelse
                </select>
            </label>
            <label data-objet="projet">Projet ou programme
                <select name="projet_id" class="form-select">
                    <option value="">— Choisir —</option>
                    @foreach ($projets as $p)
                        <option value="{{ $p->id }}" @selected(old('projet_id', $preselection['projet']) == $p->id)>{{ $p->sigle ? $p->sigle . ' — ' : '' }}{{ $p->intitule }}</option>
                    @endforeach
                </select>
            </label>
            <label data-objet="cadre">Cadre stratégique
                <select name="cadre_developpement_id" class="form-select">
                    <option value="">— Choisir —</option>
                    @foreach ($cadres as $c)
                        <option value="{{ $c->id }}" @selected(old('cadre_developpement_id', $preselection['cadre']) == $c->id)>{{ $c->intitule }}{{ $c->annee_debut ? ' (' . $c->annee_debut . '–' . $c->annee_fin . ')' : '' }}</option>
                    @endforeach
                </select>
            </label>
            <label>Date <input type="date" name="date_evaluation" class="form-control" value="{{ old('date_evaluation', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required></label>
            <label>Structure évaluatrice <input type="text" name="structure" class="form-control" value="{{ old('structure') }}" maxlength="255" placeholder="ex. DEP, CAEPIP"></label>
            <label>Intitulé (facultatif) <input type="text" name="intitule" class="form-control" value="{{ old('intitule') }}" maxlength="255"></label>
            <button class="btn btn-primary" @disabled($grilles->isEmpty())>Commencer</button>
        </form>
    </div>
    @endif

    <div class="ev-cartes" id="evListe">
        @forelse ($evaluations as $e)
            <a class="ev-carte" href="{{ route('evaluations.show', $e) }}" data-statut="{{ $e->statut }}"
               data-texte="{{ mb_strtolower($e->intitule . ' ' . $e->objet() . ' ' . $e->grille?->intitule . ' ' . $e->auteur?->name) }}">
                <span class="ev-note" style="--c: {{ $e->classe?->couleur ?? '#8c99b3' }}; --p: {{ (float) $e->pourcentage }}">
                    <b>{{ $e->pourcentage === null ? '—' : \App\Support\Nombre::format($e->pourcentage, 0) }}</b><small>%</small>
                </span>
                <span class="ev-corps">
                    <strong>{{ $e->objet() }}</strong>
                    <span>{{ $e->grille?->intitule }}</span>
                    <small>{{ $e->date_evaluation?->format('d/m/Y') }} · {{ $e->auteur?->name }}</small>
                    <span class="ev-pastilles">
                        <span class="ev-statut {{ $e->statut }}">{{ \App\Models\Evaluation::STATUTS[$e->statut] }}</span>
                        @if ($e->classe)<span class="ev-classe" style="--c: {{ $e->classe->couleur }}">{{ $e->classe->libelle }}</span>@endif
                    </span>
                </span>
            </a>
        @empty
            <p class="sn-panneau">Aucune évaluation pour le moment. Commencez par « Nouvelle évaluation ».</p>
        @endforelse
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var grille = document.getElementById('evGrille');
    function adapter() {
        var type = grille && grille.selectedOptions[0] ? grille.selectedOptions[0].dataset.type : 'projet';
        document.querySelectorAll('[data-objet]').forEach(function (l) { l.hidden = l.dataset.objet !== type; });
    }
    if (grille) { grille.addEventListener('change', adapter); adapter(); }

    var texte = document.getElementById('evFiltre'), statut = document.getElementById('evStatut');
    function filtrer() {
        var t = texte.value.trim().toLowerCase();
        document.querySelectorAll('.ev-carte').forEach(function (c) {
            c.hidden = (t && c.dataset.texte.indexOf(t) < 0) || (statut.value && c.dataset.statut !== statut.value);
        });
    }
    texte.addEventListener('input', filtrer);
    statut.addEventListener('change', filtrer);
})();
</script>
@endsection
