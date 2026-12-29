@extends('admin.layout')
@section('title', 'Routes et fonctionnalités')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
  <h3 class="mb-0">Routes et fonctionnalités exigées</h3>
  <form method="POST" action="{{ route('admin.access.sync') }}" class="d-flex align-items-center gap-3">
    @csrf
    <label class="form-check-label small">
      <input type="checkbox" name="prune" value="1" class="form-check-input"> Supprimer les routes obsolètes
    </label>
    <button class="btn btn-primary">Synchroniser avec les routes</button>
  </form>
</div>

<p class="text-muted">
  Chaque route protégée exige une fonctionnalité. Pour <strong>regrouper</strong> plusieurs routes sous une même case à cocher,
  saisissez le nom de la fonctionnalité voulue. <code>{{ $free }}</code> = accessible à tout utilisateur connecté.
  Les super administrateurs ne sont jamais bloqués.
</p>

@if (count($pending))
  <div class="alert alert-warning">
    <strong>{{ count($pending) }} route(s)</strong> du code ne sont pas encore référencées
    (accès refusé aux non-super-admins tant que la synchronisation n’est pas lancée) :
    <span class="small">{{ implode(', ', array_slice($pending, 0, 6)) }}{{ count($pending) > 6 ? '…' : '' }}</span>
  </div>
@endif

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-5">
    <input type="search" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Rechercher une route ou une fonctionnalité">
  </div>
  <div class="col-md-3">
    <select name="filter" class="form-select">
      <option value="">Toutes les routes</option>
      <option value="free"   {{ $filters['filter'] === 'free' ? 'selected' : '' }}>Routes libres</option>
      <option value="orphan" {{ $filters['filter'] === 'orphan' ? 'selected' : '' }}>Obsolètes (absentes du code)</option>
    </select>
  </div>
  <div class="col-md-4">
    <button class="btn btn-secondary">Filtrer</button>
    <a href="{{ route('admin.access.routes') }}" class="btn btn-link">Réinitialiser</a>
  </div>
</form>

<form method="POST" action="{{ route('admin.access.routes.update') }}">
  @csrf
  @method('PUT')

  <datalist id="permission-names">
    <option value="{{ $free }}">Route libre</option>
    @foreach ($permissions as $p)
      <option value="{{ $p->name }}">{{ $p->label }}</option>
    @endforeach
  </datalist>

  <div class="table-responsive">
  <table class="table table-sm table-bordered align-middle bg-white">
    <thead class="table-light">
      <tr>
        <th style="width:50%">Route</th>
        <th>Fonctionnalité exigée</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($rows as $row)
        @php $exists = isset($current[$row->route_key]); @endphp
        <tr class="{{ $exists ? '' : 'table-secondary' }}">
          <td>
            <code class="small">{{ $row->route_key }}</code>
            @unless ($exists) <span class="badge bg-secondary">Obsolète</span> @endunless
          </td>
          <td>
            <input type="text" list="permission-names" name="map[{{ $row->id }}]" class="form-control form-control-sm"
                   value="{{ old('map.' . $row->id, $row->permission?->name ?? $free) }}" autocomplete="off">
          </td>
        </tr>
      @empty
        <tr><td colspan="2" class="text-center text-muted py-4">Aucune route référencée. Cliquez sur « Synchroniser avec les routes ».</td></tr>
      @endforelse
    </tbody>
  </table>
  </div>

  <div class="d-flex justify-content-between align-items-center sticky-actions">
    <div>{{ $rows->links() }}</div>
    <button type="submit" class="btn btn-success">Enregistrer cette page</button>
  </div>
</form>
@endsection
