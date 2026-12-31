<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class CadreDeveloppement extends Model
{
    use \App\Models\Concerns\SuppressionLogique;

    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'intitule',
		'type_cadre_developpement_id',
        'structure_responsable',
        'annee_debut',
        'annee_fin',
        'description',
        'cadre_developpement_id',
        'user_id',
        'institution_tutelle_id',
		'cout_total_financement',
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
            'cadre_developpement_id' => 'integer',
        ];
    }

    public function pieceJointes(): HasMany
    {
        return $this->hasMany(PieceJointe::class);
    }

    /*public function cadreDeveloppement(): BelongsTo
    {
        return $this->belongsTo(CadreDeveloppement::class);
    }*/
	
	public function orientationCadreDeveloppements()
	{
		return $this->hasMany(OrientationCadreDeveloppement::class);
		
	}
	
	public function alignementStrategiques()
    {
        return $this->belongsToMany(
            CadreLogique::class,           // modèle lié
            'alignement_strategiques',        // nom de la table pivot
            'cadre_developpement_id',          // clé étrangère locale dans pivot
            'cadre_logique_id'              // clé étrangère du modèle lié
        )->withTimestamps();       // active la gestion automatique de created_at / updated_at
    }

// Relation avec les associations
    public function cadreDeveloppementUsers()
    {
        return $this->hasMany(CadreDeveloppementUser::class, 'cadre_developpement', 'id')
                    ->with('userr');
    }

    // Alias pour faciliter l'utilisation
    public function associations()
    {
        return $this->cadreDeveloppementUsers();
    }
	
	public function financementParBailleurs()
	{
		return $this->hasMany(CD_FinancementParBailleur::class);
	}
	
	public function financementParResultats()
	{
		return $this->hasMany(CD_FinancementParResultat::class);
	}
	
	public function getFinancementParBailleursResumeAttribute()
	{
		// ATTENTION : ce champ calculé s'appelait auparavant `financement_par_bailleurs`, exactement comme
		// la relation financementParBailleurs(). En Eloquent, $this->financementParBailleurs (accès en
		// PROPRIÉTÉ, sans parenthèses) résout d'abord vers l'accessor du même nom -- donc la ligne
		// `foreach ($this->financementParBailleurs as ...)` a l'intérieur de l'ancien accessor s'appelait
		// elle-même indéfiniment (récursion infinie / crash "Allowed memory size exhausted" au premier
		// appel réel). Le code n'était encore jamais atteint en production, mais toute vue ou export qui
		// aurait un jour affiché $cadreDeveloppement->financementParBailleurs aurait fait planter la page.
		// Renommé ici en financementParBailleursResume pour lever l'ambiguïté, et réécrit pour faire UNE
		// requête agrégée au lieu d'une boucle avec 2 requêtes par ligne de financement.
		$totaux = CD_FinancementAnnuelParBailleur::whereIn(
				'plan_financement_id',
				$this->financementParBailleurs()->select('id')
			)
			->selectRaw('SUM(montant) FILTER (WHERE statut_montant_financement_id = 1) AS total_mobilise')
			->selectRaw('SUM(montant) FILTER (WHERE statut_montant_financement_id = 2) AS total_consomme')
			->first();

		return [
			'total_mobilise' => (float) ($totaux->total_mobilise ?? 0),
			'total_consomme' => (float) ($totaux->total_consomme ?? 0),
		];
	}

	/**
	 * Somme "montant mobilisé" (statut 1) pour CHAQUE ligne de financementParBailleurs en une seule
	 * requête, sous forme [cd_financement_par_bailleurs.id => montant]. À utiliser dans les vues qui
	 * listent les financements par bailleur, à la place de $financement->montantMobilises()->sum('montant')
	 * appelé une fois par ligne.
	 *
	 * Exemple dans le contrôleur :
	 *   $mobilises = $cadreDeveloppement->montantsMobilisesParFinancement();
	 *   // vue : {{ $mobilises[$financement->id] ?? 0 }}
	 */
	public function montantsMobilisesParFinancement(): array
	{
		return $this->sommesAnnuelParStatut(1);
	}

	/** Idem pour le montant consommé (statut 2). */
	public function montantsConsommesParFinancement(): array
	{
		return $this->sommesAnnuelParStatut(2);
	}

	private function sommesAnnuelParStatut(int $statutMontantFinancementId): array
	{
		return CD_FinancementAnnuelParBailleur::whereIn(
				'plan_financement_id',
				$this->financementParBailleurs()->select('id')
			)
			->where('statut_montant_financement_id', $statutMontantFinancementId)
			->groupBy('plan_financement_id')
			->pluck(DB::raw('SUM(montant)'), 'plan_financement_id')
			->map(fn ($v) => (float) $v)
			->all();
	}

	public function getTotalMontantMobiliseAttribute()
	{
		return CD_FinancementAnnuelParBailleur::whereIn(
				'plan_financement_id',
				$this->financementParBailleurs()->select('id')
			)
			->where('statut_montant_financement_id', 1)
			->sum('montant');
	}

	public function getTotalMontantConsommeAttribute()
	{
		return CD_FinancementAnnuelParBailleur::whereIn(
				'plan_financement_id',
				$this->financementParBailleurs()->select('id')
			)
			->where('statut_montant_financement_id', 2)
			->sum('montant');
	}

	public function getTotalFinancementAttribute()
	{
		return $this->financementParBailleurs()->sum('montant');
	}

}
