<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationFlux extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluation_flux';

    protected $fillable = ['evaluation_id', 'annee', 'investissement', 'recettes', 'charges', 'valeur_residuelle', 'frais_financiers', 'impot_benefice', 'effets_indirects', 'effets_externes', 'sans_projet', 'correction_salaire', 'correction_change', 'impots_subventions'];

    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'investissement' => 'float',
            'recettes' => 'float',
            'charges' => 'float',
            'valeur_residuelle' => 'float',
            'frais_financiers' => 'float',
            'impot_benefice' => 'float',
            'effets_indirects' => 'float',
            'effets_externes' => 'float',
            'sans_projet' => 'float',
            'correction_salaire' => 'float',
            'correction_change' => 'float',
            'impots_subventions' => 'float',
        ];
    }
}
