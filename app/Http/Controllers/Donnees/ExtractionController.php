<?php

namespace App\Http\Controllers\Donnees;

use App\Exports\CadreDataTemplateExport;
use App\Exports\CmrExport;
use App\Exports\DataTemplateExport;
use App\Http\Controllers\Controller;
use App\Models\CadreDeveloppement;
use App\Models\Indicateur;
use App\Models\NatureDonnee;
use App\Models\Periode;
use App\Models\Zone;
use App\Support\Perimetre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

/** Cadre de mesure des résultats et extraction des données. */
class ExtractionController extends Controller
{
    public function cmr(string $cadre_id)
    {
        return view('donneeIndicateur.afficherCMR', [
            'breadcrumb' => 'Cadre stratégique > Cadre de mesure des résultats',
            'cadreDeveloppement' => $this->cadre($cadre_id),
            'CMR' => DB::table('view_cmr')->where('cadre_developpement_id', $cadre_id)
                ->orderBy('parent_id')->orderBy('cadre_id')->get(),
        ]);
    }

    public function telechargerCmr(string $cadre_id)
    {
        $cadre = $this->cadre($cadre_id);
        $nom = preg_replace('/[^\p{L}\p{N} _.-]/u', '_', $cadre->intitule);

        return Excel::download(new CmrExport($cadre_id), "CMR_{$nom}.xlsx");
    }

    public function modele()
    {
        return Excel::download(new DataTemplateExport, 'data_template.xlsx');
    }

    public function modeleCadre(string $cadre_developpement_id)
    {
        $cadre = $this->cadre($cadre_developpement_id);

        return Excel::download(new CadreDataTemplateExport($cadre->id), "modele_chargement_cadre_{$cadre->id}.xlsx");
    }

    public function formulaire()
    {
        $perimetre = Perimetre::pour(auth()->user());

        return view('donneeIndicateur.extractionDonnees', [
            'breadcrumb' => 'Cadre stratégique > Extraction de données',
            // Seuls les cadres du périmètre proposent le cadre de mesure complet.
            'cadres' => CadreDeveloppement::where('type_cadre_developpement_id', 1)->orderBy('intitule')->get()
                ->filter(fn (CadreDeveloppement $cadre) => $perimetre->accedeAuCadre($cadre))->values(),
            'resultats' => DB::table('view_cadre_logique_des_cadres_strategiques')->get(),
            'liens' => DB::table('cadre_mesure_resultats')->whereNull('deleted_on')
                ->get(['cadre_logique_id', 'indicateur_id']),
            'indicateurs' => Indicateur::where('type_indicateur_id', 1)->orderBy('intitule')->get(['id', 'code', 'intitule']),
            'periodes' => Periode::orderByDesc('intitule')->get(['id', 'intitule']),
            'zones' => Zone::orderBy('intitule')->get(['id', 'zone_id', 'intitule']),
            'natures' => NatureDonnee::orderBy('id')->get(['id', 'intitule']),
        ]);
    }

    public function extraire(Request $request)
    {
        $filtres = $request->validate([
            'paramNatureDonnee' => ['nullable', 'array'], 'paramNatureDonnee.*' => ['integer'],
            'paramIndicateur' => ['nullable', 'array'], 'paramIndicateur.*' => ['integer'],
            'paramZone' => ['nullable', 'array'], 'paramZone.*' => ['integer'],
            'paramPeriode' => ['nullable', 'array'], 'paramPeriode.*' => ['integer'],
        ]);

        $colonnes = ['nature_donnee_id', 'nature_donnee_intitule', 'zone_id', 'zone_intitule', 'source_indicateur_id',
            'source_indicateur_intitule', 'unite_indicateur_id', 'unite_indicateur_intitule',
            'commentaire_valeur_indicateur_id', 'commentaire_intitule', 'periode_id', 'periode_intitule',
            'valeur', 'desagregations', 'desagregation_ids'];

        $requete = DB::table('indicateurs')
            ->whereNull('indicateurs.deleted_on')
            ->join('view_extraction_donnees as v', 'indicateurs.id', '=', 'v.indicateur_id')
            ->select(array_merge(
                ['indicateurs.id as indicateur_id', 'indicateurs.intitule as indicateur_intitule'],
                array_map(fn ($c) => "v.$c", $colonnes)
            ));

        foreach ([
            'paramIndicateur' => 'indicateurs.id', 'paramNatureDonnee' => 'v.nature_donnee_id',
            'paramZone' => 'v.zone_id', 'paramPeriode' => 'v.periode_id',
        ] as $filtre => $colonne) {
            if (! empty($filtres[$filtre])) {
                $requete->whereIn($colonne, $filtres[$filtre]);
            }
        }

        return response()->json($requete->orderBy('indicateurs.intitule')->orderBy('v.zone_intitule')
            ->orderBy('v.periode_intitule')->get());
    }

    private function cadre(string $id): CadreDeveloppement
    {
        $cadre = CadreDeveloppement::findOrFail($id);
        abort_unless(Perimetre::pour(auth()->user())->accedeAuCadre($cadre), 403, 'Ce cadre est hors de votre périmètre.');

        return $cadre;
    }
}
