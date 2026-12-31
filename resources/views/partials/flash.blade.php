@foreach (['success' => 'success', 'warning' => 'warning', 'error' => 'danger'] as $cle => $style)
    @if (session($cle))
        <div class="alert alert-{{ $style }} alert-dismissible fade show sn-flash" role="alert" @if($cle === 'success') data-auto-fermeture @endif>
            {{ session($cle) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
@endforeach

@if (isset($errors) && $errors->any())
    <div class="alert alert-danger sn-flash" role="alert">
        <strong>Enregistrement impossible. Veuillez corriger :</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif
