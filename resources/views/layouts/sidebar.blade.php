<aside class="main-sidebar sidebar-dark-primary">
    <a href="{{ route('modules.choix') }}" class="brand-link">
        <img src="{{ asset('img/armoiries-niger.png') }}" class="brand-image" alt="Armoiries du Niger">
        <span class="brand-text">SysNISE<small>Suivi-évaluation · Niger</small></span>
    </a>

    <div class="sidebar">
        <nav class="mt-2" aria-label="Menu principal">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" data-accordion="true">
                @foreach (\App\Support\Menu::pour(auth()->user(), request()->route()?->getName()) as $section)
                    <li class="nav-header">{{ $section['titre'] }}</li>

                    @foreach ($section['entrees'] as $entree)
                        @include('layouts._entree_menu', ['entree' => $entree])
                    @endforeach

                    @foreach ($section['groupes'] as $groupe)
                        @php $ouvert = collect($groupe['entrees'])->contains('active', true); @endphp
                        <li class="nav-item sn-groupe {{ $ouvert ? 'menu-is-opening menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <x-sn.icone :nom="$groupe['icone']" class="nav-icon" />
                                <p>{{ $groupe['libelle'] }}<i class="right bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview" @if($ouvert) style="display:block" @endif>
                                @foreach ($groupe['entrees'] as $entree)
                                    @include('layouts._entree_menu', ['entree' => $entree])
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
