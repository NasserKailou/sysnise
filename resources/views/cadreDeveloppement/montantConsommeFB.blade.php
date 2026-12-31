@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row">
	  <!-- Contenu principal -->
      <div class="col-md-12 col-lg-12">
        <div class="card">
		  <div class="card-header">
			<strong>Montant décaissé par an : {{ $financementParBailleur->bailleur->intitule }}</strong>
		  </div>
		  <div class="card-body">
			<form action="{{ route('cadre_developpements.financementParBailleur.montantConsomme.store',['cadre_developpement' => $cadreDeveloppement->id,'financementParBailleur' => $financementParBailleur->id ]) }}" method="POST">
				@csrf
				<div class="row">
					<div class="row mb-3">
						
						<div class="col-md-6">
						  <label class="form-label">Année 
							<span style="color: red;">*</span>
						  </label>
						  <input name="annee" type="text" class="form-control" required>
						</div>
						<div class="col-md-6">
						  <label class="form-label">Montant 
							<span style="color: red;">*</span>
						  </label>
						  <input type="text" inputmode="decimal" data-nombre name="montant" class="form-control" required>
						</div>
					</div>
				</div>
				<div class="mt-3 text-end">
					<a href="{{ route('cadre_developpements.financementParBailleur', ['cadre_developpement' => $cadreDeveloppement->id])  }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Retour</a>
					<button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Enregistrer</button>
				</div>
			</form>
		  </div>
		</div>
	  </div>
	  
	  <!-- Tableau des pièces jointes -->
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <strong>Historique Montants décaissés par an : {{ $financementParBailleur->bailleur->intitule }}</strong>
                </div>
                <div class="card-body">
                    <table class="dataTable table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-left">Année</th>
								<th class="text-left">Montant</th>
                                <th class="text-center table-icons">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($montantConsommes as $montantConsomme)
                            <tr>
                                <td class="text-left">{{ $montantConsomme->annee }}</td>
								<td class="montant">@nombre($montantConsomme->montant)</td>
                                <td class="text-center table-icons">
                                    <a href="{{ route('cadre_developpements.financementParBailleur.montantConsomme.edit', [$cadreDeveloppement->id, $montantConsomme->id]) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                    <form action="{{ route('cadre_developpements.financementParBailleur.montantConsomme.destroy', [$cadreDeveloppement->id, $montantConsomme->id]) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
	  
    </div>
</div>

@endsection