<?php

namespace App\Models\Relations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * BelongsToMany dont la table pivot est en suppression logique (colonne deleted_on) :
 * detach() date la ligne, attach() réactive une ligne supprimée au lieu d'en créer une en double.
 */
class BelongsToManyLogique extends BelongsToMany
{
    public function __construct(...$arguments)
    {
        parent::__construct(...$arguments);
        $this->wherePivotNull('deleted_on');
    }

    public function detach($ids = null, $touch = true)
    {
        $query = $this->newPivotQuery();

        if ($ids !== null) {
            $ids = $this->parseIds($ids);
            if (empty($ids)) {
                return 0;
            }
            $query->whereIn($this->getQualifiedRelatedPivotKeyName(), (array) $ids);
        }

        $nombre = $query->update(['deleted_on' => now()]);

        if ($touch) {
            $this->touchIfTouching();
        }

        return $nombre;
    }

    public function attach($ids, array $attributes = [], $touch = true)
    {
        foreach ($this->parseIds($ids) as $cle => $valeur) {
            [$id, $champs] = is_array($valeur) ? [$cle, array_merge($valeur, $attributes)] : [$valeur, $attributes];

            $supprimee = $this->newPivotStatement()
                ->where($this->foreignPivotKey, $this->parent->{$this->parentKey})
                ->where($this->relatedPivotKey, $id)
                ->whereNotNull('deleted_on');

            // Les autres clés étrangères du pivot font partie de l'identité de la ligne
            foreach ($champs as $colonne => $v) {
                if (str_ends_with($colonne, '_id')) {
                    $supprimee->where($colonne, $v);
                }
            }

            if ($supprimee->exists()) {
                $supprimee->update($champs + ['deleted_on' => null, 'updated_at' => now()]);
                continue;
            }

            parent::attach($id, $champs, false);
        }

        if ($touch) {
            $this->touchIfTouching();
        }
    }
}
