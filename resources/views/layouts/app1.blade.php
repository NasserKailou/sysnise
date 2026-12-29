<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SysNISE') }}</title>
	 
    @php
        // URL d'un asset avec empreinte de version (cache navigateur longue durée + invalidation auto)
        $av = fn (string $p) => asset($p) . '?v=' . (@filemtime(public_path($p)) ?: 1);
    @endphp

    <!-- Polices préchargées (auto-hébergées : plus aucun appel externe bloquant) -->
    <link rel="preload" href="{{ asset('vendor/sysnise/css/fontawesome6/webfonts/fa-solid-900.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('vendor/sysnise/css/source-sans-pro/files/source-sans-pro-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    <!-- Police Source Sans Pro (locale) -->
    <link rel="stylesheet" href="{{ $av('vendor/sysnise/css/source-sans-pro/source-sans-pro.css') }}">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ $av('vendor/adminlte/dist/css/adminlte.min.css') }}">

    <!-- Thème SysNISE : référencé seulement s'il existe (un asset manquant relance tout Laravel avec artisan serve) -->
    @if(file_exists(public_path('css/sysnise-theme1.css')))
        <link rel="stylesheet" href="{{ $av('css/sysnise-theme1.css') }}">
    @endif

    <!-- Styles personnalisés des vues -->
    @stack('css')

    <!-- Font Awesome 6 (remplace FA5 local + FA6 CDN) -->
    <link rel="stylesheet" href="{{ $av('vendor/sysnise/css/fontawesome6/css/all.min.css') }}">
    <!-- zTree -->
    <link rel="stylesheet" href="{{ $av('vendor/sysnise/css/ztree/zTreeStyle.css') }}">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="{{ $av('vendor/sysnise/css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="{{ $av('vendor/sysnise/css/bootstrap-icons/bootstrap-icons.min.css') }}">
    <!-- DataTables 2.1.6 + Responsive + Buttons (bootstrap 5) -->
    <link rel="stylesheet" href="{{ $av('vendor/sysnise/css/datatables.bundle.min.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ $av('vendor/sysnise/css/select2.min.css') }}">

    <!-- jQuery 3.7.1 (local) : reste dans le <head> car des vues l'utilisent dans leur contenu -->
    <script src="{{ $av('vendor/sysnise/js/jquery.min.js') }}"></script>
	
	<!-- Font Awesome pour les icônes -->
	
	<style>
    body {
      background-color: #f8f9fa;
    }
	
	.ztree li input{
		min-width: 30ch;
		width: fit-content;
		height: 20px !important;
		padding-left:5px !important;
	}
    .ztree li a.curSelectedNode{
		padding:left:5px;
		height: auto;
	}
	.ztree li a{
		height: auto !important;
	}
	/*.ztree li span.button.switch {
		height: auto;
	}*/
	
    /* Section de formulaire */
    .form-section {
      background: #fff;
      padding: 20px;
      border-radius: 6px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
    .section-title {
      font-weight: bold;
      background-color: #f8f9fa;
      padding: 8px;
      border-left: 3px solid #0d6efd;
      margin-bottom: 15px;
    }
	.page-title {
      font-weight: bold;
      background-color: #fff;
      padding: 8px;
      border-left: 3px solid #0d6efd;
      margin-bottom: 15px;
    }
	.table-icons {
		white-space: nowrap;
		width: 1%;
	}
  </style>
  
  <!-- Matomo -->
<script>
  var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="//snise.plan.gouv.ne:82/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '1']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<!-- End Matomo Code -->

	 
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        
        <!-- Main content -->
        <section class="content mt-3">
            <div class="container-fluid">
			  @if(session('success'))
				<div class="alert alert-success alert-dismissible fade show" role="alert">
				  {{ session('success') }}
				  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
				</div>
			  @endif
			
			  @if(session('error'))
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
				  <strong>Échec :</strong> veuillez corriger les erreurs ci-dessous. <br> {{ session('error') }}
				  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
				</div>
			  @endif

			  @yield('content')
			</div>
        </section>
    </div>
	<div id="popup"> </div>
    <!-- Footer -->
    @include('layouts.footer')

</div>

<!-- Bundle JS unique (ordre conservé) : Bootstrap 4 (AdminLTE) -> AdminLTE -> DataTables 2.1.6 (+bs5, responsive) -> Bootstrap 5 -> Select2 -> zTree -> Buttons -> JSZip -->
<script src="{{ $av('vendor/sysnise/js/sysnise.bundle.min.js') }}"></script>
<script src="{{ $av('vendor/sysnise/js/alpine.min.js') }}" defer></script>
<!-- Scripts personnalisés -->
@stack('js')
<script>

$(document).ready(function() {
  $('.dataTable').DataTable({
	"pageLength": 10,
    "autoWidth": false
  });
});
	
document.addEventListener('DOMContentLoaded', function() {
	var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
	var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
		return new bootstrap.Tooltip(tooltipTriggerEl)
	});
	// Initialisation des modales
	var modals = document.querySelectorAll('.modal');
	modals.forEach(function(modal) {
		modal.addEventListener('shown.bs.modal', function() {
			// Focus sur le premier champ input de la modale
			var input = modal.querySelector('input');
			if (input) input.focus();
		});
	});

	// Gestion des messages flash
	setTimeout(function() {
		var alerts = document.querySelectorAll('.alert');
		alerts.forEach(function(alert) {
			alert.style.transition = 'opacity 1s';
			alert.style.opacity = '0';
			setTimeout(function() {
				alert.remove();
			}, 1000);
		});
	}, 3000);
});
</script>
</body>
</html>