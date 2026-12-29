{{--
  Cadran (chiffre clé). Un cadran « mesuré » (perf renseignée) n'est jamais blanc :
  il prend la couleur de son niveau de performance (demande du 11/11/2026).
  <x-sn.cadran lab="Taux de décaissement" :val="41" unite="%" :perf="53" :barre="41" sub="5,10 Mds dépensés sur 12,50" />
--}}
@props(['lab', 'val' => null, 'unite' => null, 'sub' => null, 'perf' => null, 'barre' => null, 'neutre' => false])
@php($cls = \App\Support\Performance::classe($perf))
<div {{ $attributes->class(['sn-cadran', $cls]) }}>
  <span class="lab">{{ $lab }}@if($perf !== null)<x-sn.niveau :perf="$perf" />@endif</span>
  <span class="val">{{ $val ?? '—' }}@if($unite) <small>{{ $unite }}</small>@endif</span>
  @if($barre !== null)
    <x-sn.barre :pct="$barre" :perf="$neutre ? null : $perf" :neutre="$neutre" />
  @endif
  @if($sub)<span class="sub">{{ $sub }}</span>@endif
  {{ $slot }}
</div>
