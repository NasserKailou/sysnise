@extends('admin.layout')
@section('title', 'Modifier l’utilisateur')

@section('content')
<div class="card shadow-sm mb-4">
  <div class="card-header bg-warning"><h4 class="mb-0">Modifier l’utilisateur : {{ $user->name }}</h4></div>
  <div class="card-body">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
      @csrf
      @method('PUT')
      @include('admin.users._form', ['isEdit' => true])
      <div class="text-end">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white"><strong>Droits effectifs</strong> (somme des droits de ses rôles actuels)</div>
  <div class="card-body">
    @if ($isSuper)
      <p class="mb-0">Cet utilisateur est <strong>super administrateur</strong> : il a accès à toutes les fonctionnalités.</p>
    @elseif (empty($effective))
      <p class="text-muted mb-0">Aucun droit : cet utilisateur n’a pas de rôle, ou ses rôles n’ont aucune fonctionnalité cochée.</p>
    @else
      @foreach ($effective as $group)
        <details class="mb-2">
          <summary><strong>{{ $group['label'] }}</strong> <span class="badge bg-secondary">{{ $group['count'] }}</span></summary>
          <ul class="small mb-0 mt-1">
            @foreach ($group['modules'] as $module)
              @foreach (array_merge(array_filter($module['standard']), $module['others']) as $perm)
                <li>{{ $perm->label ?: $perm->name }}</li>
              @endforeach
            @endforeach
          </ul>
        </details>
      @endforeach
    @endif
  </div>
</div>
@endsection
