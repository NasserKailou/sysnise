@extends('layouts.app')

@section('content')
@php
    $acces = app(\App\Support\Access\AccessManager::class);
    $nomImport = ['source_indicateurs' => 'sourceIndicateurs', 'unite_indicateurs' => 'uniteIndicateurs'][$route] ?? $route;
    $peutExporter = $acces->peutOuvrir(auth()->user(), $route.'.export');
    $peutImporter = $acces->peutOuvrir(auth()->user(), $nomImport.'.upload');
@endphp
<div class="page-entete">
    <h1>{{ $titre }}</h1>
    <span class="page-compteur">{{ \App\Support\Nombre::format($elements->count()) }} élément(s)</span>
</div>

<div class="card">
    <div class="card-header"><strong>Ajouter</strong></div>
    <div class="card-body">
        <form action="{{ route($route.'.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            @include('referentiel._champs', ['element' => null])
            <div class="col-12 col-md-auto">
                <button type="submit" class="btn btn-success w-100"><i class="fa fa-plus"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>

@if($peutExporter || $peutImporter)
<div class="card">
    <div class="card-header"><strong>Excel</strong></div>
    <div class="card-body">
        <div class="row g-3 align-items-end">
            @if($peutExporter)
                <div class="col-12 col-md-auto">
                    <a href="{{ route($route.'.export') }}" class="btn btn-outline-success w-100"><i class="fas fa-file-excel"></i> Exporter</a>
                </div>
            @endif
            @if($peutImporter)
                <form action="{{ url($route.'/upload') }}" method="POST" enctype="multipart/form-data" class="col-12 col-md">
                    @csrf
                    <label class="form-label" for="fichier_import">Importer un fichier Excel ou CSV</label>
                    <div class="input-group">
                        <input id="fichier_import" type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <button type="submit" class="btn btn-outline-primary"><i class="fas fa-file-upload"></i> Importer</button>
                    </div>
                </form>
            @endif
        </div>
        <p class="text-muted small mb-0 mt-2">Exportez, complétez puis réimportez le fichier : une ligne avec un <strong>id</strong> est modifiée, une ligne sans id est ajoutée. Aucune ligne n'est supprimée.</p>
    </div>
</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="dataTable table">
            <thead>
                <tr>
                    @foreach($champs as $champ)<th>{{ $champ['libelle'] }}</th>@endforeach
                    <th class="table-icons text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($elements as $element)
                    <tr>
                        @foreach($champs as $nom => $champ)
                            <td>{{ isset($champ['options']) ? ($champ['options'][$element->{$nom}] ?? '—') : $element->{$nom} }}</td>
                        @endforeach
                        <td class="table-icons text-end">
                            <a href="{{ route($route.'.edit', $element->id) }}" class="btn btn-sm btn-outline-primary" title="Modifier"><i class="fa fa-edit"></i></a>
                            <form action="{{ route($route.'.destroy', $element->id) }}" method="POST" class="d-inline" data-confirmer="Supprimer « {{ $element->intitule }} » ?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
