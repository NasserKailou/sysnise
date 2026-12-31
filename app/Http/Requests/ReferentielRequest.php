<?php

namespace App\Http\Requests;

use App\Http\Controllers\Referentiel\ReferentielController;

/** Une seule FormRequest pour tous les référentiels : les règles viennent du contrôleur. */
class ReferentielRequest extends BaseRequest
{
    public function rules(): array
    {
        /** @var ReferentielController $controleur */
        $controleur = $this->route()->getController();
        $parametres = array_values($this->route()->parameters());

        return $controleur->regles($parametres[0] ?? null);
    }

    public function attributes(): array
    {
        return array_map(
            fn (array $champ) => mb_strtolower($champ['libelle']),
            $this->route()->getController()->champs()
        );
    }
}
