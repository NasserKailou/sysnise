<?php

namespace App\Http\Controllers\Concerns;

use App\Models\CadreLogique;
use App\Models\Projet;
use App\Support\Perimetre;

trait ControlePerimetre
{
    protected function autoriserNoeud(CadreLogique $noeud): void
    {
        $cadre = $noeud->cadreDeveloppement();
        if ($cadre !== null) {
            abort_unless(Perimetre::pour(auth()->user())->accedeAuCadre($cadre), 403, 'Ce cadre est hors de votre périmètre.');
        }
    }

    protected function autoriserProjet(Projet $projet): void
    {
        abort_unless(Perimetre::pour(auth()->user())->accede($projet), 403, 'Ce projet est hors de votre périmètre.');
    }

    protected function identifiants(?string $liste): array
    {
        return array_filter(explode(',', (string) $liste));
    }
}
