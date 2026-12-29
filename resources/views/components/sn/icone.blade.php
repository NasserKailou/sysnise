{{--
  Icônes en SVG intégré : aucune dépendance à un CDN (le serveur peut être sans accès Internet).
  <x-sn.icone nom="plus" />
--}}
@props(['nom'])
@php
$d = [
  'cible'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
  'dossier'  => '<path d="M3 7h6l2 2h10v10H3z"/><path d="M8 14h8"/>',
  'globe'    => '<circle cx="8" cy="9" r="4"/><circle cx="16" cy="15" r="4"/><path d="M12 9h4M8 15h4"/>',
  'plus'     => '<path d="M12 5v14M5 12h14"/>',
  'crayon'   => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
  'importer' => '<path d="M12 16V4M7 9l5-5 5 5M4 20h16"/>',
  'extraire' => '<path d="M12 4v12M7 11l5 5 5-5M4 20h16"/>',
  'valider'  => '<path d="M5 12l5 5 9-10"/>',
  'liste'    => '<path d="M4 6h16M4 12h16M4 18h16"/>',
  'chercher' => '<circle cx="11" cy="11" r="6"/><path d="M16 16l4 4"/>',
  'barres'   => '<path d="M5 20V10M12 20V4M19 20v-7"/>',
  'grille'   => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>',
  'horloge'  => '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>',
  'personne' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
  'cadenas'  => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/>',
][$nom] ?? '';
@endphp
<svg {{ $attributes->merge(['class' => 'sn-ico']) }} viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $d !!}</svg>
