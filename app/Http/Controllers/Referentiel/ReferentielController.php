<?php

namespace App\Http\Controllers\Referentiel;

use App\Exports\TableauExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReferentielRequest;
use App\Imports\ReferentielImport;
use App\Support\Regle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Liste, création, modification et suppression logique d'un référentiel.
 * Ajouter un référentiel = créer une classe fille de quelques lignes + Route::resource.
 */
abstract class ReferentielController extends Controller
{
    /** @var class-string<Model> */
    protected string $modele;

    /** Préfixe des routes, par exemple « bailleurs ». */
    protected string $route;

    protected string $titre;

    /** @return array<string,array{libelle:string,regles:array,options?:\Closure,affiche?:\Closure}> */
    public function champs(): array
    {
        return ['intitule' => ['libelle' => 'Intitulé', 'regles' => ['required', 'string', 'max:255']]];
    }

    public function regles(mixed $id = null): array
    {
        $regles = array_map(fn (array $champ) => $champ['regles'], $this->champs());
        $regles['intitule'][] = Regle::unique((new $this->modele)->getTable(), 'intitule', $id);

        return $regles;
    }

    public function index()
    {
        return view('referentiel.index', $this->donneesVue() + [
            'elements' => $this->modele::query()->orderBy('intitule')->get(),
            'breadcrumb' => "Référentiel > {$this->titre}",
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route("{$this->route}.index");
    }

    public function show(string $id): RedirectResponse
    {
        return redirect()->route("{$this->route}.edit", $id);
    }

    public function store(ReferentielRequest $request)
    {
        $element = $this->modele::create($request->validated());

        // Ajout rapide depuis une fenêtre modale (fiche projet, etc.)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Élément créé avec succès.', 'data' => $element]);
        }

        return redirect()->route("{$this->route}.index")->with('success', 'Élément créé avec succès.');
    }

    public function edit(string $id)
    {
        return view('referentiel.edit', $this->donneesVue() + [
            'element' => $this->modele::findOrFail($id),
            'breadcrumb' => "Référentiel > {$this->titre} > Modification",
        ]);
    }

    public function update(ReferentielRequest $request, string $id): RedirectResponse
    {
        $this->modele::findOrFail($id)->update($request->validated());

        return redirect()->route("{$this->route}.index")->with('success', 'Élément modifié avec succès.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->modele::findOrFail($id)->delete();

        return redirect()->route("{$this->route}.index")->with('success', 'Élément supprimé avec succès.');
    }

    /** Export Excel ; le fichier obtenu peut être complété puis réimporté. */
    public function export(): BinaryFileResponse
    {
        $champs = $this->champsAvecOptions();
        $titres = array_merge(['id'], array_map(ReferentielImport::colonne(...), array_keys($champs)));

        $lignes = $this->modele::query()->orderBy('intitule')->get()->map(function ($element) use ($champs) {
            $ligne = [$element->id];
            foreach ($champs as $nom => $champ) {
                $ligne[] = isset($champ['options']) ? ($champ['options'][$element->{$nom}] ?? '') : $element->{$nom};
            }

            return $ligne;
        });

        return Excel::download(new TableauExport($titres, $lignes), $this->route.'_'.now()->format('Y-m-d').'.xlsx');
    }

    public function upload(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120']]);

        $import = new ReferentielImport($this->modele, $this->champsAvecOptions(), $this->regles(...));
        DB::transaction(fn () => Excel::import($import, $request->file('file')));

        $bilan = "Import terminé : {$import->ajoutees} ajouté(s), {$import->modifiees} modifié(s), {$import->inchangees} inchangé(s).";
        if ($import->rejets === []) {
            return back()->with('success', $bilan);
        }

        $reste = count($import->rejets) - 10;

        return back()->with('warning', $bilan.' '.count($import->rejets).' ligne(s) refusée(s). '
            .implode(' ', array_slice($import->rejets, 0, 10)).($reste > 0 ? " (et {$reste} autre(s))" : ''));
    }

    private function champsAvecOptions(): array
    {
        $champs = $this->champs();
        foreach ($champs as &$champ) {
            if (isset($champ['options'])) {
                $champ['options'] = $champ['options']();
            }
        }

        return $champs;
    }

    private function donneesVue(): array
    {
        return [
            'champs' => $this->champsAvecOptions(),
            'route' => $this->route,
            'titre' => $this->titre,
        ];
    }
}
