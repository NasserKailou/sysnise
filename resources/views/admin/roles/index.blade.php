@extends('admin.layout')
@section('title', 'Rôles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Rôles (profils)</h3>
  <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">+ Nouveau rôle</a>
</div>

<div class="table-responsive">
<table class="table table-bordered table-striped align-middle bg-white">
  <thead class="table-light">
    <tr>
      <th>Nom</th>
      <th>Libellé</th>
      <th class="text-center">Utilisateurs</th>
      <th class="text-center">Fonctionnalités</th>
      <th style="width:190px">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($roles as $role)
      <tr>
        <td>
          <code>{{ $role->name }}</code>
          @if ($role->isSuperAdmin()) <span class="badge bg-danger">Super admin</span>
          @elseif ($role->is_system) <span class="badge bg-secondary">Système</span> @endif
        </td>
        <td>
          {{ $role->label }}
          @if ($role->description) <div class="text-muted small">{{ $role->description }}</div> @endif
        </td>
        <td class="text-center">{{ $role->users_count }}</td>
        <td class="text-center">
          @if ($role->isSuperAdmin())
            Toutes
          @else
            {{ $role->permissions_count }} / {{ $totalPermissions }}
          @endif
        </td>
        <td>
          <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning">Éditer</a>
          @unless ($role->is_system || $role->isSuperAdmin())
            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="d-inline">
              @csrf @method('DELETE')
              <button onclick="return confirm('Supprimer ce rôle ? Les {{ $role->users_count }} utilisateur(s) concerné(s) perdront ses droits.')" class="btn btn-sm btn-danger">Suppr.</button>
            </form>
          @endunless
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
</div>
@endsection
