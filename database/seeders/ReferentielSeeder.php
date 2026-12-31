<?php

namespace Database\Seeders;

/** Référentiels et zones géographiques. */
class ReferentielSeeder extends JsonSeeder
{
    protected array $tables = [
        'type_cadre_developpements',
        'type_indicateurs',
        'type_desagregations',
        'desagregations',
        'nature_donnees',
        'source_indicateurs',
        'periodes',
        'unite_indicateurs',
        'commentaire_valeur_indicateurs',
        'institution_tutelles',
        'secteurs',
        'priorites',
        'statut_projets',
        'statut_activites',
        'type_activites',
        'statut_produits',
        'type_produits',
        'population_cibles',
        'etudes',
        'bailleurs',
        'devises',
        'source_financements',
        'statut_financements',
        'nature_financements',
        'categorie_depenses',
        'statut_budgets',
        'statut_montant_financements',
        'zones',
    ];
}
