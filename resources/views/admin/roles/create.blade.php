@extends('admin.layout')
@section('title', 'Nouveau rôle')

@section('content')
<h3>Créer un rôle</h3>
<form method="POST" action="{{ route('admin.roles.store') }}">
  @csrf
  @include('admin.roles._form', ['isEdit' => false])
</form>
@endsection
