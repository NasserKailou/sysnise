@extends('admin.layout')
@section('title', 'Nouvel utilisateur')

@section('content')
<div class="card shadow-sm">
  <div class="card-header bg-primary text-white"><h4 class="mb-0">Créer un utilisateur</h4></div>
  <div class="card-body">
    <form action="{{ route('admin.users.store') }}" method="POST">
      @csrf
      @include('admin.users._form', ['isEdit' => false])
      <div class="text-end">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
        <button type="submit" class="btn btn-success">Créer</button>
      </div>
    </form>
  </div>
</div>
@endsection
