@extends('admin.layout')
@section('title', 'Fonctionnalités')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Fonctionnalités (permissions)</h3>
  <div>
    <form method="POST" action="{{ route('admin.access.sync') }}" class="d-inline">
      @csrf
      <button class="btn btn-outline-primary" title="Détecte les nouvelles routes et crée les fonctionnalités manquantes">Synchroniser avec les routes</button>
    </form>
    <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">+ Nouvelle fonctionnalité</a>
  </div>
</div>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4">
    <input type="search" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Rechercher (nom ou libellé)">
  </div>
  <div class="col-md-3">
    <select name="group" class="form-select">
      <option value="">Tous les groupes</option>
      @foreach ($groups as $g)
        <option value="{{ $g }}" {{ $filters['group'] === $g ? 'selected' : '' }}>{{ $g }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <select name="source" class="form-select">
      <option value="">Toutes les origines</option>
      <option value="auto"   {{ $filters['source'] === 'auto' ? 'selected' : '' }}>Détectées depuis les routes</option>
      <option value="manual" {{ $filters['source'] === 'manual' ? 'selected' : '' }}>Créées manuellement</option>
      <option value="unused" {{ $filters['source'] === 'unused' ? 'selected' : '' }}>Sans aucune route liée</option>
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-secondary">Filtrer</button>
    <a href="{{ route('admin.permissions.index') }}" class="btn btn-link">Réinit.</a>
  </div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-sm align-middle bg-white">
  <thead class="table-light">
    <tr>
      <th>Nom technique</th>
      <th>Libellé</th>
      <th>Groupe / module</th>
      <th class="text-center">Routes</th>
      <th class="text-center">Rôles</th>
      <th style="width:160px">Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($permissions as $perm)
      <tr>
        <td>
          <code>{{ $perm->name }}</code>
          @if ($perm->is_system) <span class="badge bg-secondary">Système</span> @endif
          @if ($perm->is_auto) <span class="badge bg-info text-dark">Auto</span> @endif
        </td>
        <td>{{ $perm->label }}</td>
        <td class="small text-muted">{{ $perm->module ?: 'general' }}</td>
        <td class="text-center">{{ $perm->routes_count }}</td>
        <td class="text-center">{{ $perm->roles_count }}</td>
        <td>
          <a href="{{ route('admin.permissions.edit', $perm) }}" class="btn btn-sm btn-warning">Éditer</a>
          @unless ($perm->is_system)
            <form method="POST" action="{{ route('admin.permissions.destroy', $perm) }}" class="d-inline">
              @csrf @method('DELETE')
              <button onclick="return confirm('Supprimer cette fonctionnalité ? {{ $perm->routes_count }} route(s) et {{ $perm->roles_count }} rôle(s) y sont liés.')" class="btn btn-sm btn-danger">Suppr.</button>
            </form>
          @endunless
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-4">Aucune fonctionnalité. Lancez la synchronisation avec les routes ou créez-en une.</td></tr>
    @endforelse
  </tbody>
</table>
</div>

{{ $permissions->links() }}
@endsection
