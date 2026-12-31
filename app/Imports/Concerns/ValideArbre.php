<?php

namespace App\Imports\Concerns;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Contrôle d'un fichier hiérarchique (colonnes id, intitule et identifiant du parent)
 * avant tout enregistrement : une seule ligne invalide et rien n'est importé.
 */
trait ValideArbre
{
    protected function controler(Collection $lignes, string $colonneParent, array $reglesSupplementaires = []): Collection
    {
        // Les lignes entièrement vides en fin de feuille sont ignorées
        $lignes = $lignes->filter(fn ($l) => collect($l)->filter(fn ($v) => trim((string) $v) !== '')->isNotEmpty())->values();

        if ($lignes->isEmpty()) {
            throw ValidationException::withMessages(['fichier' => 'Le fichier ne contient aucune ligne.']);
        }

        $donnees = $lignes->map(fn ($l) => collect($l)->all())->all();
        $regles = ['*.id' => ['required', 'distinct'], '*.intitule' => ['required', 'max:255']];
        foreach ($reglesSupplementaires as $champ => $regle) {
            $regles["*.{$champ}"] = $regle;
        }
        $controle = Validator::make($donnees, $regles);
        if ($controle->fails()) {
            $messages = collect($controle->errors()->messages())->take(10)->map(function ($m, $cle) {
                [$i, $champ] = explode('.', $cle, 2);

                return 'Ligne '.($i + 2).", colonne « {$champ} » : valeur absente ou incorrecte.";
            })->values()->all();
            throw ValidationException::withMessages(['fichier' => $messages]);
        }

        // Chaque parent doit exister dans le fichier, sans boucle
        $parents = $lignes->mapWithKeys(fn ($l) => [(string) $l['id'] => (string) ($l[$colonneParent] ?? '')]);
        foreach ($parents as $id => $parent) {
            $vus = [(string) $id => true];
            while ($parent !== '') {
                if (! $parents->has($parent) || isset($vus[$parent])) {
                    throw ValidationException::withMessages(['fichier' => "La ligne d'identifiant {$id} a un parent introuvable ou circulaire."]);
                }
                $vus[$parent] = true;
                $parent = $parents[$parent];
            }
        }

        // Les parents sont créés avant leurs enfants, quel que soit l'ordre du fichier
        $profondeur = function (string $id) use ($parents) {
            for ($n = 0; $parents[$id] !== ''; $n++) {
                $id = $parents[$id];
            }

            return $n;
        };

        return $lignes->sortBy(fn ($l) => $profondeur((string) $l['id']))->values();
    }
}
