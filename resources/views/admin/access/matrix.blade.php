@extends('admin.layout')
@section('title', 'Matrice des droits')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
  <h3 class="mb-0">Matrice des droits</h3>
</div>
<p class="text-muted">Vue d’ensemble : cochez les fonctionnalités de chaque rôle en une seule fois. La colonne du super administrateur est verrouillée (il a tous les droits).</p>

<form method="POST" action="{{ route('admin.access.matrix.update') }}">
  @csrf
  @method('PUT')

  @foreach ($roles as $role)
    <input type="hidden" name="roles[]" value="{{ $role->id }}">
  @endforeach

  <div class="mb-3">
    <input type="search" class="form-control form-control-sm w-auto" style="min-width:280px"
           placeholder="Filtrer les fonctionnalités…" data-filter=".mx-row">
  </div>

  @forelse ($tree as $groupKey => $group)
    <details class="card mb-2" data-group="{{ $groupKey }}" {{ $loop->first ? 'open' : '' }}>
      <summary class="card-header bg-white">
        <strong>{{ $group['label'] }}</strong> <span class="badge bg-secondary ms-2">{{ $group['count'] }}</span>
      </summary>
      <div class="table-responsive">
        <table class="table table-sm table-hover perm-table mb-0">
          <thead class="table-light">
            <tr>
              <th style="min-width:320px">Fonctionnalité</th>
              @foreach ($roles as $role)
                <th class="text-center" style="min-width:90px">
                  <div>{{ $role->display_name }}</div>
                  <input type="checkbox" class="form-check-input" title="Tout cocher pour ce rôle dans ce groupe"
                         data-target=".mx[data-role='{{ $role->id }}'][data-group='{{ $groupKey }}']"
                         {{ $role->isSuperAdmin() ? 'disabled checked' : '' }}>
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach ($group['modules'] as $moduleKey => $module)
              @foreach (array_merge(array_values(array_filter($module['standard'])), $module['others']) as $perm)
                <tr class="mx-row" data-search="{{ mb_strtolower($perm->name . ' ' . $perm->label) }}">
                  <td>
                    {{ $perm->label ?: $perm->name }}
                    <div class="text-muted small">{{ $perm->name }}</div>
                  </td>
                  @foreach ($roles as $role)
                    <td class="text-center">
                      @if ($role->isSuperAdmin())
                        <input type="checkbox" class="form-check-input" checked disabled>
                      @else
                        <input type="checkbox" class="form-check-input mx"
                               name="matrix[{{ $role->id }}][]" value="{{ $perm->id }}"
                               data-role="{{ $role->id }}" data-group="{{ $groupKey }}"
                               {{ isset($assigned[$role->id][$perm->id]) ? 'checked' : '' }}>
                      @endif
                    </td>
                  @endforeach
                </tr>
              @endforeach
            @endforeach
          </tbody>
        </table>
      </div>
    </details>
  @empty
    <div class="alert alert-info">Aucune fonctionnalité. Lancez la synchronisation depuis <a href="{{ route('admin.access.routes') }}">Routes</a>.</div>
  @endforelse

  <div class="sticky-actions text-end mt-3">
    <button type="submit" class="btn btn-success">Enregistrer la matrice</button>
  </div>
</form>
@endsection
