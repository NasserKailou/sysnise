@extends('layouts.app')

@section('content')
<div class="page-entete"><h1>{{ $titre }} : modification</h1></div>

<div class="card">
    <div class="card-body">
        <form action="{{ route($route.'.update', $element->id) }}" method="POST" class="row g-3 align-items-end">
            @csrf
            @method('PUT')
            @include('referentiel._champs')
            <div class="col-12 text-end">
                <a href="{{ route($route.'.index') }}" class="btn btn-outline-secondary"><i class="fa fa-arrow-left"></i> Retour</a>
                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
