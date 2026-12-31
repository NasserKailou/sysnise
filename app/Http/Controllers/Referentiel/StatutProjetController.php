<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\StatutProjet;

class StatutProjetController extends ReferentielController
{
    protected string $modele = StatutProjet::class;
    protected string $route = 'statut_projets';
    protected string $titre = 'Statuts de projet';
}
