@extends('admin.layout')
@section('title', 'Base de données')

@section('content')
<h3 class="mb-1">Base de données</h3>
<p class="text-muted">Sauvegarde, restauration et réinitialisation. Les pièces jointes (fichiers) ne sont pas comprises : copiez aussi le dossier <code>storage</code>.</p>

<div class="card mb-4">
  <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
    <strong>Sauvegardes</strong>
    <form method="POST" action="{{ route('admin.base.sauvegarder') }}">
      @csrf
      <button class="btn btn-success btn-sm">Sauvegarder maintenant</button>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Fichier</th><th>Date</th><th class="text-end">Taille (Ko)</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @forelse ($sauvegardes as $s)
          <tr>
            <td class="text-break">{{ $s['nom'] }}</td>
            <td class="text-nowrap">{{ \Illuminate\Support\Carbon::createFromTimestamp($s['date'], config('app.timezone'))->format('d/m/Y H:i') }}</td>
            <td class="text-end">{{ number_format($s['taille'] / 1024, 0, ',', ' ') }}</td>
            <td class="text-end text-nowrap">
              <a href="{{ route('admin.base.telecharger', $s['nom']) }}" class="btn btn-sm btn-outline-primary">Télécharger</a>
              <form method="POST" action="{{ route('admin.base.supprimer', $s['nom']) }}" class="d-inline"
                    onsubmit="return confirm('Supprimer définitivement ce fichier de sauvegarde ?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-3">Aucune sauvegarde.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <form method="POST" action="{{ route('admin.base.restaurer') }}" enctype="multipart/form-data" class="card border-warning h-100"
          onsubmit="return confirm('Remplacer toute la base par cette sauvegarde ?')">
      @csrf
      <div class="card-header bg-warning-subtle"><strong>Restaurer</strong></div>
      <div class="card-body">
        <p class="small">La base entière est remplacée, <strong>comptes compris</strong>. Une sauvegarde de sécurité est faite avant, puis vous devrez vous reconnecter.</p>
        <label class="form-label">Sauvegarde du serveur</label>
        <select name="sauvegarde" class="form-select mb-2">
          <option value="">— Choisir —</option>
          @foreach ($sauvegardes as $s)
            <option value="{{ $s['nom'] }}">{{ $s['nom'] }}</option>
          @endforeach
        </select>
        <label class="form-label">ou fichier .dump de votre ordinateur</label>
        <input type="file" name="fichier" accept=".dump" class="form-control mb-1">
        <div class="form-text mb-3">N’importez qu’un fichier dont vous connaissez l’origine.</div>
        <label class="form-label">Votre mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control mb-2" required autocomplete="current-password">
        <label class="form-label">Recopiez <code>RESTAURER</code></label>
        <input type="text" name="confirmation" class="form-control mb-3" required autocomplete="off">
        <button class="btn btn-warning">Restaurer</button>
      </div>
    </form>
  </div>

  <div class="col-lg-6">
    <form method="POST" action="{{ route('admin.base.vider') }}" class="card border-danger h-100"
          onsubmit="return confirm('Effacer définitivement les données ?')">
      @csrf
      <div class="card-header bg-danger-subtle"><strong>Réinitialiser (vider les données)</strong></div>
      <div class="card-body">
        <p class="small">Effacement <strong>définitif</strong>. Les comptes, rôles, droits et institutions de tutelle sont conservés. Une sauvegarde de sécurité est faite avant.</p>
        <div class="form-check mb-2">
          <input class="form-check-input" type="radio" name="portee" id="portee-donnees" value="donnees" checked>
          <label class="form-check-label" for="portee-donnees">Données saisies (cadres, projets, indicateurs, valeurs) — référentiels conservés</label>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="radio" name="portee" id="portee-tout" value="tout">
          <label class="form-check-label" for="portee-tout">Données saisies <strong>et référentiels, zones comprises</strong></label>
        </div>
        <label class="form-label">Votre mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control mb-2" required autocomplete="current-password">
        <label class="form-label">Recopiez <code>REINITIALISER</code></label>
        <input type="text" name="confirmation" class="form-control mb-3" required autocomplete="off">
        <button class="btn btn-danger">Vider les données</button>
      </div>
    </form>
  </div>
</div>
@endsection
