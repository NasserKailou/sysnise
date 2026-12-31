<?php

namespace App\Http\Requests;

use App\Support\Regle;

class AssociationRequest extends BaseRequest
{
    /** Association d'un utilisateur à un projet ou à un cadre. */
    public function rules(): array
    {
        $cible = $this->routeIs('projets.*') ? ['projet_id', 'projets'] : ['cadre_developpement_id', 'cadre_developpements'];

        return [
            $cible[0] => ['required', 'integer', Regle::existe($cible[1])],
            'user_id' => ['required', 'integer', Regle::existe('users')],
        ];
    }
}
