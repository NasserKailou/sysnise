<?php

namespace App\Http\Controllers\Cadre;

use App\Http\Controllers\Controller;
use App\Http\Requests\MontantAnnuelRequest;
use App\Models\Bailleur;
use App\Models\CD_FinancementAnnuelParBailleur;
use App\Models\CD_FinancementAnnuelParResultat;
use App\Models\CD_FinancementParBailleur;
use App\Models\CD_FinancementParResultat;
use App\Models\CadreDeveloppement;
use App\Support\Nombre;
use App\Support\Regle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Financement des cadres stratégiques, par bailleur ou par résultat, avec le détail annuel
 * (mobilisé, consommé, recherché). La route précise « par » et, pour le détail, « montant ».
 */
class FinancementController extends Controller
{
    private const AXES = [
        'bailleur' => [
            'ligne' => CD_FinancementParBailleur::class, 'annuel' => CD_FinancementAnnuelParBailleur::class,
            'suffixe' => 'FB', 'parametre' => 'financementParBailleur', 'vue' => 'financementParBailleur',
            'colonne' => 'bailleur_id', 'champ' => 'bailleur_id', 'table' => 'bailleurs',
        ],
        'resultat' => [
            'ligne' => CD_FinancementParResultat::class, 'annuel' => CD_FinancementAnnuelParResultat::class,
            'suffixe' => 'FR', 'parametre' => 'financementParResultat', 'vue' => 'financementParResultat',
            'colonne' => 'cadre_logique_id', 'champ' => 'chaine_logique_ids', 'table' => 'cadre_logiques',
        ],
    ];

    /** montant => [statut, nom dans la vue, variable « une ligne », variable « liste », libellé] */
    private const MONTANTS = [
        'mobilise' => [1, 'Mobilise', 'montantMobilise', 'montantMobilises', 'mobilisé'],
        'consomme' => [2, 'Consomme', 'montantConsomme', 'montantConsommes', 'consommé'],
        'recherche' => [3, 'Recherche', 'montantRecherche', 'montantRecherches', 'recherché'],
    ];

    /* ----- Lignes de financement ----- */

    public function index(Request $request, CadreDeveloppement $cadreDeveloppement)
    {
        $axe = $this->axe($request);
        $lignes = $axe['ligne']::where('cadre_developpement_id', $cadreDeveloppement->id)->whereNotNull($axe['colonne']);

        if ($axe['suffixe'] === 'FB') {
            $donnees = [
                'financementParBailleurs' => $lignes->with('bailleur')
                    ->withSum('montantMobilises as total_mobilise', 'montant')
                    ->withSum('montantConsommes as total_consomme', 'montant')
                    ->get(),
                'bailleurs' => Bailleur::orderBy('intitule')->get(),
                'breadcrumb' => 'Cadre stratégique > Financements par bailleur',
            ];
        } else {
            $donnees = [
                'financementParResultats' => $lignes->with('cadreLogique')->get(),
                'chaineLogiques' => $this->resultats($cadreDeveloppement),
                'breadcrumb' => 'Cadre stratégique > Financements par résultat',
            ];
        }

        return view("cadreDeveloppement.{$axe['vue']}", $donnees + ['cadreDeveloppement' => $cadreDeveloppement]);
    }

    public function store(Request $request, CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        $axe = $this->axe($request);
        $attributs = $this->saisie($request, $axe);

        if ($this->dejaSaisi($axe, $cadreDeveloppement, $attributs[$axe['colonne']])) {
            return back()->with('error', 'Un plan de financement existe déjà pour ce choix.');
        }
        $axe['ligne']::create($attributs + ['cadre_developpement_id' => $cadreDeveloppement->id]);

        return back()->with('success', 'Plan de financement ajouté avec succès.');
    }

    public function edit(Request $request, CadreDeveloppement $cadreDeveloppement)
    {
        $axe = $this->axe($request);
        $ligne = $this->ligne($request, $cadreDeveloppement);

        $donnees = $axe['suffixe'] === 'FB'
            ? ['bailleurs' => Bailleur::orderBy('intitule')->get(), 'bailleurId' => $ligne->bailleur_id]
            : [
                'chaineLogiques' => $this->resultats($cadreDeveloppement),
                'chaineLogiqueNames' => $ligne->cadreLogique?->intitule,
                'chaineLogiqueIds' => $ligne->cadre_logique_id,
                'resultatId' => $ligne->cadre_logique_id,
            ];

        return view('cadreDeveloppement.edit'.ucfirst($axe['vue']), $donnees + [
            'cadreDeveloppement' => $cadreDeveloppement,
            $axe['parametre'] => $ligne,
            'montant' => $ligne->montant,
            'breadcrumb' => 'Cadre stratégique > Mise à jour financement',
        ]);
    }

    public function update(Request $request, CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        $axe = $this->axe($request);
        $ligne = $this->ligne($request, $cadreDeveloppement);
        $attributs = $this->saisie($request, $axe);

        if ($this->dejaSaisi($axe, $cadreDeveloppement, $attributs[$axe['colonne']], $ligne->id)) {
            return back()->with('error', 'Un plan de financement existe déjà pour ce choix.');
        }
        $ligne->update($attributs);

        return redirect()->route("cadre_developpements.{$axe['vue']}", $cadreDeveloppement)
            ->with('success', 'Financement mis à jour avec succès.');
    }

