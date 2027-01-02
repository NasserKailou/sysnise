<?php

namespace App\Models;

use App\Models\Concerns\SuppressionLogique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    use HasFactory, SuppressionLogique;

    protected $table = 'evaluations';

    protected $fillable = ['grille_id', 'projet_id', 'cadre_developpement_id', 'intitule', 'date_evaluation', 'structure', 'statut', 'score', 'score_max', 'pourcentage', 'classe_id', 'taux_financier', 'taux_economique', 'avis', 'recommandations', 'motif_rejet', 'user_id', 'validateur_id', 'soumise_le', 'validee_le'];

    protected function casts(): array
    {
        return [
            'date_evaluation' => 'date',
            'score' => 'float',
            'score_max' => 'float',
            'pourcentage' => 'float',
            'taux_financier' => 'float',
            'taux_economique' => 'float',
            'soumise_le' => 'datetime',
            'validee_le' => 'datetime',
            'projet_id' => 'integer',
            'cadre_developpement_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public const STATUTS = ['brouillon' => 'Brouillon', 'soumise' => 'Soumise', 'validee' => 'Validée', 'rejetee' => 'Renvoyée'];

    public function grille(): BelongsTo
    {
        return $this->belongsTo(EvaluationGrille::class, 'grille_id');
    }

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }

    public function cadre(): BelongsTo
    {
        return $this->belongsTo(CadreDeveloppement::class, 'cadre_developpement_id');
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(EvaluationClasse::class, 'classe_id');
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function reponses(): HasMany
    {
        return $this->hasMany(EvaluationReponse::class);
    }

    public function flux(): HasMany
    {
        return $this->hasMany(EvaluationFlux::class)->orderBy('annee');
    }

    public function modifiable(): bool
    {
        return in_array($this->statut, ['brouillon', 'rejetee'], true);
    }

    public function objet(): string
    {
        return $this->projet_id ? trim(($this->projet?->sigle ? $this->projet->sigle.' — ' : '').$this->projet?->intitule) : (string) $this->cadre?->intitule;
    }
}
