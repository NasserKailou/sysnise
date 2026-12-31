@extends('layouts.entree')
@section('titre', 'Connexion')
@section('contenu')
<div class="sn-connexion">
  <div class="sn-connexion-hero">
    <svg class="deco" viewBox="0 0 520 520" aria-hidden="true"><g fill="none" stroke="#ffffff" stroke-opacity=".13" stroke-width="1.5"><circle cx="260" cy="260" r="250"/><circle cx="260" cy="260" r="200"/><circle cx="260" cy="260" r="150"/><circle cx="260" cy="260" r="100"/></g><circle cx="260" cy="260" r="52" fill="#ffffff" fill-opacity=".16"/></svg>
    <div class="sn-surtitre">République du Niger</div>
    <h1>Suivre, mesurer et rendre compte de l'action publique</h1>
    <p>Une seule entrée pour les cadres stratégiques, les projets et programmes, et l'aide publique au développement.</p>

    {{-- Chiffres publics avant connexion : désactivés par défaut (config/sysnise.php). --}}
    @if(config('sysnise.chiffres_publics') && isset($chiffres))
      <div class="sn-chiffres">
        <div><b>{{ $chiffres['projets'] }}</b><span>projets suivis</span></div>
        <div><b>{{ $chiffres['portefeuille'] }} Mds</b><span>FCFA de portefeuille</span></div>
        <div><b>{{ $chiffres['indicateurs'] }}</b><span>indicateurs de résultats</span></div>
        <div><b>{{ $chiffres['partenaires'] }}</b><span>partenaires au développement</span></div>
      </div>
    @endif

    <ul class="sn-mods">
      <li><i>1</i>Cadres stratégiques et action gouvernementale</li>
      <li><i>2</i>Investissements publics, projets et programmes</li>
      <li><i>3</i>Aide publique au développement</li>
    </ul>
  </div>

  <form class="sn-connexion-form" method="POST" action="{{ route('login.post') }}">
    @csrf
    <h2>Connexion</h2>
    <p>Accédez à votre espace de travail.</p>

    @if(session("success"))
      <div class="alert alert-success" role="status">{{ session("success") }}</div>
    @endif
    @if($errors->any())
      <div class="sn-erreur" role="alert">{{ $errors->first() }}</div>
    @endif

    <label class="sn-champ-l" for="email">Adresse courriel</label>
    <div class="sn-champ"><x-sn.icone nom="personne" /><input type="email" name="email" id="email" placeholder="nom@institution.ne" value="{{ old('email') }}" required autofocus autocomplete="username"></div>

    <label class="sn-champ-l" for="password">Mot de passe</label>
    <div class="sn-champ"><x-sn.icone nom="cadenas" /><input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="current-password"></div>

    <div class="sn-ligne">
      <label style="display:flex;gap:6px;align-items:center;margin:0"><input type="checkbox" name="remember"> Se souvenir de moi</label>
    </div>

    <button type="submit" class="sn-btn">Se connecter</button>
    {{-- Ne pas écrire « connexion chiffrée » tant que le site n'est pas servi en HTTPS. --}}
    <p class="sn-note">Votre compte donne accès aux seuls modules de votre profil.</p>
  </form>
</div>
@endsection
