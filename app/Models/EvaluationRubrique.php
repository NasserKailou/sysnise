<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvaluationRubrique extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluation_rubriques';

    protected $fillable = ['grille_id', 'rubrique_id', 'intitule', 'description', 'ordre'];

    protected function casts(): array
    {
        return [
            'ordre' => 'integer',
            'rubrique_id' => 'integer',
            'grille_id' => 'integer',
        ];
    }

    public function criteres(): HasMany
    {
        return $this->hasMany(EvaluationCritere::class, 'rubrique_id')->orderBy('ordre')->orderBy('id');
    }
}
