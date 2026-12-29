{{-- Variables : $user, $roles, $userRoleIds, $institutions (?array), $isEdit --}}
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="name" class="form-label">Nom complet</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name) }}" required>
  </div>
  <div class="col-md-6 mb-3">
    <label for="email" class="form-label">Adresse e-mail</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email) }}" required>
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label for="password" class="form-label">
      Mot de passe @if ($isEdit) <span class="text-muted">(laisser vide pour ne pas changer)</span> @endif
    </label>
    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
           autocomplete="new-password" {{ $isEdit ? '' : 'required' }}>
    <div class="form-text">8 caractères minimum.</div>
  </div>
  <div class="col-md-6 mb-3">
    <label for="password_confirmation" class="form-label">Confirmation du mot de passe</label>
    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
           autocomplete="new-password" {{ $isEdit ? '' : 'required' }}>
  </div>
</div>

@if ($institutions !== null)
  <div class="mb-3">
    <label for="institution_tutelle_id" class="form-label">Institution de tutelle</label>
    <select name="institution_tutelle_id" id="institution_tutelle_id" class="form-select @error('institution_tutelle_id') is-invalid @enderror">
      <option value="">— Aucune —</option>
      @foreach ($institutions as $id => $label)
        <option value="{{ $id }}" {{ (string) old('institution_tutelle_id', $user->institution_tutelle_id) === (string) $id ? 'selected' : '' }}>{{ $label }}</option>
      @endforeach
    </select>
  </div>
@endif

<div class="mb-3">
  <label class="form-label fw-bold">Rôles attribués</label>
  <div class="form-text mb-2">Un utilisateur peut cumuler plusieurs rôles : ses droits sont la somme des droits de chacun.</div>
  <div class="row">
    @forelse ($roles as $role)
      <div class="col-md-4 mb-2">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}"
                 {{ in_array($role->id, array_map('intval', (array) $userRoleIds), true) ? 'checked' : '' }}>
          <label class="form-check-label" for="role_{{ $role->id }}">
            {{ $role->display_name }}
            @if ($role->isSuperAdmin()) <span class="badge bg-danger">Tous les droits</span> @endif
            @if ($role->description) <div class="text-muted small">{{ $role->description }}</div> @endif
          </label>
        </div>
      </div>
    @empty
      <div class="col-12 text-muted">Aucun rôle défini. <a href="{{ route('admin.roles.create') }}">Créer un rôle</a>.</div>
    @endforelse
  </div>
</div>
