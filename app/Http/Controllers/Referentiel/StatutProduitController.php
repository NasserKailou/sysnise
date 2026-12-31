<?php

namespace App\Http\Controllers\Referentiel;

use App\Models\StatutProduit;

class StatutProduitController extends ReferentielController
{
    protected string $modele = StatutProduit::class;
    protected string $route = 'statut_produits';
    protected string $titre = 'Statuts de produit';
}
