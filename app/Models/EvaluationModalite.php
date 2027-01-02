<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationModalite extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluation_modalites';

    protected $fillable = ['critere_id', 'libelle', 'points', 'non_concerne', 'ordre'];

    protected function casts(): array
    {
        return [
            'points' => 'float',
            'non_concerne' => 'boolean',
            'critere_id' => 'integer',
        ];
    }
}
