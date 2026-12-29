{{--
  Cases à cocher des fonctionnalités, regroupées par groupe > module.
  Variables : $tree (PermissionTree::build), $selected (ids cochés), $readonly (bool)
--}}
@php
  $abilityLabels = config('access.ability_labels');
  $standard = \App\Support\Access\PermissionTree::STANDARD;
  $selected = array_map('intval', (array) $selected);
@endphp

<div class="d-flex flex-wrap align-items-center gap-3 mb-3">
  <input type="search" class="form-control form-control-sm w-auto" style="min-width:280px"
         placeholder="Filtrer les fonctionnalités…" data-filter=".perm-row">
  <label class="form-check-label">
    <input type="checkbox" class="form-check-input" data-target=".perm-cb" {{ $readonly ? 'disabled' : '' }}>
    Tout sélectionner
  </label>
  <span class="text-muted small">{{ collect($tree)->sum('count') }} fonctionnalités dans {{ count($tree) }} groupes</span>
</div>

@if (empty($tree))
  <div class="alert alert-info">
    Aucune fonctionnalité n’existe encore. Lancez la synchronisation depuis
    <a href="{{ route('admin.access.routes') }}">Administration &gt; Routes</a>
    (ou <code>php artisan access:sync</code>), ou créez-en une dans
    <a href="{{ route('admin.permissions.create') }}">Fonctionnalités</a>.
  </div>
@endif

@foreach ($tree as $groupKey => $group)
  <details class="card mb-2" data-group="{{ $groupKey }}" {{ $loop->first ? 'open' : '' }}>
    <summary class="card-header bg-white">
      <strong>{{ $group['label'] }}</strong>
      <span class="badge bg-secondary ms-2">{{ $group['count'] }}</span>
    </summary>
    <div class="table-responsive">
      <table class="table table-sm table-hover perm-table mb-0">
        <thead class="table-light">
          <tr>
            <th style="min-width:260px">Fonctionnalité</th>
            @foreach ($standard as $ability)
              <th class="text-center" style="width:90px">
                <div>{{ $abilityLabels[$ability] ?? $ability }}</div>
                <input type="checkbox" class="form-check-input" title="Tout cocher cette colonne"
                       data-target=".perm-cb[data-group='{{ $groupKey }}'][data-ability='{{ $ability }}']" {{ $readonly ? 'disabled' : '' }}>
              </th>
            @endforeach
            <th>Autres actions</th>
            <th class="text-center" style="width:70px">
              <div>Tout</div>
              <input type="checkbox" class="form-check-input" title="Tout cocher ce groupe"
                     data-target=".perm-cb[data-group='{{ $groupKey }}']" {{ $readonly ? 'disabled' : '' }}>
            </th>
          </tr>
        </thead>
        <tbody>
          @foreach ($group['modules'] as $moduleKey => $module)
            @php
              $searchText = mb_strtolower($group['label'] . ' ' . $module['label'] . ' ' . $moduleKey
                . ' ' . collect($module['others'])->pluck('name')->implode(' '));
            @endphp
            <tr class="perm-row" data-search="{{ $searchText }}">
              <td>
                {{ $module['label'] }}
                <div class="text-muted small">{{ $moduleKey }}</div>
              </td>
              @foreach ($standard as $ability)
                <td class="text-center">
                  @php $perm = $module['standard'][$ability]; @endphp
                  @if ($perm)
                    <input type="checkbox" class="form-check-input perm-cb" name="permissions[]" value="{{ $perm->id }}"
                           id="perm_{{ $perm->id }}" title="{{ $perm->name }}"
                           data-group="{{ $groupKey }}" data-module="{{ $moduleKey }}" data-ability="{{ $ability }}"
                           {{ in_array($perm->id, $selected, true) ? 'checked' : '' }} {{ $readonly ? 'disabled' : '' }}>
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
              @endforeach
              <td class="perm-others">
                @foreach ($module['others'] as $perm)
                  <label title="{{ $perm->name }}">
                    <input type="checkbox" class="form-check-input perm-cb" name="permissions[]" value="{{ $perm->id }}"
                           data-group="{{ $groupKey }}" data-module="{{ $moduleKey }}" data-ability="other"
                           {{ in_array($perm->id, $selected, true) ? 'checked' : '' }} {{ $readonly ? 'disabled' : '' }}>
                    {{ \App\Support\Access\PermissionTree::shortLabel($perm) }}
                  </label>
                @endforeach
              </td>
              <td class="text-center">
                <input type="checkbox" class="form-check-input" title="Tout cocher cette ligne"
                       data-target=".perm-cb[data-module='{{ $moduleKey }}']" {{ $readonly ? 'disabled' : '' }}>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </details>
@endforeach
