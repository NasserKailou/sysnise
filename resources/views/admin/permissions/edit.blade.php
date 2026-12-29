@extends('admin.layout')
@section('title', 'Modifier la fonctionnalité')

@section('content')
<h3>Modifier la fonctionnalité : <code>{{ $permission->name }}</code></h3>
<form method="POST" action="{{ route('admin.permissions.update', $permission) }}">
  @csrf
  @method('PUT')
  @include('admin.permissions._form', ['isEdit' => true])
  <button class="btn btn-success">Enregistrer</button>
  <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Annuler</a>
</form>

<div class="row mt-4">
  <div class="col-md-6">
    <h6>Rôles qui possèdent cette fonctionnalité ({{ $roles->count() }})</h6>
    @forelse ($roles as $r)
      <a href="{{ route('admin.roles.edit', $r) }}" class="badge bg-primary text-decoration-none">{{ $r->display_name }}</a>
    @empty
      <span class="text-muted small">Aucun rôle.</span>
    @endforelse
  </div>
  <div class="col-md-6">
    <h6>Routes protégées par cette fonctionnalité ({{ $routes->count() }})</h6>
    @forelse ($routes as $key)
      <div><code class="small">{{ $key }}</code></div>
    @empty
      <span class="text-muted small">Aucune route (fonctionnalité utilisable via <code>@@can</code> ou <code>permission:</code>).</span>
    @endforelse
    @if ($routes->count())
      <div class="mt-2"><a href="{{ route('admin.access.routes', ['q' => $permission->name]) }}">Gérer ces routes</a></div>
    @endif
  </div>
</div>
@endsection
