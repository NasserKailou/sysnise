<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bailleur;
use App\Models\CommentaireValeurIndicateur;
use App\Models\Desagregation;
use App\Models\Devise;
use App\Models\NatureDonnee;
use App\Models\Periode;
use App\Models\Secteur;
use App\Models\SourceIndicateur;
use App\Models\StatutProjet;
use App\Models\TypeDesagregation;
use App\Models\UniteIndicateur;
use App\Models\Zone;

/** Toutes les listes de référence en un appel (mise en cache hors ligne côté mobile). */
class ReferentielController extends Controller
{
    public function index()
    {
        $simple = fn (string $modele) => $modele::orderBy('id')->get(['id', 'intitule']);

        return response()->json([
            'natures_donnees' => $simple(NatureDonnee::class),
            'periodes' => $simple(Periode::class),
            'sources_indicateurs' => $simple(SourceIndicateur::class),
            'unites_indicateurs' => $simple(UniteIndicateur::class),
            'commentaires_valeurs' => $simple(CommentaireValeurIndicateur::class),
            'types_desagregations' => $simple(TypeDesagregation::class),
            'desagregations' => Desagregation::orderBy('id')->get(['id', 'intitule', 'type_desagregation_id']),
            'zones' => Zone::orderBy('niveau')->orderBy('intitule')->get(['id', 'intitule', 'code', 'niveau', 'zone_id', 'latitude', 'longitude']),
            'secteurs' => $simple(Secteur::class),
            'bailleurs' => $simple(Bailleur::class),
            'devises' => $simple(Devise::class),
            'statuts_projets' => $simple(StatutProjet::class),
        ]);
    }
}
