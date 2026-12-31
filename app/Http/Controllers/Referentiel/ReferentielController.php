<?php

namespace App\Http\Controllers\Referentiel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReferentielRequest;
use App\Support\Regle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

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

    /** Classe d'import Excel (facultatif). */
    protected ?string $import = null;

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

    public function upload(Request $request): RedirectResponse
    {
        abort_if($this->import === null, 404);
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);

        $import = new $this->import();
        Excel::import($import, $request->file('file'));

        $rejets = method_exists($import, 'getFailedRows') ? $import->getFailedRows() : [];

        return $rejets
            ? back()->with('error', count($rejets).' ligne(s) non importée(s) (doublons ou valeurs invalides).')
            : back()->with('success', 'Import effectué avec succès.');
    }

    private function donneesVue(): array
    {
        $champs = $this->champs();
        foreach ($champs as &$champ) {
            if (isset($champ['options'])) {
                $champ['options'] = $champ['options']();
            }
        }

        return [
            'champs' => $champs,
            'route' => $this->route,
            'titre' => $this->titre,
            'avecImport' => $this->import !== null,
        ];
    }
}
