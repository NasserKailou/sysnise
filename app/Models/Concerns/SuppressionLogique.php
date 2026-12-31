<?php

namespace App\Models\Concerns;

use App\Exceptions\SuppressionImpossible;
use App\Models\Relations\BelongsToManyLogique;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

/**
 * Suppression logique SysNISE : la ligne reste en base, « deleted_on » est daté.
 *
 *  - toutes les requêtes Eloquent ignorent les lignes supprimées (SoftDeletes) ;
 *  - les relations plusieurs-à-plusieurs détachent aussi de façon logique ;
 *  - la suppression des éléments enfants est assurée par des déclencheurs PostgreSQL
 *    (database/sql/mise_a_jour.sql) ;
 *  - un référentiel encore utilisé ne peut pas être supprimé : le modèle déclare
 *    ses utilisations dans « protected array $utiliseePar = ['table.colonne'] ».
 */
trait SuppressionLogique
{
    use SoftDeletes;

    public function getDeletedAtColumn(): string
    {
        return 'deleted_on';
    }

    protected static function bootSuppressionLogique(): void
    {
        static::deleting(function (Model $model) {
            foreach ($model->utiliseePar ?? [] as $usage) {
                [$table, $colonne] = explode('.', $usage);
                if (DB::table($table)->where($colonne, $model->getKey())->whereNull('deleted_on')->exists()) {
                    throw new SuppressionImpossible();
                }
            }
        });
    }

    protected function newBelongsToMany(
        Builder $query, Model $parent, $table, $foreignPivotKey, $relatedPivotKey,
        $parentKey, $relatedKey, $relationName = null
    ) {
        return new BelongsToManyLogique(
            $query, $parent, $table, $foreignPivotKey, $relatedPivotKey, $parentKey, $relatedKey, $relationName
        );
    }
}
