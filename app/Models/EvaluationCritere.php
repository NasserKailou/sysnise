<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationCritere extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluation_criteres';

    protected $fillable = ['rubrique_id', 'intitule', 'aide', 'type_reponse', 'points_max', 'eliminatoire', 'justification_obligatoire', 'regle_auto', 'ordre'];

    protected function casts(): array
    {
        return [
            'points_max' => 'float',
            'eliminatoire' => 'boolean',
            'justification_obligatoire' => 'boolean',
            'rubrique_id' => 'integer',
            'ordre' => 'integer',
        ];
    }

    public const REGLES = [
        'van_financiere' => 'VAN financière positive ou nulle', 'tri_financier' => 'TRI financier au moins égal au taux',
        'autonomie' => 'Recettes couvrant les charges chaque année', 'sensibilite' => 'VAN positive dans les scénarios dégradés',
        'van_economique' => 'VAN économique positive', 'tri_economique' => 'TRI économique au moins égal au taux',
        'rcb_economique' => 'Ratio coût-bénéfice économique supérieur à 1',
    ];

    public function modalites(): HasMany
    {
        return $this->hasMany(EvaluationModalite::class, 'critere_id')->orderBy('ordre')->orderBy('id');
    }

    public function rubrique(): BelongsTo
    {
        return $this->belongsTo(EvaluationRubrique::class, 'rubrique_id');
    }
}
