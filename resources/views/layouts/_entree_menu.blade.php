<li class="nav-item">
    <a href="{{ $entree['fichier'] ? asset($entree['fichier']) : route($entree['route']) }}"
       class="nav-link {{ $entree['active'] ? 'active' : '' }}" @if($entree['active']) aria-current="page" @endif>
        @if ($entree['icone'])
            <x-sn.icone :nom="$entree['icone']" class="nav-icon" />
        @else
            <span class="nav-icon sn-puce" aria-hidden="true"></span>
        @endif
        <p>{{ $entree['libelle'] }}</p>
    </a>
</li>
