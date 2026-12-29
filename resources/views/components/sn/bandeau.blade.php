{{--
  Bandeau de page. Trois pastilles toujours dans l'ordre du drapeau : orange, blanc, vert.
  <x-sn.bandeau surtitre="Module 2" titre="Projets et programmes" :pastilles="['212 projets', '23 tutelles', '4 860 Mds FCFA']">Une phrase.</x-sn.bandeau>
--}}
@props(['surtitre' => null, 'titre', 'pastilles' => [], 'drapeau' => false])
<header {{ $attributes->class(['sn-bandeau', 'avec-drapeau' => $drapeau]) }}>
  <div class="sn-bandeau-haut">
    <div>
      @if($surtitre)<div class="sn-surtitre">{{ $surtitre }}</div>@endif
      <h1>{{ $titre }}</h1>
    </div>
    @if($pastilles)
      <div class="sn-pastilles">
        @foreach(array_values($pastilles) as $i => $p)
          <span class="sn-pastille {{ ['o','b','v'][$i % 3] }}">{{ $p }}</span>
        @endforeach
      </div>
    @endif
  </div>
  @if(trim($slot) !== '')<p>{{ $slot }}</p>@endif
  {{ $apres ?? '' }}
</header>
