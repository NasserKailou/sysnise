<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationReponse extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluation_reponses';

    protected $fillable = ['evaluation_id', 'critere_id', 'modalite_id', 'note', 'justification'];

    protected function casts(): array
    {
        return [
            'note' => 'float',
            'critere_id' => 'integer',
            'modalite_id' => 'integer',
        ];
    }
}
