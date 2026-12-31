<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\belongsToMany;

class Zone extends Model
{
    use \App\Models\Concerns\SuppressionLogique;

    /** Tant que ces colonnes la référencent, la ligne ne peut pas être supprimée. */
    protected array $utiliseePar = ['donnee_indicateurs.zone_id', 'projet_zone.zone_id', 'activite_zone.zone_id', 'produit_zone.zone_id', 'zones.zone_id'];

    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'intitule',
        'code',
        'latitude',
        'longitude',
        'zone_id',
        'niveau',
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
		
		/*return [
            'id' => 'integer',
            'latitude' => 'double',
            'longitude' => 'double',
            'zone_id' => 'integer',
        ];*/
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
	
	public function produits()
    {
        return $this->belongsToMany(
            ProduitLivrable::class,
            'produit_zone',
            'zone_id',
            'produit_id'
        )->withTimestamps();
    }
	
	public function activites()
    {
        return $this->belongsToMany(
            Activite::class,
            'activite_zone',
            'zone_id',
            'activite_id'
        )->withTimestamps();
    }
}
