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
			        <h5 class="modal-title" >Import Zones</h5>
			        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
			          <span aria-hidden="true">&times;</span>
			        </button>
			      </div>
		      <div class="modal-body">
		     	<form  action="{{ route('zones.upload') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<p class="text-muted small">Partez du fichier obtenu avec « Exporter ». Pour ajouter une zone, créez une ligne avec un <strong>id</strong> nouveau (ex. n1), laissez <strong>id_systeme</strong> vide et mettez dans <strong>zone_id</strong> l'id de sa zone parente.</p>
					<div class="form-group">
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
