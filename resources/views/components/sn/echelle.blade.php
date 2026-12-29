{{-- Légende des niveaux de performance (seuils 25 / 50 / 75 %). --}}
@props(['texte' => "Réalisé rapporté à l'attendu."])
<div class="sn-echelle"><b>Niveau de performance</b>
  <span><i style="background:var(--sn-p1)"></i>moins de 25 %</span>
  <span><i style="background:var(--sn-p2)"></i>25 à 49 %</span>
  <span><i style="background:var(--sn-p3)"></i>50 à 74 %</span>
  <span><i style="background:var(--sn-p4)"></i>75 % et plus</span>
  <span>{{ $texte }}</span>
</div>
