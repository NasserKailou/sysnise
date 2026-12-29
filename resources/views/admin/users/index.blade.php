@extends('admin.layout')
@section('title', 'Utilisateurs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Utilisateurs</h3>
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Nouvel utilisateur</a>
</div>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4">
    <input type="search" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Rechercher un nom ou un e-mail">
  </div>
  <div class="col-md-3">
    <select name="role" class="form-select">
      <option value="">Tous les rôles</option>
      @foreach ($roles as $r)
        <option value="{{ $r->id }}" {{ (string) $filters['role'] === (string) $r->id ? 'selected' : '' }}>{{ $r->display_name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <select name="status" class="form-select">
      <option value="active"  {{ $filters['status'] === 'active' ? 'selected' : '' }}>Actifs</option>
      <option value="deleted" {{ $filters['status'] === 'deleted' ? 'selected' : '' }}>Désactivés</option>
      <option value="all"     {{ $filters['status'] === 'all' ? 'selected' : '' }}>Tous</option>
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-secondary">Filtrer</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-link">Réinitialiser</a>
  </div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped align-middle bg-white">
  <thead class="table-light">
    <tr>
      <th>Nom</th>
      <th>E-mail</th>
      <th>Rôles</th>
      <th>Statut</th>
      <th style="width:190px">Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($users as $user)
      <tr class="{{ $user->trashed() ? 'text-muted' : '' }}">
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
          @forelse ($user->roles as $role)
            <span class="badge {{ $role->isSuperAdmin() ? 'bg-danger' : 'bg-primary' }}">{{ $role->display_name }}</span>
          @empty
            <span class="text-muted small">Aucun rôle</span>
          @endforelse
        </td>
        <td>
          @if ($user->trashed())
            <span class="badge bg-secondary">Désactivé</span>
          @else
            <span class="badge bg-success">Actif</span>
          @endif
        </td>
        <td>
          @if ($user->trashed())
            <form method="POST" action="{{ route('admin.users.restore', $user->id) }}" class="d-inline">
              @csrf
              <button class="btn btn-sm btn-outline-success">Restaurer</button>
            </form>
          @else
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">Éditer</a>
            @if (! $user->is(auth()->user()))
              <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Désactiver cet utilisateur ? Il ne pourra plus se connecter.')" class="btn btn-sm btn-danger">Désactiver</button>
              </form>
            @endif
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center text-muted py-4">Aucun utilisateur trouvé.</td></tr>
    @endforelse
  </tbody>
</table>
</div>

{{ $users->links() }}
@endsection
