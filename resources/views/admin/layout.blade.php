<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Administration')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    details > summary { cursor: pointer; }
    .navbar-dark { background: #0a1845 !important; }
    .table thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; color: #52607d; background: #eef2fb; }
    .perm-table td, .perm-table th { vertical-align: middle; }
    .perm-others label { white-space: nowrap; margin-right: .75rem; }
    .sticky-actions { position: sticky; bottom: 0; background: #f8f9fa; padding: .75rem 0; border-top: 1px solid #dee2e6; z-index: 5; }
  </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('admin.users.index') }}">Administration</a>
    <ul class="navbar-nav me-auto flex-row flex-wrap">
      <li class="nav-item me-3"><a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Utilisateurs</a></li>
      <li class="nav-item me-3"><a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Rôles</a></li>
      <li class="nav-item me-3"><a href="{{ route('admin.permissions.index') }}" class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">Fonctionnalités</a></li>
      <li class="nav-item me-3"><a href="{{ route('admin.access.matrix') }}" class="nav-link {{ request()->routeIs('admin.access.matrix*') ? 'active' : '' }}">Matrice des droits</a></li>
      <li class="nav-item me-3"><a href="{{ route('admin.access.routes') }}" class="nav-link {{ request()->routeIs('admin.access.routes*') ? 'active' : '' }}">Routes</a></li>
      @if (auth()->user()?->isSuperAdmin())
      <li class="nav-item me-3"><a href="{{ route('admin.base.index') }}" class="nav-link {{ request()->routeIs('admin.base.*') ? 'active' : '' }}">Base de données</a></li>
      @endif
    </ul>
    <span class="navbar-text me-3">{{ auth()->user()->name ?? '' }}</span>
    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-light me-2">Retour à l’application</a>
    <form action="{{ route('logout') }}" method="post" class="d-inline">@csrf<button class="btn btn-sm btn-outline-secondary">Déconnexion</button></form>
  </div>
</nav>

<div class="container-fluid px-3 px-md-4">
  @foreach (['success' => 'success', 'warning' => 'warning', 'error' => 'danger'] as $key => $class)
    @if (session($key))
      <div class="alert alert-{{ $class }} alert-dismissible">{{ session($key) }}</div>
    @endif
  @endforeach

  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>Veuillez corriger les erreurs suivantes :</strong>
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</div>

<script>
  // Cases « tout cocher » : data-target = sélecteur CSS des cases à piloter
  document.addEventListener('change', function (e) {
    var t = e.target;
    if (t && t.dataset && t.dataset.target) {
      document.querySelectorAll(t.dataset.target).forEach(function (cb) {
        if (!cb.disabled) cb.checked = t.checked;
      });
    }
  });

  // Filtre texte : <input data-filter=".selecteur-des-lignes"> ; chaque ligne porte data-search
  document.addEventListener('input', function (e) {
    var t = e.target;
    if (t && t.dataset && t.dataset.filter) {
      var q = t.value.trim().toLowerCase();
      document.querySelectorAll(t.dataset.filter).forEach(function (row) {
        row.style.display = (!q || (row.dataset.search || '').indexOf(q) !== -1) ? '' : 'none';
      });
      document.querySelectorAll('details[data-group]').forEach(function (d) {
        if (q) { d.open = true; }
      });
    }
  });
</script>
<script>
  // Tableaux défilables sur petit écran
  document.querySelectorAll('table').forEach(function (t) {
    t.classList.add('table', 'table-hover');
    if (!t.closest('.table-responsive')) {
      var w = document.createElement('div');
      w.className = 'table-responsive';
      t.parentNode.insertBefore(w, t);
      w.appendChild(t);
    }
  });
</script>
@stack('scripts')
</body>
</html>
