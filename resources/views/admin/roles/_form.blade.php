{{-- Variables : $role, $tree, $selected, $readonly, $isEdit --}}
@php $locked = $isEdit && ($role->is_system || $role->isSuperAdmin()); @endphp

<div class="row">
  <div class="col-md-4 mb-3">
    <label for="name" class="form-label">Nom technique</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $role->name) }}" {{ $locked ? 'disabled' : 'required' }}>
    <div class="form-text">
      @if ($locked) Non modifiable (rôle système). @else Lettres, chiffres, tirets. Ex. : editeur, validateur @endif
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <label for="label" class="form-label">Libellé affiché</label>
    <input type="text" name="label" id="label" class="form-control" value="{{ old('label', $role->label) }}">
  </div>
  <div class="col-md-4 mb-3">
    <label for="description" class="form-label">Description</label>
    <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $role->description) }}">
  </div>
</div>

<h5 class="mt-4">Fonctionnalités autorisées pour ce rôle</h5>
@if ($readonly)
  <div class="alert alert-warning">Le rôle super administrateur dispose automatiquement de <strong>toutes</strong> les fonctionnalités, y compris celles créées plus tard.</div>
@endif

@include('admin.partials.permission-matrix', ['tree' => $tree, 'selected' => $selected, 'readonly' => $readonly])

<div class="sticky-actions text-end mt-3">
  <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Annuler</a>
  <button type="submit" class="btn btn-success">Enregistrer</button>
</div>
