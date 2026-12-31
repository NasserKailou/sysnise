<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="titreImport" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('cadre_developpements.cadres_logiques.upload', $cadreDeveloppement->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="titreImport">Importer un cadre de résultats</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="fichier">Fichier Excel <span class="text-danger">*</span></label>
                <input type="file" name="fichier" id="fichier" class="form-control" accept=".xlsx,.xls" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Importer</button>
            </div>
        </form>
    </div>
</div>
