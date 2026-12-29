@extends('admin.layout')
@section('title', 'Modifier le rôle')

@section('content')
<h3>Modifier le rôle : {{ $role->display_name }}</h3>
<form method="POST" action="{{ route('admin.roles.update', $role) }}">
  @csrf
  @method('PUT')
  @include('admin.roles._form', ['isEdit' => true])
</form>
@endsection
