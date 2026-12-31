@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header"><strong>Modifier le montant annuel dépensé</strong></div>
        <div class="card-body">
            <form action="{{ route('projets.planFinancements.budgetAnnuelDepense.update', [$projet->id, $budgetAnnuelDepense->id]) }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Année <span class="text-danger">*</span></label>
                        <input name="annee" type="number" min="1960" max="2100" class="form-control @error('annee') is-invalid @enderror" value="{{ old('annee', $budgetAnnuelDepense->annee) }}" required>
                        @error('annee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-8">
                        <label class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input type="text" inputmode="decimal" data-nombre name="montant" data-nombre class="form-control @error('montant') is-invalid @enderror" value="{{ old('montant', \App\Support\Nombre::format($budgetAnnuelDepense->montant)) }}" required>
                        @error('montant')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <a href="{{ route('projets.planFinancements.budgetAnnuelDepense', [$projet->id, $budgetAnnuelDepense->plan_financement_id]) }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
