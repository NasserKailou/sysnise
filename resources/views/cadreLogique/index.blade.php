@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-arbre.css') }}?v={{ @filemtime(public_path('css/sysnise-arbre.css')) }}">
@endpush

@section('content')
@php
    $u = auth()->user();
    $acces = app(\App\Support\Access\AccessManager::class);
    $peut = fn (string $route) => $acces->peutOuvrir($u, $route);
    $config = [
        'cadre' => ['id' => $cadreDeveloppement->id, 'nom' => $cadreDeveloppement->intitule],
        'noeuds' => $noeuds,
        'droits' => [
            'ajouter' => $peut('ajax.cadre_logiques.store'),
            'modifier' => $peut('ajax.cadre_logiques.update'),
            'supprimer' => $peut('ajax.cadre_logiques.destroy'),
            'deplacer' => $peut('ajax.cadre_logiques.parent.update'),
            'associer' => $peut('ajax.cadre_mesure_resultats.storeBatch'),
            'dissocier' => $peut('ajax.cadre_mesure_resultats.deleteBatch'),
            'creerIndicateur' => $peut('ajax.indicateurs.store'),
            'modifierIndicateur' => $peut('ajax.indicateurs.update'),
            'supprimerIndicateur' => $peut('ajax.indicateurs.destroy'),
        ],
    ];
@endphp

<div class="cr" id="cadreResultats">
    <header class="cr-entete">
        <div class="cr-titre">
            <span class="cr-surtitre">Cadre de résultats</span>
            <h1>{{ $cadreDeveloppement->intitule }}</h1>
            <div class="cr-chiffres" id="crChiffres"></div>
        </div>
        <div class="cr-actions">
            @if ($peut('evaluations.index') && $cadreDeveloppement->type_cadre_developpement_id == 1)
                <a class="btn btn-sm btn-light" href="{{ route('evaluations.index', ['cadre' => $cadreDeveloppement->id]) }}"><i class="bi bi-clipboard-check"></i> Évaluer ce cadre</a>
            @endif
            @if ($peut('cadre_developpements.export'))
                <a class="btn btn-sm btn-light" href="{{ route('cadre_developpements.export', $cadreDeveloppement) }}"><i class="bi bi-file-earmark-excel"></i> Exporter en Excel</a>
            @endif
            @if ($peut('cadre_developpements.cadres_logiques.upload'))
                <button type="button" class="btn btn-sm btn-light" data-fenetre="{{ route('cadre_developpements.cadres_logiques.showUploadForm', $cadreDeveloppement) }}"><i class="bi bi-upload"></i> Importer le cadre</button>
            @endif
            @if ($peut('indicateurs.upload'))
                <button type="button" class="btn btn-sm btn-light" data-fenetre="{{ route('indicateurs.upload.form') }}"><i class="bi bi-upload"></i> Importer des indicateurs</button>
            @endif
        </div>
    </header>

    @if (session('failed_indicateurs'))
        <div class="alert alert-warning">
            <strong>Indicateurs non importés :</strong>
            <ul class="mb-0">
                @foreach (session('failed_indicateurs') as $echec)
                    <li>{{ $echec['code'] }} — {{ $echec['intitule'] }} : {{ $echec['raison'] }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cr-outils">
        <div class="cr-vues" role="group" aria-label="Présentation">
            <button type="button" data-vue="arbre" class="actif"><i class="bi bi-list-nested"></i> Arbre</button>
            <button type="button" data-vue="carte"><i class="bi bi-diagram-3"></i> Carte</button>
        </div>
        <input type="search" id="crRecherche" class="form-control form-control-sm" placeholder="Rechercher un résultat…" aria-label="Rechercher un résultat">
        <label class="cr-profondeur">Déplier jusqu'au niveau
            <select id="crNiveau" class="form-select form-select-sm"></select>
        </label>
        @if ($config['droits']['ajouter'])
            <button type="button" class="btn btn-sm btn-primary" id="crAjouterRacine"><i class="bi bi-plus-lg"></i> Résultat de premier niveau</button>
        @endif
    </div>

    <div class="cr-corps">
        <section class="cr-scene" id="crScene" data-vue="arbre" aria-label="Arborescence des résultats">
            <div class="cr-toile" id="crToile">
                <svg class="cr-liens" id="crLiens" aria-hidden="true"></svg>
                <ul class="cr-arbre" id="crArbre" role="tree"></ul>
            </div>
        </section>

        <aside class="cr-fiche" id="crFiche" aria-live="polite">
            <div class="cr-vide" id="crVide">
                <i class="bi bi-hand-index-thumb"></i>
                <p>Choisissez un résultat pour voir ses indicateurs, ses activités, ses produits et ses risques.</p>
            </div>
            <div id="crDetail" hidden>
                <nav class="cr-chemin" id="crChemin" aria-label="Position dans le cadre"></nav>
                <h2 id="crNom"></h2>
                <div class="cr-liensfiche">
                    @if ($peut('cadre_logiques.activites.index'))<a class="btn btn-sm btn-outline-primary" data-lien="activites"><i class="bi bi-check2-square"></i> Activités</a>@endif
                    @if ($peut('cadre_logiques.produits.index'))<a class="btn btn-sm btn-outline-primary" data-lien="produits"><i class="bi bi-box-seam"></i> Produits</a>@endif
                    @if ($peut('cadre_logiques.hypothese_risques.index'))<a class="btn btn-sm btn-outline-primary" data-lien="hypothese_risques"><i class="bi bi-exclamation-triangle"></i> Hypothèses et risques</a>@endif
                </div>

                <h3>Indicateurs associés <span class="page-compteur" id="crNbAssocies">0</span></h3>
                <ul class="cr-indicateurs" id="crAssocies"></ul>

                @if ($config['droits']['associer'])
                    <h3>Ajouter des indicateurs</h3>
                    <input type="search" id="crRechercheInd" class="form-control form-control-sm mb-2" placeholder="Rechercher un indicateur…" aria-label="Rechercher un indicateur">
                    <ul class="cr-indicateurs cr-disponibles" id="crDisponibles"></ul>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <button type="button" class="btn btn-sm btn-primary" id="crAssocier" disabled>Associer la sélection</button>
                        @if ($config['droits']['creerIndicateur'])
                            <button type="button" class="btn btn-sm btn-outline-primary" id="crNouvelInd">Créer un indicateur</button>
                        @endif
                    </div>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection

@section('scripts')
<script>window.CADRE_RESULTATS = @json($config);</script>
<script src="{{ asset('js/sysnise-arbre.js') }}?v={{ @filemtime(public_path('js/sysnise-arbre.js')) }}"></script>
@endsection
