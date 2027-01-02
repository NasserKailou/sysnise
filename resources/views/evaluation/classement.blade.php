@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-evaluation.css') }}?v={{ @filemtime(public_path('css/sysnise-evaluation.css')) }}">
@endpush

@section('content')
<div class="sn-page ev">
    <x-sn.bandeau surtitre="Évaluation" titre="Classement et priorisation" :drapeau="true">
        Dernière évaluation de chaque projet, classée par secteur et par note (guide, Tome 1, tableau n°3). La décision d’inscription au PIP tient aussi compte de l’enveloppe budgétaire.
    </x-sn.bandeau>

    @if (! $grille)
        <p class="sn-panneau">Aucune évaluation à classer pour le moment.</p>
    @else
        <form method="get" class="ev-barre">
            <label class="mb-0">Grille
                <select name="grille" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($grilles as $g)<option value="{{ $g->id }}" @selected($g->id === $grille->id)>{{ $g->intitule }}{{ $g->version > 1 ? ' (v' . $g->version . ')' : '' }}</option>@endforeach
                </select>
            </label>
            <label class="ev-coche mb-0"><input type="checkbox" name="provisoire" value="1" @checked($provisoire) onchange="this.form.submit()"> Inclure les évaluations non validées</label>
            <a class="btn btn-sm btn-outline-primary ms-auto" href="{{ route('evaluations.classement.export', ['grille' => $grille->id, 'provisoire' => $provisoire ? 1 : null]) }}"><i class="bi bi-download"></i> Exporter (CSV)</a>
        </form>

        @forelse ($groupes as $secteur => $lignes)
            <section class="sn-panneau">
                <h2>{{ $secteur }}</h2>
                <div class="sn-defilement">
                    <table class="sn-table table">
                        <thead><tr><th>Rang</th><th>Projet ou cadre</th><th>Tutelle</th><th class="montant">Coût total (FCFA)</th><th>Note</th><th>Appréciation</th><th>Date</th></tr></thead>
                        <tbody>
                            @foreach ($lignes->values() as $i => $e)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td><a href="{{ route('evaluations.show', $e) }}">{{ $e->objet() }}</a>@if ($e->statut !== 'validee') <span class="ev-statut {{ $e->statut }}">{{ \App\Models\Evaluation::STATUTS[$e->statut] }}</span>@endif</td>
                                    <td>{{ $e->projet?->institutionTutelle?->intitule ?? '—' }}</td>
                                    <td class="montant">@nombre($e->projet?->cout)</td>
                                    <td><div class="ev-mini"><div class="ev-piste"><i style="width: {{ (float) $e->pourcentage }}%; background: {{ $e->classe?->couleur ?? '#8c99b3' }}"></i></div><b>@nombre($e->pourcentage) %</b></div></td>
                                    <td>@if ($e->classe)<span class="ev-classe" style="--c: {{ $e->classe->couleur }}">{{ $e->classe->libelle }}</span>@endif</td>
                                    <td>{{ $e->date_evaluation?->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @empty
            <p class="sn-panneau">Aucune évaluation validée pour cette grille.</p>
        @endforelse
    @endif
</div>
@endsection
