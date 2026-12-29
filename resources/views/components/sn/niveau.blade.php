{{-- Étiquette de niveau : Faible, Insuffisant, Moyen, Bon (ou Non renseigné). --}}
@props(['perf' => null])
@php($cls = \App\Support\Performance::classe($perf))
<span {{ $attributes->class(['sn-niveau', $cls ?: 'vide']) }}>{{ \App\Support\Performance::libelle($perf) }}</span>
