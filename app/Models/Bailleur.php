<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bailleur extends Model
{
    use \App\Models\Concerns\SuppressionLogique;

    /** Tant que ces colonnes la référencent, la ligne ne peut pas être supprimée. */
    protected array $utiliseePar = ['projet_bailleur.bailleur_id', 'projet_plan_financements.bailleur_id', 'recherche_financements.bailleur_id', 'cd_financement_par_bailleurs.bailleur_id'];

    use HasFactory;
	protected $table = 'bailleurs';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'intitule',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }
}
