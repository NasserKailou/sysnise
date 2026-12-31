@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('css/sysnise-arbre.css') }}?v={{ @filemtime(public_path('css/sysnise-arbre.css')) }}">
<link rel="stylesheet" href="{{ asset('css/sysnise-extraction.css') }}?v={{ @filemtime(public_path('css/sysnise-extraction.css')) }}">
@endpush

@section('content')
@php
    $acces = app(\App\Support\Access\AccessManager::class);
    $peutVoir = $acces->peutOuvrir(auth()->user(), 'cadre_developpements.cmr.show');
    $peutTelecharger = $acces->peutOuvrir(auth()->user(), 'cadre_developpements.cmr.telecharger');
    $config = [
        'url' => route('donneeIndicateur.extractionDonnees'),
        'resultats' => $resultats->map(fn ($r) => ['id' => (string) $r->id, 'parent' => $r->parent_id === null ? null : (string) $r->parent_id, 'nom' => $r->intitule])->values(),
        'liens' => $liens->map(fn ($l) => [(string) $l->cadre_logique_id, (int) $l->indicateur_id])->values(),
        'dimensions' => [
            ['cle' => 'paramIndicateur', 'nom' => 'Indicateurs', 'icone' => 'bi-bullseye', 'obligatoire' => true,
                'elements' => $indicateurs->map(fn ($i) => ['id' => $i->id, 'nom' => $i->intitule, 'code' => $i->code])->values()],
            ['cle' => 'paramPeriode', 'nom' => 'Périodes', 'icone' => 'bi-calendar3', 'obligatoire' => false,
                'elements' => $periodes->map(fn ($p) => ['id' => $p->id, 'nom' => $p->intitule])->values()],
            ['cle' => 'paramZone', 'nom' => 'Zones', 'icone' => 'bi-geo-alt', 'obligatoire' => false,
                'elements' => $zones->map(fn ($z) => ['id' => $z->id, 'nom' => $z->intitule, 'parent' => $z->zone_id])->values()],
            ['cle' => 'paramNatureDonnee', 'nom' => 'Natures de donnée', 'icone' => 'bi-tags', 'obligatoire' => false,
                'elements' => $natures->map(fn ($n) => ['id' => $n->id, 'nom' => $n->intitule])->values()],
        ],
    ];
@endphp

<div class="cr ex">
    <header class="cr-entete">
        <div class="cr-titre">
            <span class="cr-surtitre">Données</span>
            <h1>Extraction de données</h1>
            <div class="cr-chiffres">
                <span><b>{{ number_format($indicateurs->count(), 0, ',', ' ') }}</b> indicateurs</span>
                <span><b>{{ number_format($periodes->count(), 0, ',', ' ') }}</b> périodes</span>
                <span><b>{{ number_format($zones->count(), 0, ',', ' ') }}</b> zones</span>
            </div>
        </div>
        @if (($peutVoir || $peutTelecharger) && $cadres->isNotEmpty())
            <div class="ex-cmr">
                <label for="exCadre">Cadre de mesure complet</label>
                <div class="ex-cmr-ligne">
                    <select id="exCadre" class="form-select form-select-sm">
                        @foreach ($cadres as $cadre)
                            <option value="{{ $cadre->id }}" data-voir="{{ route('cadre_developpements.cmr.show', $cadre->id) }}" data-telecharger="{{ route('cadre_developpements.cmr.telecharger', $cadre->id) }}">{{ $cadre->intitule }}</option>
                        @endforeach
                    </select>
                    @if ($peutVoir)<button type="button" class="btn btn-sm btn-light" data-cmr="voir"><i class="bi bi-eye"></i> Voir</button>@endif
                    @if ($peutTelecharger)<button type="button" class="btn btn-sm btn-light" data-cmr="telecharger"><i class="bi bi-download"></i> Télécharger</button>@endif
                </div>
            </div>
        @endif
    </header>

    <div class="cr-corps">
        <section class="ex-choix" aria-label="Critères d'extraction">
            <div class="ex-onglets" id="exOnglets" role="tablist"></div>
            <div class="ex-barre">
                <input type="search" id="exRecherche" class="form-control form-control-sm" placeholder="Rechercher…" aria-label="Rechercher dans la liste">
                <button type="button" class="btn btn-sm btn-outline-primary" id="exTout">Tout cocher</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="exRien">Tout décocher</button>
            </div>
            <div class="ex-filtre" id="exFiltre">
                <button type="button" class="form-select form-select-sm" id="exFiltreBouton" aria-expanded="false" aria-controls="exFiltrePanneau">Tous les résultats du cadre</button>
                <div class="ex-filtre-panneau" id="exFiltrePanneau" hidden>
                    <input type="search" id="exFiltreRecherche" class="form-control form-control-sm" placeholder="Rechercher un résultat…" aria-label="Rechercher un résultat">
                    <ul id="exFiltreListe"></ul>
                </div>
            </div>
            <ul class="ex-liste" id="exListe"></ul>
        </section>

        <aside class="cr-fiche" aria-live="polite">
            <h2>Ma sélection</h2>
            <div id="exResume"></div>
            <button type="button" class="btn btn-primary w-100 mt-3" id="exExtraire" disabled><i class="bi bi-table"></i> Extraire les données</button>
            <p class="ex-aide" id="exAide"></p>
            <button type="button" class="btn btn-sm btn-link w-100" id="exReinitialiser">Réinitialiser</button>
        </aside>
    </div>

    <section class="ex-resultats" id="exResultats" hidden>
        <h2>Résultats <span class="page-compteur" id="exNombre">0</span></h2>
        <div id="exMessage" class="alert alert-warning" hidden></div>
        <div id="exTableau">
            <table id="exTable" class="table table-hover w-100">
                <thead>
                    <tr>
                        <th>Indicateur</th><th>Zone</th><th>Période</th><th>Nature</th><th>Valeur</th>
                        <th>Unité</th><th>Désagrégation</th><th>Source</th><th>Commentaire</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>window.EXTRACTION = @json($config);</script>
<script src="{{ asset('js/sysnise-extraction.js') }}?v={{ @filemtime(public_path('js/sysnise-extraction.js')) }}"></script>
@endsection
