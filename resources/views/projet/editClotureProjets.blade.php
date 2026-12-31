@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header"><strong>Modifier la clôture du projet</strong></div>
        <div class="card-body">
            <form action="{{ route('projets.clotureProjets.update', [$projet->id, $clotureProjet->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Coût effectif (FCFA) <span class="text-danger">*</span></label>
                        <input type="text" inputmode="decimal" data-nombre name="cout_effectif" data-nombre class="form-control" value="{{ old('cout_effectif', \App\Support\Nombre::format($clotureProjet->cout_effectif)) }}" required>
                        @error('cout_effectif')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Durée effective (mois) <span class="text-danger">*</span></label>
                        <input name="duree_effectif" type="number" class="form-control" value="{{ old('duree_effectif', $clotureProjet->duree_effectif) }}" required>
                        @error('duree_effectif')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Date de début effective <span class="text-danger">*</span></label>
                        <input name="date_debut_effectif" type="date" class="form-control" value="{{ old('date_debut_effectif', substr((string) $clotureProjet->date_debut_effectif, 0, 10)) }}" required>
                        @error('date_debut_effectif')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Date de fin effective <span class="text-danger">*</span></label>
                        <input name="date_fin_effectif" type="date" class="form-control" value="{{ old('date_fin_effectif', substr((string) $clotureProjet->date_fin_effectif, 0, 10)) }}" required>
                        @error('date_fin_effectif')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Rapport d'achèvement</label>
                        <input name="rapport_achevement" type="file" class="form-control">
                        @if($clotureProjet->rapport_achevement)<a href="{{ asset('storage/'.$clotureProjet->rapport_achevement) }}" target="_blank" class="form-text">Fichier actuel (laisser vide pour le conserver)</a>@endif
                        @error('rapport_achevement')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Date du rapport d'achèvement</label>
                        <input name="date_rapport_achevement" type="date" class="form-control" value="{{ old('date_rapport_achevement', substr((string) $clotureProjet->date_rapport_achevement, 0, 10)) }}">
                        @error('date_rapport_achevement')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-12">
                        <label class="form-label">Conclusion du rapport d'achèvement</label>
                        <textarea name="conclusion_rapport_achevement" rows="3" class="form-control">{{ old('conclusion_rapport_achevement', $clotureProjet->conclusion_rapport_achevement) }}</textarea>
                        @error('conclusion_rapport_achevement')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Rapport de clôture</label>
                        <input name="rapport_cloture" type="file" class="form-control">
                        @if($clotureProjet->rapport_cloture)<a href="{{ asset('storage/'.$clotureProjet->rapport_cloture) }}" target="_blank" class="form-text">Fichier actuel (laisser vide pour le conserver)</a>@endif
                        @error('rapport_cloture')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Date du rapport de clôture <span class="text-danger">*</span></label>
                        <input name="date_rapport_cloture" type="date" class="form-control" value="{{ old('date_rapport_cloture', substr((string) $clotureProjet->date_rapport_cloture, 0, 10)) }}" required>
                        @error('date_rapport_cloture')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-12">
                        <label class="form-label">Conclusion du rapport de clôture</label>
                        <textarea name="conclusion_rapport_cloture" rows="3" class="form-control">{{ old('conclusion_rapport_cloture', $clotureProjet->conclusion_rapport_cloture) }}</textarea>
                        @error('conclusion_rapport_cloture')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Date de fermeture des comptes <span class="text-danger">*</span></label>
                        <input name="date_fermeture_comptes" type="date" class="form-control" value="{{ old('date_fermeture_comptes', substr((string) $clotureProjet->date_fermeture_comptes, 0, 10)) }}" required>
                        @error('date_fermeture_comptes')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Référence du document de fermeture <span class="text-danger">*</span></label>
                        <input name="reference_document_fermeture_comptes" type="text" class="form-control" value="{{ old('reference_document_fermeture_comptes', $clotureProjet->reference_document_fermeture_comptes) }}" required>
                        @error('reference_document_fermeture_comptes')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <a href="{{ route('projets.clotureProjets', $projet->id) }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
