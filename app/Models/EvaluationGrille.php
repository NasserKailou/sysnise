<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvaluationGrille extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluation_grilles';

    protected $fillable = ['code', 'version', 'intitule', 'description', 'type_objet', 'phase', 'statut', 'source', 'analyse_financiere', 'grille_origine_id', 'user_id'];

    protected function casts(): array
    {
        return [
            'analyse_financiere' => 'boolean',
            'version' => 'integer',
        ];
    }

    public const PHASES = [
        'ex_ante' => 'Évaluation ex ante', 'selection' => 'Sélection et priorisation', 'financiere' => 'Analyse financière et économique',
        'risque_climatique' => 'Risque climatique', 'mi_parcours' => 'Évaluation à mi-parcours', 'finale' => 'Évaluation finale',
        'ex_post' => 'Évaluation ex post', 'autre' => 'Autre évaluation',
    ];

    public const STATUTS = ['brouillon' => 'Brouillon', 'active' => 'Active', 'archivee' => 'Archivée'];

    public const TYPES = ['projet' => 'Projets et programmes', 'cadre' => 'Cadres stratégiques'];

    public function rubriques(): HasMany
    {
        return $this->hasMany(EvaluationRubrique::class, 'grille_id')->orderBy('ordre')->orderBy('id');
    }

    public function classes(): HasMany
    {
        return $this->hasMany(EvaluationClasse::class, 'grille_id')->orderByDesc('seuil_min');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'grille_id');
    }

    /** Une grille déjà utilisée ne change plus : les notes passées restent explicables. */
    public function estVerrouillee(): bool
    {
        return $this->evaluations()->exists();
    }
}
