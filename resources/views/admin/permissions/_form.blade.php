{{-- Variables : $permission, $isEdit --}}
@php $locked = $isEdit && $permission->is_system; @endphp

<div class="row">
  <div class="col-md-6 mb-3">
    <label for="name" class="form-label">Nom technique</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $permission->name) }}" {{ $locked ? 'disabled' : 'required' }}>
    <div class="form-text">
      @if ($locked) Non modifiable (fonctionnalité système). @else
        Lettres, chiffres, points, tirets. Convention : <code>module.action</code> (ex. <code>rapports.export</code>).
        Utilisable dans le code avec <code>@@can('rapports.export')</code>.
      @endif
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <label for="label" class="form-label">Libellé affiché</label>
    <input type="text" name="label" id="label" class="form-control" value="{{ old('label', $permission->label) }}">
  </div>
</div>
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="module" class="form-label">Groupe / module</label>
    <input type="text" name="module" id="module" class="form-control @error('module') is-invalid @enderror"
           value="{{ old('module', $permission->module) }}">
    <div class="form-text">Sert à regrouper les cases dans l’écran des rôles (ex. <code>projets</code> ou <code>projets.planFinancements</code>). Vide = déduit du nom.</div>
  </div>
  <div class="col-md-6 mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description" rows="2" class="form-control">{{ old('description', $permission->description) }}</textarea>
  </div>
</div>
