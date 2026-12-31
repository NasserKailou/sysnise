<html>
<head>
	<meta charset="utf-8" />
</head>
<body>
	<div> 
		<div class="modal fade" id="myModal" tabindex="-1">
		 	<div class="modal-dialog modal-lg">
		    <div class="modal-content">
			      <div class="modal-header">
			        <h5 class="modal-title" >Import Composantes</h5>
			        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
			          <span aria-hidden="true">&times;</span>
			        </button>
			      </div>
		      <div class="modal-body">
		     	<form  action="{{ route('projets.composantes.upload',$projet->id) }}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="form-group">
						<input name="projet_id" type="hidden" class="form-control" value="{{ $projet->id }}">
						<label for="fichier">Selectionner le fichier <span class="text-danger">*</span></label>
						<br/>
						<input type="file" name="fichier"  required class="form-control filestyle" data-btnClass="btn-primary">
					</div>
					
					<div class="form-group text-right mb-0">
						<button class="btn btn-primary waves-effect waves-light mr-1" type="submit">Valider</button>
						<button data-bs-dismiss="modal" class="btn btn-danger waves-effect">Annuler</button>
					</div>

				</form>

		      </div>
		    </div>   
		  </div>
		</div>
	</div>
</body>
</html>
