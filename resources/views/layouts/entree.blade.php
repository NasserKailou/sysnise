<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('titre', 'SysNISE') · Système National Intégré de Suivi-Évaluation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/sysnise-theme.css') }}">
  <style>body{margin:0}</style>
</head>
<body>
<div class="sn-entree">
  <div class="sn-haut">
    <div class="drapeau" aria-hidden="true"></div>
    <div class="sn-haut-in">
      <a class="sn-marque" href="{{ auth()->check() ? route('modules.choix') : route('login') }}">
        <img src="{{ asset('img/armoiries-niger.png') }}" alt="Armoiries du Niger">
        <div><b>Système National Intégré de Suivi-Évaluation du Niger</b><span>Ministère de l'Économie et des Finances · DGPPD</span></div>
      </a>
      <nav class="sn-haut-liens" aria-label="Liens">
        @auth
          <span>{{ auth()->user()->name }}</span>
          <a href="{{ route('tableau_bord.global') }}">Tableau de bord</a>
          <form action="{{ route('logout') }}" method="post" style="display:inline">@csrf<button type="submit">Déconnexion</button></form>
        @else
          <span>Besoin d'aide ? Contactez votre point focal.</span>
        @endauth
      </nav>
    </div>
  </div>
  <main class="sn-entree-corps">
    @yield('contenu')
  </main>
</div>
</body>
</html>
