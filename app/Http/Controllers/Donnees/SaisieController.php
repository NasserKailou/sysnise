<?php

namespace App\Http\Controllers\Donnees;

use App\Http\Controllers\Controller;
use App\Imports\DonneesImport;
use App\Models\CommentaireValeurIndicateur;
use App\Models\Desagregation;
use App\Models\DonneeIndicateur;
use App\Models\Indicateur;
use App\Models\NatureDonnee;
use App\Models\Periode;
use App\Models\SourceIndicateur;
use App\Models\UniteIndicateur;
use App\Models\Zone;
use App\Services\DonneeIndicateurService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

/** Saisie des valeurs d'indicateurs : formulaire ligne à ligne, matrice et import Excel. */
class SaisieController extends Controller
{
    /** La matrice saisit des réalisations (nature 2) avec le commentaire 3. */
    private const NATURE_MATRICE = 2;

    private const COMMENTAIRE_MATRICE = 3;

    public function __construct(private DonneeIndicateurService $service)
    {
    }

    public function create()
    {
        return view('donneeIndicateur.create', [
            'breadcrumb' => 'Cadre stratégique > Saisie de données',
            'natures' => NatureDonnee::orderBy('id')->get(),
            'indicateurs' => Indicateur::where('type_indicateur_id', 1)->orderBy('intitule')->get(),
            'zones' => Zone::orderBy('intitule')->get(),
            'desagregations' => Desagregation::orderBy('intitule')->get(),
            'periodes' => Periode::orderByDesc('intitule')->get(),
            'sources' => SourceIndicateur::orderBy('intitule')->get(),
            'unites' => UniteIndicateur::orderBy('intitule')->get(),
            'commentaires' => CommentaireValeurIndicateur::orderBy('intitule')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Le formulaire envoie une colonne par champ : on la retourne en lignes
        $lignes = [];
        foreach ((array) $request->input('indicateur_id', []) as $i => $indicateur) {
            foreach (array_keys(DonneeIndicateurService::DIMENSIONS) as $champ) {
                $lignes[$i][$champ] = $request->input("$champ.$i");
            }
            $lignes[$i]['valeur'] = $request->input("valeur.$i");
            $lignes[$i]['desagregations'] = array_values(array_filter(explode('_', (string) $request->input("desagregation_id.$i"))));
        }

        $lignes = Validator::make(
            ['lignes' => $lignes],
            ['lignes' => ['required', 'array', 'max:500']] + DonneeIndicateurService::regles('lignes.*.')
        )->validate()['lignes'];

        DB::transaction(function () use ($lignes) {
            foreach ($lignes as $ligne) {
                $this->service->enregistrer($ligne, $ligne['desagregations'] ?? []);
            }
        });

        return back()->with('success', 'Données enregistrées avec succès. Elles sont en attente de validation.');
    }

    public function parametreSaisie()
    {
        return view('donneeIndicateur.parametreSaisie', [
            'breadcrumb' => 'Cadre stratégique > Saisie de données',
            'indicateurs' => Indicateur::where('type_indicateur_id', 1)->orderBy('intitule')->get(),
            'cadre_logiques' => DB::table('view_cadre_logique')->get(),
            'periodes' => Periode::orderByDesc('intitule')->get(),
        ]);
    }

    /** Une ligne par combinaison indicateur / zone / source / unité / désagrégation existante. */
    public function matrice(Request $request)
    {
        $choix = $request->validate([
            'indicateurs' => ['required', 'array'],
            'indicateurs.*' => ['integer'],
            'periodes' => ['required', 'array'],
            'periodes.*' => ['integer'],
        ], ['required' => 'Choisissez au moins un indicateur et une période.']);

        $donnees = DonneeIndicateur::with('desagregations')->whereIn('indicateur_id', $choix['indicateurs'])->get();

        $matrice = [];
        foreach ($donnees->groupBy(fn ($d) => implode('|', [
            self::NATURE_MATRICE, $d->indicateur_id, $d->zone_id, $d->source_indicateur_id,
            $d->unite_indicateur_id, self::COMMENTAIRE_MATRICE, $d->desagregation_cle,
        ])) as $cle => $lignes) {
            $reference = $lignes->first();
            $saisies = $lignes->where('nature_donnee_id', self::NATURE_MATRICE)
                ->where('commentaire_valeur_indicateur_id', self::COMMENTAIRE_MATRICE);

            $matrice[] = [
                'cle' => $cle,
                'indicateur_id' => $reference->indicateur_id,
                'zone_id' => $reference->zone_id,
                'source_indicateur_id' => $reference->source_indicateur_id,
                'unite_indicateur_id' => $reference->unite_indicateur_id,
                'desagregations' => $reference->desagregations->pluck('intitule')->all(),
                'valeurs' => $saisies->pluck('valeur', 'periode_id')->all(),
            ];
        }

        return view('donneeIndicateur.matriceSaisie', [
            'breadcrumb' => 'Cadre stratégique > Saisie de données',
            'matrice' => $matrice,
            'periodesData' => Periode::whereIn('id', $choix['periodes'])->orderBy('intitule')->get(),
            'zones' => Zone::pluck('intitule', 'id'),
            'sources' => SourceIndicateur::pluck('intitule', 'id'),
            'unites' => UniteIndicateur::pluck('intitule', 'id'),
            'indicateursData' => Indicateur::pluck('intitule', 'id'),
        ]);
    }

    public function enregistrerMatrice(Request $request): RedirectResponse
    {
        $lignes = [];
        foreach ((array) $request->input('valeurs', []) as $cle => $periodes) {
            $parties = explode('|', (string) $cle);
            if (count($parties) !== 7) {
                continue;
            }
            foreach ((array) $periodes as $periode => $valeur) {
                if ($valeur === null || $valeur === '') {
                    continue;
                }
                $lignes[] = array_combine(
                    ['nature_donnee_id', 'indicateur_id', 'zone_id', 'source_indicateur_id', 'unite_indicateur_id', 'commentaire_valeur_indicateur_id'],
                    array_slice($parties, 0, 6)
                ) + [
                    'periode_id' => $periode,
                    'valeur' => $valeur,
                    'desagregations' => array_values(array_filter(explode('_', $parties[6]))),
                ];
            }
        }

        if ($lignes === []) {
            return back()->with('error', 'Aucune valeur saisie.');
        }
        Validator::make(['lignes' => $lignes], DonneeIndicateurService::regles('lignes.*.'))->validate();

        $modifiees = DB::transaction(function () use ($lignes) {
            $modifiees = 0;
            foreach ($lignes as $ligne) {
                // Une valeur inchangée garde son statut (elle n'a pas à être revalidée)
                $existante = DonneeIndicateur::where(array_intersect_key($ligne, DonneeIndicateurService::DIMENSIONS))
                    ->where('desagregation_cle', DonneeIndicateurService::cleDesagregation($ligne['desagregations']))
                    ->first();
                if ($existante === null || abs($existante->valeur - (float) $ligne['valeur']) > 1e-9) {
                    $this->service->enregistrer($ligne, $ligne['desagregations']);
                    $modifiees++;
                }
            }

            return $modifiees;
        });

        return redirect()->route('donneeIndicateur.parametreSaisie.form')
            ->with('success', "$modifiees valeur(s) enregistrée(s), en attente de validation.");
    }

    public function formulaireImport()
    {
        return view('donneeIndicateur.uploadData', ['breadcrumb' => 'Cadre stratégique > Chargement de données']);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,csv,xls', 'max:10240']]);
        $import = new DonneesImport($this->service);

        try {
            DB::transaction(fn () => Excel::import($import, $request->file('file')));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Fichier non importé. Vérifiez la feuille « Data » (les formules doivent être remplacées par leurs valeurs).');
        }

        $feuille = $import->feuille;
        $message = "{$feuille->importees} valeur(s) importée(s).";
        if ($feuille->rejetees !== []) {
            return back()->with('warning', $message.' Lignes rejetées : '.implode(', ', array_slice($feuille->rejetees, 0, 30)).'.');
        }

        return back()->with('success', $message);
    }
}
