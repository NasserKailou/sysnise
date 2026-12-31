<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\TypeProduit;

class TypeProduitController extends ReferentielController
{
    protected string $modele = TypeProduit::class;
    protected string $route = 'type_produits';
    protected string $titre = 'Types de produit';
}
