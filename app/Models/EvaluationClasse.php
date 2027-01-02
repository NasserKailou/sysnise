<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationClasse extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluation_classes';

    protected $fillable = ['grille_id', 'code', 'libelle', 'seuil_min', 'couleur'];

    protected function casts(): array
    {
        return [
            'seuil_min' => 'float',
        ];
    }
}
