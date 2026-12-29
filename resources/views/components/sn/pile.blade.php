{{--
  Barre empilée + légende. $parts : [[libellé, montant], ...]. Les couleurs suivent la gamme de bleus.
--}}
@props(['parts' => [], 'unite' => 'millions', 'total' => null])
@php
  $couleurs = ['var(--sn-nuit)', 'var(--sn-bleu)', 'var(--sn-ciel)', 'var(--sn-roi)', 'var(--sn-marine-doux)', '#5a7bd6', '#9bb7ec', '#3d5fc4'];
  $t = $total ?? collect($parts)->sum(fn ($p) => (float) $p[1]);
@endphp
@if($t > 0)
<div class="sn-pile" role="img" aria-label="@foreach($parts as $p){{ $p[0] }} {{ \App\Support\Performance::nombre(100 * $p[1] / $t) }} % ; @endforeach">
  @foreach($parts as $i => $p)
    <i style="width:{{ 100 * $p[1] / $t }}%;background:{{ ($p[2] ?? null) ?: $couleurs[$i % count($couleurs)] }}"></i>
  @endforeach
</div>
<div class="sn-legende">
  @foreach($parts as $i => $p)
    <span><i style="background:{{ ($p[2] ?? null) ?: $couleurs[$i % count($couleurs)] }}"></i>{{ $p[0] }} · {{ $unite === 'millions' ? \App\Support\Performance::millions($p[1]) : \App\Support\Performance::nombre($p[1]) }} · {{ \App\Support\Performance::nombre(100 * $p[1] / $t) }} %</span>
  @endforeach
</div>
@else
<p class="sn-note">Aucune donnée saisie.</p>
@endif