    public function destroy(Request $request, CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        $this->ligne($request, $cadreDeveloppement)->delete();

        return back()->with('success', 'Plan de financement supprimé avec succès.');
    }

    /* ----- Détail annuel ----- */

    public function montants(Request $request, CadreDeveloppement $cadreDeveloppement)
    {
        $axe = $this->axe($request);
        [$statut, $nom, , $liste, $libelle] = $this->montant($request);
        $ligne = $this->ligne($request, $cadreDeveloppement);

        return view("cadreDeveloppement.montant{$nom}{$axe['suffixe']}", [
            'cadreDeveloppement' => $cadreDeveloppement,
            $axe['parametre'] => $ligne,
            $liste => $axe['annuel']::where('plan_financement_id', $ligne->id)
                ->where('statut_montant_financement_id', $statut)->orderBy('annee')->get(),
            'breadcrumb' => "Cadre stratégique > Montants {$libelle}s par année",
        ]);
    }

    public function storeMontant(MontantAnnuelRequest $request, CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        $axe = $this->axe($request);
        [$statut, , , , $libelle] = $this->montant($request);
        $ligne = $this->ligne($request, $cadreDeveloppement);

        if ($this->anneeExiste($axe, $ligne->id, $statut, $request->validated('annee'))) {
            return back()->withInput()->with('error', "Un montant annuel {$libelle} existe déjà pour cette année.");
        }
        $axe['annuel']::create($request->validated() + [
            'plan_financement_id' => $ligne->id,
            'statut_montant_financement_id' => $statut,
        ]);

        return back()->with('success', "Montant annuel {$libelle} ajouté avec succès.");
    }

    public function editMontant(Request $request, CadreDeveloppement $cadreDeveloppement)
    {
        $axe = $this->axe($request);
        [, $nom, $variable, , $libelle] = $this->montant($request);

        return view("cadreDeveloppement.editMontant{$nom}{$axe['suffixe']}", [
            'cadreDeveloppement' => $cadreDeveloppement,
            $variable => $this->ligneAnnuelle($request, $cadreDeveloppement),
            'breadcrumb' => "Cadre stratégique > Mise à jour montant {$libelle}",
        ]);
    }

    public function updateMontant(MontantAnnuelRequest $request, CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        $axe = $this->axe($request);
        [$statut, , , , $libelle] = $this->montant($request);
        $ligne = $this->ligneAnnuelle($request, $cadreDeveloppement);

        if ($this->anneeExiste($axe, $ligne->plan_financement_id, $statut, $request->validated('annee'), $ligne->id)) {
            return back()->withInput()->with('error', "Un montant annuel {$libelle} existe déjà pour cette année.");
        }
        $ligne->update($request->validated());

        return back()->with('success', "Montant annuel {$libelle} modifié avec succès.");
    }

    public function destroyMontant(Request $request, CadreDeveloppement $cadreDeveloppement): RedirectResponse
    {
        $this->ligneAnnuelle($request, $cadreDeveloppement)->delete();

        return back()->with('success', 'Montant annuel supprimé avec succès.');
    }

    /* ----- Outils ----- */

    private function axe(Request $request): array
    {
        return self::AXES[$request->route()->defaults['par']];
    }

    private function montant(Request $request): array
    {
        return self::MONTANTS[$request->route()->defaults['montant']];
    }

    /** La ligne de financement de l'URL, obligatoirement rattachée à ce cadre. */
    private function ligne(Request $request, CadreDeveloppement $cadre): Model
    {
        $axe = $this->axe($request);

        return $axe['ligne']::where('cadre_developpement_id', $cadre->id)
            ->where('id', $request->route($axe['parametre']))
            ->firstOrFail();
    }

    private function ligneAnnuelle(Request $request, CadreDeveloppement $cadre): Model
    {
        $axe = $this->axe($request);
        [$statut, , $variable] = $this->montant($request);

        return $axe['annuel']::where('statut_montant_financement_id', $statut)
            ->whereIn('plan_financement_id', $axe['ligne']::where('cadre_developpement_id', $cadre->id)->select('id'))
            ->where('id', $request->route($variable))
            ->firstOrFail();
    }

    private function saisie(Request $request, array $axe): array
    {
        $request->merge(['montant' => Nombre::lire($request->input('montant'))]);
        $donnees = $request->validate([
            $axe['champ'] => ['required', 'integer', Regle::existe($axe['table'])],
            'montant' => ['required', 'numeric', 'min:0', 'max:999999999999999'],
        ]);

        return [$axe['colonne'] => $donnees[$axe['champ']], 'montant' => $donnees['montant']];
    }

    private function dejaSaisi(array $axe, CadreDeveloppement $cadre, mixed $valeur, ?int $sauf = null): bool
    {
        return $axe['ligne']::where('cadre_developpement_id', $cadre->id)->where($axe['colonne'], $valeur)
            ->when($sauf, fn ($q) => $q->where('id', '!=', $sauf))->exists();
    }

    private function anneeExiste(array $axe, int $plan, int $statut, int|string $annee, ?int $sauf = null): bool
    {
        return $axe['annuel']::where('plan_financement_id', $plan)->where('statut_montant_financement_id', $statut)
            ->where('annee', $annee)->when($sauf, fn ($q) => $q->where('id', '!=', $sauf))->exists();
    }

    private function resultats(CadreDeveloppement $cadre)
    {
        return DB::table('view_cadre_logique')->where('cadre_developpement_id', $cadre->id)->get();
    }
}
