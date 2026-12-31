<?php

namespace App\Imports;

use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Import d'un référentiel, symétrique de son export (première feuille du classeur).
 *
 * - colonne « id » renseignée : la ligne existante est modifiée ;
 * - colonne « id » vide ou absente : la ligne est ajoutée, sauf si le libellé existe déjà.
 *
 * Chaque ligne est contrôlée avec les mêmes règles que le formulaire. Une ligne refusée
 * n'empêche pas l'import des autres.
 */
class ReferentielImport implements ToCollection, WithCustomCsvSettings, WithHeadingRow, WithMultipleSheets
{
    public int $ajoutees = 0;

    public int $modifiees = 0;

    public int $inchangees = 0;

    /** @var list<string> */
    public array $rejets = [];

    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $modele
     * @param  array<string,array>  $champs  champs du formulaire (options résolues)
     * @param  Closure(mixed):array  $regles  règles de validation selon l'identifiant modifié
     */
    public function __construct(private string $modele, private array $champs, private Closure $regles)
    {
    }

    public static function colonne(string $champ): string
    {
        return Str::beforeLast($champ, '_id');
    }

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function getCsvSettings(): array
    {
        // Séparateur détecté (« ; » ou « , ») et encodage deviné (Excel français)
        return ['delimiter' => null, 'input_encoding' => 'guess'];
    }

    public function collection(Collection $lignes): void
    {
        if ($lignes->isEmpty()) {
            throw ValidationException::withMessages(['file' => 'Le fichier ne contient aucune ligne.']);
        }
        if (! $lignes->first()->has('intitule')) {
            throw ValidationException::withMessages(['file' => 'La colonne « intitule » est introuvable. Utilisez le fichier exporté comme modèle.']);
        }

        foreach ($lignes as $i => $ligne) {
            if ($ligne->filter(fn ($v) => trim((string) $v) !== '')->isEmpty()) {
                continue;
            }
            $this->traiter($ligne->all(), $i + 2);
        }
    }

    private function traiter(array $ligne, int $numero): void
    {
        $valeurs = [];
        foreach (array_keys($this->champs) as $champ) {
            $saisie = trim((string) ($ligne[self::colonne($champ)] ?? $ligne[$champ] ?? ''));
            $valeurs[$champ] = isset($this->champs[$champ]['options'])
                ? $this->identifiant($this->champs[$champ]['options'], $saisie)
                : $saisie;
        }

        $id = trim((string) ($ligne['id'] ?? ''));
        $element = null;

        if ($id !== '') {
            $element = ctype_digit($id) ? $this->modele::find((int) $id) : null;
            if ($element === null) {
                $this->rejets[] = "Ligne {$numero} : aucun élément d'identifiant {$id} (videz la colonne « id » pour l'ajouter).";

                return;
            }
        } else {
            // Même libellé et mêmes valeurs : déjà présent, rien à faire
            $existant = $this->modele::query()->where('intitule', $valeurs['intitule'])->first();
            if ($existant !== null && $this->identiques($existant, $valeurs)) {
                $this->inchangees++;

                return;
            }
        }

        $controle = Validator::make($valeurs, ($this->regles)($element?->getKey()));
        if ($controle->fails()) {
            $this->rejets[] = "Ligne {$numero} : ".$controle->errors()->first();

            return;
        }

        if ($element === null) {
            $this->modele::create($valeurs);
            $this->ajoutees++;
        } elseif ($this->identiques($element, $valeurs)) {
            $this->inchangees++;
        } else {
            $element->update($valeurs);
            $this->modifiees++;
        }
    }

    private function identiques(object $element, array $valeurs): bool
    {
        foreach ($valeurs as $champ => $valeur) {
            if (trim((string) $element->{$champ}) !== (string) $valeur) {
                return false;
            }
        }

        return true;
    }

    /** Valeur d'une liste : acceptée par son libellé ou par son identifiant. */
    private function identifiant(iterable $options, string $saisie): ?int
    {
        foreach ($options as $id => $libelle) {
            if (mb_strtolower($libelle) === mb_strtolower($saisie)) {
                return (int) $id;
            }
        }

        return ctype_digit($saisie) ? (int) $saisie : null;
    }
}
