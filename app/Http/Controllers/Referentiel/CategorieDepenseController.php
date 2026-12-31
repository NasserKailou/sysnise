<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\CategorieDepense;

class CategorieDepenseController extends ReferentielController
{
    protected string $modele = CategorieDepense::class;
    protected string $route = 'categorie_depenses';
    protected string $titre = 'Catégories de dépense';
}
