{{-- Barre de progression. Largeur = pct ; couleur = niveau de perf (ou neutre / bleu). --}}
@props(['pct' => 0, 'perf' => null, 'neutre' => false, 'grande' => false, 'couleur' => null])
@php($cls = $neutre ? 'neutre' : ($couleur ?? \App\Support\Performance::classe($perf)))
<div {{ $attributes->class(['sn-barre', 'grande' => $grande]) }} role="img" aria-label="{{ \App\Support\Performance::nombre($pct) }} %"><i class="{{ $cls }}" style="width:{{ \App\Support\Performance::largeur($pct) }}%"></i></div>
