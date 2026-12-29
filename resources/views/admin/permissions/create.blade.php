@extends('admin.layout')
@section('title', 'Nouvelle fonctionnalité')

@section('content')
<h3>Créer une fonctionnalité</h3>
<form method="POST" action="{{ route('admin.permissions.store') }}">
  @csrf
  @include('admin.permissions._form', ['isEdit' => false])
  <button class="btn btn-success">Enregistrer</button>
  <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
